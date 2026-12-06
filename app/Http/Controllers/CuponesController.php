<?php

namespace App\Http\Controllers;

use App\Models\Cupones;
use Illuminate\Http\Request;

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
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cupones $cupones)
    {
        //
    }
}
