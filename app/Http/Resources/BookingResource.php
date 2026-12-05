<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Booking */
class BookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $total = (float) $this->total;
        $paid = (float) $this->amount_paid_online;

        return [
            'id' => $this->id,
            'reference' => $this->reference,
            'status' => $this->status->value,
            'statusLabel' => $this->status->label(),
            'car' => $this->whenLoaded('car', fn () => [
                'id' => $this->car->id,
                'model' => $this->car->brand_model,
                'description' => $this->car->description(),
                'pricePerHour' => (float) $this->car->price_per_hour,
            ]),
            'pickupStation' => $this->whenLoaded('pickupStation', fn () => [
                'id' => $this->pickupStation->id,
                'name' => $this->pickupStation->name,
                'city' => $this->pickupStation->city,
            ]),
            'returnStation' => $this->whenLoaded('returnStation', fn () => [
                'id' => $this->returnStation->id,
                'name' => $this->returnStation->name,
                'city' => $this->returnStation->city,
            ]),
            'durationValue' => $this->duration_value,
            'durationUnit' => $this->duration_unit->value,
            'hours' => $this->hours,
            'total' => $total,
            'payNow' => $paid,
            'remaining' => round($total - $paid, 2),
            'paymentOption' => $this->payment_option->value,
            'identityValidated' => (bool) $this->identity_validated_at,
            'paymentValidated' => (bool) $this->payment_validated_at,
            'keysReleased' => (bool) $this->keys_released_at,
            'startsAt' => $this->starts_at?->toIso8601String(),
            'endsAt' => $this->ends_at?->toIso8601String(),
        ];
    }
}
