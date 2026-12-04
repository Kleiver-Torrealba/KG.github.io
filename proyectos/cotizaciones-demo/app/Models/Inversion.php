<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inversion extends Model
{
    protected $table = 'inversiones';

    protected $fillable = [
        'descripcion',
        'monto_usd',
        'monto_bs',
        'categoria',
        'fecha',
        'notas',
        'registrado_por',
    ];

    protected $casts = [
        'fecha'     => 'date',
        'monto_usd' => 'float',
        'monto_bs'  => 'float',
    ];

    public static $categorias = [
        'marketing'   => 'Marketing / Publicidad',
        'operaciones' => 'Operaciones',
        'nomina'      => 'Nómina / Personal',
        'equipo'      => 'Equipos / Tecnología',
        'logistica'   => 'Logística / Envíos',
        'otro'        => 'Otro',
    ];

    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }
}
