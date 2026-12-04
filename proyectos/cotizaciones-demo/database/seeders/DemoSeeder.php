<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Tasa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            User::firstOrCreate(['email' => 'ventas@example.test'], [
                'name' => 'Ventas Demo',
                'password' => Hash::make('DemoVentas2026!'),
                'role_id' => 3,
                'numero_vendedor' => '000003',
            ]);

            Cliente::firstOrCreate(['cedula' => 'V-00000001'], [
                'nombre' => 'Cliente de ejemplo',
                'email' => 'cliente@example.test',
                'estado' => 'Distrito Capital',
                'ubicacion' => 'Dirección de demostración',
            ]);

            $categoria = Categoria::firstOrCreate(['slug' => 'equipos-demo'], ['nombre' => 'Equipos demo']);

            foreach (['DEMO-01' => ['Equipo portátil', 120], 'DEMO-02' => ['Kit de accesorios', 35]] as $codigo => [$nombre, $precio]) {
                Producto::firstOrCreate(['codigo' => $codigo], [
                    'nombre' => $nombre,
                    'precio' => $precio,
                    'precio_usd' => $precio,
                    'cantidad' => 10,
                    'categoria_id' => $categoria->id,
                ]);
            }

            $fecha = today()->toDateString();
            Tasa::firstOrCreate(['tipo' => 'BASE', 'fecha' => $fecha], [
                'usd_to_bs' => 100,
                'tasa_base' => 100,
                'porcentaje_24h' => 100,
                'porcentaje_5d' => 105,
                'porcentaje_15d' => 110,
                'porcentaje_30d' => 115,
            ]);
            foreach (['BCV' => 100, 'VERDADERA' => 100, '24H' => 100, '5D' => 105, '15D' => 110, '30D' => 115] as $tipo => $valor) {
                Tasa::firstOrCreate(['tipo' => $tipo, 'fecha' => $fecha], ['usd_to_bs' => $valor]);
            }
        });
    }
}
