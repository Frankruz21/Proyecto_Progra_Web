<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Student\AccesoEstudiante;
use App\Models\Curso;
use App\Models\Leccion;
use App\Models\Recurso;
use App\Services\TestimonioCursoService;

class AulaController extends Controller
{
    use AccesoEstudiante;

    public function __construct(
        private readonly TestimonioCursoService $testimonioService
    ) {}

    public function show(Curso $curso, ?Leccion $leccion = null)
    {
        // Cargar la estructura completa del curso
        $curso->load(['modulos.lecciones', 'categoria', 'instructor']);

        // Solo considerar módulos activos
        $modulosActivos = $curso->modulos
            ->where('activo', true);

        $lecciones = $modulosActivos
            ->flatMap(fn ($modulo) => $modulo->lecciones)
            ->values();

        // Comprobar que la lección pertenezca al curso
        if ($leccion) {
            abort_unless($lecciones->contains('id', $leccion->id), 404);

            $leccionActual = $lecciones->firstWhere('id', $leccion->id);
        } else {
            $leccionActual = $lecciones->first();
        }

        // Cargar recursos de la lección seleccionada
        $leccionActual?->loadMissing('recursos');

        // Obtener testimonios del curso
        $testimonios = $this->testimonioService->obtenerPorCurso($curso);

        return view('manager.aula.show', compact(
            'curso',
            'leccionActual',
            'testimonios'
        ));
    }

    public function descargar(Recurso $recurso)
    {
        return $this->entregar(
            $recurso->ruta,
            $recurso->nombre_original ?: basename((string) $recurso->ruta),
            true
        );
    }
}

