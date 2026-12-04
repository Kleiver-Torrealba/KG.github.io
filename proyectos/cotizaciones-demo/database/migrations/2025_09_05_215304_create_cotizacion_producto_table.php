<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cotizacion_producto', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cotizacion_id')
                  ->constrained('cotizaciones')
                  ->onDelete('cascade');
            $table->foreignId('producto_id')
                  ->constrained('productos')
                  ->onDelete('cascade');

            $table->integer('cantidad')->default(1);
            $table->decimal('precio_unitario_usd', 15, 2)->default(0);
            $table->decimal('subtotal_usd', 15, 2)->default(0);

            $table->decimal('precio_unitario_bs', 15, 2)->default(0);
            $table->decimal('subtotal_bs', 15, 2)->default(0);

            $table->timestamps();

            // Evitar duplicados
            $table->unique(['cotizacion_id', 'producto_id']);
            $table->index('cotizacion_id');
            $table->index('producto_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cotizacion_producto');
    }
};
