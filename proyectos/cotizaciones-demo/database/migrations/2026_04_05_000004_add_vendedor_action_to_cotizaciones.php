<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cotizaciones', function (Blueprint $table) {
            $table->timestamp('aprobado_rechazado_at')->nullable()->after('aprobador_id');
            $table->string('accion_por_rol')->nullable()->after('aprobado_rechazado_at'); // 'admin' o 'vendedor'
        });
    }

    public function down(): void
    {
        Schema::table('cotizaciones', function (Blueprint $table) {
            $table->dropColumn(['aprobado_rechazado_at', 'accion_por_rol']);
        });
    }
};
