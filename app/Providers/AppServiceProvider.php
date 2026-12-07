<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Season;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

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
        Gate::define('update-season', fn (User $user, Season $season) => $user->is_admin || $user->id === $season->user_id);
        Gate::define('delete-season', fn (User $user, Season $season) => $user->is_admin || $user->id === $season->user_id);
        Gate::define('restore-season', fn (User $user) => $user->is_admin);
        Gate::define('force-delete-season', fn (User $user) => $user->is_admin);
        Gate::define('view-trashed-seasons', fn (User $user, User $owner) => $user->is_admin || $user->is($owner));
    }
}
