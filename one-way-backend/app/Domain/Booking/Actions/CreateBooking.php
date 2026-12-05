<?php

namespace App\Domain\Booking\Actions;

use App\Domain\Booking\Enums\BookingStatus;
use App\Domain\Booking\Enums\DurationUnit;
use App\Domain\Booking\Enums\PaymentOption;
use App\Domain\Booking\Services\AvailabilityService;
use App\Domain\Booking\Services\PricingService;
use App\Domain\Fleet\Enums\CarStatus;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Station;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateBooking
{
    public function __construct(
        private PricingService $pricing,
        private AvailabilityService $availability,
    ) {
    }

    /**
     * @param array{car_id:int, pickup_station_id:int, return_station_id:int, duration_value:int, duration_unit:string, payment_option:string} $data
     * @throws ValidationException
     */
    public function handle(User $user, array $data): Booking
    {
        if (! $user->hasCompleteIdentity()) {
            throw ValidationException::withMessages([
                'identity' => 'Complétez vos informations (nom, prénom, téléphone) et ajoutez les scans de la CIN et du permis.',
            ]);
        }

        $unit = DurationUnit::from($data['duration_unit']);
        $option = PaymentOption::from($data['payment_option']);
        $value = (int) $data['duration_value'];
        $hours = $this->pricing->hours($value, $unit);

        if ($hours < 1 || $hours > (int) config('oneway.max_duration_hours', 720)) {
            throw ValidationException::withMessages(['duration_value' => 'Durée invalide (maximum 30 jours).']);
        }

        return DB::transaction(function () use ($user, $data, $unit, $option, $value, $hours) {
            // Verrou sur la voiture : empêche deux clients de réserver la même voiture
            $car = Car::query()->lockForUpdate()->findOrFail($data['car_id']);
            $pickup = Station::query()->findOrFail($data['pickup_station_id']);
            $return = Station::query()->findOrFail($data['return_station_id']);

            $startsAt = now();
            $endsAt = $startsAt->copy()->addHours($hours);

            $this->availability->assertBookable($car, $pickup, $return, $startsAt, $endsAt);

            $quote = $this->pricing->quote($car, $value, $unit, $option);

            $booking = Booking::create([
                'user_id' => $user->id,
                'car_id' => $car->id,
                'pickup_station_id' => $pickup->id,
                'return_station_id' => $return->id,
                'duration_value' => $value,
                'duration_unit' => $unit,
                'hours' => $quote['hours'],
                'price_per_hour' => $quote['price_per_hour'],
                'total' => $quote['total'],
                'payment_option' => $option,
                'amount_paid_online' => $quote['pay_now'],
                'status' => BookingStatus::Attente,
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
            ]);

            $car->update(['status' => CarStatus::Reserve]);

            return $booking->load(['car', 'pickupStation', 'returnStation']);
        });
    }
}
