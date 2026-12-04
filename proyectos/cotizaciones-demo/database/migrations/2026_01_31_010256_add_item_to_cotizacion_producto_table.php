<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cotizacion_producto', function (Blueprint $table) {
            // Agregar columna item
            $table->unsignedInteger('item')->default(1)->after('cantidad');
        });
    }

    public function down(): void
    {
        Schema::table('cotizacion_producto', function (Blueprint $table) {
            // Eliminar columna item en rollback
            $table->dropColumn('item');
        });
    }
};
