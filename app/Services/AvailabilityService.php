<?php
namespace App\Services;

use App\Repositories\ReservationRepository;

final class AvailabilityService
{
    public function __construct(private ReservationRepository $repo = new ReservationRepository()) {}

    public function search(string $type, string $in, string $out): array
    {
        return $this->repo->availableAccommodations($type, $in, $out);
    }
}
