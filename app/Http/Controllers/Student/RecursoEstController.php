<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Student\AccesoEstudiante;
use App\Models\Matricula;
use App\Models\Recurso;
use Illuminate\Support\Facades\Auth;

class RecursoEstController extends Controller
{
    use AccesoEstudiante;

    public function index()
    {
        $cursoIds = Matricula::where('user_id', Auth::id())
            ->where('estado', '!=', 'cancelado')
            ->pluck('curso_id');

        $recursos = Recurso::whereIn('curso_id', $cursoIds)
            ->with('curso:id,titulo')
            ->orderByDesc('created_at')
            ->get();

        // Solo los cursos que tienen recursos, para el filtro
        $cursos = $recursos->pluck('curso')->filter()->unique('id')->sortBy('titulo')->values();

        $stats = [
            'total' => $recursos->count(),
            'documentos' => $recursos->whereIn('formato', ['pdf', 'documento'])->count(),
            'multimedia' => $recursos->whereIn('formato', ['video', 'enlace'])->count(),
            'ejercicios' => $recursos->where('formato', 'ejercicio')->count(),
        ];

        return view('student.recursos.index', compact('recursos', 'cursos', 'stats'));
    }

    public function descargar(Recurso $recurso)
    {
        // Solo los estudiantes matriculados en el curso pueden descargar
        abort_unless($this->matriculaActiva($recurso->curso_id), 403);

        return $this->entregar(
            $recurso->ruta,
            $recurso->nombre_original ?: basename((string) $recurso->ruta),
            true
        );
    }
}
