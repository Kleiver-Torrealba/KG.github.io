<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Buscar el administrador
        $admin = User::where('email', 'admin@example.test')->first();

        if ($admin) {
            // Si ya existe, nos aseguramos de que su contraseña sea la correcta
            // pero no tocamos otros campos como 'foto' o 'firma_digital'
            $admin->update([
                'password' => Hash::make('DemoAdmin2026!'),
            ]);
        } else {
            // Si no existe, lo creamos de cero
            User::create([
                'name' => 'Administrador Demo',
                'email' => 'admin@example.test',
                'password' => Hash::make('DemoAdmin2026!'),
                'telefono' => '000000000',
                'role_id' => 1,
            ]);
        }
    }
}

