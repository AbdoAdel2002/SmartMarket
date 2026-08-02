<?php

use App\Http\Middleware\AdminOnly;
use App\Http\Middleware\BypassNgrokWarning;
use App\Http\Middleware\CheckTokenAbility;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Auth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo(fn () => (Auth::user()?->isAdmin() || Auth::user()?->isManager()) ? route('filament.admin.pages.dashboard') : route('home'));

        $middleware->validateCsrfTokens(except: [
            'webhooks/*',
        ]);

        $middleware->alias([
            'admin' => AdminOnly::class,
            'setLocale' => SetLocale::class,
            'token ability' => CheckTokenAbility::class,
            'security-headers' => SecurityHeaders::class,
        ]);

        $middleware->prependToGroup('web', \Illuminate\Http\Middleware\TrustProxies::class);
        $middleware->prependToGroup('web', SecurityHeaders::class);
        $middleware->prependToGroup('api', SecurityHeaders::class);
        $middleware->appendToGroup('web', BypassNgrokWarning::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
