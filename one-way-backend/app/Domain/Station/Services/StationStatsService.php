<?php

namespace App\Domain\Station\Services;

use App\Domain\Booking\Enums\BookingStatus;
use App\Domain\Fleet\Enums\CarStatus;
use App\Models\Booking;
use App\Models\Station;

class StationStatsService
{
    /**
     * Performance de chaque station (page Admin/Stations).
     *
     * @return array<int, array<string, mixed>>
     */
    public function rows(): array
    {
        $saturated = (int) config('oneway.station_thresholds.saturated_occupancy', 85);
        $almostEmpty = (int) config('oneway.station_thresholds.almost_empty_free_cars', 1);

        $stations = Station::query()->with('cars:id,station_id,status')->orderBy('city')->orderBy('name')->get();

        $rentals = Booking::query()
            ->selectRaw('pickup_station_id, COUNT(*) as n')
            ->where('status', '!=', BookingStatus::Annulee->value)
            ->groupBy('pickup_station_id')
            ->pluck('n', 'pickup_station_id');

        $revenue = Booking::query()
            ->selectRaw('pickup_station_id, SUM(total) as s')
            ->whereNotNull('payment_validated_at')
            ->groupBy('pickup_station_id')
            ->pluck('s', 'pickup_station_id');

        return $stations->map(function (Station $s) use ($rentals, $revenue, $saturated, $almostEmpty) {
            $present = $s->cars->filter(fn ($c) => $c->status !== CarStatus::Loue)->count();
            $free = $s->cars->filter(fn ($c) => $c->status === CarStatus::Disponible)->count();
            $occupancy = $s->capacity > 0 ? (int) round(100 * $present / $s->capacity) : 0;

            $state = match (true) {
                $occupancy >= $saturated => 'saturee',
                $free <= $almostEmpty => 'presque_vide',
                default => 'normal',
            };

            return [
                'id' => $s->id,
                'name' => $s->name,
                'city' => $s->city,
                'address' => $s->address,
                'capacity' => $s->capacity,
                'isActive' => $s->is_active,
                'carsPresent' => $present,
                'carsFree' => $free,
                'occupancy' => $occupancy,
                'rentals' => (int) ($rentals[$s->id] ?? 0),
                'revenue' => (float) ($revenue[$s->id] ?? 0),
                'state' => $state,
            ];
        })->values()->all();
    }

    /** Alertes de rééquilibrage : stations saturées ou presque vides. */
    public function alerts(?array $rows = null): array
    {
        return collect($rows ?? $this->rows())
            ->where('isActive', true)
            ->where('state', '!=', 'normal')
            ->values()
            ->all();
    }
}
