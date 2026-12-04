<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CotizacionController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Admin\ClienteController;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\Admin\TasaController;
use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\InversionController;
use App\Http\Controllers\Vendedor\VendedorController;
use App\Http\Controllers\Dev\DevController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

// =======================================
// 🔹 Rutas de autenticación
// =======================================
Route::view('/', 'auth.login')->name('home');

Route::get('login', function () {
    return view('auth.login');
})->name('login');

Route::post('login', function (Request $request) {
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        $user = Auth::user();

        // Redirigir según rol — sin bloquear por foto
        return match((int)$user->role_id) {
            1  => redirect()->route('admin.dashboard'),
            99 => redirect()->route('dev.panel'),
            3  => redirect()->route('vendedor.dashboard'),
            default => redirect()->route('vendedor.dashboard'),
        };
    }

    return back()->withErrors([
        'email' => 'Las credenciales no coinciden.',
    ]);
});

Route::post('logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

// =======================================
// 🔹 Rutas protegidas por autenticación
// =======================================
Route::middleware('auth')->group(function () {

    // ── Bienvenida y subida de foto ──
    Route::get('/welcome-profile', [ProfileController::class, 'showWelcome'])->name('welcome.profile');
    Route::post('/welcome-profile', [ProfileController::class, 'uploadPhoto'])->name('welcome.profile.upload');

    // ── Cotizaciones (accesibles para todos los roles autenticados) ──
    Route::prefix('cotizaciones')->group(function () {

        Route::get('/', [CotizacionController::class, 'index'])->name('cotizaciones.index');
        Route::get('/create', [CotizacionController::class, 'create'])->name('cotizaciones.create');
        Route::post('/', [CotizacionController::class, 'store'])->name('cotizaciones.store');

        Route::get('/pendientes', [CotizacionController::class, 'pendientes'])->name('cotizaciones.pendientes');
        Route::get('/confirmadas', [CotizacionController::class, 'confirmadas'])->name('cotizaciones.confirmadas');
        Route::get('/rechazadas', [CotizacionController::class, 'rechazadas'])->name('cotizaciones.rechazadas');

        Route::get('/{cotizacion}', [CotizacionController::class, 'show'])->name('cotizaciones.show');
        Route::get('/{cotizacion}/edit', [CotizacionController::class, 'edit'])->name('cotizaciones.edit');
        Route::put('/{cotizacion}', [CotizacionController::class, 'update'])->name('cotizaciones.update');
        Route::delete('/{cotizacion}', [CotizacionController::class, 'destroy'])->name('cotizaciones.destroy');

        // ✅ Vendedores y admins pueden confirmar/rechazar
        Route::post('/{cotizacion}/confirmar', [CotizacionController::class, 'confirmar'])->name('cotizaciones.confirmar');
        Route::post('/{cotizacion}/rechazar', [CotizacionController::class, 'rechazar'])->name('cotizaciones.rechazar');

        // Exportar PDF
        Route::get('/{cotizacion}/pdf', [CotizacionController::class, 'exportarPdf'])->name('cotizaciones.pdf');
    });

    // ── Vendedor Dashboard (solo vendedores role_id=3) ──
    Route::prefix('vendedor')->middleware('role:3')->group(function () {
        Route::get('/', [VendedorController::class, 'dashboard'])->name('vendedor.dashboard');
        Route::get('/historial', [VendedorController::class, 'historial'])->name('vendedor.historial');
    });

    // ── Clientes accesibles para vendedores y admin ──
    Route::prefix('admin/clientes')->group(function () {
        Route::get('/', [ClienteController::class, 'index'])->name('admin.clientes.index');
        Route::get('/crear', [ClienteController::class, 'create'])->name('admin.clientes.create');
        Route::post('/', [ClienteController::class, 'store'])->name('admin.clientes.store');
        Route::get('/{cliente}/editar', [ClienteController::class, 'edit'])->name('admin.clientes.edit');
        Route::put('/{cliente}', [ClienteController::class, 'update'])->name('admin.clientes.update');
        Route::delete('/{cliente}', [ClienteController::class, 'destroy'])->name('admin.clientes.destroy');
    });

    // ── Productos (Catálogo) compartidos para vendedores y admin ──
    Route::prefix('admin/productos')->group(function () {
        Route::get('/', [ProductoController::class, 'index'])->name('admin.productos.index');
    });

    // ── Admin Panel (role_id=1 o role_id=99) ──
    Route::prefix('admin')->middleware('role:1,99')->group(function () {

        // Dashboard
        Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');

        // Estadísticas
        Route::get('estadisticas', [AdminController::class, 'estadisticas'])->name('admin.estadisticas.index');

        // ── Historial de Vendedores ──
        Route::get('vendedores/historial', [AdminController::class, 'historialVendedores'])->name('admin.vendedores.historial');
        Route::get('vendedores/{vendedor}/detalle', [AdminController::class, 'historialVendedor'])->name('admin.vendedores.detalle');

        // ── Inversiones ──
        Route::get('inversiones', [InversionController::class, 'index'])->name('admin.inversiones.index');
        Route::post('inversiones', [InversionController::class, 'store'])->name('admin.inversiones.store');
        Route::delete('inversiones/{inversion}', [InversionController::class, 'destroy'])->name('admin.inversiones.destroy');

        // ── Usuarios ──
        Route::get('usuarios', [AdminController::class, 'usuarios'])->name('admin.usuarios.index');
        Route::get('usuarios/crear', [AdminController::class, 'crearUsuario'])->name('admin.usuarios.create');
        Route::post('usuarios/guardar', [AdminController::class, 'guardarUsuario'])->name('admin.usuarios.guardar');
        Route::get('usuarios/{user}/editar', [AdminController::class, 'editarUsuario'])->name('admin.usuarios.edit');
        Route::put('usuarios/{user}', [AdminController::class, 'actualizarUsuario'])->name('admin.usuarios.update');

        // Usuarios avanzado
        Route::get('usuarios/eliminar', [UsuarioController::class, 'eliminar'])->name('admin.usuarios.eliminar');
        Route::delete('usuarios/{id}', [UsuarioController::class, 'destroy'])->name('admin.usuarios.destroy');
        Route::post('usuarios/store', [UsuarioController::class, 'store'])->name('admin.usuarios.store');

        // ── Productos (solo admin puede crear/editar/borrar) ──
        Route::get('productos/crear', [ProductoController::class, 'create'])->name('admin.productos.create');
        Route::post('productos', [ProductoController::class, 'store'])->name('admin.productos.store');
        Route::get('productos/importar', [ProductoController::class, 'importar'])->name('admin.productos.importar');
        Route::get('productos/plantilla', [ProductoController::class, 'descargarPlantilla'])->name('admin.productos.plantilla');
        Route::post('productos/importar', [ProductoController::class, 'procesarImport'])->name('admin.productos.procesarImport');
        Route::get('productos/{producto}/editar', [ProductoController::class, 'edit'])->name('admin.productos.edit');
        Route::put('productos/{producto}', [ProductoController::class, 'update'])->name('admin.productos.update');
        Route::delete('productos/{producto}', [ProductoController::class, 'destroy'])->name('admin.productos.destroy');

        // ── Tasa de cambio (solo admin) ──
        Route::get('tasa', [TasaController::class, 'index'])->name('admin.tasa.index');
        Route::post('tasa/actualizar', [TasaController::class, 'actualizar'])->name('admin.tasa.actualizar');

        // ── Categorías ──
        Route::get('categorias', [CategoriaController::class, 'index'])->name('admin.categorias.index');
        Route::post('categorias', [CategoriaController::class, 'store'])->name('admin.categorias.store');
        Route::put('categorias/{categoria}', [CategoriaController::class, 'update'])->name('admin.categorias.update');
        Route::delete('categorias/{categoria}', [CategoriaController::class, 'destroy'])->name('admin.categorias.destroy');

        // ── Cotizaciones admin (monitoreo) ──
        Route::get('cotizaciones', [CotizacionController::class, 'index'])->name('admin.cotizaciones.index');
        Route::get('cotizaciones/pendientes', [CotizacionController::class, 'pendientes'])->name('admin.cotizaciones.pendientes');
        Route::get('cotizaciones/aprobadas', [CotizacionController::class, 'confirmadas'])->name('admin.cotizaciones.aprobadas');
        Route::get('cotizaciones/rechazadas', [CotizacionController::class, 'rechazadas'])->name('admin.cotizaciones.rechazadas');
    });

    // ── Desarrollador Panel (role_id=99) ──
    Route::prefix('dev')->middleware('role:99')->group(function () {
        Route::get('/panel', [DevController::class, 'panel'])->name('dev.panel');
        Route::get('/backups', [DevController::class, 'backups'])->name('dev.backups');
        Route::post('/restaurar/{backup}', [DevController::class, 'restaurar'])->name('dev.restaurar');
        Route::get('/exportar', [DevController::class, 'exportar'])->name('dev.exportar');
        Route::post('/formatear', [DevController::class, 'formatearSistema'])->name('dev.formatear');
        
        // IPs
        Route::post('/block-ip', [DevController::class, 'blockIp'])->name('dev.block_ip');
        Route::delete('/unblock-ip/{id}', [DevController::class, 'unblockIp'])->name('dev.unblock_ip');
    });
});
