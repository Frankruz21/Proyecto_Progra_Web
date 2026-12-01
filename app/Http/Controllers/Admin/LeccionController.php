<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Leccion;
use App\Models\Modulo;
use Illuminate\Http\Request;

class LeccionController extends Controller
{
    private function reglas(): array
    {
        return [
            'modulo_id' => ['required', 'exists:modulos,id'],
            'titulo' => ['required', 'string', 'max:255'],
            'tipo' => ['required', 'string', 'in:video,lectura,examen,taller,codigo'],
            'url_contenido' => ['nullable', 'string', 'max:2048'],
            'contenido' => ['nullable', 'string'],
            'duracion_min' => ['nullable', 'integer', 'min:0'],
            'orden' => ['required', 'integer', 'min:1'],
            'es_preview' => ['nullable', 'boolean'],
        ];
    }

    private function redirigirAModulos(int $moduloId, string $mensaje)
    {
        // Una sola consulta, una sola columna
        $cursoId = Modulo::whereKey($moduloId)->value('curso_id');

        return redirect()
            ->route('admin.modulos.index', ['curso_id' => $cursoId])
            ->with('success', $mensaje);
    }

    public function index(Request $request)
    {
        $lecciones = Leccion::select('id', 'modulo_id', 'titulo', 'tipo', 'duracion_min', 'orden', 'es_preview')
            ->with(['modulo:id,titulo,curso_id', 'modulo.curso:id,titulo'])
            ->when($request->filled('modulo_id'), fn ($q) => $q->where('modulo_id', $request->modulo_id))
            ->orderBy('orden')
            ->paginate(20)
            ->withQueryString();

        // Para el select: todos los módulos, solo columnas necesarias
        $modulos = Modulo::with('curso:id,titulo')
            ->orderBy('curso_id')
            ->orderBy('orden')
            ->get(['id', 'curso_id', 'titulo']);

        return view('admin.lecciones.index', compact('lecciones', 'modulos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->reglas());
        $validated['es_preview'] = $request->boolean('es_preview');

        Leccion::create($validated);

        return $this->redirigirAModulos($validated['modulo_id'], 'Lección creada correctamente.');
    }

    public function edit(Leccion $leccion)
    {
        return redirect()->route('admin.lecciones.index', ['editar_leccion' => $leccion->id]);
    }

    public function update(Request $request, Leccion $leccion)
    {
        $validated = $request->validate($this->reglas());
        $validated['es_preview'] = $request->boolean('es_preview');

        $leccion->update($validated);

        return $this->redirigirAModulos($validated['modulo_id'], 'Lección actualizada correctamente.');
    }

    public function destroy(Request $request, Leccion $leccion)
    {
        $leccion->delete();

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Lección eliminada.');
    }
}