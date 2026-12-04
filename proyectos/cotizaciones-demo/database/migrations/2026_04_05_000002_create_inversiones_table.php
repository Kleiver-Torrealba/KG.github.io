<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inversiones', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion');
            $table->decimal('monto_usd', 12, 2)->default(0);
            $table->decimal('monto_bs', 12, 2)->default(0);
            $table->string('categoria')->default('general'); // marketing, operaciones, nomina, equipo, otro
            $table->date('fecha');
            $table->text('notas')->nullable();
            $table->unsignedBigInteger('registrado_por')->nullable();
            $table->timestamps();

            $table->foreign('registrado_por')->references('id')->on('users')->onDelete('set null');
            $table->index('fecha', 'idx_inversiones_fecha');
            $table->index('categoria', 'idx_inversiones_categoria');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inversiones');
    }
};
