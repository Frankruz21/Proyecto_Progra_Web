<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use Illuminate\Http\Request;

class CursoEstudianteController extends Controller

{
    public function index(Request $request)
    {
        $cursos = Curso::with('categoria')
            ->where('estado', 'activo') // solo cursos activos
            ->latest()->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $cursos
        ], 200);
    }
}