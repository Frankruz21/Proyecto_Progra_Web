<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use Illuminate\Support\Facades\Auth;

class CursoEstController extends Controller
{
    private const PALETA = ['blue', 'green', 'purple', 'orange'];

    // Palabra clave del nombre de la categoría => ícono de Bootstrap Icons
    private const ICONOS = [
        'program' => 'code-slash',
        'dise' => 'palette',
        'tecnolog' => 'laptop',
        'datos' => 'database',
    ];

    public function index()
    {
        $uid = Auth::id();

        $cursos = Curso::query()
            ->whereHas('matriculas', fn ($q) => $q->where('user_id', $uid)->where('estado', '!=', 'cancelado'))
            ->with([
                'categoria',
                'instructor',
                // Solo la matrícula del estudiante autenticado
                'matriculas' => fn ($q) => $q->where('user_id', $uid)->with('progreso'),
            ])
            ->withCount(['lecciones as lecciones_count' => fn ($q) => $q->where('modulos.activo', true)])
            ->get()
            ->sortByDesc(fn ($curso) => $curso->matriculas->first()?->fecha_matricula)
            ->values()
            ->map(fn (Curso $curso) => $this->tarjeta($curso));

        $stats = [
            'total' => $cursos->count(),
            'progress' => $cursos->where('estado', 'progress')->count(),
            'completed' => $cursos->where('estado', 'completed')->count(),
            'pending' => $cursos->where('estado', 'pending')->count(),
        ];

        return view('student.cursos.index', compact('cursos', 'stats'));
    }

    private function tarjeta(Curso $curso): array
    {
        $matricula = $curso->matriculas->first();
        $porcentaje = (int) round((float) ($matricula?->progreso?->porcentaje ?? 0));

        $estado = match (true) {
            $matricula?->estado === 'finalizado', $porcentaje >= 100 => 'completed',
            $porcentaje > 0 => 'progress',
            default => 'pending',
        };

        if ($estado === 'completed') {
            $porcentaje = 100;
        }

        $categoria = $curso->categoria?->nombre ?? 'Curso';
        $icono = 'book';
        foreach (self::ICONOS as $clave => $bootstrapIcon) {
            if (str_contains(mb_strtolower($categoria), $clave)) {
                $icono = $bootstrapIcon;
                break;
            }
        }

        return [
            'id' => $curso->id,
            'titulo' => $curso->titulo,
            'categoria' => $categoria,
            'instructor' => $curso->instructor?->nombre_completo ?: 'Instructor del curso',
            'estado' => $estado,
            'porcentaje' => $porcentaje,
            'lecciones' => (int) $curso->lecciones_count,
            'horas' => $curso->duracion_horas,
            // El color es estable por categoría
            'color' => self::PALETA[((int) $curso->categoria_id) % count(self::PALETA)],
            'icono' => $icono,
            'descripcion' => $curso->descripcion_corta,
            'imagen' => $curso->portada ? asset('storage/' . $curso->portada) : null,
            // Opcionales: solo existen si la tabla cursos tiene estas columnas
            'color_fondo' => $curso->getAttributes()['color_fondo'] ?? null,
            'icono_svg' => $curso->getAttributes()['icono_svg'] ?? null,
        ];
    }
}