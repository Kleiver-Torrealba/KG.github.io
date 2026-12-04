<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cotizaciones', function (Blueprint $table) {
            // Agregar cliente_id solo si no existe
            if (!Schema::hasColumn('cotizaciones', 'cliente_id')) {
                $table->foreignId('cliente_id')
                      ->nullable()
                      ->after('user_id')
                      ->constrained('clientes')
                      ->nullOnDelete();
            }

            if (!Schema::hasColumn('cotizaciones', 'cliente_nombre')) {
                $table->string('cliente_nombre')->nullable();
            }

            if (!Schema::hasColumn('cotizaciones', 'cliente_email')) {
                $table->string('cliente_email')->nullable();
            }

            if (!Schema::hasColumn('cotizaciones', 'cliente_telefono')) {
                $table->string('cliente_telefono')->nullable();
            }

            if (!Schema::hasColumn('cotizaciones', 'cliente_cedula')) {
                $table->string('cliente_cedula')->nullable();
            }

            if (!Schema::hasColumn('cotizaciones', 'cliente_estado')) {
                $table->string('cliente_estado')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('cotizaciones', function (Blueprint $table) {
            if (Schema::hasColumn('cotizaciones', 'cliente_id')) {
                $table->dropConstrainedForeignId('cliente_id');
            }

            $columns = [
                'cliente_nombre',
                'cliente_email',
                'cliente_telefono',
                'cliente_cedula',
                'cliente_estado',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('cotizaciones', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
