<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cotizacion extends Model
{
    use HasFactory;

    protected $table = 'cotizaciones';

    protected $fillable = [
        'user_id',
        'cliente_id',
        'cliente_nombre',
        'cliente_email',
        'cliente_telefono',
        'cliente_cedula',
        'cliente_estado',
        'cliente_ubicacion',
        'moneda_base',
        'tipo_tasa',
        'estado',
        'total_usd',
        'total_bs',
        'subtotal_usd',
        'subtotal_bs',
        'descuento',
        'descuento_tipo',
        'descuento_usd',
        'descuento_bs',
        'no_grabadas',
        'base_imponible_usd',
        'base_imponible_bs',
        'iva_usd',
        'iva_bs',
        'comentarios',
        'aprobador_id',
        'aprobado_rechazado_at',
        'accion_por_rol',
        'motivo_rechazo',
        'producto_rechazo',
        'detalle_rechazo',
        'tasa_valor',
        'tasa_verdadera_valor',
    ];
    
    // ================= ESTADOS =================
    public const ESTADO_BORRADOR   = 'borrador';
    public const ESTADO_PENDIENTE  = 'pendiente';
    public const ESTADO_APROBADA   = 'aprobada';
    public const ESTADO_RECHAZADA  = 'rechazada';
    public const ESTADO_VENCIDA    = 'vencida';


    public static $estados = [
        self::ESTADO_BORRADOR,
        self::ESTADO_PENDIENTE,
        self::ESTADO_APROBADA,
        self::ESTADO_RECHAZADA,
        self::ESTADO_VENCIDA,
    ];

    // ================= RELACIONES =================
    public function vendedor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function aprobador()
    {
        return $this->belongsTo(User::class, 'aprobador_id');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'cotizacion_producto')
            ->withPivot([
                'item_numero',
                'cantidad',
                'precio_unitario_usd',
                'subtotal_usd',
                'precio_unitario_bs',
                'subtotal_bs',
            ])
            ->withTimestamps();
    }

    // ================= HELPERS =================
    public function esPendiente(): bool
    {
        return strtolower($this->estado) === self::ESTADO_PENDIENTE;
    }

    public function esAprobada(): bool
    {
        return strtolower($this->estado) === self::ESTADO_APROBADA;
    }

    public function esRechazada(): bool
    {
        return strtolower($this->estado) === self::ESTADO_RECHAZADA;
    }

    public function esVencida(): bool
    {
        return strtolower($this->estado) === self::ESTADO_VENCIDA;
    }

    // ================= HELPERS TASA =================
    public function getTasaVerdaderaAttribute(): float
    {
        // Buscar la tasa VERDADERA grabada fijamente. Si no está (por compatibilidad o estar vieja), toma la actual.
        // Así congelamos el cálculo en el tiempo tal como pidió el usuario.
        return $this->tasa_verdadera_valor ?? \App\Models\Tasa::ultimaPorTipo('VERDADERA') ?? 1;
    }

    // ================= FORMATOS =================
    public function getTotalUsdFormattedAttribute(): string
    {
        return '$ ' . number_format($this->total_usd, 2);
    }

    public function getTotalBsFormattedAttribute(): string
    {
        return number_format($this->total_bs, 2) . ' Bs';
    }

    // ================= GETTERS INTELIGENTES =================
    public function getNombreClienteAttribute(): string
    {
        return $this->cliente->nombre
            ?? $this->cliente_nombre
            ?? 'N/A';
    }

    public function getEmailClienteAttribute(): string
    {
        return $this->cliente->email
            ?? $this->cliente_email
            ?? 'N/A';
    }

    public function getTelefonoClienteAttribute(): string
    {
        return $this->cliente->telefono
            ?? $this->cliente_telefono
            ?? 'N/A';
    }

    public function getCedulaFormateadaAttribute(): string
    {
        $cedula = $this->cliente_cedula ?? ($this->cliente->cedula ?? $this->cliente->rif ?? null);
        if (!$cedula) return 'N/A';
        
        // Si ya tiene guion, devolverla así
        if (str_contains($cedula, '-')) return strtoupper($cedula);
        
        // Si empieza por una letra seguida de números, poner el guion
        if (preg_match('/^([VJG E])(\d+)$/i', $cedula, $matches)) {
            return strtoupper($matches[1]) . '-' . $matches[2];
        }
        
        return strtoupper($cedula);
    }

    public function getCedulaRifClienteAttribute(): string
    {
        return $this->cedula_formateada;
    }

    public function getEstadoClienteAttribute(): string
    {
        return $this->cliente->estado
            ?? $this->cliente_estado
            ?? 'N/A';
    }

    // ================= TOTales SEGÚN MONEDA =================
    public function getSubtotalSegunMonedaAttribute(): float
    {
        return $this->moneda_base === 'usd'
            ? $this->subtotal_usd
            : $this->subtotal_bs;
    }

    public function getDescuentoSegunMonedaAttribute(): float
    {
        return $this->moneda_base === 'usd'
            ? $this->descuento_usd
            : $this->descuento_bs;
    }

    public function getBaseImponibleSegunMonedaAttribute(): float
    {
        return $this->moneda_base === 'usd'
            ? $this->base_imponible_usd
            : $this->base_imponible_bs;
    }

    public function getIvaSegunMonedaAttribute(): float
    {
        return $this->moneda_base === 'usd'
            ? $this->iva_usd
            : $this->iva_bs;
    }

    public function getTotalSegunMonedaAttribute(): float
    {
        return $this->moneda_base === 'usd'
            ? $this->total_usd
            : $this->total_bs;
    }
    // ================= CALCULO CENTRALIZADO =================
    // 🔥 Usar en vistas como pendientes.blade.php para evitar duplicar lógica

    public function getPrecioCatalogoAttribute(): float
    {
        return $this->productos->sum(function($p) {
            return (float)$p->precio_usd * (float)$p->pivot->cantidad;
        });
    }

    public function getTotalSinIvaUsdAttribute(): float
    {
        return round($this->subtotal_usd - $this->descuento_usd + $this->no_grabadas, 2);
    }

    public function getFinancialSummaryAttribute(): array
    {
        // NO HAY RECALCULOS DINÁMICOS. SE DEBE SERVIR LO QUE FUE GUARDADO EN LA BASE DE DATOS.
        // Esto garantiza que si el Dashboard lee $this->total_usd, en la UI siempre represente EXACTAMENTE el mismo monto.
        return [
            'tasa'          => $this->tasa_verdadera_valor ?? 1,
            'subtotal_bs'   => $this->subtotal_bs,
            'subtotal_usd'  => $this->subtotal_usd,
            'descuento_bs'  => $this->descuento_bs,
            'descuento_usd' => $this->descuento_usd,
            'base_bs'       => $this->base_imponible_bs,
            'base_usd'      => $this->base_imponible_usd,
            'iva_bs'        => $this->iva_bs,
            'iva_usd'       => $this->iva_usd,
            'no_grabadas_bs' => round((float)($this->no_grabadas ?? 0) * (float)$this->tasa_valor, 2),
            'no_grabadas_usd' => (float)($this->no_grabadas ?? 0),
            'total_bs'      => $this->total_bs,
            'total_usd'     => $this->total_usd,
        ];
    }
}
