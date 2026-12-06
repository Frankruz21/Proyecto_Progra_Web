<?php

namespace App\Http\Controllers\Aula;

use App\Http\Controllers\Concerns\AutorizaInstructor;
use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Services\TestimonioCursoService;

class AulaController extends Controller
{
    use AutorizaInstructor;

    public function __construct(
        private readonly TestimonioCursoService $testimonioService
    ) {}

    public function show($curso_id, $leccion_id = null)
    {
        // Curso con su estructura, en el orden definido por el instructor
        $curso = Curso::with([
            'modulos' => fn ($q) => $q->orderBy('orden'),
            'modulos.lecciones' => fn ($q) => $q->orderBy('orden'),
        ])->findOrFail($curso_id);

        // Un instructor solo entra al aula de sus propios cursos
        $this->autorizarCurso($curso);

        if ($leccion_id) {
            // La lección pedida debe ser de ESTE curso (si no, 404)
            $leccionActual = $curso->modulos
                ->flatMap(fn ($modulo) => $modulo->lecciones)
                ->firstWhere('id', (int) $leccion_id)
                ?? abort(404);
        } else {
            // Sin lección en la URL: la primera del curso
            $leccionActual = $curso->modulos->first()?->lecciones->first();
        }

        $leccionActual?->load('recursos');

        $testimonios = $this->testimonioService->obtenerPorCurso($curso);

        return view('admin.aula.show', compact('curso', 'leccionActual', 'testimonios'));
    }
}
