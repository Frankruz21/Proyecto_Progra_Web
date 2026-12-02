<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Curso extends Model
{
    protected $fillable = [
        'titulo',
        'slug',
        'descripcion_corta',
        'descripcion',
        'portada',
        'video_intro_url',
        'precio',
        'requisitos',
        'objetivos',
        'duracion_horas',
        'es_programacion',
        'es_destacado',
        'fecha_publicacion',
        'instructor_id',
        'categoria_id',
        'nivel_id',
        'idioma_id',
    ];

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Perfil_Instructor::class, 'instructor_id');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function matriculas(): HasMany
    {
        return $this->hasMany(Matricula::class);
    }

    public function progresos(): HasMany
    {
        return $this->hasMany(Progreso::class);
    }

    public function certificados(): HasMany
    {
        return $this->hasMany(Certificado::class);
    }

    public function modulos(): HasMany
    {
        return $this->hasMany(Modulo::class);
    }

    // Las lecciones no tienen curso_id: se llega a ellas a través de los módulos
    public function lecciones(): HasManyThrough
    {
        return $this->hasManyThrough(Leccion::class, Modulo::class);
    }

    public function recursos(): HasMany
    {
        return $this->hasMany(Recurso::class);
    }
}
