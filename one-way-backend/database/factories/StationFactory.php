<?php

namespace Database\Factories;

use App\Models\Station;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Station> */
class StationFactory extends Factory
{
    protected $model = Station::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->streetName(),
            'city' => 'Casablanca',
            'address' => fake()->streetAddress(),
            'capacity' => 8,
            'is_airport' => false,
            'is_active' => true,
        ];
    }
}
