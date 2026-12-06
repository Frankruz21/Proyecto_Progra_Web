<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Ordenes extends Model
{
    protected $table = 'ordenes';

    // El dueño de la orden se obtiene por el carrito (orden -> carrito -> user_id)
    protected $fillable = [
        'numero',
        'carrito_id',
        'cupon_id',
        'subtotal',
        'descuento',
        'gravado_15',
        'isv_15',
        'total',
        'estado',
        'fecha',
        'fiscal_nombre',
        'fiscal_rtn',
        'fiscal_direccion',
        'fiscal_correo',
        'fiscal_telefono',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'datetime',
        ];
    }

    public function carrito(): BelongsTo
    {
        return $this->belongsTo(Carrito::class, 'carrito_id');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pagos::class, 'orden_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(Orden_Detalles::class, 'orden_id');
    }

    public function factura(): HasOne
    {
        return $this->hasOne(Factura::class, 'orden_id');
    }
}
