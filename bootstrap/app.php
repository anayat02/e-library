<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Алиасы
        $middleware->alias([
            'tutor' => \App\Http\Middleware\RoleMiddleware::class,
            'check.user' => \App\Http\Middleware\CheckUser::class,
            'checkuserid' => \App\Http\Middleware\CheckUserID::class,
            'CheckGeoLocation' => \App\Http\Middleware\CheckGeoLocation::class,
        ]);

        // Добавляем middleware в глобальную группу web
        $middleware->appendToGroup('web', [
            \App\Http\Middleware\SetLocale::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();