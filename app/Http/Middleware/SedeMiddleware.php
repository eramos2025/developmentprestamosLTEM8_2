<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * SedeMiddleware
 *
 * Verifica que los usuarios con restricción de sede (ASISTENTE, AGENTE)
 * tengan una sede asignada. Si no, aborta con 403.
 *
 * Se registra como alias 'sede' en bootstrap/app.php.
 * Se usa en el grupo de rutas 'admin' junto con 'auth'.
 */
class SedeMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();

            // Solo validar restricción si el rol lo requiere
            if ($user->tieneRestriccionDeSede()) {

                // El usuario DEBE tener sede asignada
                if (! $user->sede_id) {
                    abort(403, 'Tu cuenta no tiene una sede asignada. Contacta al administrador.');
                }

                // La sede debe existir y estar activa
                if (! $user->sede || ! $user->sede->activo) {
                    abort(403, 'La sede asignada a tu cuenta no está activa. Contacta al administrador.');
                }
            }
        }

        return $next($request);
    }
}
