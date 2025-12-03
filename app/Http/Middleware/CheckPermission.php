<?php

namespace App\Http\Middleware;

use Closure;

class CheckPermission
{
    /**
     * Maneja la solicitud entrante y valida los permisos por rol.
     */
    public function handle($request, Closure $next, $tabla, $accion)
    {
        $user = session('user');

        // Si no hay usuario logueado, redirige al login
        if (!$user) {
            return redirect()->route('login');
        }

        // Cargar configuración de permisos
        $permisos = config('permisos');

        // Asegurarse de que $user sea un objeto y obtener su rol correctamente
        $rol = is_object($user) ? $user->rol : ($user['rol'] ?? null);

        // Verificar permiso
        if (isset($permisos[$tabla][$rol][$accion]) && $permisos[$tabla][$rol][$accion]) {
            return $next($request);
        }

        // Si no tiene permiso
        abort(403, 'No tienes permisos para realizar esta acción.');
    }
}
