<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;

use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Auth;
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
        Gate::define('admin', function (User $user) {
            return Auth::guard('admin')->check();
        });
        Gate::define('user', function (User $user) {
            // return Auth::guard('web')->check();
            return Auth::check(); // as it's the default we can do that
        });
        Gate::define('doctor', function (User $user) {
            return Auth::guard('doctor')->check();
        });
    }
}
