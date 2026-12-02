<?php

namespace App\Services;

use App\Models\Curso;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CatalogoCursoService
{
    public function listar(array $filtros, int $perPage = 9): LengthAwarePaginator
    {
        $columnas = [
            'id',
            'titulo',
            'slug',
            'descripcion_corta',
            'portada',
            'precio',
            'duracion_horas',
            'es_programacion',
            'es_destacado',
            'fecha_publicacion',
            'instructor_id',
            'categoria_id',
            'nivel_id',
            'idioma_id',
        ];

        $query = Curso::query()
            ->select($columnas)
            ->whereNotNull('fecha_publicacion')
            ->where('fecha_publicacion', '<=', now())
            ->with([
                'instructor.user',
                'categoria:id,nombre',
            ]);

        if (method_exists(Curso::class, 'nivel')) {
            $query->with('nivel:id,nombre');
        }

        if (method_exists(Curso::class, 'idioma')) {
            $query->with('idioma:id,nombre');
        }

        if (! empty($filtros['buscar'])) {
            $termino = trim((string) $filtros['buscar']);
            $query->where(function ($q) use ($termino) {
                $q->where('titulo', 'like', "%{$termino}%")
                    ->orWhere('descripcion_corta', 'like', "%{$termino}%");
            });
        }

        if (! empty($filtros['categoria'])) {
            $categoria = trim((string) $filtros['categoria']);
            $query->whereHas('categoria', function ($q) use ($categoria) {
                if (is_numeric($categoria)) {
                    $q->where('id', (int) $categoria);
                } else {
                    $q->where(function ($sub) use ($categoria) {
                        $sub->where('nombre', 'like', "%{$categoria}%")
                            ->orWhere('slug', 'like', "%{$categoria}%");
                    });
                }
            });
        }

        if (! empty($filtros['nivel'])) {
            $nivel = $filtros['nivel'];
            if (method_exists(Curso::class, 'nivel')) {
                $query->whereHas('nivel', function ($q) use ($nivel) {
                    if (is_numeric($nivel)) {
                        $q->where('id', (int) $nivel);
                    } else {
                        $q->where('nombre', 'like', $nivel);
                    }
                });
            } elseif (is_numeric($nivel)) {
                $query->where('nivel_id', (int) $nivel);
            }
        }

        if (! empty($filtros['precio'])) {
            match ($filtros['precio']) {
                'Gratis' => $query->where('precio', '<=', 0),
                'Menos de L 500' => $query->where('precio', '>', 0)->where('precio', '<', 500),
                'L 500 - L 1,000' => $query->whereBetween('precio', [500, 1000]),
                'Más de L 1,000' => $query->where('precio', '>', 1000),
                default => null,
            };
        }

        match ($filtros['orden'] ?? 'Más relevantes') {
            'Más recientes' => $query->orderByDesc('fecha_publicacion')->orderByDesc('id'),
            'Precio: menor a mayor' => $query->orderBy('precio')->orderByDesc('id'),
            'Precio: mayor a menor' => $query->orderByDesc('precio')->orderByDesc('id'),
            default => $query->orderByDesc('es_destacado')->orderByDesc('id'),
        };

        $perPage = min(max($perPage, 1), 50);

        return $query->paginate($perPage)->withQueryString();
    }

    public function buscarPorSlug(string $slug): ?Curso
    {
        $query = Curso::query()
            ->whereNotNull('fecha_publicacion')
            ->where('fecha_publicacion', '<=', now())
            ->with(['instructor.user', 'categoria:id,nombre', 'modulos.lecciones', 'recursos'])
            ->where('slug', $slug);

        if (method_exists(Curso::class, 'nivel')) {
            $query->with('nivel:id,nombre');
        }

        if (method_exists(Curso::class, 'idioma')) {
            $query->with('idioma:id,nombre');
        }

        return $query->first();
    }
}