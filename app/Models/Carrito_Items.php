<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Carrito_Items extends Model
{
    // Con el guion bajo en el nombre, Laravel inferiría "carrito__items"
    protected $table = 'carrito_items';

    protected $fillable = [
        'carrito_id',
        'curso_id',
        'precio_unitario',
    ];

    public function carrito(): BelongsTo
    {
        return $this->belongsTo(Carrito::class, 'carrito_id');
    }

    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class, 'curso_id');
    }
}
