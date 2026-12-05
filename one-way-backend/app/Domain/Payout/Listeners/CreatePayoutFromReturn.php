<?php

namespace App\Domain\Payout\Listeners;

use App\Domain\Booking\Events\BookingReturned;
use App\Domain\Payout\Enums\PayoutStatus;
use App\Domain\Payout\Services\CommissionService;
use App\Models\Payout;

/**
 * Création du paiement loueur au retour (A). Récupération et versement : B.
 * Idempotent : un seul Payout par réservation.
 */
class CreatePayoutFromReturn
{
    public function __construct(private CommissionService $commission)
    {
    }

    public function handle(BookingReturned $event): void
    {
        $booking = $event->booking;
        $car = $booking->car;

        // Voiture de la flotte One-Way : rien à verser
        if (! $car || ! $car->owner_id) {
            return;
        }

        Payout::firstOrCreate(
            ['booking_id' => $booking->id],
            [
                'car_id' => $car->id,
                'owner_id' => $car->owner_id,
                'station_id' => $booking->return_station_id,
                'amount' => $this->commission->ownerShare((float) $booking->total),
                'status' => PayoutStatus::Due,
            ]
        );
    }
}
