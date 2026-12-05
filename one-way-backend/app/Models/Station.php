<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Station extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'is_airport' => 'boolean',
            'is_active' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function cars(): HasMany
    {
        return $this->hasMany(Car::class);
    }

    public function departures(): HasMany
    {
        return $this->hasMany(Booking::class, 'pickup_station_id');
    }

    public function arrivals(): HasMany
    {
        return $this->hasMany(Booking::class, 'return_station_id');
    }

    public function agents(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
