<?php

use App\Http\Middleware\EnsureClientIsActive;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\EnsureUserRole;
use App\Http\Middleware\SetClientContext;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
        then: function (): void {
            require base_path('routes/reports.php');
            \Illuminate\Support\Facades\Route::middleware('web')->group(base_path('routes/public-pages.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn () => route('public.login'));

        $middleware->alias([
            'user.active' => EnsureUserIsActive::class,
            'client.active' => EnsureClientIsActive::class,
            'role' => EnsureUserRole::class,
            'client.context' => SetClientContext::class,
        ]);

        // Pastikan ClientContext sudah terisi sebelum Route Model Binding menjalankan query ClientScope.
        $middleware->priority([
            Authenticate::class,
            EnsureUserIsActive::class,
            EnsureClientIsActive::class,
            EnsureUserRole::class,
            SetClientContext::class,
            SubstituteBindings::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
