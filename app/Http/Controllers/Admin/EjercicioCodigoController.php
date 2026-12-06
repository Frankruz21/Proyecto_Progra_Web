<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EjercicioCodigo;
use App\Models\Leccion;
use Illuminate\Http\Request;

class EjercicioCodigoController extends Controller
{
    public function create(Leccion $leccion)
    {
        $leccion->loadMissing('modulo.curso');

        $ejercicio = EjercicioCodigo::firstOrNew([
            'leccion_id' => $leccion->id,
        ]);

        return view('admin.ejercicios-codigo.crear', compact('leccion', 'ejercicio'));
    }

    public function store(Request $request, Leccion $leccion)
    {
        $validated = $request->validate([
            'lenguaje'        => ['required', 'string', 'max:50'],
            'enunciado'       => ['required', 'string'],
            'codigo_inicial'  => ['nullable', 'string'],
        ]);

        EjercicioCodigo::updateOrCreate(
            ['leccion_id' => $leccion->id],
            [
                'lenguaje'       => $validated['lenguaje'],
                'enunciado'      => $validated['enunciado'],
                'codigo_inicial' => $validated['codigo_inicial'] ?? null,
            ]
        );

        $cursoId = $leccion->modulo?->curso_id;

        return redirect()
            ->route('admin.modulos.index', array_filter(['curso_id' => $cursoId]))
            ->with('success', 'Enunciado de código guardado correctamente.');
    }
}