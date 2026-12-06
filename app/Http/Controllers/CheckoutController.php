<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Ordenes;
use App\Services\CarritoService;
use App\Services\OrdenService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private CarritoService $carritos,
        private OrdenService $ordenes,
    ) {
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

        $resumen = $this->carritos->resumenDelCarrito($carrito);

        if ($resumen['aviso']) {
            return redirect()->route('carrito.index')->with('error', $resumen['aviso']);
        }

        return view('public.checkout.index', [
            'items' => $carrito->items,
            'resumen' => $resumen,
            'usuario' => $request->user(),
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $carrito = $this->carritos->carritoAbierto($request->user());

        if (! $carrito) {
            return redirect()->route('carrito.index')->with('error', 'Tu carrito está vacío.');
        }

        // Si algo cambió desde que se abrió el checkout (curso ya adquirido, precio nuevo),
        // se vuelve al carrito para que el cliente vea el total real antes de pagar.
        $quitados = $this->carritos->sincronizar($carrito);

        if ($quitados->isNotEmpty()) {
            return redirect()->route('carrito.index')->with('quitados', $quitados->all());
        }

        try {
            $orden = $this->ordenes->crearDesdeCarrito($carrito, $request->validated());
        } catch (DomainException $e) {
            return redirect()->route('carrito.index')->with('error', $e->getMessage());
        }

        return redirect()->route('checkout.confirmation', $orden);
    }

    public function confirmacion(Request $request, Ordenes $orden): View
    {
        $orden->loadMissing('carrito');

        // Solo el dueño de la orden (orden -> carrito -> user_id) puede verla.
        abort_unless($orden->carrito?->user_id === $request->user()->id, 403);

        $orden->load(['detalles.curso', 'pagos', 'factura']);

        return view('public.checkout.confirmation', [
            'orden' => $orden,
            'pago' => $orden->pagos->sortByDesc('id')->first(),
            'aulaVirtualUrl' => route('student.cursos'),
            'facturaUrl' => $orden->factura
                ? route('student.facturas.descargar', $orden->factura)
                : null,
        ]);
    }
}
