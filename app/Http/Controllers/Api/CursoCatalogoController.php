<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CursoResource;
use App\Services\CatalogoCursoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Categoria;

class CursoCatalogoController extends Controller
{
    public function __construct(
        private readonly CatalogoCursoService $catalogoService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filtros = $request->only([
            'buscar',
            'categoria',
            'nivel',
            'precio',
            'orden',
        ]);

        $perPage = (int) $request->input('per_page', 9);
        $cursos = $this->catalogoService->listar($filtros, $perPage);

        return CursoResource::collection($cursos)
            ->additional([
                'filtros_aplicados' => [
                    'buscar' => $filtros['buscar'] ?? null,
                    'categoria' => $filtros['categoria'] ?? null,
                    'nivel' => $filtros['nivel'] ?? null,
                    'precio' => $filtros['precio'] ?? null,
                    'orden' => $filtros['orden'] ?? 'Más relevantes',
                ],
            ])
            ->response();
    }

    public function show(string $slug): CursoResource|JsonResponse
    {
        $curso = $this->catalogoService->buscarPorSlug($slug);

        if (! $curso) {
            return response()->json([
                'message' => 'Curso no encontrado.',
            ], 404);
        }

        return new CursoResource($curso);
    }

    public function filtros(): JsonResponse
    {
        $categorias = Categoria::query()
            ->where('activo', true)
            ->orderBy('nombre')
            ->get(['id', 'nombre', 'slug']);

        return response()->json([
            'data' => [
                'categorias' => $categorias,
            ],
        ]);
    }
}