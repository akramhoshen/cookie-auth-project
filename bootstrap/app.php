<?php

use App\Http\Middleware\UserCookieCheckMiddleware;
use App\Http\Middleware\UserLoginCheckMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            "cookie-check" => UserCookieCheckMiddleware::class
        ]);
        
        // $middleware->append(UserLoginCheckMiddleware::class); // make redirect loop that's why comment this
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
