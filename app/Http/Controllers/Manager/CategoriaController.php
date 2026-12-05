<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Curso;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        $consulta = Categoria::query();

        if ($request->filled('buscar')) {
            $buscar = trim($request->buscar);

            $consulta->where(function ($query) use ($buscar) {
                $query->where('nombre', 'like', "%{$buscar}%")
                    ->orWhere('descripcion', 'like', "%{$buscar}%");
            });
        }

        if ($request->filled('estado')) {
            $consulta->where('activo', $request->estado === '1');
        }

        $categorias = $consulta
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        foreach ($categorias as $categoria) {
            $categoria->total_cursos = Curso::where(
                'categoria_id',
                $categoria->id
            )->count();
        }

        return view('manager.categorias.index', compact('categorias'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100', 'unique:categorias,nombre'],
            'descripcion' => ['nullable', 'string'],
        ]);

        $datos['slug'] = $this->generarSlug($datos['nombre']);

        $datos['activo'] = true;

        Categoria::create($datos);

        return back()->with('success', 'La categoría se creó correctamente.');
    }

    public function update(Request $request, Categoria $categoria)
    {
        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categorias', 'nombre')->ignore($categoria->id),
            ],
            'descripcion' => ['nullable', 'string'],
        ]);

        $datos['slug'] = $this->generarSlug($datos['nombre'], $categoria->id);

        $categoria->update($datos);

        return back()->with('success', 'La categoría se actualizó correctamente.');
    }

    public function cambiarEstado(Categoria $categoria)
    {
        $categoria->update([
            'activo' => !$categoria->activo,
        ]);

        $mensaje = $categoria->activo
            ? 'La categoría fue activada correctamente.'
            : 'La categoría fue desactivada correctamente.';

        return back()->with('success', $mensaje);
    }

    public function destroy(Categoria $categoria)
    {
        $tieneCursos = Curso::where('categoria_id', $categoria->id)->exists();

        if ($tieneCursos) {
            return back()->with(
                'error',
                'No se puede eliminar esta categoría porque tiene cursos asociados. Puedes desactivarla.'
            );
        }

        $categoria->delete();

        return back()->with('success', 'La categoría se eliminó correctamente.');
    }

    private function generarSlug(string $nombre, ?int $categoriaId = null): string
    {
        $slugBase = Str::slug($nombre);
        $slug = $slugBase;
        $contador = 2;

        while (
            Categoria::where('slug', $slug)
                ->when($categoriaId, fn ($query) => $query->where('id', '!=', $categoriaId))
                ->exists()
        ) {
            $slug = $slugBase . '-' . $contador;
            $contador++;
        }

        return $slug;
    }
}

