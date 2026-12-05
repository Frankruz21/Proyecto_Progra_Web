<?php

namespace App\Http\Controllers;

use App\Services\CarritoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private CarritoService $carritos)
    {
    }

    public function index(Request $request): View|RedirectResponse
    {
        $carrito = $this->carritos->carritoAbierto($request->user());

        if (! $carrito) {
            return redirect()->route('carrito.index')->with('error', 'Tu carrito está vacío.');
        }

        // Mismo saneamiento que el carrito: fuera cursos ya adquiridos y precios al día.
        $quitados = $this->carritos->sincronizar($carrito);

        if ($quitados->isNotEmpty()) {
            return redirect()->route('carrito.index')->with('quitados', $quitados->all());
        }

        $carrito->load('items.curso');

        if ($carrito->items->isEmpty()) {
            return redirect()->route('carrito.index')->with('error', 'Tu carrito está vacío.');
        }

        return view('public.checkout.index', [
            'items' => $carrito->items,
            'resumen' => $this->carritos->resumen($carrito->items),
        ]);
    }
}
