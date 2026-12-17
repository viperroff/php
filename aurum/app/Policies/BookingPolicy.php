<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $user->id === $booking->user_id;
    }

    public function pay(User $user, Booking $booking): bool
    {
        return $user->id === $booking->user_id && $booking->status->value === 'awaiting_payment';
    }

    public function cancel(User $user, Booking $booking): bool
    {
        return $user->id === $booking->user_id && $booking->status->value === 'awaiting_payment';
    }
}
