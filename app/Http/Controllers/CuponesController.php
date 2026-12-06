<?php

namespace App\Http\Controllers;

use App\Models\Cupones;
use Illuminate\Http\Request;
use App\Models\User;
use App\Services\CarritoService;
use Illuminate\Support\Facades\DB;
use App\Models\Carrito;

class CuponesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cupones = Cupones::orderByDesc('created_at')->get();

        return view('manager.cupones.index', compact('cupones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('manager.cupones.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'codigo' => 'required|string|max:50|unique:cupones,codigo',
            'tipo_descuento' => 'required|in:porcentaje,monto',
            'valor' => [
                'required',
                'numeric',
                'min:0.01',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->tipo_descuento === 'porcentaje' && $value > 100) {
                        $fail('El descuento porcentual no puede superar el 100%.');
                    }
                },
            ],
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'usos_maximos' => 'nullable|integer|min:1',
            'activo' => 'required|boolean',
        ]);

        $datos['codigo'] = strtoupper(trim($datos['codigo']));
        $datos['usos_actuales'] = 0;

        Cupones::create($datos);

        return redirect()
            ->route('manager.cupones.index')
            ->with('success', 'El cupón se creó correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cupones $cupones)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cupones $cupones)
    {
        return view('manager.cupones.edit', compact('cupones'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cupones $cupones)
    {
        $datos = $request->validate([
            'codigo' => 'required|string|max:50|unique:cupones,codigo,' . $cupones->id,
            'tipo_descuento' => 'required|in:porcentaje,monto',
            'valor' => [
                'required',
                'numeric',
                'min:0.01',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->tipo_descuento === 'porcentaje' && $value > 100) {
                        $fail('El descuento porcentual no puede superar el 100%.');
                    }
                },
            ],
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'usos_maximos' => 'nullable|integer|min:1',
            'activo' => 'required|boolean',
        ]);

        $datos['codigo'] = strtoupper(trim($datos['codigo']));

        $cupones->update($datos);

        return redirect()
            ->route('manager.cupones.index')
            ->with('success', 'El cupón se actualizó correctamente.');
    }


    public function toggleEstado(Cupones $cupones)
    {
        $cupones->update([
            'activo' => ! $cupones->activo,
        ]);

        return redirect()
            ->route('manager.cupones.index')
            ->with(
                'success',
                $cupones->activo
                    ? 'El cupón fue activado correctamente.'
                    : 'El cupón fue desactivado correctamente.'
            );
    }

    public function asignar(Cupones $cupones)
    {
        $usuarios = User::whereHas('rol', function ($query) {
                $query->where('nombre', 'Usuario');
            })
            ->where('activo', true)
            ->orderBy('primer_nombre')
            ->orderBy('primer_apellido')
            ->get();

        return view('manager.cupones.asignar', compact('cupones', 'usuarios'));
    }

    public function guardarAsignacion(Request $request, Cupones $cupones)
    {
        $datos = $request->validate([
            'usuarios' => 'required|array|min:1',
            'usuarios.*' => 'required|integer|distinct|exists:users,id',
        ]);

        if (!$cupones->activo) {
            return back()->withErrors([
                'usuarios' => 'No se puede asignar un cupón inactivo.'
            ])->withInput();
        }

        if ($cupones->fecha_inicio && $cupones->fecha_inicio->isFuture()) {
            return back()->withErrors([
                'usuarios' => 'El cupón todavía no está vigente.'
            ])->withInput();
        }

        if ($cupones->fecha_fin && $cupones->fecha_fin->isPast()) {
            return back()->withErrors([
                'usuarios' => 'El cupón ya venció.'
            ])->withInput();
        }

        if (
            $cupones->usos_maximos !== null &&
            $cupones->usos_actuales >= $cupones->usos_maximos
        ) {
            return back()->withErrors([
                'usuarios' => 'El cupón alcanzó su límite de usos.'
            ])->withInput();
        }

        $usuarios = User::whereIn('id', $datos['usuarios'])
            ->where('activo', true)
            ->whereHas('rol', function ($query) {
                $query->where('nombre', 'Usuario');
            })
            ->get();

        if ($usuarios->count() !== count($datos['usuarios'])) {
            return back()->withErrors([
                'usuarios' => 'La selección contiene usuarios no válidos.'
            ])->withInput();
        }

        DB::transaction(function () use ($usuarios, $cupones) {
            foreach ($usuarios as $usuario) {

                $carrito = Carrito::where('user_id', $usuario->id)
                    ->latest('id')
                    ->first();

                if (!$carrito) {
                    $carrito = Carrito::create([
                        'user_id' => $usuario->id,
                    ]);
                }

                $carrito->update([
                    'cupon_id' => $cupones->id,
                ]);
            }
        });

        return redirect()
            ->route('manager.cupones.index')
            ->with('success', 'Cupón asignado correctamente.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cupones $cupones)
    {
        //
    }
}
