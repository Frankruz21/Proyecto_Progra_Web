<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificado;
use App\Models\Curso;
use App\Models\Matricula;
use App\Models\ProgresoLeccion;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class DashboardEstController extends Controller
{
    private const CURSOS_VISIBLES = 3;
    private const ACTIVIDADES_VISIBLES = 5;

    // Colores de las miniaturas del dashboard (clases course-thumbnail-* y activo-*)
    private const PALETA = ['blue', 'green', 'petroleum'];

    // Palabra clave del nombre de la categoría => ícono de Bootstrap Icons
    private const ICONOS = [
        'program' => 'code-slash',
        'tecnolog' => 'code-slash',
        'dise' => 'palette-fill',
        'product' => 'graph-up-arrow',
        'datos' => 'database-fill',
    ];

    public function index()
    {
        $uid = Auth::id();

        // Una sola consulta con los cursos del estudiante, su matrícula y su avance
        $cursos = Curso::query()
            ->whereHas('matriculas', fn ($q) => $q->where('user_id', $uid)->where('estado', '!=', 'cancelado'))
            ->with([
                'categoria:id,nombre',
                'matriculas' => fn ($q) => $q->where('user_id', $uid)->with('progreso'),
            ])
            ->withCount(['lecciones as lecciones_count' => fn ($q) => $q->where('modulos.activo', true)])
            ->get()
            ->map(fn (Curso $curso) => $this->tarjetaCurso($curso));

        $matriculaIds = $cursos->pluck('matricula_id')->filter()->values();

        // Tarjetas superiores
        $resumen = [
            'inscritos' => $cursos->count(),
            'en_progreso' => $cursos->where('estado', 'activo')->count(),
            'completados' => $cursos->where('estado', 'finalizado')->count(),
            'certificados' => Certificado::where('user_id', $uid)->where('estado', 'emitido')->count(),
        ];

        // "Continúa aprendiendo": primero los que están en progreso (el más reciente arriba),
        // luego los que no han empezado y al final los completados
        $orden = ['activo' => 0, 'pending' => 1, 'finalizado' => 2];
        $cursosActivos = $cursos
            ->sortBy([
                fn ($a, $b) => $orden[$a['estado']] <=> $orden[$b['estado']],
                fn ($a, $b) => $b['ultimo_avance'] <=> $a['ultimo_avance'],
            ])
            ->take(self::CURSOS_VISIBLES)
            ->values();

        // "Mi progreso"
        $porcentajeGeneral = $cursos->isEmpty() ? 0 : (int) round($cursos->avg('porcentaje'));

        $minutos = (int) ProgresoLeccion::whereIn('progreso_lecciones.matricula_id', $matriculaIds)
            ->where('progreso_lecciones.completada', true)
            ->join('lecciones', 'lecciones.id', '=', 'progreso_lecciones.leccion_id')
            ->sum('lecciones.duracion_min');

        $progresoGeneral = [
            'porcentaje' => $porcentajeGeneral,
            'lecciones' => ProgresoLeccion::whereIn('matricula_id', $matriculaIds)->where('completada', true)->count(),
            'tiempo' => $this->tiempoLegible($minutos),
            'actividades' => $this->contarActividades($uid),
        ];

        $motivacion = $this->mensajeMotivacional($resumen['inscritos'], $porcentajeGeneral);
        $actividad = $this->actividadReciente($uid, $matriculaIds);

        return view('student.dashboard', compact(
            'resumen', 'cursosActivos', 'progresoGeneral', 'motivacion', 'actividad'
        ));
    }

    private function tarjetaCurso(Curso $curso): array
    {
        $matricula = $curso->matriculas->first();
        $progreso = $matricula?->progreso;
        $porcentaje = (int) round((float) ($progreso?->porcentaje ?? 0));

        $estado = match (true) {
            $matricula?->estado === 'finalizado', $porcentaje >= 100 => 'finalizado',
            $porcentaje > 0 => 'activo',
            default => 'pending',
        };

        if ($estado === 'finalizado') {
            $porcentaje = 100;
        }

        $categoria = $curso->categoria?->nombre ?? 'Curso';
        $icono = 'book-fill';
        foreach (self::ICONOS as $clave => $bootstrapIcon) {
            if (str_contains(mb_strtolower($categoria), $clave)) {
                $icono = $bootstrapIcon;
                break;
            }
        }

        $total = (int) $curso->lecciones_count;
        $hechas = min($total, (int) ($progreso?->lecciones_completadas ?? 0));

        return [
            'id' => $curso->id,
            'matricula_id' => $matricula?->id,
            'titulo' => $curso->titulo,
            'categoria' => $categoria,
            'estado' => $estado,
            'porcentaje' => $porcentaje,
            'lecciones_hechas' => $hechas,
            'lecciones_total' => $total,
            'color' => self::PALETA[((int) $curso->categoria_id) % count(self::PALETA)],
            'icono' => $icono,
            // Los completados llevan a "Mis cursos"; el resto, directo al aula
            'url' => $estado === 'finalizado' ? route('student.cursos') : route('student.aula', $curso->id),
            'texto_enlace' => match ($estado) {
                'finalizado' => 'Ver mis cursos',
                'pending' => 'Comenzar',
                default => 'Continuar',
            },
            'ultimo_avance' => $progreso?->fecha_ultimo_avance ?? $matricula?->fecha_matricula,
        ];
    }

    /** Eventos recientes: lecciones completadas, matrículas y certificados obtenidos. */
    private function actividadReciente(int $uid, Collection $matriculaIds): Collection
    {
        $limite = self::ACTIVIDADES_VISIBLES;

        $lecciones = ProgresoLeccion::whereIn('matricula_id', $matriculaIds)
            ->where('completada', true)
            ->whereNotNull('fecha_completada')
            ->with(['leccion:id,titulo', 'matricula.curso:id,titulo'])
            ->orderByDesc('fecha_completada')
            ->limit($limite)
            ->get()
            ->map(fn ($p) => [
                'fecha' => $p->fecha_completada,
                'titulo' => 'Lección completada',
                'detalle' => ($p->matricula?->curso?->titulo ?? 'Curso') . ' · ' . ($p->leccion?->titulo ?? 'Lección'),
                'icono' => 'check-lg',
                'clase_icono' => 'activity-finalizado',
                'estado' => 'Completado',
                'clase_estado' => 'status-finalizado',
            ]);

        $matriculas = Matricula::where('user_id', $uid)
            ->where('estado', '!=', 'cancelado')
            ->with('curso:id,titulo')
            ->orderByDesc('fecha_matricula')
            ->limit($limite)
            ->get()
            ->map(fn ($m) => [
                'fecha' => $m->fecha_matricula,
                'titulo' => 'Matrícula realizada',
                'detalle' => $m->curso?->titulo ?? 'Curso',
                'icono' => 'play-fill',
                'clase_icono' => 'activity-course',
                'estado' => 'Inscrito',
                'clase_estado' => 'status-started',
            ]);

        $certificados = Certificado::where('user_id', $uid)
            ->where('estado', 'emitido')
            ->with('curso:id,titulo')
            ->orderByDesc('fecha_emision')
            ->limit($limite)
            ->get()
            ->map(fn ($c) => [
                'fecha' => $c->fecha_emision,
                'titulo' => 'Certificado obtenido',
                'detalle' => $c->curso?->titulo ?? 'Curso',
                'icono' => 'award-fill',
                'clase_icono' => 'activity-exam',
                'estado' => 'Obtenido',
                'clase_estado' => 'status-score',
            ]);

        return $lecciones->concat($matriculas)->concat($certificados)
            ->filter(fn ($a) => $a['fecha'] !== null)
            ->sortByDesc('fecha')
            ->take($limite)
            ->values()
            ->map(fn ($a) => $a + ['cuando' => $this->etiquetaFecha($a['fecha'])]);
    }

    /** Intentos de examen + envíos de código. Si esas tablas no tienen user_id, se cuentan como 0. */
    private function contarActividades(int $uid): int
    {
        $total = 0;

        foreach ([\App\Models\IntentoExamen::class, \App\Models\EnvioCodigo::class] as $clase) {
            if (! class_exists($clase)) {
                continue;
            }

            $tabla = (new $clase)->getTable();

            if (Schema::hasTable($tabla) && Schema::hasColumn($tabla, 'user_id')) {
                $total += $clase::where('user_id', $uid)->count();
            }
        }

        return $total;
    }

    private function tiempoLegible(int $minutos): string
    {
        if ($minutos < 60) {
            return $minutos . ' min';
        }

        $horas = round($minutos / 60, 1);
        $texto = rtrim(rtrim(number_format($horas, 1, '.', ''), '0'), '.');

        return $texto . ($horas == 1 ? ' hora' : ' horas');
    }

    private function mensajeMotivacional(int $inscritos, int $porcentaje): array
    {
        return match (true) {
            $inscritos === 0 => ['titulo' => '¡Empieza hoy!', 'texto' => 'Explora el catálogo y matricúlate en tu primer curso.'],
            $porcentaje >= 100 => ['titulo' => '¡Felicitaciones!', 'texto' => 'Completaste todos tus cursos. ¡Es hora de un nuevo reto!'],
            $porcentaje >= 50 => ['titulo' => '¡Vas por buen camino!', 'texto' => 'Mantén tu ritmo de aprendizaje. Cada lección cuenta.'],
            $porcentaje > 0 => ['titulo' => '¡Buen comienzo!', 'texto' => 'Sigue avanzando: cada lección te acerca a tu meta.'],
            default => ['titulo' => '¡Es hora de empezar!', 'texto' => 'Elige un curso y completa tu primera lección.'],
        };
    }

    private function etiquetaFecha(Carbon $fecha): string
    {
        $dias = (int) abs($fecha->copy()->startOfDay()->diffInDays(now()->startOfDay()));

        return match (true) {
            $dias === 0 => 'Hoy',
            $dias === 1 => 'Ayer',
            $dias < 30 => "Hace {$dias} días",
            default => $fecha->copy()->locale('es')->translatedFormat('j \d\e F \d\e Y'),
        };
    }
}