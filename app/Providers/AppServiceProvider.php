<?php

namespace App\Providers;

use App\Enums\Role;
use App\Models\User;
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
        $this->registerRoleGates();
    }

    /**
     * Define role-based authorization gates.
     *
     * Note: We intentionally do NOT use a Gate::before "SuperAdmin can do
     * anything" override. Some abilities (e.g. creating short URLs) are
     * explicitly forbidden for SuperAdmins, so each policy decides
     * SuperAdmin behavior on its own.
     *
     * Usage:
     *   @can('super-admin') ... @endcan
     *   Gate::authorize('admin');
     *   $user->can('member');
     */
    protected function registerRoleGates(): void
    {
        Gate::define('super-admin', fn (User $user) => $user->isSuperAdmin());
        Gate::define('admin', fn (User $user) => $user->isAdmin());
        Gate::define('member', fn (User $user) => $user->hasRole(Role::Member));
    }
}
