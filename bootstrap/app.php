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

        $middleware->alias([
            'guru' => \App\Http\Middleware\GuruMiddleware::class,
            'guru.api' => \App\Http\Middleware\EnsureGuruApi::class,
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'siswa' => \App\Http\Middleware\EnsureUserIsSiswa::class,
            'siswa.api' => \App\Http\Middleware\EnsureSiswaApi::class,
        ]);

        $middleware->redirectUsersTo(fn ($request) => match ($request->user()->role) {
            'admin' => '/admin/users',
            'siswa' => '/siswa/jadwal',
            default => '/dashboard',
        });

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
