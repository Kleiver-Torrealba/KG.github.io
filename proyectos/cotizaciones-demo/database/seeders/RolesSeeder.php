<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        // Evita duplicados si ya existen
        $roles = [
            ['id' => 1, 'nombre' => 'Admin General', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'nombre' => 'Admin Finanzas', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'nombre' => 'Vendedor', 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach ($roles as $rol) {
            DB::table('roles')->updateOrInsert(
                ['id' => $rol['id']],
                $rol
            );
        }
    }
}

