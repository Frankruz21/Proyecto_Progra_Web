<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Models\Modulo;
use App\Models\Recurso;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ModuloController extends Controller
{
    private function cursosParaSelect()
    {
        return Curso::orderBy('titulo')->get(['id', 'titulo']);
    }

    public function index(Request $request)
    {
        $modulos = Modulo::with('curso:id,titulo')
            ->withCount('lecciones')
            ->when($request->filled('curso_id'), fn ($q) => $q->where('curso_id', $request->curso_id))
            ->orderBy('orden')
            ->paginate(15)
            ->withQueryString();

        $cursos = $this->cursosParaSelect();

        $cursoSeleccionado = $request->filled('curso_id')
            ? Curso::find($request->curso_id)
            : null;

        return view('admin.modulos.index', compact('modulos', 'cursos', 'cursoSeleccionado'));
    }

    private function reglas(Request $request, ?Modulo $modulo = null): array
    {
        return [
            'curso_id' => ['required', 'exists:cursos,id'],
            'titulo' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'orden' => [
                'required',
                'integer',
                'min:1',
                // No repetir el orden dentro del mismo curso
                Rule::unique('modulos', 'orden')
                    ->where('curso_id', $request->curso_id)
                    ->ignore($modulo?->id),
            ],
        ];
    }

    private function mensajes(): array
    {
        return ['orden.unique' => 'Ya existe un módulo con ese orden en este curso.'];
    }


    public function create()
    {
        $cursos = $this->cursosParaSelect();

        return view('admin.modulos.create', compact('cursos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->reglas($request), $this->mensajes());

        Modulo::create($validated);

        return redirect()
            ->route('admin.modulos.index', ['curso_id' => $validated['curso_id']])
            ->with('success', 'Módulo creado correctamente.');
    }

    public function edit(Modulo $modulo)
    {
        $cursos = $this->cursosParaSelect();
        return view('admin.modulos.edit', compact('modulo', 'cursos'));
    }

    public function update(Request $request, Modulo $modulo)
    {
        $validated = $request->validate($this->reglas($request, $modulo), $this->mensajes());
        $modulo->update($validated);
        return redirect()
            ->route('admin.modulos.index', ['curso_id' => $validated['curso_id']])
            ->with('success', 'Módulo actualizado correctamente.');
    }

    public function destroy(Modulo $modulo)
    {
        $cursoId = $modulo->curso_id;

        $modulo->delete();

        return redirect()
            ->route('admin.modulos.index', ['curso_id' => $cursoId])
            ->with('success', 'Módulo eliminado.');
    }

    public function contenido(Modulo $modulo)
    {
        $lecciones = $modulo->lecciones()->orderBy('orden')->get();
        // Recursos del curso (cambia a modulo_id si cada módulo tiene los suyos)
        $recursos = Recurso::where('curso_id', $modulo->curso_id)->get();

        // Devuelve solo el HTML parcial, sin layout
        return view('admin.modulos.contenido', compact('modulo', 'lecciones', 'recursos'));
    }

    public function toggle(Request $request, Modulo $modulo)
    {
        $modulo->update(['activo' => $request->boolean('activo')]);

        return response()->json(['activo' => $modulo->activo]);
    }
}