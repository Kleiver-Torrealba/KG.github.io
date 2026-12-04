<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cotizaciones', function (Blueprint $table) {
            $table->id();
            
            // 🔹 Vendedor que creó la cotización
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // 🔹 Información del cliente (snapshot)
            $table->string('cliente_nombre');
            $table->string('cliente_email')->nullable();

            // 🔹 Moneda base seleccionada en el formulario
            $table->enum('moneda_base', ['usd', 'bs'])
                  ->default('usd')
                  ->comment('Moneda en la que se creó la cotización');

            // 🔹 Estado de la cotización
            $table->enum('estado', [
                'borrador',
                'pendiente',
                'aprobada',
                'rechazada',
                'vencida'
            ])->default('borrador');

            // 🔹 Totales
            $table->decimal('total_usd', 12, 2)->default(0);
            $table->decimal('total_bs', 14, 2)->default(0);

            // 🔹 Comentarios opcionales
            $table->text('comentarios')->nullable();

            // 🔹 Usuario aprobador (opcional)
            $table->foreignId('aprobador_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();

            // 🔹 Índices
            $table->index('estado');
            $table->index('user_id');
            $table->index('moneda_base');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cotizaciones');
    }
};
