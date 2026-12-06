<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Curso;
use App\Models\Perfil_Instructor;
use Illuminate\Support\Facades\Auth;

/**
 * Regla de dueño de los controladores de instructor:
 * un curso es del instructor cuando cursos.instructor_id == perfil_instructor.id de su usuario.
 */
trait AutorizaInstructor
{
    /** id del Perfil_Instructor del usuario logueado (null si no tiene perfil). */
    protected function obtenerPerfilInstructorId(): ?int
    {
        $user = Auth::user();

        if (! $user) {
            return null;
        }

        return Perfil_Instructor::where('user_id', $user->id)->value('id');
    }

    /** Responde 403 si el curso no pertenece al instructor logueado. */
    protected function autorizarCurso(Curso $curso): void
    {
        $perfilId = $this->obtenerPerfilInstructorId();

        abort_unless($perfilId !== null && (int) $curso->instructor_id === $perfilId, 403);
    }
}
