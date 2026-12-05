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
            $documents = $car->identityDocuments()->whereIn('type', self::REQUIRED)->get();

            if ($documents->pluck('type')->unique()->count() < count(self::REQUIRED)) {
                throw new RuntimeException('Carte grise et assurance requises avant validation.');
            }

            $car->identityDocuments()->whereIn('type', self::REQUIRED)->update([
                'status'       => 'validated',
                'validated_by' => $agent->id,
                'validated_at' => now(),
            ]);

            $car->update(['status' => 'disponible']);

            return $car->refresh();
        });
    }
}
