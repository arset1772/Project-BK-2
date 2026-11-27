<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectTo(
            guests: function (Request $request) {
                if ($request->is('backend*') || $request->is('guru*')) {
                    return route('guru.loginPage');
                }
                return route('siswa.loginPage');
            },
            users: function (Request $request) {
                if (auth('guru_bk')->check()) {
                    return route('backend.beranda');
                }
                return route('siswa.beranda');
            }
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
