<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Car;
use App\Models\Station;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Booking> */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'car_id' => Car::factory(),
            'pickup_station_id' => Station::factory(),
            'return_station_id' => Station::factory(),
            'duration_value' => 1,
            'duration_unit' => 'j',
            'hours' => 10,
            'price_per_hour' => 55,
            'total' => 550,
            'payment_option' => 'surplace',
            'amount_paid_online' => 0,
            'status' => 'attente',
            'starts_at' => now(),
            'ends_at' => now()->addHours(10),
        ];
    }
}
