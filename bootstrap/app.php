<?php

use Illuminate\Foundation\Application;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Http;
use Illuminate\Routing\Router;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        using: function (Router $router) {
            // Grup middleware web
            $router->middlewareGroup('web', [
                \Illuminate\Cookie\Middleware\EncryptCookies::class,
                \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
                \Illuminate\Session\Middleware\StartSession::class,
                \Illuminate\View\Middleware\ShareErrorsFromSession::class,
                \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
                \Illuminate\Routing\Middleware\SubstituteBindings::class,
            ]);

            // Rute web utama
            $router->middleware('web')
                ->group(base_path('routes/web.php'));

            // Grup middleware API
            $router->middlewareGroup('api', [
                \Illuminate\Routing\Middleware\SubstituteBindings::class,
            ]);

            // Rute API
            $router->middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));
        },
        commands: base_path('routes/console.php'),
        health: '/up',
    )

    // ✅ Tambahkan middleware alias di sini
    ->withMiddleware(function (Middleware $middleware) {
        // Middleware default untuk web
        $middleware->web([
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);

        // Middleware default untuk API
        $middleware->api([
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);

        // Alias auth & guest agar login dan register tidak error
        $middleware->alias([
            'auth' => \App\Http\Middleware\Authenticate::class,
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
            'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
        ]);
    })

    // Jadwal otomatis
    ->withSchedule(function (Schedule $schedule) {
        // Jalankan pengecekan adzan setiap menit
        $schedule->command('sholat:check')->everyMinute();

        // Ambil jadwal sholat dari API Aladhan setiap hari jam 00:05
        $schedule->call(function () {
            Http::post(url('/fetch-prayertimes'), [
                'lat' => env('DEFAULT_LAT', '-6.2'),
                'lon' => env('DEFAULT_LON', '106.8'),
                'method' => env('DEFAULT_CALCULATION_METHOD', 5),
            ]);
        })->dailyAt('00:05');
    })

    // Penanganan exception
    ->withExceptions(function ($exceptions) {
        $exceptions->report(function (Throwable $e) {
            // Log error custom di sini
        });
    })

    ->create();
