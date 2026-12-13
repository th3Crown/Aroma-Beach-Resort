<?php
namespace App\Services;

use App\Enums\ReservationStatus;
use App\Models\{Accommodation, ChangeRequest, Package, Reservation};
use App\Repositories\ReservationRepository;
use Core\Database;

final class ReservationService
{
    public function __construct(
        private ReservationRepository $repo = new ReservationRepository(),
        private PricingService $pricing = new PricingService(),
    ) {}

    public function create(int $userId, array $d): array
    {
        return Database::transaction(function () use ($userId, $d) {
            $acc = Accommodation::find((int)$d['accommodation_id']);
            if (!$acc || $acc['status'] !== 'active') throw new \DomainException('Accommodation not found.');
            if ($d['check_out'] < $d['check_in']) throw new \DomainException('Invalid dates.');
            if ($d['check_in'] < date('Y-m-d')) throw new \DomainException('Date is in the past.');
            if ((int)$d['guests'] > (int)$acc['capacity']) throw new \DomainException('Exceeds capacity.');

            $dayUse = $acc['type'] === 'cottage';
            if (!$this->repo->isFree((int)$acc['id'], $d['check_in'], $d['check_out'], $dayUse)) {
                throw new \DomainException('Selected dates are no longer available.');
            }
            $packageId = null;
            $extra = 0.0;
            if (!empty($d['package_id'])) {
                $pkg = Package::find((int)$d['package_id']);
                if (!$pkg || $pkg['status'] !== 'active') throw new \DomainException('That package is not available.');
                $packageId = (int)$pkg['id'];
                $extra = (float)$pkg['price'];
            }
            $code = strtoupper(bin2hex(random_bytes(4)));
            $id = Reservation::create([
                'code' => $code, 'user_id' => $userId, 'accommodation_id' => $acc['id'],
                'package_id' => $packageId,
                'check_in' => $d['check_in'], 'check_out' => $d['check_out'], 'guests' => $d['guests'],
                'total' => $this->pricing->total((float)$acc['rate'], $acc['type'], $d['check_in'], $d['check_out'], $extra),
                'notes' => $d['notes'] ?? null,
                'status' => ReservationStatus::PendingPayment->value,
            ]);
            return [$id, $code];
        });
    }

    public function setStatus(int $id, ReservationStatus $status): void
    {
        Reservation::update($id, ['status' => $status->value]);
    }

    public function requestChange(int $reservationId, int $userId, string $type, array $d): int
    {
        $r = Reservation::find($reservationId);
        if (!$r || (int)$r['user_id'] !== $userId) throw new \DomainException('Reservation not found.');
        return ChangeRequest::create([
            'reservation_id' => $reservationId, 'type' => $type,
            'new_check_in' => $d['new_check_in'] ?? null, 'new_check_out' => $d['new_check_out'] ?? null,
            'reason' => $d['reason'] ?? null,
        ]);
    }

    public function resolveChange(int $changeId, int $staffId, bool $approve): void
    {
        Database::transaction(function () use ($changeId, $staffId, $approve) {
            $c = ChangeRequest::find($changeId);
            if (!$c || $c['status'] !== 'pending') return;

            if ($approve) {
                $r = Reservation::find((int)$c['reservation_id']);
                if ($c['type'] === 'cancel') {
                    Reservation::update((int)$r['id'], ['status' => ReservationStatus::Cancelled->value]);
                } else {
                    $acc = Accommodation::find((int)$r['accommodation_id']);
                    $dayUse = $acc['type'] === 'cottage';
                    if (!$c['new_check_in'] || !$c['new_check_out'] || $c['new_check_out'] < $c['new_check_in']) {
                        throw new \DomainException('The requested dates are invalid.');
                    }
                    if (!$this->repo->isFree((int)$acc['id'], $c['new_check_in'], $c['new_check_out'], $dayUse, (int)$r['id'])) {
                        throw new \DomainException('The requested dates are not available.');
                    }
                    $pkg = $r['package_id'] ? Package::find((int)$r['package_id']) : null;
                    Reservation::update((int)$r['id'], [
                        'check_in' => $c['new_check_in'], 'check_out' => $c['new_check_out'],
                        'total' => $this->pricing->total((float)$acc['rate'], $acc['type'], $c['new_check_in'], $c['new_check_out'], $pkg ? (float)$pkg['price'] : 0.0),
                    ]);
                }
            }

            ChangeRequest::update($changeId, ['status' => $approve ? 'approved' : 'rejected', 'handled_by' => $staffId]);
        });
    }
}
