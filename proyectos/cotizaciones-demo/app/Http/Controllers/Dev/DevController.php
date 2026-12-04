<?php

namespace App\Http\Controllers\Dev;

use App\Http\Controllers\Controller;
use App\Models\Backup;
use App\Models\User;
use App\Models\Cotizacion;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Inversion;
use App\Models\BlockedIp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DevController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:99');
        $this->middleware('dev_ip');
    }

    // ====================== PANEL PRINCIPAL ======================
    public function panel()
    {
        $totalUsuarios    = User::count();
        $totalCotizaciones = Cotizacion::count();
        $totalClientes    = Cliente::count();
        $totalProductos   = Producto::count();
        $totalInversiones = Inversion::count();
        $totalBackups     = Backup::count();

        // Últimas 10 acciones de backup (cambios críticos)
        $ultimasAcciones = Backup::orderByDesc('created_at')
            ->limit(10)
            ->get();

        // Registros eliminados recientemente (los últimos en backups con acción=deleted)
        $eliminados = Backup::where('accion', 'deleted')
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();

        // IPs Bloqueadas
        $blockedIps = BlockedIp::orderByDesc('created_at')->get();

        // Conexiones Activas (Sesiones)
        $sesiones = DB::table('sessions')
            ->leftJoin('users', 'sessions.user_id', '=', 'users.id')
            ->select('sessions.*', 'users.name as user_name', 'users.email as user_email')
            ->orderByDesc('last_activity')
            ->limit(15)
            ->get();

        return view('dev.panel', compact(
            'totalUsuarios',
            'totalCotizaciones',
            'totalClientes',
            'totalProductos',
            'totalInversiones',
            'totalBackups',
            'ultimasAcciones',
            'eliminados',
            'blockedIps',
            'sesiones'
        ));
    }

    // ====================== VER TODOS LOS BACKUPS ======================
    public function backups(Request $request)
    {
        $query = Backup::orderByDesc('created_at');

        if ($request->filled('tabla')) {
            $query->where('tabla', $request->tabla);
        }
        if ($request->filled('accion')) {
            $query->where('accion', $request->accion);
        }

        $backups = $query->paginate(30);
        $tablas  = Backup::distinct()->pluck('tabla');

        return view('dev.backups', compact('backups', 'tablas'));
    }

    // ====================== RESTAURAR REGISTRO ======================
    public function restaurar(Request $request, int $backupId)
    {
        $backup = Backup::findOrFail($backupId);
        $datos  = $backup->datos;

        DB::beginTransaction();
        try {
            // Restaurar según la tabla
            match($backup->tabla) {
                'cotizaciones' => Cotizacion::withTrashed()->updateOrCreate(['id' => $datos['id']], $datos),
                'clientes'     => Cliente::withTrashed()->updateOrCreate(['id' => $datos['id']], $datos),
                'users'        => User::withTrashed()->updateOrCreate(['id' => $datos['id']], $datos),
                'productos'    => Producto::withTrashed()->updateOrCreate(['id' => $datos['id']], $datos),
                default        => DB::table($backup->tabla)->updateOrInsert(['id' => $datos['id']], $datos),
            };

            DB::commit();
            return redirect()->route('dev.backups')
                ->with('success', "✅ Registro #{$datos['id']} restaurado en tabla {$backup->tabla}.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', '❌ Error al restaurar: ' . $e->getMessage());
        }
    }

    // ====================== EXPORTAR BACKUP SQLITE ======================
    public function exportar()
    {
        $filename = 'Respaldo_Demo_' . now()->format('d-m-Y_H-i-A') . '.sqlite';
        
        return response()->download(database_path('database.sqlite'), $filename);
    }

    // ====================== FORMATEAR SISTEMA (FACTORY RESET) ======================
    public function formatearSistema(Request $request)
    {
        $request->validate([
            'password_confirm' => 'required|string'
        ]);

        // Verificar la contraseña del desarrollador actual
        if (!Hash::check($request->password_confirm, Auth::user()->password)) {
            \Log::alert("Intento fallido de formatear sistema por el usuario: " . Auth::user()->email);
            return back()->with('error', '❌ Contraseña de seguridad incorrecta. El sistema permanece intacto.');
        }

        DB::beginTransaction();
        try {
            // 1. Limpiar todas las tablas de negocio
            DB::statement('DELETE FROM cotizacion_producto');
            DB::statement('DELETE FROM cotizaciones');
            DB::statement('DELETE FROM clientes');
            DB::statement('DELETE FROM productos');
            DB::statement('DELETE FROM inversiones');
            DB::statement('DELETE FROM backups');
            DB::statement('DELETE FROM categorias');
            DB::statement('DELETE FROM tasas');

            // 2. Eliminar todos los usuarios excepto el Desarrollador actual
            User::where('id', '!=', Auth::id())->delete();

            // 3. Crear el nuevo Administrador principal
            User::create([
                'name'      => 'Administrador Principal',
                'email'     => 'admin@example.test',
                'password'  => Hash::make('DemoAdmin2026!'),
                'role_id'   => 1, // Rol Admin
                'telefono'  => '0000-0000000',
            ]);

            DB::commit();
            
            return redirect()->route('dev.panel')
                ->with('success', '🚀 Sistema formateado con éxito. Se ha creado el nuevo Admin principal.');
                
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', '❌ Error catastrófico al formatear: ' . $e->getMessage());
        }
    }

    // ====================== GESTIÓN DE IPs ======================
    public function blockIp(Request $request)
    {
        $request->validate(['ip' => 'required|string|ip']);

        // Evitar que el dev se bloquee a sí mismo
        if ($request->ip === $request->ip()) {
            return back()->with('error', '❌ No puedes bloquear tu propia dirección IP.');
        }

        BlockedIp::updateOrCreate(
            ['ip_address' => $request->ip],
            ['reason' => $request->reason ?? 'Bloqueado por el desarrollador']
        );

        return back()->with('success', "✅ IP {$request->ip} bloqueada correctamente.");
    }

    public function unblockIp($id)
    {
        $blocked = BlockedIp::findOrFail($id);
        $ip = $blocked->ip_address;
        $blocked->delete();

        return back()->with('success', "✅ IP {$ip} desbloqueada. El acceso ha sido restaurado.");
    }
}
