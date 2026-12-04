<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tasa;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TasaController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->user()->role_id == 3) {
                return redirect()->route('admin.dashboard')->with('error', 'No tienes permiso para acceder a esta sección.');
            }
            return $next($request);
        });
    }

    /**
     * Mostrar las tasas
     */
    public function index()
    {
        $tipos = ['BASE', '24H', '5D', '15D', '30D', 'VERDADERA'];
        $tasas = [];

        // Obtener BASE primero
        $baseTasa = Tasa::where('tipo', 'BASE')->where('activa', true)->latest('fecha')->first();
        $base = $baseTasa?->tasa_base ?? 0;

        foreach ($tipos as $tipo) {
            $tasa = Tasa::where('tipo', $tipo)
                        ->where('activa', true)
                        ->latest('fecha')
                        ->first();

            if ($tasa && in_array($tipo, ['24H','5D','15D','30D'])) {
                $campoPorcentaje = 'porcentaje_' . strtolower($tipo);

                // valor calculado: BASE × porcentaje / 100
                $tasa->valor_calculado = round($base * ($tasa->$campoPorcentaje / 100), 4);

                // porcentaje exacto ingresado
                $tasa->porcentaje_real = $tasa->$campoPorcentaje;
            }

            $tasas[$tipo] = $tasa;
        }

        return view('admin.tasa.index', compact('tasas'));
    }

    /**
     * Actualizar las tasas en bloque
     */
    public function actualizar(Request $request)
    {
        $request->validate([
            'tasas'                 => 'required|array',
            'tasas.BASE'            => 'required|numeric|min:0',
            'tasas.porcentaje_24H'  => 'required|numeric|min:0',
            'tasas.porcentaje_5D'   => 'required|numeric|min:0',
            'tasas.porcentaje_15D'  => 'required|numeric|min:0',
            'tasas.porcentaje_30D'  => 'required|numeric|min:0',
            'tasas.VERDADERA'       => 'nullable|numeric|min:0',
        ]);

        $hoy = Carbon::today();

        DB::transaction(function () use ($request, $hoy) {

            // =====================
            // 1️⃣ BASE
            // =====================
            $base = Tasa::where('tipo', 'BASE')->where('activa', true)->latest('fecha')->first();
            $datosBase = [
                'tasa_base'      => $request->tasas['BASE'],
                'usd_to_bs'      => $request->tasas['BASE'], // valor exacto
                'porcentaje_24h' => $request->tasas['porcentaje_24H'],
                'porcentaje_5d'  => $request->tasas['porcentaje_5D'],
                'porcentaje_15d' => $request->tasas['porcentaje_15D'],
                'porcentaje_30d' => $request->tasas['porcentaje_30D'],
                'fecha'          => $hoy,
                'activa'         => true,
            ];

            if ($base) {
                $base->update($datosBase);
            } else {
                Tasa::where('tipo', 'BASE')->where('activa', true)->update(['activa' => false]);
                $base = Tasa::create(array_merge($datosBase, ['tipo' => 'BASE']));
            }

            $baseValue = $request->tasas['BASE'];

            // =====================
            // 2️⃣ Plazos derivados de BASE
            // =====================
            $plazos = ['24H', '5D', '15D', '30D'];
            foreach ($plazos as $plazo) {
                $campoPorcentaje = 'porcentaje_' . strtolower($plazo);
                $porcentaje = $request->tasas['porcentaje_'.$plazo];

                // valor calculado correcto
                $valorCalculado = round($baseValue * ($porcentaje / 100), 4);

                $tasaPlazo = Tasa::where('tipo', $plazo)->where('activa', true)->latest('fecha')->first();

                $datosPlazo = [
                    'usd_to_bs'       => $valorCalculado,
                    'activa'          => true,
                    'fecha'           => $hoy,
                    $campoPorcentaje  => $porcentaje,
                ];

                if ($tasaPlazo) {
                    $tasaPlazo->update($datosPlazo);
                } else {
                    Tasa::create(array_merge(['tipo' => $plazo], $datosPlazo));
                }
            }

            // =====================
            // 3️⃣ VERDADERA (BCV)
            // =====================
            if (isset($request->tasas['VERDADERA'])) {
                $verdadera = Tasa::where('tipo', 'VERDADERA')->where('activa', true)->latest('fecha')->first();
                $datosVerdadera = [
                    'usd_to_bs' => $request->tasas['VERDADERA'],
                    'activa'    => true,
                    'fecha'     => $hoy,
                ];

                if ($verdadera) {
                    $verdadera->update($datosVerdadera);
                } else {
                    Tasa::where('tipo', 'VERDADERA')->where('activa', true)->update(['activa' => false]);
                    Tasa::create(array_merge(['tipo' => 'VERDADERA'], $datosVerdadera));
                }
            }

        });

        return redirect()
            ->route('admin.tasa.index')
            ->with('success', 'Tasas actualizadas correctamente.');
    }
}
