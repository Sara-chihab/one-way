<?php

namespace App\Domain\Booking\Actions;

use App\Domain\Booking\Concerns\ChecksAgentStation;
use App\Domain\Booking\Enums\BookingStatus;
use App\Domain\Fleet\Enums\CarStatus;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReleaseKeys
{
    use ChecksAgentStation;

    /** Remise des clés : possible uniquement si identité ET paiement sont validés. */
    public function handle(User $agent, Booking $booking, ?string $notes = null): Booking
    {
        $this->authorizeStation($agent, (int) $booking->pickup_station_id);

        return DB::transaction(function () use ($agent, $booking, $notes) {
            $booking = Booking::query()->lockForUpdate()->findOrFail($booking->id);

            if ($booking->status !== BookingStatus::Attente) {
                throw ValidationException::withMessages(['booking' => 'Cette réservation n’est plus en attente.']);
            }

            if (! $booking->identity_validated_at) {
                throw ValidationException::withMessages(['booking' => 'Validez d’abord l’identité du client.']);
            }

            if (! $booking->payment_validated_at) {
                throw ValidationException::withMessages(['booking' => 'Validez d’abord le paiement du client.']);
            }

            $startsAt = now();

            $booking->update([
                'status' => BookingStatus::EnCours,
                'keys_released_at' => $startsAt,
                'keys_released_by' => $agent->id,
                'starts_at' => $startsAt,
                'ends_at' => $startsAt->copy()->addHours((int) $booking->hours),
                'pickup_notes' => $notes,
            ]);

            $booking->car->update(['status' => CarStatus::Loue]);

            return $booking;
        });
    }
}
