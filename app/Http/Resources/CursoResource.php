<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CursoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $precio = (float) ($this->precio ?? 0);

        $nombreInstructor = 'Instructor';
        if ($this->relationLoaded('instructor') && $this->instructor) {
            $persona = $this->instructor->relationLoaded('user') && $this->instructor->user
                ? $this->instructor->user
                : ($this->instructor->user ?? $this->instructor);

            $nombreInstructor = $persona->nombre_completo
                ?: trim(implode(' ', array_filter([
                    $persona->primer_nombre ?? null,
                    $persona->primer_apellido ?? null,
                ])))
                ?: ($persona->name ?? $persona->nombre ?? 'Instructor');
        }

        return [
            'id' => $this->id,
            'titulo' => $this->titulo,
            'slug' => $this->slug,
            'descripcion_corta' => $this->descripcion_corta,
            'descripcion' => $this->when($this->descripcion !== null, $this->descripcion),
            'portada' => $this->portada
                ? (str_starts_with($this->portada, 'http')
                    ? $this->portada
                    : asset('storage/' . ltrim($this->portada, '/')))
                : null,
            'video_intro_url' => $this->when($this->video_intro_url !== null, $this->video_intro_url),
            'precio' => $precio,
            'precio_formateado' => 'L ' . number_format($precio, fmod($precio, 1) > 0 ? 2 : 0, '.', ','),
            'es_gratis' => $precio <= 0,
            'duracion_horas' => (int) ($this->duracion_horas ?? 0),
            'modalidad' => 'Online',
            'es_programacion' => (bool) $this->es_programacion,
            'es_destacado' => (bool) $this->es_destacado,
            'fecha_publicacion' => $this->fecha_publicacion,
            'categoria' => $this->whenLoaded('categoria', fn () => [
                'id' => $this->categoria->id,
                'nombre' => $this->categoria->nombre,
                'slug' => $this->categoria->slug ?? null,
            ]),
            'nivel' => $this->whenLoaded('nivel', fn () => [
                'id' => $this->nivel->id,
                'nombre' => $this->nivel->nombre,
            ]),
            'idioma' => $this->whenLoaded('idioma', fn () => [
                'id' => $this->idioma->id,
                'nombre' => $this->idioma->nombre,
            ]),
            'instructor' => $this->whenLoaded('instructor', fn () => [
                'id' => $this->instructor->id,
                'nombre' => $nombreInstructor,
                'fotografia' => $this->instructor->fotografia ?? null,
            ]),
            'url_detalle' => $this->slug ? route('catalogo.show', $this->slug) : null,          ];
    }
}