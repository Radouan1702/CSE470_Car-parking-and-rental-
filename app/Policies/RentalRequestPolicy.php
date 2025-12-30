<?php

namespace App\Policies;

use App\Models\User;
use App\Models\RentalRequest;

class RentalRequestPolicy
{
    /**
     * Determine whether the user can view the rental request.
     */
    public function view(User $user, RentalRequest $rentalRequest): bool
    {
        return $user->id === $rentalRequest->user_id 
            || $user->id === $rentalRequest->vehicle->provider->user_id;
    }

    /**
     * Determine whether the user can cancel the rental request.
     */
    public function cancel(User $user, RentalRequest $rentalRequest): bool
    {
        return $user->id === $rentalRequest->user_id;
    }

    /**
     * Determine whether the user can manage (accept/reject) the rental request.
     */
    public function manage(User $user, RentalRequest $rentalRequest): bool
    {
        return $user->id === $rentalRequest->vehicle->provider->user_id;
    }

    /**
     * Determine whether the user can complete the rental.
     */
    public function complete(User $user, RentalRequest $rentalRequest): bool
    {
        return $user->id === $rentalRequest->vehicle->provider->user_id;
    }
}
