<?php

namespace App\Domain\Booking\Services;

use App\Domain\Booking\Enums\DurationUnit;
use App\Domain\Booking\Enums\PaymentOption;
use App\Models\Car;

/**
 * Seul endroit où un montant est calculé. React ne calcule jamais un prix :
 * il appelle POST /client/reservations/devis.
 */
class PricingService
{
    public function hours(int $value, DurationUnit $unit): int
    {
        return $unit === DurationUnit::Jours
            ? $value * (int) config('oneway.hours_per_day', 10)
            : $value;
    }

    /**
     * @return array{hours:int, price_per_hour:float, total:float, pay_now:float, remaining:float, payment_option:string, currency:string}
     */
    public function quote(Car $car, int $value, DurationUnit $unit, PaymentOption $option): array
    {
        $hours = $this->hours($value, $unit);
        $pricePerHour = (float) $car->price_per_hour;
        $total = round($pricePerHour * $hours, 2);

        $payNow = match ($option) {
            PaymentOption::Acompte => round($total * (float) config('oneway.deposit_rate', 0.30), 2),
            PaymentOption::Total => $total,
            PaymentOption::SurPlace => 0.0,
        };

        return [
            'hours' => $hours,
            'price_per_hour' => $pricePerHour,
            'total' => $total,
            'pay_now' => $payNow,
            'remaining' => round($total - $payNow, 2),
            'payment_option' => $option->value,
            'currency' => 'MAD',
        ];
    }
}
