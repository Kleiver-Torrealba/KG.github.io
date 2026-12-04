<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tasa extends Model
{
    use HasFactory;

    protected $table = 'tasas';

    /**
     * Campos asignables
     */
    protected $fillable = [
        'usd_to_bs',       // Para VERDADERA o cualquier tasa directa
        'tasa_base',       // Tasa BASE
        'porcentaje_24h',  // Porcentaje para 24H
        'porcentaje_5d',   // Porcentaje para 5D
        'porcentaje_15d',  // Porcentaje para 15D
        'porcentaje_30d',  // Porcentaje para 30D
        'fecha',
        'tipo',            // BCV | 24H | 5D | 15D | 30D | VERDADERA | BASE
        'activa',
    ];

    /**
     * Tipos de datos
     */
    protected $casts = [
        'fecha'           => 'date',
        'activa'          => 'boolean',
        'usd_to_bs'       => 'decimal:6',
        'tasa_base'       => 'decimal:6',
        'porcentaje_24h'  => 'decimal:4',
        'porcentaje_5d'   => 'decimal:4',
        'porcentaje_15d'  => 'decimal:4',
        'porcentaje_30d'  => 'decimal:4',
    ];

    /* ================= SCOPES ================= */

    // Solo tasas activas
    public function scopeActiva($query)
    {
        return $query->where('activa', true);
    }

    // Obtener tasa por tipo
    public function scopeTipo($query, string $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    /* ================= MÉTODOS ================= */

    /**
     * Última tasa activa por tipo
     */
    public static function ultimaPorTipo(string $tipo)
    {
        $tasa = self::where('tipo', $tipo)
                    ->where('activa', true)
                    ->orderByDesc('fecha')
                    ->first();

        return $tasa ? (float) $tasa->usd_to_bs : null;
    }

    /**
     * Última tasa BASE activa
     */
    public static function ultimaBase()
    {
        return self::where('tipo', 'BASE')
                    ->where('activa', true)
                    ->orderByDesc('fecha')
                    ->first();
    }

    /**
     * Calcular tasa final de un plazo usando BASE x porcentaje
     * ⚠️ VERDADERA devuelve usd_to_bs directamente
     */
    public static function calcularPorPlazo(string $plazo): ?float
    {
        if ($plazo === 'VERDADERA') {
            return self::ultimaPorTipo('VERDADERA');
        }

        $base = self::ultimaBase();
        if (!$base) return null;

        $porcentaje = match ($plazo) {
            '24H'  => $base->porcentaje_24h,
            '5D'   => $base->porcentaje_5d,
            '15D'  => $base->porcentaje_15d,
            '30D'  => $base->porcentaje_30d,
            default => null,
        };

        return $porcentaje ? round($base->tasa_base * ($porcentaje / 100), 6) : null;
    }
}
