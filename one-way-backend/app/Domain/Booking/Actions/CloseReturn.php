<?php

namespace App\Domain\Booking\Actions;

use App\Domain\Booking\Concerns\ChecksAgentStation;
use App\Domain\Booking\Enums\BookingStatus;
use App\Domain\Booking\Events\BookingReturned;
use App\Domain\Fleet\Enums\CarStatus;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CloseReturn
{
    use ChecksAgentStation;

    /**
     * Clôture du retour par l’agent de la station de DÉPOSE.
     * La voiture change de station et redevient disponible.
     * L’événement BookingReturned déclenche le paiement du loueur (listener).
     */
    public function handle(User $agent, Booking $booking, ?string $notes = null): Booking
    {
        $this->authorizeStation($agent, (int) $booking->return_station_id);

        $booking = DB::transaction(function () use ($agent, $booking, $notes) {
            $booking = Booking::query()->lockForUpdate()->findOrFail($booking->id);

            if ($booking->status !== BookingStatus::EnCours) {
                throw ValidationException::withMessages(['booking' => 'Cette location n’est pas en cours.']);
            }

            $booking->update([
                'status' => BookingStatus::Finie,
                'returned_at' => now(),
                'returned_by' => $agent->id,
                'return_notes' => $notes,
            ]);

            $booking->car->update([
                'station_id' => $booking->return_station_id,
                'status' => CarStatus::Disponible,
            ]);

            return $booking;
        });

        BookingReturned::dispatch($booking->fresh(['car']));

        return $booking;
    }
}
