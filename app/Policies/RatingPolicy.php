<?php

namespace App\Policies;

use App\Models\Rating;
use App\Models\User;
use App\Models\ParkingRequest;

class RatingPolicy
{
    /**
     * Determine if the user can create a rating
     */
    public function rate(User $user, string $bookingId, string $bookingType): bool
    {
        if ($bookingType === 'parking') {
            $booking = ParkingRequest::find($bookingId);
            
            if (!$booking) {
                return false;
            }

            // Only the person who made the request can rate
            // Allow rating on accepted, active, or completed bookings
            $allowedStatuses = ['accepted', 'active', 'completed'];
            return $booking->user_id === $user->id && in_array($booking->status, $allowedStatuses);
        }

        return false;
    }

    /**
     * Determine if the user can view a rating
     */
    public function view(User $user, Rating $rating): bool
    {
        return true; // All can view ratings
    }

    /**
     * Determine if the user can update the rating
     */
    public function update(User $user, Rating $rating): bool
    {
        return $rating->rater_id === $user->id;
    }

    /**
     * Determine if the user can delete the rating
     */
    public function delete(User $user, Rating $rating): bool
    {
        return $rating->rater_id === $user->id;
    }

    /**
     * Determine if a provider can rate a customer
     */
    public function rateAsProvider(User $user, string $bookingId, string $bookingType): bool
    {
        if ($bookingType === 'parking') {
            $booking = ParkingRequest::with('parking')->find($bookingId);
            
            if (!$booking) {
                return false;
            }

            // Get the provider from the booking
            $provider = $booking->parking->provider ?? null;
            if (!$provider) {
                return false;
            }

            // Only the provider who received the booking can rate the customer
            // Allow rating on accepted, active, or completed bookings
            $allowedStatuses = ['accepted', 'active', 'completed'];
            return $provider->user_id === $user->id && in_array($booking->status, $allowedStatuses);
        }

        return false;
    }
}
