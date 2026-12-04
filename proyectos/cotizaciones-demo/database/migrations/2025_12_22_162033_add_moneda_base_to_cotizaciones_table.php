<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Solo agrega la columna si no existe
        if (!Schema::hasColumn('cotizaciones', 'moneda_base')) {
            Schema::table('cotizaciones', function (Blueprint $table) {
                $table->string('moneda_base', 10)
                      ->default('usd')
                      ->after('cliente_email');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Solo elimina la columna si existe
        if (Schema::hasColumn('cotizaciones', 'moneda_base')) {
            Schema::table('cotizaciones', function (Blueprint $table) {
                $table->dropColumn('moneda_base');
            });
        }
    }
};

