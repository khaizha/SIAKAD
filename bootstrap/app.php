<?php

use App\Http\Middleware\RoleMiddleware;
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
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);

        // Pengguna yang belum login diarahkan ke halaman login.
        $middleware->redirectGuestsTo('/login');

        // Pengguna yang sudah login diarahkan sesuai role.
        $middleware->redirectUsersTo(function (Request $request): string {
            return match ($request->user()?->role) {
                'admin' => route('admin.dashboard'),
                'dosen' => route('dosen.dashboard'),
                'mahasiswa' => route('mahasiswa.dashboard'),
                default => '/',
            };
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) =>
                $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
