<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Backup;
use App\Imports\ProductosImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProductoController extends Controller
{
    // 📌 Mostrar lista de productos
    public function index()
    {
        $productos = Producto::with('categoria')->orderBy('id', 'desc')->get();
        $categorias = Categoria::all();
        return view('admin.productos.index', compact('productos', 'categorias'));
    }

    // 📌 Formulario de creación manual (solo admin)
    public function create()
    {
        if (Auth::user()->role_id == 3) {
            return redirect()->route('admin.productos.index')
                ->with('error', '⛔ Los vendedores no pueden agregar productos.');
        }
        $categorias = Categoria::all();
        return view('admin.productos.create', compact('categorias'));
    }

    // 📌 Guardar nuevo producto (solo admin)
    public function store(Request $request)
    {
        if (Auth::user()->role_id == 3) {
            return redirect()->route('admin.productos.index')
                ->with('error', '⛔ Los vendedores no pueden agregar productos.');
        }
        $request->validate([
            'nombre'       => 'required|string|max:255',
            'cantidad'     => 'required|integer|min:0',
            'precio'       => 'required|numeric|min:0',
            'costo'        => 'nullable|numeric|min:0',
            'codigo'       => 'nullable|string|max:100',
            'sku'          => 'nullable|string|max:100',
            'modelo'       => 'nullable|string|max:100',
            'rin'          => 'nullable|string|max:50',
            'cex'          => 'nullable|string|max:100',
            'grupo'        => 'nullable|string|max:100',
            'sub_grupo_1'  => 'nullable|string|max:100',
            'sub_grupo_2'  => 'nullable|string|max:100',
            'categoria_id' => 'required|exists:categorias,id',
            'imagen'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'nombre.required'   => 'El nombre del producto es obligatorio.',
            'cantidad.required' => 'La cantidad en stock es obligatoria.',
            'precio.required'   => 'El precio de venta es obligatorio.',
            'precio.min'            => 'El precio no puede ser negativo.',
            'cantidad.min'          => 'La cantidad no puede ser negativa.',
            'categoria_id.required' => 'La categoría es obligatoria.',
            'categoria_id.exists'   => 'La categoría seleccionada no es válida.',
        ]);

        $imagenPath = null;
        if ($request->hasFile('imagen')) {
            $imagenPath = $request->file('imagen')->store('productos', 'public');
        }

        Producto::create([
            'nombre'      => $request->nombre,
            'codigo'      => $request->codigo,
            'sku'         => $request->sku,
            'grupo'       => $request->grupo,
            'sub_grupo_1' => $request->sub_grupo_1,
            'sub_grupo_2' => $request->sub_grupo_2,
            'cantidad'    => $request->cantidad,
            'costo'       => $request->costo ?? 0,
            'modelo'      => $request->modelo,
            'precio'      => $request->precio,
            'rin'         => $request->rin,
            'precio_usd'  => $request->precio ?? 0,
            'precio_bs'   => 0,
            'cex'         => $request->cex,
            'categoria_id' => $request->categoria_id,
            'activo'      => $request->has('activo') ? (bool)$request->activo : true,
            'imagen'      => $imagenPath,
        ]);

        return redirect()->route('admin.productos.index')->with('success', '✅ Producto registrado correctamente.');
    }

    // 📌 Formulario para importar (solo admin)
    public function importar()
    {
        if (Auth::user()->role_id == 3) {
            return redirect()->route('admin.productos.index')
                ->with('error', '⛔ Los vendedores no pueden importar productos.');
        }
        return view('admin.productos.importar');
    }

    // 📌 Descargar la plantilla Excel
    public function descargarPlantilla()
    {
        $export = new class implements \Maatwebsite\Excel\Concerns\FromArray {
            public function array(): array
            {
                return [
                    ['codigo', 'nombre', 'grupo', 'sub_grupo_1', 'sub_grupo_2', 'precio'],
                    ['PROD-001', 'Generador 10KVA', 'Generadores', 'Diesel', 'Trifásico', '3500.50'],
                    ['PROD-002', 'Panel Solar 550W', 'Energia Solar', 'Paneles', 'Monocristalino', '120.00'],
                    ['PROD-003', 'Reflector Industrial', 'Iluminacion', 'Reflectores', 'Exteriores', '45.00'],
                ];
            }
        };

        return \Maatwebsite\Excel\Facades\Excel::download($export, 'formato_plantilla_productos.xlsx');
    }

    // 📌 Procesar el archivo Excel (REEMPLAZA LA TABLA)
    public function procesarImport(Request $request)
    {
        $request->validate([
            'archivo' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        DB::beginTransaction();

        try {
            // 🧹 BORRAR TABLA COMPLETA
            Producto::truncate();

            // 📥 IMPORTAR EXCEL
            Excel::import(new ProductosImport, $request->file('archivo'));

            DB::commit();

            return redirect()
                ->route('admin.productos.index')
                ->with('success', 'Productos importados y tabla reemplazada correctamente');

        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->withErrors(['error' => 'Error al importar: ' . $e->getMessage()]);
        }
    }

    // 📌 Editar producto (solo admin)
    public function edit(Producto $producto)
    {
        if (Auth::user()->role_id == 3) {
            return redirect()->route('admin.productos.index')
                ->with('error', '⛔ Los vendedores no pueden editar productos.');
        }
        $categorias = Categoria::all();
        return view('admin.productos.edit', compact('producto', 'categorias'));
    }

    // 📌 Actualizar producto
    public function update(Request $request, Producto $producto)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'precio_usd' => 'nullable|numeric',
            'precio_bs' => 'nullable|numeric',
            'precio'       => 'nullable|numeric',
            'cantidad'     => 'nullable|integer',
            'categoria_id' => 'nullable|exists:categorias,id',
            'imagen'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->only([
            'grupo',
            'codigo',
            'nombre',
            'cantidad',
            'costo',
            'modelo',
            'precio',
            'rin',
            'sku',
            'precio_usd',
            'precio_bs',
            'sub_grupo_1',
            'sub_grupo_2',
            'cex',
            'categoria_id',
            'activo',
        ]);

        if ($request->hasFile('imagen')) {
            if ($producto->imagen) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($producto->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto->update($data);

        return redirect()
            ->route('admin.productos.index')
            ->with('success', 'Producto actualizado correctamente');
    }

    // 📌 Eliminar producto (solo admin)
    public function destroy(Producto $producto)
    {
        if (Auth::user()->role_id == 3) {
            return redirect()->route('admin.productos.index')
                ->with('error', '⛔ Los vendedores no pueden eliminar productos.');
        }
        Backup::snapshot($producto, 'deleted', Auth::id(), Auth::user()->name);
        $producto->delete();
        return redirect()->route('admin.productos.index')->with('success', 'Producto eliminado correctamente.');
    }
}
