<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasas', function (Blueprint $table) {

            // ===========================
            // CAMPOS EXISTENTES
            // ===========================
            if (!Schema::hasColumn('tasas', 'tipo')) {
                $table->string('tipo')
                      ->after('id')
                      ->comment('BCV | 24H | 5D | 15D | 30D | VERDADERA | BASE');
            }

            if (!Schema::hasColumn('tasas', 'activa')) {
                $table->boolean('activa')
                      ->default(true)
                      ->after('fecha');
            }

            // ===========================
            // CAMPOS NUEVOS PARA BASE
            // ===========================
            if (!Schema::hasColumn('tasas', 'tasa_base')) {
                $table->decimal('tasa_base', 12, 6)
                      ->nullable()
                      ->after('usd_to_bs')
                      ->comment('Tasa base principal para calcular plazos');
            }

            if (!Schema::hasColumn('tasas', 'porcentaje_24h')) {
                $table->decimal('porcentaje_24h', 5, 2)
                      ->nullable()
                      ->after('tasa_base')
                      ->comment('Porcentaje derivado para 24H');
            }

            if (!Schema::hasColumn('tasas', 'porcentaje_5d')) {
                $table->decimal('porcentaje_5d', 5, 2)
                      ->nullable()
                      ->after('porcentaje_24h')
                      ->comment('Porcentaje derivado para 5D');
            }

            if (!Schema::hasColumn('tasas', 'porcentaje_15d')) {
                $table->decimal('porcentaje_15d', 5, 2)
                      ->nullable()
                      ->after('porcentaje_5d')
                      ->comment('Porcentaje derivado para 15D');
            }

            if (!Schema::hasColumn('tasas', 'porcentaje_30d')) {
                $table->decimal('porcentaje_30d', 5, 2)
                      ->nullable()
                      ->after('porcentaje_15d')
                      ->comment('Porcentaje derivado para 30D');
            }
        });

        // ===========================
        // ÍNDICES
        // ===========================
        Schema::table('tasas', function (Blueprint $table) {
            // Elimina índice antiguo si existe
            try {
                $table->dropUnique('tasas_fecha_unique');
            } catch (\Throwable $e) {
                // Si no existe, se ignora
            }

            // Nuevo índice único por fecha + tipo
            $table->unique(['fecha', 'tipo'], 'tasas_fecha_tipo_unique');
        });
    }

    public function down(): void
    {
        Schema::table('tasas', function (Blueprint $table) {

            // Eliminar índice nuevo
            $table->dropUnique('tasas_fecha_tipo_unique');

            // Restaurar índice antiguo
            $table->unique('fecha', 'tasas_fecha_unique');

            // Eliminar columnas nuevas de BASE
            if (Schema::hasColumn('tasas', 'tasa_base')) {
                $table->dropColumn('tasa_base');
            }

            if (Schema::hasColumn('tasas', 'porcentaje_24h')) {
                $table->dropColumn('porcentaje_24h');
            }

            if (Schema::hasColumn('tasas', 'porcentaje_5d')) {
                $table->dropColumn('porcentaje_5d');
            }

            if (Schema::hasColumn('tasas', 'porcentaje_15d')) {
                $table->dropColumn('porcentaje_15d');
            }

            if (Schema::hasColumn('tasas', 'porcentaje_30d')) {
                $table->dropColumn('porcentaje_30d');
            }

            // Eliminar columnas existentes si fueron agregadas por esta migration
            if (Schema::hasColumn('tasas', 'tipo')) {
                $table->dropColumn('tipo');
            }

            if (Schema::hasColumn('tasas', 'activa')) {
                $table->dropColumn('activa');
            }
        });
    }
};
