<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * This is used by Laravel authentication to redirect users after login.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * The controller namespace for the application.
     *
     * When present, controller route declarations will automatically be prefixed with this namespace.
     *
     * @var string|null
     */
    // protected $namespace = 'App\\Http\\Controllers';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::prefix('api')
                ->middleware('api')
                ->namespace($this->namespace)
                ->group(base_path('routes/api.php'));

            Route::middleware(['web', 'guest'])
                ->namespace($this->namespace)
                ->group(base_path('routes/auth.php'));

            Route::prefix('admin')
                ->middleware(['web', 'auth'])
                ->namespace($this->namespace)
                ->name('admin.')
                ->group(base_path('routes/admin.php')); 
            
            Route::prefix('expert')
                ->middleware(['web', 'auth'])
                ->namespace($this->namespace)
                ->name('expert.')
                ->group(base_path('routes/expert.php')); 

            Route::prefix('cluster')
                ->middleware(['web', 'auth'])
                ->namespace($this->namespace)
                ->name('cluster.')
                ->group(base_path('routes/cluster.php')); 
            
            Route::prefix('user')
                ->middleware(['web', 'auth', 'uid-status', 'profile'])
                ->namespace($this->namespace)
                ->name('user.')
                ->group(base_path('routes/user.php'));  
   
            Route::middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by(optional($request->user())->id ?: $request->ip());
        });
    }
}
