<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cotizaciones', function (Blueprint $table) {
            $table->index('estado',      'idx_cotizaciones_estado');
            $table->index('user_id',     'idx_cotizaciones_user_id');
            $table->index('created_at',  'idx_cotizaciones_created_at');
            $table->index('aprobador_id','idx_cotizaciones_aprobador_id');
        });

        Schema::table('cotizacion_producto', function (Blueprint $table) {
            $table->index('cotizacion_id', 'idx_cot_prod_cotizacion_id');
        });
    }

    public function down(): void
    {
        Schema::table('cotizaciones', function (Blueprint $table) {
            $table->dropIndex('idx_cotizaciones_estado');
            $table->dropIndex('idx_cotizaciones_user_id');
            $table->dropIndex('idx_cotizaciones_created_at');
            $table->dropIndex('idx_cotizaciones_aprobador_id');
        });

        Schema::table('cotizacion_producto', function (Blueprint $table) {
            $table->dropIndex('idx_cot_prod_cotizacion_id');
        });
    }
};
