<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        //route middleware
        $middleware->alias([
            'sessionUser'=>App\Http\Middleware\SessionUserMiddleware::class,
            'role' => App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (HttpException $exception, $request) {
            if (in_array($exception->getStatusCode(), [402, 403, 419], true)) {
                return redirect()
                    ->route('login')
                    ->with('message', 'Please log in to continue.');
            }
        });
    })->create();
