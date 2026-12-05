<?php

namespace App\Http\Controllers\Client;

use App\Domain\Fleet\Enums\CarStatus;
use App\Domain\Identity\Services\DocumentStorage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\IdentityRequest;
use App\Models\Car;
use App\Models\Station;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/** Wizard de réservation en 5 étapes (Pages/Client/Wizard). Contrat : docs/contrats.md */
class BookingWizardController extends Controller
{
    public function show(Request $request): Response
    {
        $user = $request->user();

        $stations = Station::active()->orderBy('city')->orderBy('name')->get();

        $freeByStation = Car::query()
            ->where('status', CarStatus::Disponible->value)
            ->selectRaw('station_id, COUNT(*) as n')
            ->groupBy('station_id')
            ->pluck('n', 'station_id');

        $cars = Car::query()
            ->where('status', '!=', CarStatus::Validation->value)
            ->orderBy('station_id')
            ->orderBy('id')
            ->get();

        return Inertia::render('Client/Wizard', [
            // groupées par ville : { "Casablanca": [ {id,name,...}, ... ], ... }
            'stations' => $stations->groupBy('city')->map(fn ($group) => $group->map(fn (Station $s) => [
                'id' => $s->id,
                'name' => $s->name,
                'city' => $s->city,
                'address' => $s->address,
                'isAirport' => $s->is_airport,
                'freeCars' => (int) ($freeByStation[$s->id] ?? 0),
            ])->values()),
            'cities' => $stations->pluck('city')->unique()->values(),
            'cars' => $cars->map(fn (Car $c) => [
                'id' => $c->id,
                'model' => $c->brand_model,
                'description' => $c->description(),
                'pricePerHour' => (float) $c->price_per_hour,
                'stationId' => $c->station_id,
                'available' => $c->status === CarStatus::Disponible,
                'rentalMode' => $c->rental_mode->value,
                'homeCity' => $c->home_city,
            ])->values(),
            'pricing' => [
                'hourly' => true,
                'hoursPerDay' => (int) config('oneway.hours_per_day'),
                'depositRate' => (float) config('oneway.deposit_rate'),
            ],
            'identity' => [
                'complete' => $user->hasCompleteIdentity(),
                'firstName' => $user->first_name,
                'lastName' => $user->last_name,
                'phone' => $user->phone,
                'documents' => [
                    'cin' => $user->identityDocuments()->where('type', 'cin')->exists(),
                    'permis' => $user->identityDocuments()->where('type', 'permis')->exists(),
                ],
            ],
        ]);
    }

    /** Étape 1 : enregistre nom, prénom, téléphone, scans CIN et permis. */
    public function identity(IdentityRequest $request, DocumentStorage $storage): RedirectResponse
    {
        $user = $request->user();

        $user->update([
            'first_name' => $request->validated('first_name'),
            'last_name' => $request->validated('last_name'),
            'phone' => $request->validated('phone'),
            'name' => trim($request->validated('first_name') . ' ' . $request->validated('last_name')),
        ]);

        foreach (['cin', 'permis'] as $type) {
            if ($request->hasFile($type)) {
                $storage->replaceFor($user, $type, $request->file($type));
            }
        }

        return back()->with('success', 'Vos informations sont enregistrées.');
    }
}
