<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    /**
     * Mostrar usuarios con búsqueda y filtros.
     */
    public function index(Request $request)
    {
        $consulta = User::with('rol');

        // Búsqueda por nombre o correo.
        if ($request->filled('buscar')) {
            $buscar = $request->buscar;

            $consulta->where(function ($query) use ($buscar) {
                $query->where('primer_nombre', 'like', "%{$buscar}%")
                    ->orWhere('segundo_nombre', 'like', "%{$buscar}%")
                    ->orWhere('primer_apellido', 'like', "%{$buscar}%")
                    ->orWhere('segundo_apellido', 'like', "%{$buscar}%")
                    ->orWhere('email', 'like', "%{$buscar}%");
            });
        }

        // Filtro por rol.
        if ($request->filled('rol')) {
            $consulta->where('rol_id', $request->rol);
        }

        // Filtro por estado (habilitados por defecto).
        $estado = $request->input('estado', '1');

        if (!in_array($estado, ['0', '1'], true)) {
            $estado = '1';
        }

        $consulta->where('activo', $estado === '1');

        $usuarios = $consulta
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $roles = Rol::orderBy('nombre')->get();

        return view('manager.usuarios.index', compact(
            'usuarios',
            'roles',
            'estado'
        ));
    }

    public function updateRol(Request $request, User $usuario)
    {
        $request->validate([
            'rol_id' => [
                'required',
                'integer',
                Rule::exists('roles', 'id'),
            ],
        ]);

        $usuario->update([
            'rol_id' => $request->rol_id,
        ]);

        return back()->with(
            'success',
            'El rol del usuario se actualizó correctamente.'
        );
    }

    public function cambiarEstado(User $usuario)
    {
        $usuario->update([
            'activo' => !$usuario->activo,
        ]);

        $mensaje = $usuario->activo
            ? 'La cuenta se habilitó correctamente.'
            : 'La cuenta se inhabilitó correctamente.';

        return back()->with('success', $mensaje);
    }
}
