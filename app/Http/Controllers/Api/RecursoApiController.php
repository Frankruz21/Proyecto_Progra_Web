<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Leccion;
use App\Models\Recurso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RecursoApiController extends Controller
{
    public function index($leccion_id)
    {
        $recursos = Recurso::where('leccion_id', $leccion_id)->get();
        return response()->json($recursos);
    }

    public function store(Request $request)
    {
        // Videos y enlaces son externos (URL); el resto lleva archivo
        $esExterno = in_array($request->input('formato'), ['video', 'enlace'], true);

        $request->validate([
            'leccion_id' => 'required|exists:lecciones,id',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:500',
            'tipo' => ['required', Rule::in(['silabario', 'codigo_fuente', 'guia'])],
            'formato' => ['required', Rule::in(['pdf', 'documento', 'video', 'enlace', 'ejercicio'])],
            'url' => [Rule::requiredIf($esExterno), 'nullable', 'url:http,https', 'max:255'],
            'duracion_min' => 'nullable|integer|min:1|max:1000',
            // Validación de archivo maximos 10MB y los tipos permitidos
            'archivo' => [
                Rule::requiredIf(! $esExterno),
                'nullable', 'file', 'max:10240',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,txt,pptx,zip,rar,png,jpg,jpeg',
            ],
        ]);

        $datosArchivo = [];
        if ($request->hasFile('archivo')) {
            $file = $request->file('archivo');
            $nombreAlmacenado = Str::random(20) . '_' . time() . '.' . $file->getClientOriginalExtension();

            $datosArchivo = [
                'nombre_original' => $file->getClientOriginalName(),
                'nombre_almacenado' => $nombreAlmacenado,
                'extension' => $file->getClientOriginalExtension(),
                'mime_type' => $file->getMimeType(),
                'tamano_bytes' => $file->getSize(),
                'ruta' => $file->storeAs('recursos', $nombreAlmacenado, 'public'),
            ];
        }

        $leccion = Leccion::findOrFail($request->leccion_id);

        $recurso = Recurso::create([
            'curso_id' => $leccion->modulo->curso_id,
            'leccion_id' => $request->leccion_id,
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'tipo' => $request->tipo,
            'formato' => $request->formato,
            'url' => $esExterno ? $request->url : null,
            'duracion_min' => $request->duracion_min,
            'subido_por' => auth()->id() ?? 1,
        ] + $datosArchivo);

        return response()->json(['success' => true, 'recurso' => $recurso]);
    }

    public function destroy($id)
    {
        $recurso = Recurso::findOrFail($id);

        if ($recurso->ruta && Storage::disk('public')->exists($recurso->ruta)) {
            Storage::disk('public')->delete($recurso->ruta);
        }

        $recurso->delete();

        return response()->json(['success' => true]);
    }
}
