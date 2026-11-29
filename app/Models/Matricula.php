<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Matricula extends Model
{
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
