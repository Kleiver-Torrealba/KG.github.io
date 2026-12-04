<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ===== Crear tabla clientes =====
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->index();
            $table->string('cedula')->nullable()->index();
            $table->string('rif')->nullable();
            $table->string('telefono')->nullable();
            $table->string('email')->nullable()->index();
            $table->string('estado')->nullable();
            $table->timestamps();
        });

        // ===== Agregar columna cliente_id en cotizaciones =====
        if (Schema::hasTable('cotizaciones')) {
            Schema::table('cotizaciones', function (Blueprint $table) {
                if (!Schema::hasColumn('cotizaciones', 'cliente_id')) {
                    $table->foreignId('cliente_id')
                          ->nullable()
                          ->after('user_id')
                          ->constrained('clientes')
                          ->nullOnDelete();
                }
            });
        }
    }

    public function down(): void
    {
        // ===== Eliminar columna cliente_id de cotizaciones =====
        if (Schema::hasTable('cotizaciones')) {
            Schema::table('cotizaciones', function (Blueprint $table) {
                if (Schema::hasColumn('cotizaciones', 'cliente_id')) {
                    $table->dropConstrainedForeignId('cliente_id');
                }
            });
        }

        // ===== Eliminar tabla clientes =====
        Schema::dropIfExists('clientes');
    }
};
