<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasas', function (Blueprint $table) {
            $table->id();
            $table->decimal('usd_to_bs', 18, 6); // más precisión
            $table->date('fecha');
            $table->timestamps();

            $table->unique('fecha'); // evita duplicados
            $table->index('fecha');  // búsqueda rápida
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasas');
    }
};

