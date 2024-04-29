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
            return $user->auth_level >= 2;
        });

        Gate::define('phones.update', function (User $user) {
            return $user->auth_level >= 2;
        });

        Gate::define('phones.destroy', function (User $user) {
            return $user->auth_level >= 3;
        });
        
        Gate::define('services.store', function (User $user) {
            return $user->auth_level >= 2;
        });
        Gate::define('serviceuser.store', function (User $user) {
            return $user->auth_level >= 2;
        });

        Gate::define('services.update', function (User $user) {
            return $user->auth_level >= 2;
        });

        Gate::define('services.destroy', function (User $user) {
            return $user->auth_level >= 3;
        });
    }
}
