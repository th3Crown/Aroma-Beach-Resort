<?php
namespace App\Services;

use App\Enums\{PaymentStatus, ReservationStatus};
use App\Models\{Payment, Refund, Reservation};
use Core\Database;

final class PaymentService
{
    public function __construct(private PayMongoGateway $gateway = new PayMongoGateway()) {}

    public function startCheckout(array $reservation): string
    {
        if (!config('payment.enabled')) {
            return $this->localPayment($reservation);
        }
        $c = $this->gateway->createCheckout($reservation['code'], (float)$reservation['total'], 'Reservation ' . $reservation['code']);
        Payment::create([
            'reservation_id' => $reservation['id'], 'checkout_id' => $c['id'],
            'amount' => $reservation['total'], 'status' => PaymentStatus::Pending->value,
        ]);
        return $c['url'];
    }

    private function localPayment(array $reservation): string
    {
        $checkoutId = 'LOCAL-' . $reservation['code'];
        Payment::create([
            'reservation_id' => $reservation['id'], 'checkout_id' => $checkoutId,
            'amount' => $reservation['total'], 'status' => PaymentStatus::Pending->value,
        ]);
        $this->markPaid($checkoutId, 'LOCALPAY-' . $reservation['code']);
        return url('/my/reservations');
    }

    public function markPaid(string $checkoutId, string $paymentRef): void
    {
        Database::transaction(function () use ($checkoutId, $paymentRef) {
            $p = Database::query('SELECT * FROM payments WHERE checkout_id = ? FOR UPDATE', [$checkoutId])->fetch();
            if (!$p || $p['status'] === PaymentStatus::Paid->value) return;
            Payment::update((int)$p['id'], ['status' => PaymentStatus::Paid->value, 'payment_ref' => $paymentRef, 'paid_at' => date('Y-m-d H:i:s')]);
            Reservation::update((int)$p['reservation_id'], ['status' => ReservationStatus::Pending->value]);
        });
    }

    public function refund(int $paymentId, int $staffId, string $reason): void
    {
        $p = Payment::find($paymentId);
        if (!$p || $p['status'] !== PaymentStatus::Paid->value) throw new \DomainException('Payment is not refundable.');

        if (!config('payment.enabled')) {
            Refund::create([
                'payment_id' => $paymentId, 'amount' => $p['amount'], 'reason' => $reason,
                'gateway_ref' => 'LOCAL', 'status' => 'refunded', 'approved_by' => $staffId,
            ]);
            $this->markRefunded($paymentId);
            return;
        }

        $g = $this->gateway->refund($p['payment_ref'], (float)$p['amount']);
        Refund::create([
            'payment_id' => $paymentId, 'amount' => $p['amount'], 'reason' => $reason,
            'gateway_ref' => $g['id'], 'status' => $g['status'] === 'succeeded' ? 'refunded' : 'processing',
            'approved_by' => $staffId,
        ]);
        if ($g['status'] === 'succeeded') $this->markRefunded($paymentId);
    }

    public function markRefunded(int $paymentId): void
    {
        Payment::update($paymentId, ['status' => PaymentStatus::Refunded->value]);
    }
}
