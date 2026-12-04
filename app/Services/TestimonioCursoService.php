<?php

namespace App\Services;

use App\Models\Curso;
use App\Models\Testimonio;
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