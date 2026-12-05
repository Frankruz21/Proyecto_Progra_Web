<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Matricula extends Model
{
    /** Estados en los que el estudiante ya tiene el curso y no debe volver a comprarlo. */
    public const ESTADOS_ADQUIRIDOS = ['activo', 'finalizado'];

    protected $fillable = [
        'user_id',
        'curso_id',
        'orden_id',
        'fecha_matricula',
        'estado',
        'fecha_finalizacion',
    ];

    protected function casts(): array
    {
        return [
            'fecha_matricula' => 'datetime',
            'fecha_finalizacion' => 'datetime',
        ];
    }

    // Matrículas activas o finalizadas (las canceladas se pueden volver a comprar).
    public function scopeAdquiridas(Builder $query): Builder
    {
        return $query->whereIn('estado', self::ESTADOS_ADQUIRIDOS);
    }

    // Una matrícula pertenece a un usuario
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Una matrícula pertenece a un curso
    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class);
    }

    // La orden con la que se pagó el curso
    public function orden(): BelongsTo
    {
        return $this->belongsTo(Ordenes::class, 'orden_id');
    }

    // Resumen de avance del curso (una fila por matrícula)
    public function progreso(): HasOne
    {
        return $this->hasOne(Progreso::class, 'matricula_id');
    }

    // Detalle: qué lecciones completó el estudiante
    public function progresoLecciones(): HasMany
    {
        return $this->hasMany(ProgresoLeccion::class, 'matricula_id');
    }

    public function certificado(): HasOne
    {
        return $this->hasOne(Certificado::class, 'matricula_id');
    }
}
