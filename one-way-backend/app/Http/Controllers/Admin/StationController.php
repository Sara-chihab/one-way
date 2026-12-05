<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Booking\Enums\BookingStatus;
use App\Domain\Station\Services\StationStatsService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StationRequest;
use App\Models\Booking;
use App\Models\Station;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class StationController extends Controller
{
    /** Page Admin/Stations : performance par station + alertes de rééquilibrage. */
    public function index(StationStatsService $stats): Response
    {
        $rows = $stats->rows();

        return Inertia::render('Admin/Stations', [
            'stations' => $rows,
            'alerts' => $stats->alerts($rows),
        ]);
    }

    public function store(StationRequest $request): RedirectResponse
    {
        Station::create($request->validated());

        return back()->with('success', 'Station créée.');
    }

    public function update(StationRequest $request, Station $station): RedirectResponse
    {
        $station->update($request->validated());

        return back()->with('success', 'Station mise à jour.');
    }

    public function destroy(Station $station): RedirectResponse
    {
        $hasActiveBookings = Booking::query()
            ->whereIn('status', [BookingStatus::Attente->value, BookingStatus::EnCours->value])
            ->where(fn ($q) => $q->where('pickup_station_id', $station->id)->orWhere('return_station_id', $station->id))
            ->exists();

        if ($station->cars()->exists() || $hasActiveBookings) {
            return back()->withErrors([
                'station' => 'Impossible de supprimer : voitures présentes ou réservations actives. Désactivez-la plutôt.',
            ]);
        }

        $station->delete();

        return back()->with('success', 'Station supprimée.');
    }
}
