<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckDevIp
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, \Closure $next): \Symfony\Component\HttpFoundation\Response
    {
        $safeIp = env('SAFE_DEV_IP', '127.0.0.1');

        if ($request->ip() !== $safeIp) {
            \Log::warning("Intento de acceso no autorizado al panel dev desde IP: " . $request->ip());
            abort(403, 'Acceso Restringido. Tu dirección IP no está autorizada para visualizar herramientas de desarrollo.');
        }

        return $next($request);
    }
}
