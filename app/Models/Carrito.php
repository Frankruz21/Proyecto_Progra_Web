<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Carrito extends Model
{
    protected $fillable = [
        'user_id',
        'cupon_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(Carrito_Items::class, 'carrito_id');
    }

    public function ordenes(): HasMany
    {
        return $this->hasMany(Ordenes::class, 'carrito_id');
    }
}
