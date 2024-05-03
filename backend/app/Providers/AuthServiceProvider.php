<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        Gate::define('phones.store', function (User $user) {
            return $user->role == "admin";
        });

        Gate::define('phones.update', function (User $user) {
            return $user->role == "admin";
        });

        Gate::define('phones.destroy', function (User $user) {
            return $user->role == "admin";
        });

        Gate::define('services.store', function (User $user) {
            return $user->role == "admin";
        });

        Gate::define('services.update', function (User $user) {
            return $user->role == "admin";
        });

        Gate::define('users.update', function (User $user) {
            return $user->role == "user" || "admin";
        });

        Gate::define('services.destroy', function (User $user) {
            return $user->role == "admin";
        });
    }
}
