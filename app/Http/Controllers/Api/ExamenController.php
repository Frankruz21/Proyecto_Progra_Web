<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Examen;
use App\Models\PreguntaExamen;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ExamenController extends Controller
{
    // GET /api/examenes?leccion_id=1
    public function index(Request $request)
    {
        $examenes = Examen::withCount('preguntas')
            ->when($request->leccion_id, fn ($q, $id) => $q->where('leccion_id', $id))
            ->latest()
            ->get();

        return response()->json($examenes);
    }

    // POST /api/examenes  (botón Publicar: guarda examen + preguntas + opciones)
    public function store(Request $request)
    {
        $datos = $request->validate([
            'leccion_id'     => ['required', 'integer', 'exists:lecciones,id', 'unique:examenes,leccion_id'],
            'titulo'         => ['required', 'string', 'max:255'],
            'intentos_max'   => ['required', 'integer', 'min:1'],
            'puntaje_minimo' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'duracion_min'   => ['nullable', 'integer', 'min:1'],
            'preguntas'      => ['required', 'array', 'min:1'],
            ...PreguntaExamenController::reglas('preguntas.*.'),
        ]);

        foreach ($datos['preguntas'] as $i => $pregunta) {
            PreguntaExamenController::exigirCorrecta($pregunta['opciones'], "preguntas.$i.opciones");
        }

        $examen = DB::transaction(function () use ($datos) {
            $examen = Examen::create(Arr::only($datos, [
                'leccion_id', 'titulo', 'intentos_max', 'puntaje_minimo', 'duracion_min',
            ]));

            foreach ($datos['preguntas'] as $pregunta) {
                PreguntaExamenController::guardar($examen, $pregunta);
            }

            return $examen;
        });

        return response()->json($examen->load('preguntas.opciones'), 201);
    }

    // GET /api/examenes/{examen}
    public function show(Examen $examen)
    {
        return response()->json($examen->load('leccion', 'preguntas.opciones'));
    }

    // PUT/PATCH /api/examenes/{examen}
    // Actualiza los datos del examen y, si se envían `preguntas`, las sincroniza:
    // las que traen id se actualizan, las nuevas se crean y las que no vienen se borran.
    public function update(Request $request, Examen $examen)
    {
        $datos = $request->validate([
            'titulo'                    => ['sometimes', 'required', 'string', 'max:255'],
            'intentos_max'              => ['sometimes', 'required', 'integer', 'min:1'],
            'puntaje_minimo'            => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:100'],
            'duracion_min'              => ['sometimes', 'nullable', 'integer', 'min:1'],
            'preguntas'                 => ['sometimes', 'array', 'min:1'],
            'preguntas.*.id'            => ['nullable', 'integer'],
            'preguntas.*.opciones.*.id' => ['nullable', 'integer'],
            ...PreguntaExamenController::reglas('preguntas.*.'),
        ]);

        foreach ($datos['preguntas'] ?? [] as $i => $pregunta) {
            PreguntaExamenController::exigirCorrecta($pregunta['opciones'], "preguntas.$i.opciones");
        }

        DB::transaction(function () use ($examen, $datos) {
            $examen->update(Arr::only($datos, ['titulo', 'intentos_max', 'puntaje_minimo', 'duracion_min']));

            if (isset($datos['preguntas'])) {
                $this->sincronizarPreguntas($examen, $datos['preguntas']);
            }
        });

        return response()->json($examen->fresh()->load('preguntas.opciones'));
    }

    // Se conservan los id existentes (importante cuando ya haya intentos/respuestas de estudiantes)
    private function sincronizarPreguntas(Examen $examen, array $preguntas): void
    {
        $idsEnviados = collect($preguntas)->pluck('id')->filter()->all();

        // Preguntas que ya no vienen: borrarlas con sus opciones
        $examen->preguntas()->whereNotIn('id', $idsEnviados)->get()->each(function ($p) {
            $p->opciones()->delete();
            $p->delete();
        });

        foreach ($preguntas as $datos) {
            $campos = Arr::only($datos, ['enunciado', 'tipo', 'puntaje']);

            // Solo se reutiliza el id si pertenece a este examen
            $pregunta = isset($datos['id']) ? $examen->preguntas()->find($datos['id']) : null;

            if ($pregunta) {
                $pregunta->update($campos);
            } else {
                $pregunta = $examen->preguntas()->create($campos);
            }

            $this->sincronizarOpciones($pregunta, $datos['opciones']);
        }
    }

    private function sincronizarOpciones(PreguntaExamen $pregunta, array $opciones): void
    {
        $idsEnviados = collect($opciones)->pluck('id')->filter()->all();
        $pregunta->opciones()->whereNotIn('id', $idsEnviados)->delete();

        foreach ($opciones as $o) {
            $campos = Arr::only($o, ['texto', 'es_correcta']);
            $opcion = isset($o['id']) ? $pregunta->opciones()->find($o['id']) : null;

            $opcion ? $opcion->update($campos) : $pregunta->opciones()->create($campos);
        }
    }

    // DELETE /api/examenes/{examen}
    public function destroy(Examen $examen)
    {
        DB::transaction(function () use ($examen) {
            foreach ($examen->preguntas as $pregunta) {
                $pregunta->opciones()->delete();
            }
            $examen->preguntas()->delete();
            $examen->delete();
        });

        return response()->noContent();
    }
}