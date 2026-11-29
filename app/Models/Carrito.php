<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Carrito extends Model
{
    protected $fillable = [
        'user_id',
        'cupon_id'
    ];

    // Un carrito pertenece a un usuario
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Un carrito puede tener varios cursos
    public function items(): HasMany
    {
        return $this->hasMany(Carrito_Items::class, 'carrito_id');
    }
}