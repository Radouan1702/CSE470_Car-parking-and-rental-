<?php

namespace App\Providers;

use App\Models\Provider;
use App\Models\Rating;
use App\Policies\ProviderPolicy;
use App\Policies\RatingPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register policies
        Gate::policy(Provider::class, ProviderPolicy::class);
        Gate::policy(Rating::class, RatingPolicy::class);

        // Define gates for role checking
        Gate::define('isAdmin', function ($user) {
            return $user->isAdmin();
        });

        Gate::define('isProvider', function ($user) {
            return $user->isProvider();
        });

        Gate::define('isUser', function ($user) {
            return $user->isUser();
        });
    }
}
