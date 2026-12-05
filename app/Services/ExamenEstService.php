<?php

namespace App\Services;

use App\Models\Examen;
use App\Models\IntentoExamen;
use App\Models\PreguntaExamen;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

/**
 * Lógica del examen del lado del estudiante.
 */
class ExamenEstService
{
    private const EN_PROGRESO = 'en_progreso';
    private const FINALIZADO  = 'finalizado';

    //  Historial 

    public function historial(Examen $examen, int $userId): array
    {
        $intentos = IntentoExamen::where('examen_id', $examen->id)
            ->where('user_id', $userId)
            ->orderBy('numero_intento')
            ->get();

        return [
            'intentos'   => $intentos,
            'restantes'  => max(0, $examen->intentos_max - $intentos->count()),
            'enProgreso' => $intentos->firstWhere('estado', self::EN_PROGRESO),
            'mejor'      => $intentos->where('estado', self::FINALIZADO)->max('puntaje'),
        ];
    }

    //  Empezar o retomar un intento 

    public function iniciar(Examen $examen, int $userId): IntentoExamen
    {
        if (! $examen->preguntas()->exists()) {
            throw new DomainException('Este examen aún no tiene preguntas.', 422);
        }

        $intento = DB::transaction(function () use ($examen, $userId) {
            // un doble clic no crea dos intentos
            User::whereKey($userId)->lockForUpdate()->first();

            $intentos = IntentoExamen::where('examen_id', $examen->id)
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->get();

            // Si se sale se retoma y no consume otro intento
            $enProgreso = $intentos->firstWhere('estado', self::EN_PROGRESO);
            if ($enProgreso) {
                return $enProgreso;
            }

            if ($intentos->count() >= $examen->intentos_max) {
                return null;
            }

            return IntentoExamen::create([
                'examen_id'      => $examen->id,
                'user_id'        => $userId,
                'numero_intento' => ($intentos->max('numero_intento') ?? 0) + 1,
                'estado'         => self::EN_PROGRESO,
                'fecha_inicio'   => now(),
            ]);
        });

        if (! $intento) {
            throw new DomainException('Ya usaste todos tus intentos.', 403);
        }

        return $intento;
    }

    // Datos para la ventana del examen, preguntas sin las respuestas correctas, validar esto xd
    public function payload(IntentoExamen $intento, Examen $examen): array
    {
        $this->cargarPreguntas($examen);

        return [
            'intento' => [
                'id'     => $intento->id,
                'numero' => $intento->numero_intento,
                'max'    => $examen->intentos_max,
            ],
            'examen' => [
                'titulo' => $examen->titulo,
                'total'  => $examen->preguntas->count(),
            ],
            'preguntas' => $examen->preguntas->map(fn ($p) => [
                'id'        => $p->id,
                'tipo'      => $p->tipo,
                'enunciado' => $p->enunciado,
                'puntaje'   => (float) $p->puntaje,
                'elegir'    => $p->opciones->where('es_correcta', true)->count(),
                // mezcladar respuetas
                'opciones'  => $p->opciones->shuffle()
                    ->map(fn ($o) => ['id' => $o->id, 'texto' => $o->texto])
                    ->values(),
            ])->values(),
            // al retomar un intento mostrar las que ya estaban respondidas 
            'respondidas_ids' => $intento->respuestas()->pluck('pregunta_id')->unique()->values(),
            'progreso'        => $this->resumen($intento, $examen),
        ];
    }

    //  Responder una pregunta 

    public function responder(IntentoExamen $intento, int $preguntaId, array $elegidas): array
    {
        if ($intento->estado !== self::EN_PROGRESO) {
            throw new DomainException('Este intento ya terminó.', 422);
        }

        $examen   = $this->cargarPreguntas($intento->examen);
        $pregunta = $examen->preguntas->firstWhere('id', $preguntaId);

        if (! $pregunta) {
            throw new DomainException('La pregunta no pertenece a este examen.', 404);
        }

        if (array_diff($elegidas, $pregunta->opciones->pluck('id')->all())) {
            throw new DomainException('Opción no válida para esta pregunta.', 422);
        }

        $nCorrectas = $pregunta->opciones->where('es_correcta', true)->count();
        if (count($elegidas) !== $nCorrectas) {
            throw new DomainException("Debes elegir {$nCorrectas} respuesta(s).", 422);
        }

        $r = $this->calificar($pregunta, $elegidas);

        $guardada = DB::transaction(function () use ($intento, $pregunta, $r) {
            // bloquea el intento para que dos clics seguidos no registren la misma pregunta dos veces
            IntentoExamen::whereKey($intento->id)->lockForUpdate()->first();

            if ($intento->respuestas()->where('pregunta_id', $pregunta->id)->exists()) {
                return false;
            }

            $respuesta = $intento->respuestas()->create(['pregunta_id' => $pregunta->id]);
            $respuesta->opciones()->attach($r['elegidas']);

            return true;
        });

        if (! $guardada) {
            throw new DomainException('Ya respondiste esta pregunta.', 422);
        }

        $resumen   = $this->resumen($intento, $examen);
        $resultado = $resumen['respondidas'] >= $resumen['total']
            ? $this->finalizar($intento, $examen, $resumen)
            : null;

        return [
            'correcta'      => $r['correcta'],
            'mensaje'       => $r['correcta'] ? '¡Correcto! ¡Muy bien!' : 'Respuesta incorrecta',
            'detalle'       => $r['detalle'],      //  es_correcta true = verde, false = rojo
            'correctas_ids' => $r['correctas'],    // las buenas marcarlas en verde
            'progreso'      => $resumen,           // aciertos - total - respondidas
            'resultado'     => $resultado,         // solo en la ultima pregunta
        ];
    }

    //  Internos 

    private function cargarPreguntas(Examen $examen): Examen
    {
        return $examen->load([
            'preguntas'          => fn ($q) => $q->orderBy('id'),
            'preguntas.opciones' => fn ($q) => $q->orderBy('id'),
        ]);
    }

    private function correctasOrdenadas(PreguntaExamen $pregunta): array
    {
        return $pregunta->opciones
            ->where('es_correcta', true)
            ->sortBy('id')
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
    }

    // Acierta si se eligió el número exacto de respuestas y todas son correctas
    // En completar espacios el orden de los espacios no cuenta
    private function esCorrecta(PreguntaExamen $pregunta, array $elegidas): bool
    {
        $correctas = $this->correctasOrdenadas($pregunta);

        return count($elegidas) === count($correctas)
            && ! array_diff($elegidas, $correctas);
    }

    private function calificar(PreguntaExamen $pregunta, array $elegidas): array
    {
        $correctas = $this->correctasOrdenadas($pregunta);

        return [
            'detalle'   => array_map(
                fn ($id) => ['opcion_id' => $id, 'es_correcta' => in_array($id, $correctas, true)],
                $elegidas
            ),
            'elegidas'  => $elegidas,
            'correctas' => $correctas,
            'correcta'  => $this->esCorrecta($pregunta, $elegidas),
        ];
    }

    // como va el intento respuestas_intento + respuesta_opciones
    private function resumen(IntentoExamen $intento, Examen $examen): array
    {
        $this->cargarPreguntas($examen);
        $respuestas = $intento->respuestas()->with('opciones')->get()->keyBy('pregunta_id');

        $aciertos = 0;
        $puntos   = 0.0;

        foreach ($examen->preguntas as $p) {
            $respuesta = $respuestas->get($p->id);
            if (! $respuesta) {
                continue;
            }

            $elegidas = $respuesta->opciones->pluck('id')->map(fn ($id) => (int) $id)->values()->all();

            if ($this->esCorrecta($p, $elegidas)) {
                $aciertos++;
                $puntos += (float) $p->puntaje;
            }
        }

        $total       = $examen->preguntas->count();
        $puntosTotal = (float) $examen->preguntas->sum('puntaje');

        // puntaje del intento en porcentaje de 0 a 100 si todas las preguntas valen 0 se cuenta por aciertos
        $porcentaje = $puntosTotal > 0
            ? $puntos / $puntosTotal * 100
            : ($total ? $aciertos / $total * 100 : 0);

        return [
            'respondidas'  => $respuestas->count(),
            'aciertos'     => $aciertos,
            'total'        => $total,
            'puntos'       => $puntos,
            'puntos_total' => $puntosTotal,
            'puntaje'      => round($porcentaje, 2),
        ];
    }

    private function finalizar(IntentoExamen $intento, Examen $examen, array $resumen): array
    {
        $minimo   = $examen->puntaje_minimo;
        $aprobado = $minimo === null ? true : $resumen['puntaje'] >= (float) $minimo;

        $intento->update([
            'estado'    => self::FINALIZADO,
            'puntaje'   => $resumen['puntaje'],
            'aprobado'  => $aprobado,
            'fecha_fin' => now(),
        ]);

        $certificado = $aprobado ? $this->emitirCertificado($intento, $examen) : null;

        return $resumen + [
            'aprobado'       => (bool) $intento->aprobado,
            'numero_intento' => $intento->numero_intento,
            'intentos_max'   => $examen->intentos_max,
            'puntaje_minimo' => $minimo,
            'certificado'    => $certificado ? [
                'id'            => $certificado->id,
                'codigo'        => $certificado->codigo,
                'fecha_emision' => $certificado->fecha_emision?->toDateTimeString(),
            ] : null,
        ];
    }

    private function emitirCertificado(IntentoExamen $intento, Examen $examen): ?\App\Models\Certificado
    {
        $leccion = $examen->leccion()->with('modulo')->first();
        $cursoId = $leccion?->modulo?->curso_id;

        // emitir certificado solo al aprobar el Examen Final 
        if (! $cursoId || strtolower($leccion->tipo ?? '') !== 'taller') {
            return null;
        }

        $matricula = \App\Models\Matricula::where('user_id', $intento->user_id)
            ->where('curso_id', $cursoId)
            ->first();

        // Evita duplicados 
        $existente = \App\Models\Certificado::where('user_id', $intento->user_id)
            ->where('curso_id', $cursoId)
            ->first();

        if ($existente) {
            return $existente;
        }

        return \App\Models\Certificado::create([
            'user_id'         => $intento->user_id,
            'curso_id'        => $cursoId,
            'matricula_id'    => $matricula?->id,
            'codigo'          => 'CERT-' . now()->format('Y') . '-' . strtoupper(bin2hex(random_bytes(4))),
            'fecha_emision'   => now(),
            'url_certificado' => null,
            'estado'          => 'emitido',
        ]);
    }
}