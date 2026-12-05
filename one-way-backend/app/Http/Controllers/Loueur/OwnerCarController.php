<?php

namespace App\Http\Controllers\Loueur;

use App\Domain\Fleet\Actions\PublishCar;
use App\Http\Controllers\Controller;
use App\Http\Requests\PublishCarRequest;
use App\Models\Station;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class OwnerCarController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Loueur/Publish', [
            'stations' => Station::orderBy('city')->get(['id', 'name', 'city']),
        ]);
    }

    public function store(PublishCarRequest $request, PublishCar $publish): RedirectResponse
    {
        $publish($request->user(), $request->validated());

        return redirect()->route('loueur.cars.create')
            ->with('success', 'Voiture envoyée en validation à l’agent.');
    }
}
