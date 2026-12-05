<?php

namespace App\View\Components;

use App\Services\CarritoService;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Controles de sesión de la barra pública:
 *  - visitante: botones de iniciar sesión y registrarse
 *  - logueado: Mis cursos, carrito (con contador), nombre de usuario y cerrar sesión
 */
class NavUsuario extends Component
{
    public int $cantidadCarrito = 0;

    public function __construct(CarritoService $carritos)
    {
        $usuario = auth()->user();

        if ($usuario) {
            $this->cantidadCarrito = $carritos->cantidadItems($usuario);
        }
    }

    public function render(): View
    {
        return view('components.nav-usuario');
    }
}
