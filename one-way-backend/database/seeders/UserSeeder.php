<?php

namespace Database\Seeders;

use App\Models\Station;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/** Comptes de démonstration. Mot de passe de tous : "password". */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $this->make('Administrateur One-Way', 'admin@oneway.ma', 'admin');
        $this->make('Karim Tazi', 'loueur@oneway.ma', 'loueur', ['first_name' => 'Karim', 'last_name' => 'Tazi', 'phone' => '0661000001']);
        $this->make('Sara Client', 'client@oneway.ma', 'client', ['first_name' => 'Sara', 'last_name' => 'Client', 'phone' => '0661000002']);

        foreach (Station::orderBy('id')->get() as $i => $station) {
            $this->make('Agent ' . $station->name, 'agent' . ($i + 1) . '@oneway.ma', 'agent', [], $station->id);
        }
    }

    private function make(string $name, string $email, string $role, array $extra = [], ?int $stationId = null): void
    {
        $user = User::firstOrNew(['email' => $email]);
        $user->forceFill(array_merge([
            'name' => $name,
            'password' => Hash::make('password'),
            'role' => $role,
            'station_id' => $stationId,
            'email_verified_at' => now(),
        ], $extra))->save();
    }
}
