<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('backups', function (Blueprint $table) {
            $table->id();
            $table->string('tabla');           // nombre de la tabla respaldada
            $table->string('accion');          // created, updated, deleted
            $table->unsignedBigInteger('registro_id')->nullable();
            $table->longText('datos');         // JSON del registro
            $table->unsignedBigInteger('autor_id')->nullable(); // quién hizo el cambio
            $table->string('autor_nombre')->nullable();
            $table->timestamps();

            $table->index('tabla',       'idx_backups_tabla');
            $table->index('accion',      'idx_backups_accion');
            $table->index('registro_id', 'idx_backups_registro_id');
            $table->index('created_at',  'idx_backups_created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('backups');
    }
};
