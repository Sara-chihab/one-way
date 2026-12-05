<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\Station;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Car> */
class CarFactory extends Factory
{
    protected $model = Car::class;

    public function definition(): array
    {
        return [
            'owner_id' => null,
            'station_id' => Station::factory(),
            'home_city' => 'Casablanca',
            'brand_model' => 'Dacia Logan',
            'year' => 2022,
            'plate' => fake()->unique()->numerify('#####') . '-A-' . fake()->numberBetween(1, 9),
            'seats' => 5,
            'transmission' => 'manuelle',
            'fuel' => 'diesel',
            'price_per_hour' => 55,
            'rental_mode' => 'national',
            'status' => 'disponible',
        ];
    }
}
