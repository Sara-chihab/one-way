<?php

namespace App\Domain\Booking\Services;

use App\Domain\Fleet\Enums\CarStatus;
use App\Domain\Fleet\Enums\RentalMode;
use App\Models\Car;
use App\Models\Station;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

class AvailabilityService
{
    /** Voitures réservables : statut "disponible" et période du loueur respectée. */
    public function availableCarsQuery(?int $stationId = null, ?CarbonInterface $from = null, ?CarbonInterface $until = null): Builder
    {
        $from ??= now();

        $query = Car::query()->where('status', CarStatus::Disponible->value);

        if ($stationId !== null) {
            $query->where('station_id', $stationId);
        }

        $query->where(function (Builder $w) use ($from) {
            $w->whereNull('available_from')->orWhereDate('available_from', '<=', $from);
        });

        if ($until !== null) {
            $query->where(function (Builder $w) use ($until) {
                $w->whereNull('available_until')->orWhereDate('available_until', '>=', $until);
            });
        }

        return $query;
    }

    /** Mode "ville" : la voiture ne peut être déposée que dans sa ville. */
    public function canDropAt(Car $car, Station $station): bool
    {
        if ($car->rental_mode === RentalMode::National) {
            return true;
        }

        return $car->home_city === $station->city;
    }

    /** @throws ValidationException */
    public function assertBookable(Car $car, Station $pickup, Station $return, CarbonInterface $from, CarbonInterface $until): void
    {
        if ($car->status !== CarStatus::Disponible) {
            throw ValidationException::withMessages(['car_id' => 'Cette voiture n’est plus disponible.']);
        }

        if ((int) $car->station_id !== (int) $pickup->id) {
            throw ValidationException::withMessages(['car_id' => 'Cette voiture n’est pas dans la station choisie.']);
        }

        if (! $pickup->is_active || ! $return->is_active) {
            throw ValidationException::withMessages(['return_station_id' => 'Station indisponible.']);
        }

        if (! $this->canDropAt($car, $return)) {
            throw ValidationException::withMessages([
                'return_station_id' => 'Cette voiture est louée en mode « ville » : dépose limitée à ' . $car->home_city . '.',
            ]);
        }

        if ($car->available_from && $from->lt($car->available_from->copy()->startOfDay())) {
            throw ValidationException::withMessages(['car_id' => 'Cette voiture n’est pas encore disponible.']);
        }

        if ($car->available_until && $until->gt($car->available_until->copy()->endOfDay())) {
            throw ValidationException::withMessages([
                'duration_value' => 'La durée dépasse la période de disponibilité du loueur.',
            ]);
        }
    }
}
