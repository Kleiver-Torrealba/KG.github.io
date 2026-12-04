<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'codigo',
        'sku',
        'grupo',
        'sub_grupo_1',
        'sub_grupo_2',
        'cantidad',
        'costo',
        'modelo',
        'precio',
        'rin',
        'precio_usd',
        'precio_bs',
        'activo',
        'cex',
        'categoria_id',
        'imagen'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function cotizaciones()
    {
        return $this->belongsToMany(Cotizacion::class, 'cotizacion_producto')
                    ->withPivot(
                        'item_numero',
                        'cantidad',
                        'precio_unitario_usd',
                        'subtotal_usd',
                        'precio_unitario_bs',
                        'subtotal_bs'
                    )
                    ->withTimestamps();
    }
}
