<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Examen;
use App\Models\PreguntaExamen;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PreguntaExamenController extends Controller
{
    // Ajusta estos valores a los que uses en la columna `tipo`
    public const TIPOS = ['opcion_multiple', 'completar_espacios'];

    // Reglas reutilizables (también las usa ExamenController con prefijo 'preguntas.*.')
    public static function reglas(string $p = ''): array
    {
        return [
            "{$p}enunciado"              => ['required', 'string'],
            "{$p}tipo"                   => ['required', Rule::in(self::TIPOS)],
            "{$p}puntaje"                => ['required', 'numeric', 'min:0'],
            "{$p}opciones"               => ['required', 'array', 'min:2'],
            "{$p}opciones.*.texto"       => ['required', 'string', 'max:255'],
            "{$p}opciones.*.es_correcta" => ['required', 'boolean'],
        ];
    }

    // Cada pregunta necesita al menos una opción correcta
    public static function exigirCorrecta(array $opciones, string $campo = 'opciones'): void
    {
        $hayCorrecta = collect($opciones)->contains(
            fn ($o) => filter_var($o['es_correcta'], FILTER_VALIDATE_BOOLEAN)
        );

        if (! $hayCorrecta) {
            throw ValidationException::withMessages([
                $campo => 'Cada pregunta necesita al menos una opción correcta.',
            ]);
        }
    }

    // Crea la pregunta con sus opciones (dentro de la transacción de quien la llame)
    public static function guardar(Examen $examen, array $datos): PreguntaExamen
    {
        $pregunta = $examen->preguntas()->create(Arr::only($datos, ['enunciado', 'tipo', 'puntaje']));
        $pregunta->opciones()->createMany($datos['opciones']);

        return $pregunta->load('opciones');
    }

    // GET /api/examenes/{examen}/preguntas
    public function index(Examen $examen)
    {
        return response()->json($examen->preguntas()->with('opciones')->get());
    }

    // POST /api/examenes/{examen}/preguntas
    public function store(Request $request, Examen $examen)
    {
        $datos = $request->validate(self::reglas());
        self::exigirCorrecta($datos['opciones']);

        $pregunta = DB::transaction(fn () => self::guardar($examen, $datos));

        return response()->json($pregunta, 201);
    }

    // GET /api/preguntas/{pregunta}
    public function show(PreguntaExamen $pregunta)
    {
        return response()->json($pregunta->load('opciones'));
    }

    // PUT/PATCH /api/preguntas/{pregunta}  (reemplaza las opciones por las enviadas)
    public function update(Request $request, PreguntaExamen $pregunta)
    {
        $datos = $request->validate(self::reglas());
        self::exigirCorrecta($datos['opciones']);

        DB::transaction(function () use ($pregunta, $datos) {
            $pregunta->update(Arr::only($datos, ['enunciado', 'tipo', 'puntaje']));
            $pregunta->opciones()->delete();
            $pregunta->opciones()->createMany($datos['opciones']);
        });

        return response()->json($pregunta->fresh('opciones'));
    }

    // DELETE /api/preguntas/{pregunta}
    public function destroy(PreguntaExamen $pregunta)
    {
        DB::transaction(function () use ($pregunta) {
            $pregunta->opciones()->delete();
            $pregunta->delete();
        });

        return response()->noContent();
    }
}