<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\EnsureIsAdmin;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureIsAdmin::class,
            'role' => \App\Http\Middleware\CheckRole::class, 
        ]);
          // Add CSRF middleware with exceptions
    $middleware->appendToGroup('web', [
        \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
    ]);
    
    $middleware->validateCsrfTokens([
        'api/signin',
        'api/*',
    ]);
    
    $middleware->statefulApi();
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
   
