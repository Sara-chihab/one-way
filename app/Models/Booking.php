<?php

namespace App\Models;

use App\Domain\Booking\Enums\BookingStatus;
use App\Domain\Booking\Enums\DurationUnit;
use App\Domain\Booking\Enums\PaymentOption;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'status' => BookingStatus::class,
            'duration_unit' => DurationUnit::class,
            'payment_option' => PaymentOption::class,
            'duration_value' => 'integer',
            'hours' => 'integer',
            'price_per_hour' => 'decimal:2',
            'total' => 'decimal:2',
            'amount_paid_online' => 'decimal:2',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'identity_validated_at' => 'datetime',
            'payment_validated_at' => 'datetime',
            'keys_released_at' => 'datetime',
            'returned_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function pickupStation(): BelongsTo
    {
        return $this->belongsTo(Station::class, 'pickup_station_id');
    }

    public function returnStation(): BelongsTo
    {
        return $this->belongsTo(Station::class, 'return_station_id');
    }

    public function payout(): HasOne
    {
        return $this->hasOne(Payout::class);
    }

    public function getReferenceAttribute(): string
    {
        return 'OW-' . str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }

    /** Avancement affiché à l’agent : 0 / 33 / 66 / 100 */
    public function getProgressAttribute(): int
    {
        if ($this->status === BookingStatus::EnCours || $this->status === BookingStatus::Finie) {
            return 100;
        }
        if ($this->payment_validated_at) {
            return 66;
        }
        if ($this->identity_validated_at) {
            return 33;
        }

        return 0;
    }

    /** Prochaine action de l’agent pour la station $stationId. */
    public function nextActionFor(int $stationId): ?array
    {
        if ($this->status === BookingStatus::Attente && (int) $this->pickup_station_id === $stationId) {
            if (! $this->identity_validated_at) {
                return ['key' => 'validate_identity', 'label' => 'Valider identité'];
            }
            if (! $this->payment_validated_at) {
                return ['key' => 'confirm_payment', 'label' => 'Valider paiement'];
            }

            return ['key' => 'release_keys', 'label' => 'Remettre les clés'];
        }

        if ($this->status === BookingStatus::EnCours && (int) $this->return_station_id === $stationId) {
            return ['key' => 'close_return', 'label' => 'Clôturer le retour'];
        }

        return null;
    }
}
