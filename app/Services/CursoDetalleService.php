<?php

namespace App\Services;

use App\Models\Curso;
use App\Models\Testimonio;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class CursoDetalleService
{
    public function obtenerDetalle(
        Curso $curso,
        int $modulosPorPagina = 6,
        int $paginaModulos = 1,
        int $ttlSegundos = 600 
    ): array {
        $paginaModulos = max($paginaModulos, 1);
        $modulosPorPagina = min(max($modulosPorPagina, 1), 50);

        $relaciones = [
            'instructor:id,user_id,especialidad,fecha_aprobacion',
            'instructor.user:id,primer_nombre,primer_apellido,fotografia',
            'categoria:id,nombre',
            'modulos' => fn ($q) => $q
                ->select('id', 'curso_id', 'titulo', 'descripcion', 'orden', 'activo')
                ->where('activo', true)
                ->orderBy('orden'),
            'modulos.lecciones' => fn ($q) => $q
                ->select('id', 'modulo_id', 'titulo', 'tipo', 'duracion_min', 'orden', 'es_preview')
                ->orderBy('orden'),
            // Sin lista de columnas
            'modulos.lecciones.examen',
        ];

        if (method_exists(Curso::class, 'nivel')) {
            $relaciones[] = 'nivel:id,nombre';
        }

        if (method_exists(Curso::class, 'rutaAprendizaje')) {
            $relaciones[] = 'rutaAprendizaje:id,nombre,descripcion';
        }

        $cursoCargado = Curso::query()
            ->whereKey($curso->id)
            ->with($relaciones)
            ->firstOrFail();

        // Paginamos los módulos en memoria sobre la colección ya cargada
        $todosLosModulos = $cursoCargado->modulos;
        $totalModulos = $todosLosModulos->count();
        $slice = $todosLosModulos->slice(($paginaModulos - 1) * $modulosPorPagina, $modulosPorPagina)->values();

        $modulosPaginados = new LengthAwarePaginator(
            items: $slice,
            total: $totalModulos,
            perPage: $modulosPorPagina,
            currentPage: $paginaModulos,
            options: [
                'path' => request()->url(),
                'query' => request()->query(),
            ]
        );

        $testimoniosPaginados = Testimonio::query()
            ->select('id', 'curso_id', 'user_id', 'texto', 'calificacion', 'created_at')
            ->where('curso_id', $curso->id)
            ->where('aprobado', true)
            ->with('user:id,primer_nombre,primer_apellido,fotografia')
            ->latest()
            ->paginate($modulosPorPagina, ['*'], 'page', $paginaModulos);

        return [
            'curso' => $cursoCargado,
            'modulos' => $modulosPaginados,
            'testimonios' => $testimoniosPaginados,
        ];
    }

    public function limpiarCache(int $cursoId): void
    {
        Cache::forget("curso:{$cursoId}:detalle_base");
    }
}