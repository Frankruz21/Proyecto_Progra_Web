<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Models\Testimonio;
use App\Services\TestimonioCursoService;
use Illuminate\Http\Request;

class TestimonioEstController extends Controller
{
    public function __construct(
        private readonly TestimonioCursoService $testimonioService
    ) {}

    public function store(Request $request, Curso $curso)
    {
        $datos = $request->validate([
            'texto' => ['required', 'string', 'max:1000'],
            'calificacion' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $this->testimonioService->crear($request->user(), $curso, $datos);

        return back()->with('success', 'Testimonio publicado.');
    }

    public function update(Request $request, Testimonio $testimonio)
    {
        abort_if((int) $testimonio->user_id !== (int) $request->user()->id, 403);

        $datos = $request->validate([
            'texto' => ['required', 'string', 'max:1000'],
            'calificacion' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $this->testimonioService->actualizar($testimonio, $datos);

        return back()->with('success', 'Testimonio actualizado.');
    }

    public function destroy(Request $request, Testimonio $testimonio)
    {
        abort_if((int) $testimonio->user_id !== (int) $request->user()->id, 403);

        $this->testimonioService->eliminar($testimonio);

        return back()->with('success', 'Testimonio eliminado.');
    }
}