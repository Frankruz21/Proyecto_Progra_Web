<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Models\Matricula;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerfilController extends Controller
{
    /**
     * Datos que cuentan para el % de "perfil completado": [etiqueta, origen, atributo].
     * Sitio web y LinkedIn son opcionales y no cuentan.
     */
    private const CAMPOS_REQUERIDOS = [
        ['Fotografía', 'usuario', 'fotografia'],
        ['Teléfono', 'usuario', 'telefono'],
        ['Especialidad', 'perfil', 'especialidad'],
        ['Años de experiencia', 'perfil', 'experiencia_anos'],
        ['Biografía', 'perfil', 'biografia'],
    ];

    public function index(Request $request): View
    {
        $usuario = $request->user();
        $perfil = $usuario->perfilInstructor;

        $estadisticas = ['cursos' => 0, 'publicados' => 0, 'estudiantes' => 0];

        if ($perfil) {
            $cursos = Curso::where('instructor_id', $perfil->id);

            $estadisticas['cursos'] = (clone $cursos)->count();

            $estadisticas['publicados'] = (clone $cursos)
                ->whereNotNull('fecha_publicacion')
                ->where('fecha_publicacion', '<=', now())
                ->count();

            // Estudiantes distintos con matrícula activa en cualquiera de sus cursos
            $estadisticas['estudiantes'] = Matricula::where('estado', 'activo')
                ->whereIn('curso_id', (clone $cursos)->select('id'))
                ->distinct()
                ->count('user_id');
        }

        $faltantes = collect(self::CAMPOS_REQUERIDOS)
            ->filter(function (array $campo) use ($usuario, $perfil) {
                [, $origen, $atributo] = $campo;
                $modelo = $origen === 'usuario' ? $usuario : $perfil;

                return blank($modelo?->{$atributo});
            })
            ->map(fn (array $campo) => $campo[0])
            ->values();

        $total = count(self::CAMPOS_REQUERIDOS);
        $estadisticas['completitud'] = (int) round(($total - $faltantes->count()) / $total * 100);

        return view('tutor.perfil', compact('perfil', 'estadisticas', 'faltantes'));
    }
}
