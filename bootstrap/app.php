<?php

/**
 * ═══════════════════════════════════════════════════════════════════════════
 * ARCHIVO: bootstrap/app.php
 * ═══════════════════════════════════════════════════════════════════════════
 *
 * Agregar el bloque ->withMiddleware() con los alias necesarios.
 * Este es el archivo COMPLETO de bootstrap/app.php para Laravel 11.
 *
 * Si usas Laravel 10, los alias van en app/Http/Kernel.php (ver al final).
 * ═══════════════════════════════════════════════════════════════════════════
 */

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        /*
        |----------------------------------------------------------------------
        | Alias de Middleware
        |----------------------------------------------------------------------
        | Registrar los middleware de Spatie y el propio SedeMiddleware
        | para poder usarlos en rutas con su alias corto.
        |
        | Uso en rutas:
        |   Route::middleware('sede')->...
        |   Route::middleware('permission:clientes.index')->...
        |   Route::middleware('role:ADMINISTRADOR')->...
        */
        $middleware->alias([
            // ── Propio del sistema ──────────────────────────────────────────
            'sede' => \App\Http\Middleware\SedeMiddleware::class,

            // ── Spatie Permission ───────────────────────────────────────────
            'role'               => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission'         => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
