<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        if ((int) $booking->user_id === (int) $user->id || $user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('agent')
            && in_array((int) $user->station_id, [(int) $booking->pickup_station_id, (int) $booking->return_station_id], true);
    }
}
