<?php

namespace App\Services;

use App\Models\Curso;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EstudianteCursoService
{
    public function listar(Curso $curso, array $filtros = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $curso->matriculas()
            ->with([
                'user:id,primer_nombre,primer_apellido,email,fotografia',
                'progreso',
            ])
            ->when(! empty($filtros['estado']), fn ($q) => $q->where('estado', $filtros['estado']))
            ->when(! empty($filtros['buscar']), function ($q) use ($filtros) {
                $termino = trim((string) $filtros['buscar']);

                $q->whereHas('user', function ($u) use ($termino) {
                    // Agrupado para que el OR no rompa la condición de la relación
                    $u->where(function ($s) use ($termino) {
                        $s->where('primer_nombre', 'like', "%{$termino}%")
                            ->orWhere('primer_apellido', 'like', "%{$termino}%")
                            ->orWhere('email', 'like', "%{$termino}%");
                    });
                });
            })
            ->latest('fecha_matricula');

        $perPage = min(max($perPage, 1), 50);

        return $query->paginate($perPage)->withQueryString();
    }
}