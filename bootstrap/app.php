<?php

use App\Http\Middleware\CheckMaintenanceMode;
use App\Http\Middleware\EnsureTermsAccepted;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function (): void {
            \Illuminate\Support\Facades\Route::middleware('web')->group(__DIR__.'/../routes/auth.php');
            \Illuminate\Support\Facades\Route::middleware('web')->group(__DIR__.'/../routes/legal.php');
            \Illuminate\Support\Facades\Route::middleware('web')->group(__DIR__.'/../routes/panel.php');
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            SetLocale::class,
            CheckMaintenanceMode::class,
        ]);

        $middleware->alias([
            'terms.accepted' => EnsureTermsAccepted::class,
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
