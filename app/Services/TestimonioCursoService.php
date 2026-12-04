<?php

namespace App\Services;

use App\Models\Curso;
use App\Models\Testimonio;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class TestimonioCursoService
{
    public function obtenerPorCurso(?Curso $curso): Collection
    {
        if (! $curso) {
            return collect();
        }

        return Testimonio::query()
            ->with('user:id,primer_nombre,primer_apellido,email,fotografia')
            ->where('curso_id', $curso->id)
            ->latest()
            ->get();
    }

    public function paginarPorCurso(?Curso $curso, int $perPage = 6): LengthAwarePaginator
    {
        if (! $curso) {
            return Testimonio::query()->whereRaw('1 = 0')->paginate($perPage);
        }

        return Testimonio::query()
            ->with('user:id,primer_nombre,primer_apellido,email,fotografia')
            ->where('curso_id', $curso->id)
            ->latest()
            ->paginate($perPage);
    }

    public function crear(User $user, Curso $curso, array $datos): Testimonio
    {
        return Testimonio::create([
            'user_id' => $user->id,
            'curso_id' => $curso->id,
            'texto' => $datos['texto'],
            'calificacion' => $datos['calificacion'],
            'aprobado' => true,
        ]);
    }

    public function actualizar(Testimonio $testimonio, array $datos): Testimonio
    {
        $testimonio->update([
            'texto' => $datos['texto'],
            'calificacion' => $datos['calificacion'],
        ]);

        return $testimonio->fresh();
    }

    public function aprobar(Testimonio $testimonio): Testimonio
    {
        $testimonio->update([
            'aprobado' => true,
        ]);

        return $testimonio->fresh();
    }

    public function eliminar(Testimonio $testimonio): void
    {
        $testimonio->delete();
    }
}