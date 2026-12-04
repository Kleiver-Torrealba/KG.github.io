<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Datos principales (Excel)
            |--------------------------------------------------------------------------
            */
            $table->string('codigo')->nullable()->index();
            $table->string('nombre')->index();
            $table->string('grupo')->nullable()->index();

            // Subgrupos reales del Excel
            $table->string('sub_grupo_1')->nullable()->index();
            $table->string('sub_grupo_2')->nullable()->index();

            $table->decimal('precio', 12, 2)->default(0);

            /*
            |--------------------------------------------------------------------------
            | Datos de inventario / sistema
            |--------------------------------------------------------------------------
            */
            $table->integer('cantidad')->default(0);
            $table->decimal('costo', 12, 2)->default(0);

            /*
            |--------------------------------------------------------------------------
            | Campos auxiliares (compatibilidad futura)
            |--------------------------------------------------------------------------
            */
            $table->string('sku')->nullable()->index();
            $table->string('modelo')->nullable()->index();
            $table->string('rin')->nullable()->index();
            $table->string('cex')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Precios calculados
            |--------------------------------------------------------------------------
            */
            $table->decimal('precio_usd', 12, 2)->default(0);
            $table->decimal('precio_bs', 12, 2)->default(0);

            /*
            |--------------------------------------------------------------------------
            | Estado
            |--------------------------------------------------------------------------
            */
            $table->boolean('activo')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
