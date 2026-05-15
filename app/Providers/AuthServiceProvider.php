<?php

namespace App\Providers;

use App\Models\Permission;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::before(function ($user) {
            if ($user->is_admin) {
                return true;
            }
        });

        try {
            Permission::all()->each(function ($permission) {
                Gate::define($permission->slug, function ($user) use ($permission) {
                    return $user->permissions()->where('slug', $permission->slug)->exists();
                });
            });
        } catch (\Exception $e) {
            // Table might not exist during migration
        }
    }
}
