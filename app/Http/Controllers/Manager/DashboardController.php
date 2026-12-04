<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Curso;
use App\Models\Solicitud_Instructor;

class DashboardController extends Controller
{
    public function index()
    {
        // Estadísticas principales
        $estadisticas = [
            'usuarios' => User::count(),

            'cursos_publicados' => Curso::whereNotNull('fecha_publicacion')
                ->count(),

            'instructores_activos' => User::whereHas('rol', function ($query) {
                $query->where('nombre', 'Instructor');
            })
                ->where('activo', true)
                ->count(),

            'postulaciones_pendientes' => Solicitud_Instructor::where('estado', 'pendiente')
                ->count(),
        ];

        $usuariosPorRol = [
            'usuarios' => User::whereHas('rol', function ($query) {
                $query->where('nombre', 'Usuario');
            })->count(),

            'instructores' => User::whereHas('rol', function ($query) {
                $query->where('nombre', 'Instructor');
            })->count(),

            'administradores' => User::whereHas('rol', function ($query) {
                $query->where('nombre', 'Administrador');
            })->count(),
        ];

        // Últimos usuarios registrados
        $ultimosUsuarios = User::with('rol')
            ->latest()
            ->take(5)
            ->get();

        // Últimos cursos publicados
        $ultimosCursos = Curso::whereNotNull('fecha_publicacion')
            ->latest('fecha_publicacion')
            ->take(5)
            ->get();

        // Últimas postulaciones recibidas
        $ultimasPostulaciones = Solicitud_Instructor::latest()
            ->take(5)
            ->get();

        // Cursos en borrador
        $cursosBorrador = Curso::whereNull('fecha_publicacion')
            ->count();

        return view('manager.dashboard', compact(
            'estadisticas',
            'ultimosUsuarios',
            'ultimosCursos',
            'ultimasPostulaciones',
            'cursosBorrador',
            'usuariosPorRol'
        ));
    }
}

