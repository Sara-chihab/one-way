<?php

namespace App\Domain\Booking\Events;

use App\Models\Booking;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/** Émis par CloseReturn. Écouté par CreatePayoutFromReturn (paiement loueur). */
class BookingReturned
{
    use Dispatchable, SerializesModels;

    public function __construct(public Booking $booking)
    {
    }
}
