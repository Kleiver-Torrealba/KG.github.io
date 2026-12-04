<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Cotizacion;
use App\Models\Producto;
use App\Models\Tasa;
use App\Models\Inversion;
use App\Imports\ProductosImport; // Importación con Laravel Excel
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // Dashboard Admin General
    public function index()
    {
        $totalUsuarios = auth()->user()->role_id == 99 ? User::count() : User::where('role_id', '!=', 99)->count();
        $totalCotizaciones = Cotizacion::count();
        $totalProductos    = Producto::count();

        // =================== Conteos por estado ===================
        $pendientes = Cotizacion::where('estado', Cotizacion::ESTADO_PENDIENTE)->count();
        $aprobadas  = Cotizacion::where('estado', Cotizacion::ESTADO_APROBADA)->count();
        $rechazadas = Cotizacion::where('estado', Cotizacion::ESTADO_RECHAZADA)->count();

        // Última tasa general
        $tasa = Tasa::latest('fecha')->first();
        $dolarActual = $tasa?->usd_to_bs ?? 0;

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

        $ultimasOperaciones = Cotizacion::with(['vendedor', 'cliente'])
            ->latest('updated_at')
            ->limit(10)
            ->get();

        $user = auth()->user()->load('role');

        return view('admin.dashboard', compact(
            'totalUsuarios',
            'totalCotizaciones',
            'totalProductos',
            'pendientes',
            'aprobadas',
            'rechazadas',
            'dolarActual',
            'valoresDolar',
            'ultimasOperaciones',
            'user'
        ));
    }

    // =================== Usuarios ===================
    public function usuarios()
    {
        $userRole = (int) auth()->user()->role_id;
        $query = User::with('role');

        // Si no es Desarrollador, ocultar al Desarrollador
        if ($userRole !== 99) {
            $query->where('role_id', '!=', 99);
        }

        $usuarios = $query->get();
        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function crearUsuario()
    {
        return view('admin.usuarios.create');
    }

    public function guardarUsuario(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role_id'  => 'required|exists:roles,id',
            'numero_vendedor' => 'nullable|string|max:20|unique:users,numero_vendedor',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'role_id'  => $request->role_id,
            'numero_vendedor' => $request->numero_vendedor,
        ]);

        return redirect()->route('admin.usuarios.index')
                         ->with('success', 'Usuario creado correctamente.');
    }

    public function editarUsuario(User $user)
    {
        // Seguridad: No permitir editar al desarrollador si no eres el desarrollador
        if ((int)$user->role_id === 99 && (int)auth()->user()->role_id !== 99) {
            return redirect()->route('admin.usuarios.index')->with('error', 'No tienes permiso para editar este perfil.');
        }

        return view('admin.usuarios.edit', compact('user'));
    }

    public function actualizarUsuario(Request $request, User $user)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email,' . $user->id,
            'role_id' => 'required|exists:roles,id',
            'numero_vendedor' => 'nullable|string|max:20|unique:users,numero_vendedor,' . $user->id,
        ]);

        $user->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'role_id' => $request->role_id,
            'numero_vendedor' => $request->numero_vendedor,
        ]);

        return redirect()->route('admin.usuarios.index')
                         ->with('success', 'Usuario actualizado correctamente.');
    }

    public function eliminarUsuario(User $user)
    {
        $user->delete();
        return redirect()->route('admin.usuarios.index')
                         ->with('success', 'Usuario eliminado correctamente.');
    }

    // =================== Cotizaciones ===================
    public function cotizaciones()
    {
        $cotizaciones = Cotizacion::with(['vendedor.role', 'cliente'])->latest()->get();
        return view('admin.cotizaciones.index', compact('cotizaciones'));
    }

    public function cotizacionesPendientes()
    {
        $cotizaciones = Cotizacion::where('estado', Cotizacion::ESTADO_PENDIENTE)
                                  ->with(['vendedor.role', 'cliente'])
                                  ->latest()
                                  ->get();

        return view('admin.cotizaciones.pendientes', compact('cotizaciones'));
    }

    public function cotizacionesAprobadas()
    {
        $cotizaciones = Cotizacion::where('estado', Cotizacion::ESTADO_APROBADA)
                                  ->with(['vendedor.role', 'cliente'])
                                  ->latest()
                                  ->get();

        return view('admin.cotizaciones.confirmadas', compact('cotizaciones'));
    }

    public function cotizacionesRechazadas()
    {
        $cotizaciones = Cotizacion::where('estado', Cotizacion::ESTADO_RECHAZADA)
                                  ->with(['vendedor.role', 'cliente'])
                                  ->latest()
                                  ->get();

        return view('admin.cotizaciones.rechazadas', compact('cotizaciones'));
    }

    // =================== Productos ===================
    public function productos()
    {
        $productos = Producto::all();
        return view('admin.productos.index', compact('productos'));
    }

    public function actualizarPrecios(Request $request)
    {
        $request->validate([
            'productos' => 'required|array',
        ]);

        foreach ($request->productos as $productoId => $precio) {
            $producto = Producto::find($productoId);
            if ($producto) {
                $producto->update([
                    'precio_usd' => $precio['precio_usd'] ?? $producto->precio_usd,
                    'precio_bs'  => $precio['precio_bs'] ?? $producto->precio_bs,
                ]);
            }
        }

        return redirect()->route('admin.productos.index')
                         ->with('success', 'Precios actualizados correctamente.');
    }

    public function importarProductos()
    {
        return view('admin.productos.importar');
    }

    public function procesarImport(Request $request)
    {
        $request->validate([
            'archivo' => 'required|file|mimes:xlsx,xls',
        ]);

        try {
            Excel::import(new ProductosImport, $request->file('archivo'));

            return redirect()->route('admin.productos.index')
                             ->with('success', 'Productos importados correctamente.');

        } catch (\Exception $e) {
            return back()->withErrors(['archivo' => 'Error al importar el archivo: ' . $e->getMessage()]);
        }
    }

    // =================== Estadísticas ===================
    public function estadisticas()
    {
        // ── Ingresos (cotizaciones aprobadas) ──
        $totalIngresosUsd = Cotizacion::where('estado', 'aprobada')->sum('total_usd');
        $totalIngresosBs  = Cotizacion::where('estado', 'aprobada')->sum('total_bs');

        // ── Cotizaciones rechazadas (ventas perdidas) ──
        $totalPerdidasUsd = Cotizacion::where('estado', Cotizacion::ESTADO_RECHAZADA)->sum('total_usd');

        // ── Inversiones/gastos ──
        $totalInversionesUsd = Inversion::sum('monto_usd');

        // ── Ganancia (pedidos ya aceptados menos inversiones) ──
        $gananciaNeta = round($totalIngresosUsd - $totalInversionesUsd, 2);

        // ── Por mes (últimos 6 meses) ──
        $meses = collect();
        for ($i = 5; $i >= 0; $i--) {
            $fecha = now()->subMonths($i);
            $label = $fecha->translatedFormat('M Y');
            $mes   = $fecha->format('Y-m');

            $aprobadas = Cotizacion::where('estado', 'aprobada')
                ->whereRaw("strftime('%Y-%m', created_at) = ?", [$mes])
                ->sum('total_usd');

            $rechazadas = Cotizacion::where('estado', Cotizacion::ESTADO_RECHAZADA)
                ->whereRaw("strftime('%Y-%m', created_at) = ?", [$mes])
                ->sum('total_usd');

            $inversiones = Inversion::whereRaw("strftime('%Y-%m', fecha) = ?", [$mes])
                ->sum('monto_usd');

            $meses->push([
                'label'      => $label,
                'ingresos'   => $aprobadas,
                'perdidas'   => $rechazadas,
                'inversiones'=> $inversiones,
                'ganancia'   => round($aprobadas - $inversiones, 2),
            ]);
        }

        // ── Inversiones por categoría ──
        $inversionesPorCategoria = Inversion::selectRaw('categoria, SUM(monto_usd) as total')
            ->groupBy('categoria')
            ->orderByDesc('total')
            ->get();

        // ── Vendedores top ──
        $vendedoresTop = User::where('role_id', 3)
            ->withCount(['cotizaciones as total_cotizaciones'])
            ->withSum(['cotizaciones as total_aprobadas_usd' => function ($q) {
                $q->where('estado', 'aprobada');
            }], 'total_usd')
            ->orderByDesc('total_aprobadas_usd')
            ->limit(5)
            ->get();

        return view('admin.estadisticas', compact(
            'totalIngresosUsd',
            'totalIngresosBs',
            'totalPerdidasUsd',
            'totalInversionesUsd',
            'gananciaNeta',
            'meses',
            'inversionesPorCategoria',
            'vendedoresTop'
        ));
    }

    // =================== Historial de Vendedores ===================
    public function historialVendedores()
    {
        $vendedores = User::where('role_id', 3)
            ->with(['role'])
            ->withCount([
                // Cotizaciones que el vendedor CREÓ y que fueron aprobadas
                'cotizaciones as aprobadas_count' => fn($q) => $q->where('estado', 'aprobada'),
                // Cotizaciones que el vendedor CREÓ y que fueron rechazadas
                'cotizaciones as rechazadas_count' => fn($q) => $q->where('estado', Cotizacion::ESTADO_RECHAZADA),
            ])
            ->get();

        return view('admin.vendedores.historial', compact('vendedores'));
    }

    public function historialVendedor(User $vendedor)
    {
        // Cotizaciones que este vendedor aprobó o rechazó (como aprobador/decisor)
        $accionesComoAprobador = Cotizacion::with(['cliente', 'vendedor'])
            ->where('aprobador_id', $vendedor->id)
            ->whereIn('estado', ['aprobada', Cotizacion::ESTADO_RECHAZADA])
            ->orderByDesc('aprobado_rechazado_at')
            ->paginate(25, ['*'], 'aprobador_page');

        // Cotizaciones propias del vendedor que fueron aprobadas o rechazadas
        $misCotizaciones = Cotizacion::with(['cliente', 'aprobador'])
            ->where('user_id', $vendedor->id)
            ->whereIn('estado', ['aprobada', Cotizacion::ESTADO_RECHAZADA])
            ->orderByDesc('aprobado_rechazado_at')
            ->paginate(25, ['*'], 'propias_page');

        $totalAprobadas = Cotizacion::where('user_id', $vendedor->id)
            ->where('estado', 'aprobada')->count();
        $totalRechazadas = Cotizacion::where('user_id', $vendedor->id)
            ->where('estado', Cotizacion::ESTADO_RECHAZADA)->count();
        $montoAprobado = Cotizacion::where('user_id', $vendedor->id)
            ->where('estado', 'aprobada')->sum('total_usd');

        return view('admin.vendedores.detalle', compact(
            'vendedor',
            'accionesComoAprobador',
            'misCotizaciones',
            'totalAprobadas',
            'totalRechazadas',
            'montoAprobado'
        ));
    }
}

