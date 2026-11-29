<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Carrito_Items extends Model
{
    protected $fillable = [
        'carrito_id',
        'curso_id',
        'precio_unitario'
    ];

    // Cada elemento pertenece a un carrito
    public function carrito(): BelongsTo
    {
        return $this->belongsTo(Carrito::class, 'carrito_id');
    }

    // Cada elemento pertenece a un curso
    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class, 'curso_id');
    }
}