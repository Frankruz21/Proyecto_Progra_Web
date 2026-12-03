<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MatriculaResource;
use App\Models\Curso;
use App\Models\Perfil_Instructor;
use App\Services\EstudianteCursoService;
use Illuminate\Http\Request;

class AlumnosCursoControllerr extends Controller
{
    public function __construct(private EstudianteCursoService $service)
    {
    }

    public function index(Request $request, Curso $curso)
    {
        // Solo el instructor dueño del curso (si el admin también puede verlo, agrega esa condición)
        $perfilId = Perfil_Instructor::where('user_id', $request->user()->id)->value('id');
        abort_unless((int) $curso->instructor_id === $perfilId, 403);

        $matriculas = $this->service->listar(
            $curso,
            $request->only(['estado', 'buscar']),
            (int) $request->input('per_page', 15)
        );

        return MatriculaResource::collection($matriculas);
    }
}