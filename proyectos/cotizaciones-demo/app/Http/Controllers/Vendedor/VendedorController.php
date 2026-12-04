<?php

namespace App\Http\Controllers\Vendedor;

use App\Http\Controllers\Controller;
use App\Models\Cotizacion;
use App\Models\Cliente;
use App\Models\Tasa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VendedorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:3');
    }

    // ======================  DASHBOARD  ======================
    public function dashboard()
    {
        $user = Auth::user();

        // Estadísticas del vendedor actual
        $misPendientes  = Cotizacion::where('user_id', $user->id)->where('estado', 'pendiente')->count();
        $misAprobadas   = Cotizacion::where('user_id', $user->id)->where('estado', 'aprobada')->count();
        $misRechazadas  = Cotizacion::where('user_id', $user->id)->where('estado', Cotizacion::ESTADO_RECHAZADA)->count();
        $misTotal       = Cotizacion::where('user_id', $user->id)->count();

        // Totales en USD de mis cotizaciones aprobadas
        $miFacturado = Cotizacion::where('user_id', $user->id)
            ->where('estado', 'aprobada')
            ->sum('total_usd');

        // Últimas 5 cotizaciones del vendedor
        $ultimasCotizaciones = Cotizacion::with(['cliente'])
            ->where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        // Tasa actual
        $dolarActual = Tasa::ultimaPorTipo('BCV') ?? 0;

        // Obtener valores del dólar (5 tipos) ordenados manualmente para SQLite
        $valoresDolar = Tasa::whereIn('tipo', ['VERDADERA','24H','5D','15D','30D'])
            ->orderByRaw("
                CASE tipo
                    WHEN 'VERDADERA' THEN 1
                    WHEN '24H' THEN 2
                    WHEN '5D' THEN 3
                    WHEN '15D' THEN 4
                    WHEN '30D' THEN 5
                    ELSE 6
                END
            ")
            ->get();

        return view('vendedor.dashboard', compact(
            'user',
            'misPendientes',
            'misAprobadas',
            'misRechazadas',
            'misTotal',
            'miFacturado',
            'ultimasCotizaciones',
            'dolarActual',
            'valoresDolar'
        ));
    }

    // ======================  HISTORIAL PROPIO  ======================
    public function historial()
    {
        $user = Auth::user();

        // Cotizaciones que este vendedor aprobó o rechazó (como aprobador)
        $accionesComoAprobador = Cotizacion::with(['cliente', 'vendedor'])
            ->where('aprobador_id', $user->id)
            ->whereIn('estado', ['aprobada', Cotizacion::ESTADO_RECHAZADA])
            ->latest('aprobado_rechazado_at')
            ->paginate(20);

        // Cotizaciones propias (creadas por él)
        $misCotizaciones = Cotizacion::with(['cliente'])
            ->where('user_id', $user->id)
            ->whereIn('estado', ['aprobada', Cotizacion::ESTADO_RECHAZADA])
            ->latest('aprobado_rechazado_at')
            ->paginate(20);

        return view('vendedor.historial', compact(
            'user',
            'accionesComoAprobador',
            'misCotizaciones'
        ));
    }
}
