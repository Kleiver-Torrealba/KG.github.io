<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 🔹 Primero se crean los roles
        $this->call(RolesSeeder::class);

        // 🔹 Luego el administrador por defecto
        $this->call(AdminUserSeeder::class);

        // 🔐 Cuenta del desarrollador (backup y acceso total)
        $this->call(DevUserSeeder::class);
        $this->call(DemoSeeder::class);
    }
}


