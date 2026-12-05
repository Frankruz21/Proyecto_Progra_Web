<?php

namespace App\Http\Controllers\Catalogo;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Services\CarritoService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    /**
     * Las tarjetas se cargan por la API del catálogo; aquí solo se calcula, para el usuario
     * logueado, qué cursos ya tiene (activo/finalizado) o tiene en el carrito, para marcarlos.
     */
    public function index(Request $request, CarritoService $carritos): View
    {
        $estados = ['porId' => (object) [], 'porSlug' => (object) []];
        $usuario = $request->user();

        if ($usuario) {
            $mapa = [];

            foreach ($carritos->idsCursosEnCarrito($usuario) as $cursoId) {
                $mapa[$cursoId] = 'en_carrito';
            }

            // Un curso adquirido tiene prioridad sobre "en el carrito".
            foreach ($carritos->cursosAdquiridos($usuario) as $cursoId => $estado) {
                $mapa[$cursoId] = $estado;
            }

            // La API puede identificar el curso por id o por slug: se entregan ambos mapas.
            $slugs = $mapa ? Curso::whereIn('id', array_keys($mapa))->pluck('slug', 'id') : collect();

            $estados['porId'] = (object) $mapa;
            $estados['porSlug'] = (object) $slugs
                ->mapWithKeys(fn ($slug, $id) => [$slug => $mapa[$id]])
                ->all();
        }

        return view('public.catalogo.index', ['estadosCursos' => $estados]);
    }
}
