<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cotizaciones', function (Blueprint $table) {
            $table->string('tipo_tasa')->nullable();
            $table->float('subtotal_usd')->default(0);
            $table->float('subtotal_bs')->default(0);
            $table->float('descuento_usd')->default(0);
            $table->float('descuento_bs')->default(0);
            $table->float('base_imponible_usd')->default(0);
            $table->float('base_imponible_bs')->default(0);
            $table->float('iva_usd')->default(0);
            $table->float('iva_bs')->default(0);
            $table->float('no_grabadas')->default(0);
            $table->float('descuento')->default(0);
            $table->string('descuento_tipo')->default('monto');
        });
    }

    public function down(): void
    {
        Schema::table('cotizaciones', function (Blueprint $table) {
            $table->dropColumn([
                'tipo_tasa',
                'subtotal_usd',
                'subtotal_bs',
                'descuento_usd',
                'descuento_bs',
                'base_imponible_usd',
                'base_imponible_bs',
                'iva_usd',
                'iva_bs',
                'no_grabadas',
                'descuento',
                'descuento_tipo',
            ]);
        });
    }
};
