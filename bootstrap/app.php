<?php

use Illuminate\Foundation\Application;
use App\Models\Usuario;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Auth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // 1. Alias para usar 'role:1,3' en routes/web.php
        $middleware->alias([
            'role' => CheckRole::class,
        ]);

        // 2. Redirección inteligente si un usuario YA logueado entra a /login o /register
        $middleware->redirectUsersTo(function () {
            $user = Auth::user();
            if ($user && in_array((int) $user->rol_id, [Usuario::ROL_ADMIN, Usuario::ROL_EMPLEADO], true)) {
                return route('admin.dashboard');
            }
            return route('home');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
