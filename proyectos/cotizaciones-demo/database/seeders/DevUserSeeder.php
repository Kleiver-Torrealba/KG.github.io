<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DevUserSeeder extends Seeder
{
    public function run(): void
    {
        // Agregar rol de desarrollador si no existe
        DB::table('roles')->updateOrInsert(
            ['id' => 99],
            [
                'id'         => 99,
                'nombre'     => 'Desarrollador',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Crear (o actualizar) cuenta del desarrollador
        DB::table('users')->updateOrInsert(
            ['email' => 'soporte@example.test'],
            [
                'name'            => 'Soporte Demo',
                'email'           => 'soporte@example.test',
                'password'        => Hash::make('DemoSoporte2026!'),
                'role_id'         => 99,
                'numero_vendedor' => '000099',
                'email_verified_at' => now(),
                'created_at'      => now(),
                'updated_at'      => now(),
            ]
        );
    }
}
