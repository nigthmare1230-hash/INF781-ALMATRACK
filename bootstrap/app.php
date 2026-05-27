<?php
// ARCHIVO: bootstrap/app.php
// PARTE A — Punto 2: Registro de alias de middleware para Spatie.
// En Laravel 13 NO existe app/Http/Kernel.php. Los middlewares
// se registran aquí usando ->withMiddleware().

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
    ->withMiddleware(function (Middleware $middleware) {
        // =====================================================================
        // PARTE A — Registro de alias de middlewares de Spatie (5 pts)
        // Laravel 13 usa $middleware->alias() dentro de withMiddleware().
        // Referencia: https://spatie.be/docs/laravel-permission/v6/basic-usage/middleware
        // =====================================================================
        $middleware->alias([
            'role'               => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission'         => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Manejo de excepciones de autorización (403)
        $exceptions->render(function (\Spatie\Permission\Exceptions\UnauthorizedException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error'   => 'Acceso denegado.',
                    'mensaje' => 'No tienes los permisos necesarios para esta acción.',
                ], 403);
            }
            return response()->view('errors.403', ['mensaje' => $e->getMessage()], 403);
        });
    })->create();
