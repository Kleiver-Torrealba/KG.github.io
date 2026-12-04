<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('accion'); // ej: "Creó cotización", "Rechazó cotización"
            $table->json('detalles')->nullable(); // info adicional en JSON
            $table->timestamps();

            $table->index('user_id'); // búsqueda rápida por usuario
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logs');
    }
};
