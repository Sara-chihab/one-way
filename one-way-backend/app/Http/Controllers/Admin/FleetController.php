<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;

class FleetController extends Controller
{
    public function index(Request $request): Response
    {
        $cars = Car::with(['station:id,name', 'owner:id,name'])
            ->when($request->station_id, fn ($q, $id) => $q->where('station_id', $id))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('id')
            ->get()
            ->map(fn (Car $c) => [
                'id'      => $c->id,
                'label'   => $c->brand . ' ' . $c->model,
                'plate'   => $c->plate,
                'station' => $c->station->name,
                'owner'   => $c->owner?->name ?? 'One-Way',
                'status'  => $c->status->value,
            ]);

        return Inertia::render('Admin/Fleet', ['cars' => $cars, 'filters' => $request->only(['station_id', 'status'])]);
    }
}
