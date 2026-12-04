<?php

namespace App\Imports;

use App\Models\Producto;
use App\Models\Categoria;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Str;

class ProductosImport implements ToModel, WithHeadingRow
{
    // Contador para códigos vacíos
    private static int $naCounter = 1;

    public function model(array $row)
    {
        // Normalizar código
        $codigo = trim($row['codigo'] ?? '');

        if ($codigo === '') {
            $codigo = 'N/A-' . self::$naCounter++;
        }

        // --- GESTIÓN DE CATEGORÍA ---
        $nombreGrupo = trim($row['grupo'] ?? 'Sin Categoría');
        $categoriaId = null;

        if ($nombreGrupo) {
            $categoria = Categoria::firstOrCreate(
                ['nombre' => $nombreGrupo],
                ['slug' => Str::slug($nombreGrupo)]
            );
            $categoriaId = $categoria->id;
        }

        // Mapeo flexible para subgrupos (soporta sub_grupo_1 o grupo_1)
        $subGrupo1 = trim($row['sub_grupo_1'] ?? $row['grupo_1'] ?? null);

        return new Producto([
            // ===== DATOS DEL EXCEL =====
            'codigo'      => $codigo,
            'nombre'      => trim($row['nombre'] ?? 'N/A'),
            'grupo'       => $nombreGrupo,
            'sub_grupo_1' => $subGrupo1,
            'precio'      => is_numeric($row['precio'] ?? null) ? $row['precio'] : 0,

            // ===== CAMPOS DERIVADOS / SISTEMA =====
            'categoria_id' => $categoriaId,
            'precio_usd'   => is_numeric($row['precio'] ?? null) ? $row['precio'] : 0,
            'precio_bs'    => 0,
            'cantidad'     => 10, // Stock por defecto para que sea funcional
            'costo'        => 0,
            'rin'          => null,
            'sku'          => null,
            'activo'       => true,
            'modelo'       => $subGrupo1, // Usar subgrupo 1 como modelo por defecto
            'cex'          => null,
        ]);
    }
}


