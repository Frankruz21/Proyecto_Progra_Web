<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Student\AccesoEstudiante;
use App\Models\Curso;
use App\Models\Leccion;
use App\Models\Progreso;
use App\Models\ProgresoLeccion;
use App\Models\Certificado;
use Illuminate\Support\Facades\DB;

class AulaEstController extends Controller
{
    use AccesoEstudiante;

    public function show(Curso $curso, ?Leccion $leccion = null)
    {
        $matricula = $this->matriculaActiva($curso->id);

        // Sin matrícula solo se pueden ver las lecciones marcadas como vista previa
        if (! $matricula && ! ($leccion && $leccion->es_preview)) {
            abort(403, 'Debes estar matriculado en este curso para entrar al aula.');
        }

        $modulos = $this->modulosConLecciones($curso);
        $lecciones = $modulos->flatMap(fn ($m) => $m->lecciones)->values();

        // La lección pedida debe pertenecer a este curso
        if ($leccion) {
            abort_unless($lecciones->contains('id', $leccion->id), 404);
        }

        $completadas = $matricula
            ? ProgresoLeccion::where('matricula_id', $matricula->id)
                ->where('completada', true)
                ->pluck('leccion_id')
                ->all()
            : [];

        // Sin lección en la URL: la primera pendiente (o la primera del curso)
        $actual = $leccion
            ?? $lecciones->first(fn ($l) => ! in_array($l->id, $completadas))
            ?? $lecciones->first();

        $moduloActual = null;
        if ($actual) {
            $actual->load(['recursos', 'examen', 'ejercicioCodigo']);
            $moduloActual = $modulos->first(fn ($m) => $m->lecciones->contains('id', $actual->id));
        }

        $total = $lecciones->count();
        $hechas = $lecciones->pluck('id')->intersect($completadas)->count();
        $porcentaje = $total > 0 ? (int) round($hechas / $total * 100) : 0;

        $embed = $this->urlEmbebida($actual?->url_contenido);
        $enlace = $embed ? null : $this->urlHttp($actual?->url_contenido);

        $testimonios = app(\App\Services\TestimonioCursoService::class)->obtenerPorCurso($curso);

        return view('student.aula.show', compact(
            'curso', 'modulos', 'actual', 'moduloActual', 'completadas',
            'porcentaje', 'matricula', 'embed', 'enlace', 'testimonios'
        ));
    }

    public function marcar(Curso $curso, Leccion $leccion)
    {
        $matricula = $this->matriculaActiva($curso->id);
        abort_unless($matricula, 403, 'Debes estar matriculado en este curso.');

        $lecciones = $this->modulosConLecciones($curso)->flatMap(fn ($m) => $m->lecciones)->values();
        abort_unless($lecciones->contains('id', $leccion->id), 404);

        DB::transaction(function () use ($matricula, $curso, $leccion, $lecciones) {
            ProgresoLeccion::updateOrCreate(
                ['matricula_id' => $matricula->id, 'leccion_id' => $leccion->id],
                ['completada' => true, 'fecha_completada' => now()]
            );

            $total = $lecciones->count();
            $hechas = ProgresoLeccion::where('matricula_id', $matricula->id)
                ->where('completada', true)
                ->whereIn('leccion_id', $lecciones->pluck('id'))
                ->count();

            $terminado = $total > 0 && $hechas >= $total;

            // Resumen del curso: se actualiza cada vez que se completa una lección
            $progreso = Progreso::firstOrNew(['user_id' => $matricula->user_id, 'curso_id' => $curso->id]);
            $progreso->fill([
                'matricula_id' => $matricula->id,
                'lecciones_completadas' => $hechas,
                'total_lecciones' => $total,
                'porcentaje' => $total > 0 ? round($hechas / $total * 100, 2) : 0,
                'fecha_ultimo_avance' => now(),
            ]);
            $progreso->fecha_completado = $terminado ? ($progreso->fecha_completado ?? now()) : null;
            $progreso->save();

            if ($terminado && $matricula->estado !== 'finalizado') {
                $matricula->update(['estado' => 'finalizado', 'fecha_finalizacion' => now()]);
            }
        });

        // Se continúa con la siguiente lección, o se queda en la última
        $indice = $lecciones->search(fn ($l) => (int) $l->id === (int) $leccion->id);
        $siguiente = $lecciones->get($indice + 1) ?? $leccion;

        return redirect()
            ->route('student.aula', [$curso, $siguiente])
            ->with('success', 'Lección completada. ¡Sigue así!');
    }

    public function desmarcar(Curso $curso, Leccion $leccion)
    {
        $matricula = $this->matriculaActiva($curso->id);
        abort_unless($matricula, 403, 'Debes estar matriculado en este curso.');

        $lecciones = $this->modulosConLecciones($curso)->flatMap(fn ($m) => $m->lecciones)->values();
        abort_unless($lecciones->contains('id', $leccion->id), 404);

        // Con un certificado emitido el curso ya quedó acreditado y no se puede desmarcar lecciones
        $tieneCertificado = Certificado::where('matricula_id', $matricula->id)
            ->where('estado', 'emitido')
            ->exists();

        if ($tieneCertificado) {
            return redirect()
                ->route('student.aula', [$curso, $leccion])
                ->with('error', 'Este curso ya tiene un certificado emitido, por eso no se pueden desmarcar lecciones.');
        }

        DB::transaction(function () use ($matricula, $curso, $leccion, $lecciones) {
            // Solo se actualiza si la lección estaba registrada; no se crea ninguna fila nueva
            ProgresoLeccion::where('matricula_id', $matricula->id)
                ->where('leccion_id', $leccion->id)
                ->update(['completada' => false, 'fecha_completada' => null]);

            $total = $lecciones->count();
            $hechas = ProgresoLeccion::where('matricula_id', $matricula->id)
                ->where('completada', true)
                ->whereIn('leccion_id', $lecciones->pluck('id'))
                ->count();

            $terminado = $total > 0 && $hechas >= $total;

            $progreso = Progreso::firstOrNew(['user_id' => $matricula->user_id, 'curso_id' => $curso->id]);
            $progreso->fill([
                'matricula_id' => $matricula->id,
                'lecciones_completadas' => $hechas,
                'total_lecciones' => $total,
                'porcentaje' => $total > 0 ? round($hechas / $total * 100, 2) : 0,
            ]);
            $progreso->fecha_completado = $terminado ? ($progreso->fecha_completado ?? now()) : null;
            $progreso->save();

            // Si el curso estaba finalizado y ya no está completo, vuelve a estar activo
            if (! $terminado && $matricula->estado === 'finalizado') {
                $matricula->update(['estado' => 'activo', 'fecha_finalizacion' => null]);
            }
        });

        // Se queda en la misma lección
        return redirect()
            ->route('student.aula', [$curso, $leccion])
            ->with('success', 'La lección volvió a quedar pendiente.');
    }

    private function modulosConLecciones(Curso $curso)
    {
        return $curso->modulos()
            ->where('activo', true)
            ->orderBy('orden')
            ->with(['lecciones' => fn ($q) => $q->orderBy('orden')])
            ->get();
    }

    // YouTube o Vimeo => URL para incrustar en un iframe
    private function urlEmbebida(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        if (preg_match('~(?:youtube\.com/watch\?(?:[^#]*&)?v=|youtu\.be/|youtube\.com/embed/)([A-Za-z0-9_-]{11})~', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }

        if (preg_match('~vimeo\.com/(?:video/)?(\d+)~', $url, $m)) {
            return 'https://player.vimeo.com/video/' . $m[1];
        }

        return null;
    }

    private function urlHttp(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        return in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true) ? $url : null;
    }
}
