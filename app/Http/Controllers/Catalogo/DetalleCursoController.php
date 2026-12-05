<?php

namespace App\Http\Controllers\Catalogo;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Services\CarritoService;
use App\Services\CursoDetalleService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DetalleCursoController extends Controller
{
    public function __invoke(
        Request $request,
        string $slug,
        CursoDetalleService $detalleService,
        CarritoService $carritos
    ): View
    {
        $curso = Curso::query()
            ->select('id')
            ->where('slug', $slug)
            ->whereNotNull('fecha_publicacion')
            ->where('fecha_publicacion', '<=', now())
            ->firstOrFail();

        $pagina = max($request->integer('page', 1), 1);

        $data = $detalleService->obtenerDetalle($curso, 6, $pagina);

        $modulos = $data['modulos'];

        $cursoDetalle = $data['curso'];
        $cursoDetalle->setRelation('modulos', $modulos->getCollection());

        // Estado del curso para el usuario logueado: define si puede comprarlo o no.
        $usuario = $request->user();
        $estadoMatricula = $usuario ? $carritos->estadoMatricula($usuario, $curso->id) : null;   // activo | finalizado | null
        $enCarrito = $usuario ? $carritos->estaEnCarrito($usuario, $curso->id) : false;

        return view('public.catalogo.show', [
            'curso' => $cursoDetalle,
            'estadoMatricula' => $estadoMatricula,
            'enCarrito' => $enCarrito,
            'testimonios' => $data['testimonios'],
            'modulosMeta' => [
                'total_modulos' => $modulos->total(),
                'current_page' => $modulos->currentPage(),
                'last_page' => $modulos->lastPage(),
            ],
        ]);
    }
}