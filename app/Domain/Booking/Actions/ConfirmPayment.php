<?php

namespace App\Domain\Booking\Actions;

use App\Domain\Booking\Concerns\ChecksAgentStation;
use App\Domain\Booking\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ConfirmPayment
{
    use ChecksAgentStation;

    /** L’agent encaisse (ou confirme) le paiement du client. */
    public function handle(User $agent, Booking $booking): Booking
    {
        $this->authorizeStation($agent, (int) $booking->pickup_station_id);

        return DB::transaction(function () use ($agent, $booking) {
            $booking = Booking::query()->lockForUpdate()->findOrFail($booking->id);

            if ($booking->status !== BookingStatus::Attente) {
                throw ValidationException::withMessages(['booking' => 'Cette réservation n’est plus en attente.']);
            }

            if ($booking->payment_validated_at) {
                throw ValidationException::withMessages(['booking' => 'Paiement déjà validé.']);
            }

            $booking->update([
                'payment_validated_at' => now(),
                'payment_validated_by' => $agent->id,
            ]);

            return $booking;
        });
    }
}
