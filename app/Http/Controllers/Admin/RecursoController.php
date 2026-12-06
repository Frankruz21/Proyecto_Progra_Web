<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\RecursoResource;
use App\Models\Curso;
use App\Models\Leccion;
use App\Models\Recurso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RecursoController extends Controller
{
    public function index()
    {
        $recursos = Recurso::with(['curso', 'leccion'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $cursos = Curso::paginate(15);
        $lecciones = Leccion::with('modulo.curso')->paginate(15);

        return view('admin.recursos.index', compact('recursos', 'cursos', 'lecciones'));
    }

    public function porLeccion(int $leccionId)
    {
        $recursos = Recurso::query()
            ->where('leccion_id', $leccionId)
            ->orderByDesc('created_at')
            ->get([
                'id',
                'titulo',
                'tipo',
                'extension',
                'tamano_bytes',
                'ruta',
                'leccion_id',
                'curso_id',
                'created_at',
            ]);

        return response()->json($recursos);
    }

    public function store(Request $request)
    {
        // Peso máximo de 10MB y tipos permitidos
        $validated = $request->validate([
            'titulo'     => ['nullable', 'string', 'max:255'],
            'tipo'       => ['required', 'string', 'max:100'],
            'curso_id'   => ['nullable', 'exists:cursos,id'],
            'leccion_id' => ['nullable', 'exists:lecciones,id'],
            'archivo'    => [
                'required',
                'file',
                'max:10240',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,png,jpg,jpeg,mp4,mp3,txt',
            ],
        ]);

        // Si viene leccion_id y no curso_id, se obtiene desde el módulo
        $cursoId = $validated['curso_id'] ?? null;
        $leccionId = $validated['leccion_id'] ?? null;

        if (! $cursoId && $leccionId) {
            $leccion = Leccion::with('modulo')->find($leccionId);
            $cursoId = $leccion?->modulo?->curso_id;
        }

        if (! $cursoId && ! $leccionId) {
            $mensaje = 'Debe seleccionar un curso o una lección para asociar el recurso.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $mensaje,
                    'errors'  => ['curso_id' => [$mensaje]],
                ], 422);
            }

            return back()->withErrors(['curso_id' => $mensaje])->withInput();
        }

        if ($request->hasFile('archivo')) {
            $file = $request->file('archivo');

            $nombreOriginal = $file->getClientOriginalName();
            $titulo = filled($validated['titulo'] ?? null)
                ? $validated['titulo']
                : $nombreOriginal;

            $extension = strtolower($file->getClientOriginalExtension());
            $mimeType = $file->getMimeType();
            $tamanoBytes = $file->getSize();

            $nombreAlmacenado = Str::random(20) . '_' . time() . ($extension ? '.' . $extension : '');

            // Guardar en storage/app/public/recursos
            $ruta = $file->storeAs('recursos', $nombreAlmacenado, 'public');

            $recurso = Recurso::create([
                'curso_id'          => $cursoId,
                'leccion_id'        => $leccionId,
                'titulo'            => $titulo,
                'tipo'              => $validated['tipo'],
                'nombre_original'   => $nombreOriginal,
                'nombre_almacenado' => $nombreAlmacenado,
                'extension'         => $extension,
                'mime_type'         => $mimeType,
                'tamano_bytes'      => $tamanoBytes,
                'ruta'              => $ruta,
                'subido_por'        => auth()->id(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Recurso subido correctamente.',
                    'recurso' => new RecursoResource($recurso),
                ], 201);
            }

            return redirect()->route('admin.recursos.index')
                ->with('success', 'Recurso subido correctamente.');
        }

        $mensajeError = 'Hubo un error al subir el archivo.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $mensajeError,
            ], 422);
        }

        return back()->withErrors(['archivo' => $mensajeError]);
    }

    public function destroy(Request $request, Recurso $recurso)
    {
        if ($recurso->ruta && Storage::disk('public')->exists($recurso->ruta)) {
            Storage::disk('public')->delete($recurso->ruta);
        }

        $recurso->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Recurso eliminado correctamente.',
            ]);
        }

        return redirect()->route('admin.recursos.index')
            ->with('success', 'Recurso eliminado correctamente.');
    }
}