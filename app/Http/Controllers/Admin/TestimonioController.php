<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonio;
use App\Services\TestimonioCursoService;
use Illuminate\Http\JsonResponse;

class TestimonioController extends Controller
{
    public function __construct(
        private readonly TestimonioCursoService $testimonioService
    ) {}

    public function aprobar(Testimonio $testimonio): JsonResponse
    {
        $actualizado = $this->testimonioService->aprobar($testimonio);

        return response()->json([
            'ok' => true,
            'message' => 'Testimonio aprobado.',
            'data' => [
                'id' => $actualizado->id,
                'aprobado' => (bool) $actualizado->aprobado,
            ],
        ]);
    }

    public function destroy(Testimonio $testimonio): JsonResponse
    {
        $this->testimonioService->eliminar($testimonio);

        return response()->json([
            'ok' => true,
            'message' => 'Testimonio eliminado.',
        ]);
    }
}