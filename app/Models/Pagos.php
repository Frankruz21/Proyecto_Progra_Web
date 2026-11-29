<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pagos extends Model
{
    protected $table = 'pagos';

    protected $fillable = [
        'orden_id',
        'metodo',
        'referencia',
        'ultimos_4',
        'monto',
        'estado',
        'fecha_pago',
    ];

    protected function casts(): array
    {
        return [
            'fecha_pago' => 'datetime',
        ];
    }

    public function orden(): BelongsTo
    {
        return $this->belongsTo(Ordenes::class, 'orden_id');
    }
}
