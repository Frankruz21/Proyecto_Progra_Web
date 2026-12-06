<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Orden_Detalles extends Model
{
    // Con el guion bajo en el nombre, Laravel inferiría "orden__detalles"
    protected $table = 'orden__detalles';

    protected $fillable = [
        'orden_id',
        'curso_id',
        'precio',
        'descuento',
    ];

    public function orden(): BelongsTo
    {
        return $this->belongsTo(Ordenes::class, 'orden_id');
    }

    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class, 'curso_id');
    }
}
