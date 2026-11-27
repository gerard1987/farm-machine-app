<?php

namespace App\Providers;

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
        $this->defineManagementGates();
    }

    /**
     * Define who may use which part of management:
     * - access-management: the day-to-day parts, such as the inventory, for admins and administrators;
     * - access-admin: the parts only admins may use, such as the products and the reports.
     */
    private function defineManagementGates(): void
    {
        Gate::define('access-management', fn (User $user): bool => $user->hasManagementRole());
        Gate::define('access-admin', fn (User $user): bool => $user->isAdmin());
    }
}
