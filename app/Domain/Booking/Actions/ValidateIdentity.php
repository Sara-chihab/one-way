<?php

namespace App\Domain\Booking\Actions;

use App\Domain\Booking\Concerns\ChecksAgentStation;
use App\Domain\Booking\Enums\BookingStatus;
use App\Domain\Fleet\Enums\CarStatus;
use App\Domain\Identity\Enums\DocumentStatus;
use App\Models\Booking;
use App\Models\IdentityDocument;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
 
class ValidateIdentity
{
    use ChecksAgentStation;

    /**
     * L’agent compare CIN + permis au client présent.
     * approve : identité validée. reject : réservation annulée, voiture libérée.
     */
    public function handle(User $agent, Booking $booking, bool $approve, ?string $reason = null): Booking
    {
        $this->authorizeStation($agent, (int) $booking->pickup_station_id);

        return DB::transaction(function () use ($agent, $booking, $approve, $reason) {
            $booking = Booking::query()->lockForUpdate()->findOrFail($booking->id);

            if ($booking->status !== BookingStatus::Attente) {
                throw ValidationException::withMessages(['booking' => 'Cette réservation n’est plus en attente.']);
            }

            $docStatus = $approve ? DocumentStatus::Validated : DocumentStatus::Rejected;

            IdentityDocument::query()
                ->where('user_id', $booking->user_id)
                ->whereIn('type', ['cin', 'permis'])
                ->update([
                    'status' => $docStatus->value,
                    'validated_by' => $agent->id,
                    'validated_at' => now(),
                    'rejection_reason' => $approve ? null : $reason,
                ]);

            if ($approve) {
                $booking->update([
                    'identity_validated_at' => now(),
                    'identity_validated_by' => $agent->id,
                ]);
            } else {
                $booking->update([
                    'status' => BookingStatus::Annulee,
                    'cancellation_reason' => $reason ?: 'Identité refusée par l’agent.',
                ]);
                $booking->car->update(['status' => CarStatus::Disponible]);
            }

            return $booking;
        });
    }
}
