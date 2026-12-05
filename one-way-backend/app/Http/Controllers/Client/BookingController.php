<?php

namespace App\Http\Controllers\Client;

use App\Domain\Booking\Actions\CreateBooking;
use App\Domain\Booking\Enums\DurationUnit;
use App\Domain\Booking\Enums\PaymentOption;
use App\Domain\Booking\Services\PricingService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\StoreBookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    /** POST /client/reservations -> redirection vers la confirmation */
    public function store(StoreBookingRequest $request, CreateBooking $createBooking): RedirectResponse
    {
        $booking = $createBooking->handle($request->user(), $request->validated());

        return redirect()
            ->route('client.bookings.show', $booking)
            ->with('success', 'Réservation enregistrée.');
    }

    /** Page Client/Confirmation */
    public function show(Booking $booking): Response
    {
        Gate::authorize('view', $booking);

        $booking->load(['car', 'pickupStation', 'returnStation']);

        return Inertia::render('Client/Confirmation', [
            'booking' => BookingResource::make($booking)->resolve(),
        ]);
    }

    /** Devis : tout montant vient d’ici (jamais calculé côté React). */
    public function quote(Request $request, PricingService $pricing): JsonResponse
    {
        $data = $request->validate([
            'car_id' => ['required', 'integer', 'exists:cars,id'],
            'duration_value' => ['required', 'integer', 'min:1', 'max:720'],
            'duration_unit' => ['required', Rule::enum(DurationUnit::class)],
            'payment_option' => ['required', Rule::enum(PaymentOption::class)],
        ]);

        return response()->json($pricing->quote(
            Car::findOrFail($data['car_id']),
            (int) $data['duration_value'],
            DurationUnit::from($data['duration_unit']),
            PaymentOption::from($data['payment_option']),
        ));
    }
}
