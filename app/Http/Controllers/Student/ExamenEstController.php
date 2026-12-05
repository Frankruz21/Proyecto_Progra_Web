<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Examen;
use App\Models\IntentoExamen;
use App\Models\Modulo;
use App\Services\ExamenEstService;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExamenEstController extends Controller
{
    public function __construct(private ExamenEstService $service)
    {
    }

    // GET /estudiante/examen/{examen}
    // Página con el historial de intentos y el botón Empezar
    public function show(Examen $examen)
    {
        return view('student.examen.resolver', [
            'examen' => $examen,
            'volver' => $this->urlAula($examen),
        ] + $this->service->historial($examen, auth()->id()));
    }

    // POST /estudiante/examen/{examen}/iniciar
    public function iniciar(Examen $examen): JsonResponse
    {
        try {
            $intento = $this->service->iniciar($examen, auth()->id());
        } catch (DomainException $e) {
            return $this->error($e);
        }

        return response()->json($this->service->payload($intento, $examen));
    }

    // POST /estudiante/examen/intentos/{intento}/responder
    // Body: { "pregunta_id": 1, "opciones": [3] }
    public function responder(Request $request, IntentoExamen $intento): JsonResponse
    {
        abort_unless($intento->user_id === auth()->id(), 403);

        $datos = $request->validate([
            'pregunta_id' => ['required', 'integer'],
            'opciones'    => ['required', 'array', 'min:1'],
            'opciones.*'  => ['integer', 'distinct'],
        ]);

        try {
            $respuesta = $this->service->responder(
                $intento,
                (int) $datos['pregunta_id'],
                array_map('intval', $datos['opciones'])
            );
        } catch (DomainException $e) {
            return $this->error($e);
        }

        return response()->json($respuesta);
    }

    // Al aula, en la lección de este examen (no a la lista de cursos)
    private function urlAula(Examen $examen): string
    {
        $leccion = $examen->leccion;
        $cursoId = $leccion ? Modulo::find($leccion->modulo_id)?->curso_id : null;

        return $cursoId
            ? route('student.aula', ['curso' => $cursoId, 'leccion' => $leccion->id])
            : route('student.cursos');
    }

    private function error(DomainException $e): JsonResponse
    {
        return response()->json(['message' => $e->getMessage()], $e->getCode() ?: 422);
    }
}