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

        // Usuarios registrados por rol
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

        // Top 5 de cursos más vendidos.
        // Solo se consideran órdenes pagadas con pagos aprobados.
        $topCursosVendidos = Curso::query()
            ->select('cursos.id', 'cursos.titulo')
            ->selectRaw('COUNT(orden__detalles.id) AS total_ventas')
            ->join(
                'orden__detalles',
                'orden__detalles.curso_id',
                '=',
                'cursos.id'
            )
            ->join(
                'ordenes',
                'ordenes.id',
                '=',
                'orden__detalles.orden_id'
            )
            ->where('ordenes.estado', 'pagada')
            ->whereExists(function ($query) {
                $query->selectRaw('1')
                    ->from('pagos')
                    ->whereColumn('pagos.orden_id', 'ordenes.id')
                    ->where('pagos.estado', 'aprobado');
            })
            ->groupBy('cursos.id', 'cursos.titulo')
            ->orderByDesc('total_ventas')
            ->limit(5)
            ->get();

        return view('manager.dashboard', compact(
            'estadisticas',
            'ultimosUsuarios',
            'ultimosCursos',
            'ultimasPostulaciones',
            'cursosBorrador',
            'usuariosPorRol',
            'topCursosVendidos'
        ));
    }
}
