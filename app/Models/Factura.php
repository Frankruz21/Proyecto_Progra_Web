<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Factura extends Model
{
    protected $fillable = [
        'orden_id',
        'cai_id',
        'correlativo',
        'fecha_emision',
        'rtn_cliente',
        'nombre_cliente',
        'direccion_cliente',
        'importe_exento',
        'importe_gravado_15',
        'isv_15',
        'descuento',
        'total',
        'total_letras',
        'estado',
        'pdf_ruta',
        // Anulación (migración 2026_12_05_000001)
        'motivo_anulacion',
        'anulada_at',
        'anulada_por',
    ];

    protected $casts = [
        'fecha_emision' => 'datetime',
        'anulada_at' => 'datetime',
    ];

    public function caiRango(): BelongsTo
    {
        return $this->belongsTo(CaiRango::class, 'cai_id');
    }

    public function orden(): BelongsTo
    {
        return $this->belongsTo(Ordenes::class, 'orden_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(FacturaDetalle::class, 'factura_id');
    }

    public function anuladaPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'anulada_por');
    }

    public function estaAnulada(): bool
    {
        return $this->estado === 'anulada';
    }

    public function scopeEmitidas($query)
    {
        return $query->where('estado', 'emitida');
    }
}
