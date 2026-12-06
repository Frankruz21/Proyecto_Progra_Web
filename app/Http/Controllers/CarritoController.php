<?php

namespace App\Http\Controllers;

use App\Exceptions\CarritoException;
use App\Models\Carrito_Items;
use App\Models\Curso;
use App\Services\CarritoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Services\CuponService;
use DomainException;

class CarritoController extends Controller
{
    public function __construct(private CarritoService $carritos, private CuponService $cupones)
    {
    }

    public function index(Request $request): View
    {
        $carrito = $this->carritos->carritoAbierto($request->user());
        $quitados = collect(session('quitados', []));

        if ($carrito) {
            $quitados = $quitados->merge($this->carritos->sincronizar($carrito))->unique()->values();
            $carrito->load('items.curso');
        }

        $resumen = $carrito ? $this->carritos->resumenDelCarrito($carrito) : $this->carritos->resumen([]);

        return view('public.carrito.index', [
            'items' => $carrito?->items ?? collect(),
            'subtotal' => $resumen['subtotal'],
            'descuento' => $resumen['descuento'],
            'isv' => $resumen['isv_15'],
            'total' => $resumen['gravado_15'],
            'cupon' => $resumen['cupon'] ?? null,
            'avisoCupon' => $resumen['aviso'] ?? null,
            'quitados' => $quitados,
        ]);
    }

    public function aplicarCupon(Request $request): RedirectResponse
    {
        $datos = $request->validate(['codigo' => 'required|string|max:50']);

        $carrito = $this->carritos->carritoAbierto($request->user());

        if (! $carrito || $carrito->items()->doesntExist()) {
            return back()->with('error', 'Agrega al menos un curso antes de aplicar un cupón.');
        }

        try {
            $this->cupones->aplicar($carrito, $datos['codigo']);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Cupón aplicado correctamente.');
    }

    public function quitarCupon(Request $request): RedirectResponse
    {
        if ($carrito = $this->carritos->carritoAbierto($request->user())) {
            $this->cupones->quitar($carrito);
        }

        return back()->with('info', 'Quitaste el cupón de tu carrito.');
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
