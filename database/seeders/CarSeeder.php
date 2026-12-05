<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Station;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Flotte du prototype : 6 voitures par station, certaines déjà en location. */
class CarSeeder extends Seeder
{
    public function run(): void
    {
        $models = [
            'clio'   => ['Renault Clio',   5, 'manuelle',    'essence', 45],
            'logan'  => ['Dacia Logan',    5, 'manuelle',    'diesel',  55],
            'tucson' => ['Hyundai Tucson', 5, 'automatique', 'diesel',  90],
        ];
        $sequence = ['clio', 'logan', 'tucson', 'logan', 'clio', 'clio'];
        $rented = [2, 2, 2, 2, 0, 5, 2]; // voitures déjà en location, par station
        $partner = User::where('email', 'loueur@oneway.ma')->first();

        $n = 0;
        foreach (Station::orderBy('id')->get() as $i => $station) {
            foreach ($sequence as $j => $key) {
                $n++;
                [$label, $seats, $gear, $fuel, $price] = $models[$key];
                $isPartnerCar = $j === 3 && $partner !== null;

                $status = $j < ($rented[$i] ?? 0) ? 'loue' : 'disponible';
                if ($n === 9) {
                    $status = 'reserve'; // voiture réservée par la démo
                }

                Car::updateOrCreate(
                    ['plate' => sprintf('%05d-A-%d', 10000 + $n, ($n % 8) + 1)],
                    [
                        'owner_id' => $isPartnerCar ? $partner->id : null,
                        'station_id' => $station->id,
                        'home_city' => $station->city,
                        'brand_model' => $label,
                        'year' => 2021 + ($n % 4),
                        'seats' => $seats,
                        'transmission' => $gear,
                        'fuel' => $fuel,
                        'price_per_hour' => $price,
                        'owner_hourly_rate' => $isPartnerCar ? 25 : null,
                        'rental_mode' => $isPartnerCar ? 'ville' : 'national',
                        'status' => $status,
                    ]
                );
            }
        }
    }
}
