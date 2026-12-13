<?php
namespace App\Services;

final class PricingService
{
    public function total(float $rate, string $type, string $in, string $out, float $extra = 0.0): float
    {
        $days = (int)(new \DateTime($in))->diff(new \DateTime($out))->days;
        $units = $type === 'cottage' ? $days + 1 : max($days, 1);
        return round($rate * $units + $extra, 2);
    }
}
