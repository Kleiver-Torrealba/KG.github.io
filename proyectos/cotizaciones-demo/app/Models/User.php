<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'telefono',
        'firma_digital',
        'role_id',
        'numero_vendedor',
        'foto',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Generar automáticamente el N° de vendedor
     * Seguro incluso con SQLite
     */
    protected static function booted()
    {
        static::creating(function ($user) {

            // Si ya viene asignado, no lo tocamos
            if (!empty($user->numero_vendedor)) {
                return;
            }

            // Obtener último ID real
            $ultimo = self::orderBy('id', 'desc')->first();
            $siguiente = $ultimo ? $ultimo->id + 1 : 1;

            // Formato 000001
            $user->numero_vendedor = str_pad(
                $siguiente,
                6,
                '0',
                STR_PAD_LEFT
            );
        });
    }

    /* ================= RELACIONES ================= */

    // Rol del usuario
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Cotizaciones creadas por el usuario (vendedor)
    public function cotizaciones()
    {
        return $this->hasMany(Cotizacion::class, 'user_id');
    }

    // Cotizaciones aprobadas/rechazadas por el usuario
    public function aprobadas()
    {
        return $this->hasMany(Cotizacion::class, 'aprobador_id');
    }

    // Logs del usuario
    public function logs()
    {
        return $this->hasMany(Log::class);
    }
}
