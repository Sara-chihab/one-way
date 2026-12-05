<?php

namespace App\Models\Concerns;

use App\Domain\Identity\Enums\DocumentStatus;
use App\Enums\UserRole;
use App\Models\Car;
use App\Models\Booking;
use App\Models\IdentityDocument;
use App\Models\Station;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Ajouté au modèle User par scripts/patch-user-model.php.
 * "role" et "station_id" ne sont volontairement PAS mass-assignables.
 */
trait HasOneWayProfile
{
    public function initializeHasOneWayProfile(): void
    {
        $this->mergeFillable(['first_name', 'last_name', 'phone']);
        $this->mergeCasts(['role' => UserRole::class]);
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function cars(): HasMany
    {
        return $this->hasMany(Car::class, 'owner_id');
    }

    public function identityDocuments(): HasMany
    {
        return $this->hasMany(IdentityDocument::class);
    }

    public function hasRole(string|UserRole ...$roles): bool
    {
        $current = $this->role instanceof UserRole ? $this->role->value : 'client';

        foreach ($roles as $role) {
            $value = $role instanceof UserRole ? $role->value : $role;
            if ($value === $current) {
                return true;
            }
        }

        return false;
    }

    public function fullName(): string
    {
        $full = trim(($this->first_name ?? '') . ' ' . ($this->last_name ?? ''));

        return $full !== '' ? $full : (string) $this->name;
    }

    /** Nom, prénom, téléphone + scans CIN et permis non refusés. */
    public function hasCompleteIdentity(): bool
    {
        if (! $this->first_name || ! $this->last_name || ! $this->phone) {
            return false;
        }

        $types = $this->identityDocuments()
            ->whereIn('type', ['cin', 'permis'])
            ->where('status', '!=', DocumentStatus::Rejected->value)
            ->pluck('type')
            ->unique();

        return $types->count() === 2;
    }
}
