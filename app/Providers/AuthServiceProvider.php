<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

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
        // Define gates for resource authorization
        Gate::define('view', function ($user, $model) {
            return $user->id === $model->user_id;
        });

        Gate::define('update', function ($user, $model) {
            return $user->id === $model->user_id;
        });

        Gate::define('delete', function ($user, $model) {
            return $user->id === $model->user_id;
        });

        Gate::define('admin', function ($user) {
            return $user->isAdmin();
        });
    }
}
