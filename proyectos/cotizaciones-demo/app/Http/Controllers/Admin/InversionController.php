<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inversion;
use App\Models\Tasa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InversionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:1,99');
    }

    public function index()
    {
        $inversiones = Inversion::with('registradoPor')
            ->orderByDesc('fecha')
            ->paginate(25);

        $totalUsd = Inversion::sum('monto_usd');
        $totalBs  = Inversion::sum('monto_bs');

        $porCategoria = Inversion::selectRaw('categoria, SUM(monto_usd) as total')
            ->groupBy('categoria')
            ->orderByDesc('total')
            ->get();

        $categorias = Inversion::$categorias;

        return view('admin.inversiones.index', compact(
            'inversiones',
            'totalUsd',
            'totalBs',
            'porCategoria',
            'categorias'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
            'monto_usd'   => 'required|numeric|min:0',
            'categoria'   => 'required|string',
            'fecha'       => 'required|date',
            'notas'       => 'nullable|string|max:1000',
        ]);

        $tasa = Tasa::ultimaPorTipo('BCV') ?? 1;

        Inversion::create([
            'descripcion'    => $request->descripcion,
            'monto_usd'      => $request->monto_usd,
            'monto_bs'       => round($request->monto_usd * $tasa, 2),
            'categoria'      => $request->categoria,
            'fecha'          => $request->fecha,
            'notas'          => $request->notas,
            'registrado_por' => Auth::id(),
        ]);

        return redirect()->route('admin.inversiones.index')
            ->with('success', '✅ Inversión registrada correctamente.');
    }

    public function destroy(Inversion $inversion)
    {
        $inversion->delete();
        return redirect()->route('admin.inversiones.index')
            ->with('success', 'Inversión eliminada.');
    }
}
