<?php

namespace Database\Seeders;

use App\Models\Station;
use Illuminate\Database\Seeder;

class StationSeeder extends Seeder
{
    public function run(): void
    {
        $stations = [
            ['Casa-Voyageurs',      'Casablanca', 8,  false],
            ['Maarif',              'Casablanca', 8,  false],
            ['Aéroport Mohammed V', 'Casablanca', 10, true],
            ['Agdal',               'Rabat',      7,  false],
            ['Gueliz',              'Marrakech',  6,  false],
            ['Centre',              'Agadir',     6,  false],
            ['Ville',               'Tanger',     6,  false],
        ];

        foreach ($stations as [$name, $city, $capacity, $airport]) {
            Station::updateOrCreate(
                ['name' => $name, 'city' => $city],
                ['capacity' => $capacity, 'is_airport' => $airport, 'is_active' => true]
            );
        }
    }
}
