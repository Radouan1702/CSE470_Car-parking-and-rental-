<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VehicleListing;

class VehicleListingPolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, VehicleListing $vehicleListing): bool
    {
        return $vehicleListing->isActive();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isProvider() && $user->hasApprovedProvider();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, VehicleListing $vehicleListing): bool
    {
        return $user->id === $vehicleListing->provider->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, VehicleListing $vehicleListing): bool
    {
        return $user->id === $vehicleListing->provider->user_id;
    }
}
