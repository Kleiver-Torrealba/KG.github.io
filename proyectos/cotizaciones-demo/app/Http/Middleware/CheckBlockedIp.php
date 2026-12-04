<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckBlockedIp
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $blocked = \App\Models\BlockedIp::where('ip_address', $request->ip())->exists();

        if ($blocked) {
            abort(403, 'Acceso denegado (Sistema de cotizaciones). Tu conexión ha sido bloqueada por el desarrollador.');
        }

        return $next($request);
    }
}
