<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Verificar que el usuario autenticado tenga uno de los roles permitidos.
     * Uso en rutas: ->middleware('role:1') o ->middleware('role:1,99')
     */
    public function handle(Request $request, Closure $next, ...$roles): mixed
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userRole = (int) Auth::user()->role_id;

        foreach ($roles as $role) {
            if ($userRole === (int) $role) {
                return $next($request);
            }
        }

        // Redirigir según rol con mensaje de error
        return match($userRole) {
            1  => redirect()->route('admin.dashboard')->with('error', '⛔ No tienes permisos para esa sección.'),
            3  => redirect()->route('vendedor.dashboard')->with('error', '⛔ No tienes permisos para esa sección.'),
            99 => redirect()->route('dev.panel')->with('error', '⛔ Acceso denegado.'),
            default => redirect()->route('login')->with('error', '⛔ Acceso denegado.'),
        };
    }
}
