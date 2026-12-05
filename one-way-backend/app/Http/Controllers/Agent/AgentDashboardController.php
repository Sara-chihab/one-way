<?php

namespace App\Http\Controllers\Agent;

use App\Domain\Fleet\Enums\CarStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Payout;
use Inertia\Inertia;
use Inertia\Response;

class AgentDashboardController extends Controller
{
    public function index(): Response
    {
        $stationId = request()->user()->station_id;

        $cars = Car::where('station_id', $stationId);

        return Inertia::render('Agent/Dashboard', [
            'stats' => [
                'present'        => (clone $cars)->where('status', CarStatus::Available)->count(),
                'capacity'       => \App\Models\Station::find($stationId)?->capacity ?? 0,
                'returnsExpected' => Booking::where('dropoff_station_id', $stationId)->where('status', 'cours')->count(),
                'payoutsDue'     => Payout::where('station_id', $stationId)->where('status', '!=', 'payee')->sum('amount'),
            ],
            'pendingCars' => (clone $cars)->where('status', CarStatus::Validation)
                ->get(['id', 'brand', 'model', 'plate', 'owner_id']),
        ]);
    }
}
