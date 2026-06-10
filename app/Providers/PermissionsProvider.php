<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class PermissionsProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        
        $perms = config('perms');

        foreach($perms as $perm){
            Gate::define($perm, function(User $user) use($perm){
                return $user->permissions->contains($perm);
            });
        }

    }
}
