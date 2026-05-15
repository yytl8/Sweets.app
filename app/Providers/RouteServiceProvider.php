<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use App\Models\Seller;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    // public const HOME = '/dashboard';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            Route::middleware('web')
                ->prefix('auth')
                ->name('auth.')
                ->group(base_path('routes/auth.php'));

            Route::middleware('web')
                ->prefix('seller')
                ->name('seller.')
                ->group(base_path('routes/seller.php'));

            Route::middleware('web')
                ->prefix('admin')
                ->name('admin.')
                ->group(base_path('routes/admin.php'));
        });
    }
    public const HOME = 'dashboard'; // للمستخدم العادي

    // ثم في الـ Controller أو مكان آخر يمكن التحقق من نوع المستخدم لتحديد الصفحة الصحيحة بعد الدخول
    // أو صفحة عامة لا تتطلب مصادقة خاصة
    // public const HOME = '/seller/dashboard'; // داخل RouteServiceProvider
    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
    // protected function mapAdminRoutes()
    // {
    //     Route::middleware('web')
    //         ->namespace($this->namespace . '\Admin')
    //         ->group(base_path('routes/admin.php'));
    // }
    // public function map()
    // {
    //     $this->mapWebRoutes();

    //     if ($this->app->environment('local')) {
    //         $this->mapApiRoutes();
    //     }

    //     require base_path('routes/web.php');
    // }
    // public function map(): void
    // {
    //     $this->mapApiRoutes();

    //     $this->mapWebRoutes();

    //     // مسارات البائع
    //     Route::middleware('web')
    //         ->namespace($this->namespace)
    //         ->group(base_path('routes/seller.php'));
    // }
}
