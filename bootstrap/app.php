<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
        ]);

        $middleware->alias([
            'auth.patient' => \App\Http\Middleware\PatientAuthenticate::class,
            'auth.admin' => \App\Http\Middleware\AdminAuthenticate::class,
            'locale' => \App\Http\Middleware\SetLocale::class,
        ]);

        // Disable CSRF verification for CRM Webhook & Mock CRM endpoints
        $middleware->validateCsrfTokens(except: [
            'api/crm/webhook',
            'api/mock-crm/*',
            'api/track-call',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
