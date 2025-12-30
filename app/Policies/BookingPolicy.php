<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        // Renter can view their own booking
        return $booking->user_id === $user->id;
    }

    public function update(User $user, Booking $booking): bool
    {
        // Renter can update/cancel their own booking (controller enforces timing rules)
        return $booking->user_id === $user->id;
    }

    public function viewByProvider(User $user, Booking $booking): bool
    {
        if (!$user->isProvider() || !$user->provider) {
            return false;
        }

        return $booking->parking && $booking->parking->provider_id === $user->provider->id;
    }

    public function updateByProvider(User $user, Booking $booking): bool
    {
        if (!$user->isProvider() || !$user->provider) {
            return false;
        }

        return $booking->parking && $booking->parking->provider_id === $user->provider->id;
    }
}



