<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Curso;

class CursoController extends Controller
{
    public function index()
    {
        $cursos = Curso::with([
            'instructor.user',
            'categoria',
        ])
        ->orderByDesc('created_at')
        ->paginate(10);

        return view('manager.cursos.index', compact('cursos'));
    }

    public function publicar(Curso $curso)
    {
        $curso->update([
            'fecha_publicacion' => now(),
        ]);

        return back()->with('success', 'El curso se publicó correctamente.');
    }

    public function ocultar(Curso $curso)
    {
        $curso->update([
            'fecha_publicacion' => null,
        ]);

        return back()->with('success', 'El curso se ocultó correctamente.');
    }

    public function destacar(Curso $curso)
    {
        $curso->update([
            'es_destacado' => !$curso->es_destacado,
        ]);

        $mensaje = $curso->es_destacado
            ? 'El curso se marcó como destacado.'
            : 'El curso dejó de ser destacado.';

        return back()->with('success', $mensaje);
    }
}
