<?php

namespace App\Policies;

use App\Models\Provider;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProviderPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any providers.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can view the provider.
     */
    public function view(User $user, Provider $provider): bool
    {
        return $user->isAdmin() || $user->id === $provider->user_id;
    }

    /**
     * Determine whether the user can create providers.
     */
    public function create(User $user): bool
    {
        return !$user->provider; // User doesn't already have a provider account
    }

    /**
     * Determine whether the user can update the provider.
     */
    public function update(User $user, Provider $provider): bool
    {
        return $user->isAdmin() || $user->id === $provider->user_id;
    }

    /**
     * Determine whether the user can delete the provider.
     */
    public function delete(User $user, Provider $provider): bool
    {
        return $user->id === $provider->user_id;
    }
}
