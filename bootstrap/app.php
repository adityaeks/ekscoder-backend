<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'cloudflare.pin' => \App\Http\Middleware\VerifyCloudflarePin::class,
            'vps.pin'        => \App\Http\Middleware\VerifyVpsPin::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'modul/*/ask-ai',
            'modul/*/student-name',
            'modul/*/save-cache-batch',
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
