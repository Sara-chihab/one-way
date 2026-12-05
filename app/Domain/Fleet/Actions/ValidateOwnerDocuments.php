<?php

namespace App\Domain\Fleet\Actions;

use App\Domain\Fleet\Enums\CarStatus;
use App\Models\Car;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ValidateOwnerDocuments
{
    private const REQUIRED = ['carte_grise', 'assurance'];

    public function __invoke(Car $car, User $agent): Car
    {
        return DB::transaction(function () use ($car, $agent) {
            $present = $car->documents()->whereIn('type', self::REQUIRED)->pluck('type')->unique();

            if ($present->count() < count(self::REQUIRED)) {
                throw new RuntimeException('Carte grise et assurance requises avant validation.');
            }

            $car->documents()->whereIn('type', self::REQUIRED)->update([
                'verified_at' => now(),
                'verified_by' => $agent->id,
            ]);

            $car->update(['status' => CarStatus::Available]);

            return $car->refresh();
        });
    }
}
