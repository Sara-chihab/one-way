<?php

namespace Database\Seeders;

use App\Domain\Booking\Enums\DurationUnit;
use App\Domain\Booking\Enums\PaymentOption;
use App\Domain\Booking\Services\PricingService;
use App\Models\Booking;
use App\Models\Car;
use App\Models\IdentityDocument;
use App\Models\Station;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/** 3 réservations de démonstration : une en attente, deux en cours. */
class DemoBookingSeeder extends Seeder
{
    public function run(): void
    {
        if (Booking::exists()) {
            return;
        }

        $pricing = app(PricingService::class);
        $maarif = Station::where('name', 'Maarif')->firstOrFail();
        $gueliz = Station::where('name', 'Gueliz')->firstOrFail();
        $agdal = Station::where('name', 'Agdal')->firstOrFail();

        $cars = Car::where('station_id', $maarif->id)->orderBy('id')->get();

        $demos = [
            // [prénom, nom, email, voiture, retour, jours, option, statut, identité validée, paiement validé]
            ['Salma', 'Alaoui', 'salma@demo.ma', $cars[2], $gueliz, 2, PaymentOption::SurPlace, 'attente', false, false],
            ['Imane', 'Rachidi', 'imane@demo.ma', $cars[0], $gueliz, 2, PaymentOption::Acompte, 'cours', true, true],
            ['Omar', 'Kabbaj', 'omar@demo.ma', $cars[1], $agdal, 3, PaymentOption::Total, 'cours', true, true],
        ];

        foreach ($demos as [$fn, $ln, $email, $car, $return, $days, $option, $status, $idv, $pay]) {
            $user = User::firstOrNew(['email' => $email]);
            $user->forceFill([
                'name' => "$fn $ln", 'first_name' => $fn, 'last_name' => $ln, 'phone' => '0662000000',
                'password' => Hash::make('password'), 'role' => 'client', 'email_verified_at' => now(),
            ])->save();

            foreach (['cin', 'permis'] as $type) {
                IdentityDocument::firstOrCreate(
                    ['user_id' => $user->id, 'type' => $type],
                    ['path' => "documents/demo/{$email}-{$type}.pdf", 'status' => $idv ? 'validated' : 'pending']
                );
            }

            $quote = $pricing->quote($car, $days, DurationUnit::Jours, $option);

            Booking::create([
                'user_id' => $user->id,
                'car_id' => $car->id,
                'pickup_station_id' => $maarif->id,
                'return_station_id' => $return->id,
                'duration_value' => $days,
                'duration_unit' => DurationUnit::Jours,
                'hours' => $quote['hours'],
                'price_per_hour' => $quote['price_per_hour'],
                'total' => $quote['total'],
                'payment_option' => $option,
                'amount_paid_online' => $quote['pay_now'],
                'status' => $status,
                'starts_at' => now(),
                'ends_at' => now()->addHours($quote['hours']),
                'identity_validated_at' => $idv ? now() : null,
                'payment_validated_at' => $pay ? now() : null,
                'keys_released_at' => $status === 'cours' ? now() : null,
            ]);

            $car->update(['status' => $status === 'cours' ? 'loue' : 'reserve']);
        }
    }
}
