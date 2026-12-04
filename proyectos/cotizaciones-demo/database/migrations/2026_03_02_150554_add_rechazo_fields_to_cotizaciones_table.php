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
        Schema::table('cotizaciones', function (Blueprint $table) {

            // Motivo principal del rechazo
            $table->string('motivo_rechazo')->nullable()->after('estado');

            // Producto que influyó en el rechazo (opcional)
            $table->string('producto_rechazo')->nullable()->after('motivo_rechazo');

            // Comentario o detalle adicional
            $table->text('detalle_rechazo')->nullable()->after('producto_rechazo');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cotizaciones', function (Blueprint $table) {

            $table->dropColumn([
                'motivo_rechazo',
                'producto_rechazo',
                'detalle_rechazo'
            ]);

        });
    }
};