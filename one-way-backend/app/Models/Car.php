<?php

namespace App\Models;

use App\Domain\Fleet\Enums\CarStatus;
use App\Domain\Fleet\Enums\RentalMode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Car extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'status' => CarStatus::class,
            'rental_mode' => RentalMode::class,
            'price_per_hour' => 'decimal:2',
            'owner_hourly_rate' => 'decimal:2',
            'available_from' => 'date',
            'available_until' => 'date',
            'year' => 'integer',
            'seats' => 'integer',
        ];
    }

    /** null = voiture de la flotte One-Way */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function description(): string
    {
        return sprintf('%d places · %s · %s', $this->seats, ucfirst($this->transmission), ucfirst($this->fuel));
    }
}
