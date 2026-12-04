<?php

namespace App\Http\Controllers;

use App\Models\Cotizacion;
use App\Models\Producto;
use App\Models\Tasa;
use App\Models\Cliente;
use App\Models\Backup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class CotizacionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // ================== INDEX ==================
    public function index()
    {
        $user = Auth::user();
        $query = Cotizacion::with(['vendedor', 'productos', 'cliente']);

        // 🛡️ Data Isolation: Vendedores only see their own quotes
        if ($user->role_id == 3) {
            $query->where('user_id', $user->id);
        } else if ($user->role_id != 1) {
            // Keep existing non-admin logic if any, but roles are 1 (Admin), 2 (Finanzas), 3 (Vendedor)
            $query->where('user_id', $user->id);
        }

        $cotizaciones = $query->latest()->get();
        $clientes = Cliente::whereIn('id', $cotizaciones->pluck('cliente_id'))->get();

        return view('admin.cotizaciones.index', compact('cotizaciones', 'clientes'));
    }

    // ================== CREATE ==================
    public function create()
    {
        $productos = Producto::all();
        $clientes  = Cliente::all();

        $tipos = ['BCV', '24H', '5D', '15D', '30D', 'VERDADERA'];
        $tasas = [];

        foreach ($tipos as $tipo) {
            $tasas[$tipo] = Tasa::ultimaPorTipo($tipo) ?? 0;
        }

        $dolarActual = $tasas['BCV'] ?? 0;

        return view('admin.cotizaciones.create', compact(
            'productos',
            'clientes',
            'tasas',
            'dolarActual'
        ));
    }

    // ================== STORE ==================
    public function store(Request $request)
    {
        // Normalizar datos de nuevo cliente si vienen en el request
        if ($request->cliente_id === 'nuevo' && $request->has('nuevo_cliente')) {
            $nuevo_btn = $request->nuevo_cliente;
            
            // Normalizar teléfono
            if (isset($nuevo_btn['telefono'])) {
                $rawPhone = preg_replace('/[^0-9]/', '', $nuevo_btn['telefono']);
                if (strlen($rawPhone) >= 10) {
                    $nuevo_btn['telefono'] = substr($rawPhone, 0, 4) . '-' . substr($rawPhone, 4, 7);
                }
            }
            
            // Normalizar Cédula (quitar guion por si acaso)
            if (isset($nuevo_btn['cedula'])) {
                $nuevo_btn['cedula'] = preg_replace('/[^a-zA-Z0-9]/', '', $nuevo_btn['cedula']);
            }
            
            $request->merge(['nuevo_cliente' => $nuevo_btn]);
        }

        $request->validate([
            'cliente_id'            => 'required',
            'nuevo_cliente.nombre'  => 'required_if:cliente_id,nuevo',
            'nuevo_cliente.telefono' => 'required_if:cliente_id,nuevo|nullable|unique:clientes,telefono',
            'nuevo_cliente.cedula'   => 'required_if:cliente_id,nuevo|nullable|unique:clientes,cedula',
            'moneda_base'           => 'required|in:usd,bs',
            'tipo_tasa'             => 'required|in:BCV,24H,5D,15D,30D,VERDADERA',
            'productos'             => 'required|array|min:1',
            'productos.*.id'         => 'required|exists:productos,id',
            'productos.*.cantidad'   => 'required|integer|min:1',
            'descuento_valor'        => 'nullable|numeric|min:0',
            'descuento_tipo'         => 'nullable|in:porcentaje,monto',
            'no_grabadas'            => 'nullable|numeric|min:0',
        ], [
            'nuevo_cliente.telefono.unique' => '⚠️ Este NÚMERO DE TELÉFONO ya está registrado en otro cliente.',
            'nuevo_cliente.cedula.unique'   => '⚠️ Esta CÉDULA/RIF ya está registrado en otro cliente.',
        ]);

        $user     = Auth::user();
        $moneda   = $request->moneda_base;
        $tipoTasa = $request->tipo_tasa;
        $tasa     = Tasa::ultimaPorTipo($tipoTasa) ?: 1;
        // Para cotizaciones USD: la tasa guardada como 'verdadera' es la BCV (mismo que $tasa cuando tipo=BCV)
        // Para cotizaciones Bs: la tasa verdadera sigue siendo VERDADERA
        $tasaVerdadera = ($moneda === 'usd')
            ? $tasa  // tipo_tasa ya es BCV cuando moneda=usd
            : (Tasa::ultimaPorTipo('VERDADERA') ?: 1);

        $cotizacion = null;

        DB::transaction(function () use ($request, $user, $moneda, $tipoTasa, $tasa, $tasaVerdadera, &$cotizacion) {

            $cliente = $request->cliente_id === 'nuevo'
                ? Cliente::create($request->nuevo_cliente ?? [])
                : Cliente::findOrFail($request->cliente_id);

            $cotizacion = Cotizacion::create([
                'user_id'          => $user->id,
                'cliente_id'       => $cliente->id,
                'cliente_nombre'   => $cliente->nombre,
                'cliente_email'    => $cliente->email,
                'cliente_telefono' => $cliente->telefono,
                'cliente_cedula'   => $cliente->cedula,
                'cliente_estado'   => $cliente->estado,
                'cliente_ubicacion' => $cliente->ubicacion,
                'moneda_base'      => $moneda,
                'tipo_tasa'        => $tipoTasa,
                'tasa_valor'       => $tasa,
                'tasa_verdadera_valor' => $tasaVerdadera,
                'estado'           => 'pendiente',
                'comentarios'      => $request->comentarios,
                'descuento'        => $request->descuento_valor ?? 0,
                'descuento_tipo'    => $request->descuento_tipo ?? 'monto',
                'no_grabadas'      => $request->no_grabadas ?? 0,
            ]);

            $subtotalBase = 0;

            foreach ($request->productos as $index => $item) {

                $producto = Producto::findOrFail($item['id']);
                $cantidad = (int) $item['cantidad'];

                $precioUsd = $producto->precio_usd ?: $producto->precio;
                $precioBs  = round($precioUsd * $tasa, 2);

                if ($moneda === 'usd') {

                    $subtotalUsd = round($precioUsd * $cantidad, 2);
                    $subtotalBs  = round($subtotalUsd * $tasa, 2);
                    $subtotalBase += $subtotalUsd;

                } else {

                    $subtotalBs  = round($precioBs * $cantidad, 2);
                    $precioUsd   = round($precioBs / $tasaVerdadera, 2);
                    $subtotalUsd = round($subtotalBs / $tasaVerdadera, 2);
                    $subtotalBase += $subtotalBs;
                }

                $cotizacion->productos()->attach($producto->id, [
                    'item_numero'         => $item['item_numero'] ?? ($index + 1),
                    'cantidad'            => $cantidad,
                    'precio_unitario_usd' => $precioUsd,
                    'subtotal_usd'        => $subtotalUsd,
                    'precio_unitario_bs'  => $precioBs,
                    'subtotal_bs'         => $subtotalBs,
                ]);
            }

            $subtotalBase = round($subtotalBase, 2);

            // 🔥 DESCUENTO
            $descuentoValor = (float) $cotizacion->descuento;

            $descuentoBase = $cotizacion->descuento_tipo === 'porcentaje'
                ? $subtotalBase * ($descuentoValor / 100)
                : $descuentoValor;

            $descuentoBase = round($descuentoBase, 2);

            $baseImponible = max($subtotalBase - $descuentoBase, 0);
            $iva = round($baseImponible * 0.16, 2);

            $noGrabadasUsd = (float)$cotizacion->no_grabadas;
            $noGrabadasBs  = round($noGrabadasUsd * $tasa, 2);

            $noGrabadasBase = ($moneda === 'usd') ? $noGrabadasUsd : $noGrabadasBs;

            $totalBase = round($baseImponible + $iva + $noGrabadasBase, 2);

            if ($moneda === 'usd') {
                $subtotalUsd = $subtotalBase;
                $subtotalBs  = round($subtotalUsd * $tasa, 2);

                $descuentoUsd = $descuentoBase;
                $descuentoBs  = round($descuentoUsd * $tasa, 2);

                $baseImponibleUsd = $baseImponible;
                $baseImponibleBs  = round($baseImponibleUsd * $tasa, 2);

                $ivaUsd = $iva;
                $ivaBs  = round($ivaUsd * $tasa, 2);

                $totalUsd = $totalBase;
                $totalBs  = round($totalUsd * $tasa, 2);
            } else {
                $subtotalBs = $subtotalBase;
                $subtotalUsd = round($subtotalBs / $tasaVerdadera, 2);

                $descuentoBs = $descuentoBase;
                $descuentoUsd = round($descuentoBs / $tasaVerdadera, 2);

                $baseImponibleBs = $baseImponible;
                $baseImponibleUsd = round($baseImponibleBs / $tasaVerdadera, 2);

                $ivaBs = $iva;
                $ivaUsd = round($ivaBs / $tasaVerdadera, 2);

                $totalBs = $totalBase;
                $totalUsd = round($totalBs / $tasaVerdadera, 2);
            }

            $cotizacion->update([
                'subtotal_usd'       => $subtotalUsd,
                'subtotal_bs'        => $subtotalBs,
                'descuento_usd'      => $descuentoUsd,
                'descuento_bs'       => $descuentoBs,
                'base_imponible_usd' => $baseImponibleUsd,
                'base_imponible_bs'  => $baseImponibleBs,
                'iva_usd'            => $ivaUsd,
                'iva_bs'             => $ivaBs,
                'total_usd'          => $totalUsd,
                'total_bs'           => $totalBs,
            ]);
        });

        // ====================================================
        // 🔥 GENERAR PDF SI EL BOTÓN ES "guardar_pdf"
        // ====================================================

        $action = $request->input('action', 'guardar');

        if ($action === 'guardar_pdf' && $cotizacion) {
            try {
                $cotizacion->load(['productos','cliente','vendedor']);

                $pdf = Pdf::loadView('admin.cotizaciones.pdf', [
                    'cotizacion' => $cotizacion
                ]);

                $nombreArchivo = 'COT-' . str_pad($cotizacion->id, 7, '0', STR_PAD_LEFT) . '.pdf';
                return $pdf->download($nombreArchivo);
            } catch (\Exception $e) {
                \Log::error('Error generando PDF en store: ' . $e->getMessage());
                return redirect()->route('cotizaciones.show', $cotizacion->id)
                    ->with('error', '⚠️ La cotización se guardó pero hubo un error al generar el PDF. Puedes intentar descargarlo desde aquí.');
            }
        }

        // ====================================================
        // 🔥 GUARDADO NORMAL
        // ====================================================

        return redirect()
            ->route('cotizaciones.show', $cotizacion->id)
            ->with('success', '✅ Cotización generada correctamente.');
    }

    // ================== SHOW ==================
    public function show($id)
    {
        $cotizacion = Cotizacion::with(['productos', 'vendedor', 'cliente'])->findOrFail($id);

        // 🛡️ Data Isolation
        if (Auth::user()->role_id == 3 && $cotizacion->user_id != Auth::id()) {
            return redirect()->route('vendedor.dashboard')->with('error', 'No tienes permiso para ver esta cotización.');
        }

        return view('admin.cotizaciones.show', compact('cotizacion'));
    }

    public function confirmar($id)
    {
        $user = Auth::user();
        $cotizacion = Cotizacion::findOrFail($id);

        // Guardar backup antes del cambio
        Backup::snapshot($cotizacion, 'updated', $user->id, $user->name);

        $cotizacion->estado                = Cotizacion::ESTADO_APROBADA;
        $cotizacion->aprobador_id          = $user->id;
        $cotizacion->aprobado_rechazado_at = now();
        $cotizacion->accion_por_rol        = $user->role_id == 1 ? 'admin' : 'vendedor';
        $cotizacion->save();

        return redirect()->route('cotizaciones.confirmadas')->with('success', '✅ Cotización confirmada correctamente.');
    }

    public function rechazar(Request $request, $id)
    {
        $user = Auth::user();
        $cotizacion = Cotizacion::findOrFail($id);

        // Guardar backup antes del cambio
        Backup::snapshot($cotizacion, 'updated', $user->id, $user->name);

        $cotizacion->estado                = Cotizacion::ESTADO_RECHAZADA;
        $cotizacion->aprobador_id          = $user->id;
        $cotizacion->aprobado_rechazado_at = now();
        $cotizacion->accion_por_rol        = $user->role_id == 1 ? 'admin' : 'vendedor';
        $cotizacion->motivo_rechazo        = $request->motivo_rechazo;
        $cotizacion->producto_rechazo      = $request->producto_rechazo;
        $cotizacion->detalle_rechazo       = $request->detalle_rechazo;
        $cotizacion->save();

        return redirect()->route('cotizaciones.rechazadas')->with('success', '✅ Cotización rechazada correctamente.');
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if ($user->role_id == 3) {
            return redirect()->back()->with('error', '⛔ Los vendedores no pueden eliminar cotizaciones.');
        }
        $cotizacion = Cotizacion::findOrFail($id);

        // Backup antes de eliminar
        Backup::snapshot($cotizacion, 'deleted', $user->id, $user->name);

        $cotizacion->delete();

        return redirect()->route('cotizaciones.index')
            ->with('success', 'Cotización eliminada correctamente.');
    }

    public function pendientes()
    {
        $query = Cotizacion::with(['cliente','productos','vendedor'])
            ->where('estado','pendiente')
            ->latest();

        // 🛡️ Data Isolation: Vendedores only see their own quotes
        if (Auth::user()->role_id == 3) {
            $query->where('user_id', Auth::id());
        }

        $cotizaciones = $query->get();

        // 🔥 Recalcular totales usando la misma lógica del PDF
        $tasaVerdadera = Tasa::ultimaPorTipo('VERDADERA') ?? 1;

        foreach ($cotizaciones as $cot) {
            $summary = $cot->financial_summary;
            
            // 🔥 Sobrescribimos valores dinámicos para la vista
            $cot->calculated_total_usd = $summary['total_usd'];
            $cot->calculated_total_bs  = $summary['total_bs'];
        }

        $clientes = Cliente::whereIn('id', $cotizaciones->pluck('cliente_id'))->get();

        return view('admin.cotizaciones.pendientes', compact('cotizaciones','clientes'));
    }

    public function confirmadas()
    {
        $query = Cotizacion::with(['cliente','productos','vendedor'])
            ->where('estado','aprobada')
            ->latest();

        // 🛡️ Data Isolation: Vendedores only see their own quotes
        if (Auth::user()->role_id == 3) {
            $query->where('user_id', Auth::id());
        }

        $cotizaciones = $query->get();

        foreach ($cotizaciones as $cot) {
            $summary = $cot->financial_summary;
            $cot->calculated_total_usd = $summary['total_usd'];
            $cot->calculated_total_bs  = $summary['total_bs'];
        }

        $clientes = Cliente::whereIn('id',$cotizaciones->pluck('cliente_id'))->get();

        return view('admin.cotizaciones.confirmadas', compact('cotizaciones','clientes'));
    }

    public function rechazadas()
    {
        $query = Cotizacion::with(['cliente','productos','vendedor'])
            ->where('estado', Cotizacion::ESTADO_RECHAZADA)
            ->latest();

        // 🛡️ Data Isolation: Vendedores only see their own quotes
        if (Auth::user()->role_id == 3) {
            $query->where('user_id', Auth::id());
        }

        $cotizaciones = $query->get();

        foreach ($cotizaciones as $cot) {
            $summary = $cot->financial_summary;
            $cot->calculated_total_usd = $summary['total_usd'];
            $cot->calculated_total_bs  = $summary['total_bs'];
        }

        $clientes = Cliente::whereIn('id',$cotizaciones->pluck('cliente_id'))->get();

        return view('admin.cotizaciones.rechazadas', compact('cotizaciones','clientes'));
    }

    // ================== EXPORTAR PDF ==================
    public function exportarPdf($id)
    {
        try {
            $cotizacion = Cotizacion::with(['productos', 'cliente', 'vendedor'])->findOrFail($id);

            $pdf = Pdf::loadView('admin.cotizaciones.pdf', compact('cotizacion'));

            $nombreArchivo = 'COT-' . str_pad($cotizacion->id, 7, '0', STR_PAD_LEFT) . '.pdf';

            return $pdf->download($nombreArchivo);
        } catch (\Exception $e) {
            \Log::error('Error en exportarPdf: ' . $e->getMessage());
            return redirect()->back()->with('error', '⚠️ Error al generar el PDF: ' . $e->getMessage());
        }
    }

    // ================== EDIT ==================
    public function edit($id)
    {
        $cotizacion = Cotizacion::with(['productos', 'cliente'])->findOrFail($id);

        if (Auth::user()->role_id == 3 && $cotizacion->user_id != Auth::id()) {
            return redirect()->route('cotizaciones.index')->with('error', 'No tienes permiso para editar esta cotización.');
        }
        $productos  = Producto::all();
        $clientes   = Cliente::all();

        $tipos = ['BCV', '24H', '5D', '15D', '30D', 'VERDADERA'];
        $tasas = [];

        foreach ($tipos as $tipo) {
            $tasas[$tipo] = Tasa::ultimaPorTipo($tipo) ?? 0;
        }

        $dolarActual = $tasas['BCV'] ?? 0;

        return view('admin.cotizaciones.edit', compact(
            'cotizacion',
            'productos',
            'clientes',
            'tasas',
            'dolarActual'
        ));
    }

    // ================== UPDATE ==================
    public function update(Request $request, $id)
    {
        // Normalizar datos de nuevo cliente si vienen en el request
        if ($request->cliente_id === 'nuevo' && $request->has('nuevo_cliente')) {
            $nuevo_btn = $request->nuevo_cliente;
            
            // Normalizar teléfono
            if (isset($nuevo_btn['telefono'])) {
                $rawPhone = preg_replace('/[^0-9]/', '', $nuevo_btn['telefono']);
                if (strlen($rawPhone) >= 10) {
                    $nuevo_btn['telefono'] = substr($rawPhone, 0, 4) . '-' . substr($rawPhone, 4, 7);
                }
            }
            
            // Normalizar Cédula (quitar guion por si acaso)
            if (isset($nuevo_btn['cedula'])) {
                $nuevo_btn['cedula'] = preg_replace('/[^a-zA-Z0-9]/', '', $nuevo_btn['cedula']);
            }
            
            $request->merge(['nuevo_cliente' => $nuevo_btn]);
        }

        $request->validate([
            'cliente_id'            => 'required',
            'nuevo_cliente.nombre'  => 'required_if:cliente_id,nuevo',
            'nuevo_cliente.telefono' => 'required_if:cliente_id,nuevo|nullable|unique:clientes,telefono',
            'nuevo_cliente.cedula'   => 'required_if:cliente_id,nuevo|nullable|unique:clientes,cedula',
            'moneda_base'           => 'required|in:usd,bs',
            'tipo_tasa'             => 'required|in:BCV,24H,5D,15D,30D,VERDADERA',
            'productos'             => 'required|array|min:1',
            'productos.*.id'         => 'required|exists:productos,id',
            'productos.*.cantidad'   => 'required|integer|min:1',
            'descuento_valor'        => 'nullable|numeric|min:0',
            'descuento_tipo'         => 'nullable|in:porcentaje,monto',
            'no_grabadas'            => 'nullable|numeric|min:0',
        ], [
            'nuevo_cliente.telefono.unique' => '⚠️ Este NÚMERO DE TELÉFONO ya está registrado en otro cliente.',
            'nuevo_cliente.cedula.unique'   => '⚠️ Esta CÉDULA/RIF ya está registrado en otro cliente.',
        ]);

        $cotizacion = Cotizacion::findOrFail($id);

        if (Auth::user()->role_id == 3 && $cotizacion->user_id != Auth::id()) {
            return redirect()->route('cotizaciones.index')->with('error', 'No tienes permiso para editar esta cotización.');
        }

        $moneda     = $request->moneda_base;
        $tipoTasa   = $request->tipo_tasa;
        $tasa       = Tasa::ultimaPorTipo($tipoTasa) ?: 1;
        // Para cotizaciones USD: la tasa guardada como 'verdadera' es la BCV (mismo que $tasa cuando tipo=BCV)
        // Para cotizaciones Bs: la tasa verdadera sigue siendo VERDADERA
        $tasaVerdadera = ($moneda === 'usd')
            ? $tasa
            : (Tasa::ultimaPorTipo('VERDADERA') ?: 1);

        DB::transaction(function () use ($request, $cotizacion, $moneda, $tipoTasa, $tasa, $tasaVerdadera) {

            $cliente = $request->cliente_id === 'nuevo'
                ? Cliente::create($request->nuevo_cliente ?? [])
                : Cliente::findOrFail($request->cliente_id);

            $cotizacion->update([
                'cliente_id'       => $cliente->id,
                'cliente_nombre'   => $cliente->nombre,
                'cliente_email'    => $cliente->email,
                'cliente_telefono' => $cliente->telefono,
                'cliente_cedula'   => $cliente->cedula,
                'cliente_estado'   => $cliente->estado,
                'cliente_ubicacion' => $cliente->ubicacion,
                'moneda_base'      => $moneda,
                'tipo_tasa'        => $tipoTasa,
                'tasa_valor'       => $tasa,
                'tasa_verdadera_valor' => $tasaVerdadera,
                'comentarios'      => $request->comentarios,
                'descuento'        => $request->descuento_valor ?? 0,
                'descuento_tipo'    => $request->descuento_tipo ?? 'monto',
                'no_grabadas'      => $request->no_grabadas ?? 0,
            ]);

            // Limpiar productos anteriores para sincronizar
            $cotizacion->productos()->detach();

            $subtotalBase = 0;

            foreach ($request->productos as $index => $item) {
                $producto = Producto::findOrFail($item['id']);
                $cantidad = (int) $item['cantidad'];

                $precioUsd = $producto->precio_usd ?: $producto->precio;
                $precioBs  = round($precioUsd * $tasa, 2);

                if ($moneda === 'usd') {
                    $subtotalUsd = round($precioUsd * $cantidad, 2);
                    $subtotalBs  = round($subtotalUsd * $tasa, 2);
                    $subtotalBase += $subtotalUsd;
                } else {
                    $subtotalBs  = round($precioBs * $cantidad, 2);
                    $precioUsd   = round($precioBs / $tasaVerdadera, 2);
                    $subtotalUsd = round($subtotalBs / $tasaVerdadera, 2);
                    $subtotalBase += $subtotalBs;
                }

                $cotizacion->productos()->attach($producto->id, [
                    'item_numero'         => $item['item_numero'] ?? ($index + 1),
                    'cantidad'            => $cantidad,
                    'precio_unitario_usd' => $precioUsd,
                    'subtotal_usd'        => $subtotalUsd,
                    'precio_unitario_bs'  => $precioBs,
                    'subtotal_bs'         => $subtotalBs,
                ]);
            }

            $subtotalBase = round($subtotalBase, 2);

            // DESCUENTO
            $descuentoValor = (float) $cotizacion->descuento;
            $descuentoBase = $cotizacion->descuento_tipo === 'porcentaje'
                ? $subtotalBase * ($descuentoValor / 100)
                : $descuentoValor;

            $descuentoBase = round($descuentoBase, 2);
            $baseImponible = max($subtotalBase - $descuentoBase, 0);
            $iva = round($baseImponible * 0.16, 2);
            $noGrabadasUsd = (float)$cotizacion->no_grabadas;
            $noGrabadasBs  = round($noGrabadasUsd * $tasa, 2);

            $noGrabadasBase = ($moneda === 'usd') ? $noGrabadasUsd : $noGrabadasBs;

            $totalBase = round($baseImponible + $iva + $noGrabadasBase, 2);

            if ($moneda === 'usd') {
                $totalUsd = $totalBase;
                $totalBs  = round($totalUsd * $tasa, 2);
                $subtotalUsd = $subtotalBase;
                $subtotalBs  = round($subtotalUsd * $tasa, 2);
            } else {
                $totalBs  = $totalBase;
                $totalUsd = round($totalBs / $tasaVerdadera, 2);
                $subtotalBs  = $subtotalBase;
                $subtotalUsd = round($subtotalBs / $tasaVerdadera, 2);
            }

            $cotizacion->update([
                'subtotal_usd' => $subtotalUsd,
                'subtotal_bs'  => $subtotalBs,
                'descuento_usd' => round($descuentoBase / (strtolower($moneda) === 'usd' ? 1 : $tasaVerdadera), 2),
                'descuento_bs'  => round($descuentoBase * (strtolower($moneda) === 'bs' ? 1 : $tasa), 2),
                'base_imponible_usd' => round($baseImponible / (strtolower($moneda) === 'usd' ? 1 : $tasaVerdadera), 2),
                'base_imponible_bs'  => round($baseImponible * (strtolower($moneda) === 'bs' ? 1 : $tasa), 2),
                'iva_usd' => round($iva / (strtolower($moneda) === 'usd' ? 1 : $tasaVerdadera), 2),
                'iva_bs'  => round($iva * (strtolower($moneda) === 'bs' ? 1 : $tasa), 2),
                'total_usd' => $totalUsd,
                'total_bs'  => $totalBs,
            ]);
        });

        $action = $request->input('action', 'guardar');

        if ($action === 'guardar_pdf') {
            return $this->exportarPdf($cotizacion->id);
        }

        return redirect()
            ->route('cotizaciones.pendientes')
            ->with('success','Cotización actualizada correctamente.');
    }
}
