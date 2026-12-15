<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin.auth' => \App\Http\Middleware\AdminAuth::class,
        ]);

        // Admin-managed 301/302 redirects, checked before routing so removed
        // URLs are caught too. Inert unless a matching active redirect exists.
        $middleware->prepend(\App\Http\Middleware\HandleRedirects::class);

        // Inbound lead webhooks (Meta / Google Ads) are server-to-server and
        // carry no session cookie, so they are exempt from CSRF.
        $middleware->validateCsrfTokens(except: [
            'webhooks/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
