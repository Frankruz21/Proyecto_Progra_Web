<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Matricula;
use App\Models\Progreso;
use Illuminate\Support\Facades\Auth;

class PerfilEstController extends Controller
{
    public function index()
    {
        $usuario = Auth::user()->load('rol');

        $nombre_completo = collect([
            $usuario->primer_nombre,
            $usuario->segundo_nombre,
            $usuario->primer_apellido,
            $usuario->segundo_apellido,
        ])->filter()->implode(' ');

        $matriculas = Matricula::where('user_id', $usuario->id)->where('estado', '!=', 'cancelado');

        $inscritos = (clone $matriculas)->count();
        $completados = (clone $matriculas)->where('estado', 'finalizado')->count();

        // Promedio sobre todos los cursos inscritos (los que no han empezado cuentan 0%)
        $suma = Progreso::where('user_id', $usuario->id)->sum('porcentaje');
        $promedio = $inscritos > 0 ? min(100, (int) round($suma / $inscritos)) : 0;

        $iniciales = mb_strtoupper(
            mb_substr((string) $usuario->primer_nombre, 0, 1) . mb_substr((string) $usuario->primer_apellido, 0, 1)
        );

        return view('student.perfil.index', compact('usuario', 'nombre_completo', 'inscritos', 'completados', 'promedio', 'iniciales'));
    }
}
