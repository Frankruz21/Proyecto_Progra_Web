<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Curso;
use App\Models\Testimonio;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $buscar = trim((string) $request->query('buscar', ''));
        $buscar = mb_substr($buscar, 0, 100);

        $consultaCursos = Curso::query()
            ->join('categorias', 'categorias.id', '=', 'cursos.categoria_id')
            ->join('perfil_instructores', 'perfil_instructores.id', '=', 'cursos.instructor_id')
            ->join('users', 'users.id', '=', 'perfil_instructores.user_id')
            ->whereNotNull('cursos.fecha_publicacion')
            ->where('cursos.fecha_publicacion', '<=', now())
            ->select(
                'cursos.id',
                'cursos.titulo',
                'cursos.slug',
                'cursos.descripcion_corta',
                'cursos.precio',
                'cursos.duracion_horas',
                'categorias.nombre as categoria_nombre'
            )
            ->selectRaw("CONCAT_WS(' ', users.primer_nombre, users.segundo_nombre, users.primer_apellido, users.segundo_apellido) as instructor_nombre")
            ->selectSub(
                DB::table('modulos')
                    ->join('lecciones', 'lecciones.modulo_id', '=', 'modulos.id')
                    ->selectRaw('COUNT(lecciones.id)')
                    ->whereColumn('modulos.curso_id', 'cursos.id')
                    ->where('modulos.activo', true),
                'lecciones_count'
            )
            ->selectSub(
                DB::table('testimonios')
                    ->selectRaw('AVG(testimonios.calificacion)')
                    ->whereColumn('testimonios.curso_id', 'cursos.id')
                    ->where('testimonios.aprobado', true),
                'calificacion_promedio'
            )
            ->selectSub(
                DB::table('testimonios')
                    ->selectRaw('COUNT(testimonios.id)')
                    ->whereColumn('testimonios.curso_id', 'cursos.id')
                    ->where('testimonios.aprobado', true),
                'opiniones_count'
            );

        if ($buscar !== '') {
            $termino = '%' . $buscar . '%';

            $consultaCursos->where(function ($consulta) use ($termino) {
                $consulta->where('cursos.titulo', 'like', $termino)
                    ->orWhere('cursos.descripcion_corta', 'like', $termino)
                    ->orWhere('cursos.descripcion', 'like', $termino)
                    ->orWhere('categorias.nombre', 'like', $termino);
            });

            $consultaCursos->orderByDesc('cursos.es_destacado');
        } else {
            $consultaCursos->where('cursos.es_destacado', true);
        }

        $cursos = $consultaCursos
            ->orderByDesc('cursos.fecha_publicacion')
            ->orderBy('cursos.titulo')
            ->limit($buscar !== '' ? 12 : 3)
            ->get();

        $testimonios = Testimonio::query()
            ->join('users', 'users.id', '=', 'testimonios.user_id')
            ->join('cursos', 'cursos.id', '=', 'testimonios.curso_id')
            ->where('testimonios.aprobado', true)
            ->whereNotNull('cursos.fecha_publicacion')
            ->where('cursos.fecha_publicacion', '<=', now())
            ->select(
                'testimonios.texto',
                'testimonios.calificacion',
                'cursos.titulo as curso_titulo'
            )
            ->selectRaw("CONCAT_WS(' ', users.primer_nombre, users.segundo_nombre, users.primer_apellido, users.segundo_apellido) as estudiante_nombre")
            ->orderByDesc('testimonios.created_at')
            ->limit(3)
            ->get();

        return view('public.home', compact('cursos', 'testimonios', 'buscar'));
    }
}

