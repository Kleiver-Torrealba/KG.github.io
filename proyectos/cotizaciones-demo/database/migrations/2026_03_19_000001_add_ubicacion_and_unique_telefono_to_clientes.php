<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            // Agregar campo ubicacion completa (texto libre) si no existe
            if (!Schema::hasColumn('clientes', 'ubicacion')) {
                $table->text('ubicacion')->nullable()->after('estado');
            }
        });

        // Agregar índice único en telefono solo si no existe ya
        try {
            Schema::table('clientes', function (Blueprint $table) {
                $table->unique('telefono', 'clientes_telefono_unique');
            });
        } catch (\Exception $e) {
            // ya existe el índice, ignorar
        }
    }

    public function down(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            try {
                $table->dropUnique('clientes_telefono_unique');
            } catch (\Exception $e) {}

            if (Schema::hasColumn('clientes', 'ubicacion')) {
                $table->dropColumn('ubicacion');
            }
        });
    }
};
