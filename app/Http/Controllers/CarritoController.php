<?php

namespace App\Http\Controllers;

use App\Exceptions\CarritoException;
use App\Models\Carrito_Items;
use App\Models\Curso;
use App\Services\CarritoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CarritoController extends Controller
{
    public function __construct(private CarritoService $carritos)
    {
    }

    public function index(Request $request): View
    {
        $carrito = $this->carritos->carritoAbierto($request->user());

        // Avisos de cursos quitados en un paso anterior (checkout o "Continuar al pago").
        $quitados = collect(session('quitados', []));

        if ($carrito) {
            // Saca cursos ya adquiridos y actualiza precios antes de mostrar nada.
            $quitados = $quitados->merge($this->carritos->sincronizar($carrito))->unique()->values();
            $carrito->load('items.curso');
        }

        $items = $carrito?->items ?? collect();
        $subtotal = (float) $items->sum('precio_unitario');
        $descuento = 0.0;   // Los cupones se conectarán después.
        $total = max(0, $subtotal - $descuento);

        return view('public.carrito.index', compact('items', 'subtotal', 'descuento', 'total', 'quitados'));
    }

    public function agregar(Request $request, int $curso): RedirectResponse
    {
        $curso = Curso::findOrFail($curso);

        try {
            $item = $this->carritos->agregar($request->user(), $curso);
        } catch (CarritoException $e) {
            return back()->with('error', $e->getMessage());
        }

        // "Inscribirme ahora" lleva directo al carrito para terminar la compra.
        if ($request->boolean('comprar_ahora')) {
            return redirect()->route('carrito.index');
        }

        return back()->with(
            $item->wasRecentlyCreated ? 'success' : 'info',
            $item->wasRecentlyCreated
                ? 'El curso se agregó a tu carrito.'
                : 'Este curso ya estaba en tu carrito.'
        );
    }

    public function quitar(Request $request, Carrito_Items $item): RedirectResponse
    {
        // Solo se pueden quitar ítems del propio carrito.
        abort_unless($item->carrito?->user_id === $request->user()->id, 403);

        $item->delete();

        return back()->with('success', 'El curso se quitó de tu carrito.');
    }

    public function vaciar(Request $request): RedirectResponse
    {
        $this->carritos->carritoAbierto($request->user())?->items()->delete();

        return back()->with('success', 'Tu carrito quedó vacío.');
    }

    /** Revalida el carrito justo antes de pasar al pago. */
    public function continuar(Request $request): RedirectResponse
    {
        $carrito = $this->carritos->carritoAbierto($request->user());

        if (! $carrito) {
            return redirect()->route('carrito.index')->with('error', 'Tu carrito está vacío.');
        }

        $quitados = $this->carritos->sincronizar($carrito);

        if ($quitados->isNotEmpty()) {
            // El carrito ya no los tiene; se pasan los títulos para que la vista explique qué se quitó.
            return redirect()->route('carrito.index')->with('quitados', $quitados->all());
        }

        if (! $carrito->items()->exists()) {
            return redirect()->route('carrito.index')->with('error', 'Tu carrito está vacío.');
        }

        return redirect()->route('checkout.index');
    }
}
