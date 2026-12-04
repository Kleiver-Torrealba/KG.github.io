<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Backup extends Model
{
    protected $table = 'backups';

    protected $fillable = [
        'tabla',
        'accion',
        'registro_id',
        'datos',
        'autor_id',
        'autor_nombre',
    ];

    protected $casts = [
        'datos' => 'array',
    ];

    /**
     * Guardar un snapshot de cualquier modelo
     */
    public static function snapshot(Model $model, string $accion, ?int $autorId = null, ?string $autorNombre = null): void
    {
        static::create([
            'tabla'        => $model->getTable(),
            'accion'       => $accion,
            'registro_id'  => $model->id,
            'datos'        => $model->toArray(),
            'autor_id'     => $autorId,
            'autor_nombre' => $autorNombre,
        ]);
    }
}
