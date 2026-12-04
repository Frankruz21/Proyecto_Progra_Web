<?php

namespace App\Http\Controllers\Cursos;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Curso;
use App\Models\Idioma;
use App\Models\Matricula;
use App\Models\Nivel;
use App\Models\Perfil_Instructor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CursoController extends Controller
{
    private function obtenerPerfilInstructorId(): ?int
    {
        $user = Auth::user();

        if (! $user) {
            return null;
        }

        return Perfil_Instructor::where('user_id', $user->id)->value('id');
    }

    public function index()
    {
        // Si no hay perfil, el id 0 devuelve un paginador vacío
        $instructorId = $this->obtenerPerfilInstructorId() ?? 0;

        // KPIs sobre todos los cursos del instructor, en una sola consulta
        $resumen = Curso::where('instructor_id', $instructorId)
            ->selectRaw("COUNT(*) as total,
                         SUM(fecha_publicacion IS NOT NULL AND fecha_publicacion <= NOW()) as publicados,
                         SUM(es_destacado = 1) as destacados")
            ->first();

        $stats = [
            'total' => (int) $resumen->total,
            'publicados' => (int) $resumen->publicados,
            'destacados' => (int) $resumen->destacados,
        ];

        $cursos = Curso::with('instructor', 'categoria')
            ->where('instructor_id', $instructorId)
            ->latest()
            ->paginate(15);

        $categorias = Categoria::where('activo', true)->orderBy('nombre')->get();
        $niveles = Nivel::orderBy('id')->get();
        $idiomas = Idioma::orderBy('nombre')->get();

        return view('admin.cursos.index', compact('cursos', 'stats', 'categorias', 'niveles', 'idiomas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:100',
            'descripcion_corta' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'requisitos' => 'required|string',
            'objetivos' => 'required|string',
            'precio' => 'required|numeric|min:0',
            'duracion_horas' => 'required|numeric|min:0',
            'portada' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'video_intro_url' => 'nullable|url',
            'categoria_id' => 'required|exists:categorias,id',
            'nivel_id' => 'required|exists:niveles,id',
            'idioma_id' => 'required|exists:idiomas,id',
            'es_programacion' => 'nullable|boolean',
        ]);

        $instructorId = $this->obtenerPerfilInstructorId();

        if (! $instructorId) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['instructor_id' => 'Tu usuario no tiene un perfil de instructor registrado']);
        }

        $validated['slug'] = Str::slug($request->titulo) . '-' . Str::random(5);

        if ($request->hasFile('portada')) {
            $validated['portada'] = $request->file('portada')->store('portadas', 'public');
        }

        $validated['instructor_id'] = $instructorId;
        $validated['es_programacion'] = $request->has('es_programacion');

        Curso::create($validated);

        return redirect()->back()->with('success', '¡Curso creado exitosamente!');
    }

    public function misCursosEstudiante()
    {
        $matriculas = Matricula::with(['curso.categoria', 'curso.instructor.user'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('student.cursos.index', compact('matriculas'));
    }

    public function publicar(Curso $curso)
    {
        $curso->update(['fecha_publicacion' => now()]);

        return back()->with('success', '¡Curso publicado!');
    }

    public function destroy(Curso $curso)
    {
        abort_unless((int) $curso->instructor_id === $this->obtenerPerfilInstructorId(), 403);

        if (! is_null($curso->fecha_publicacion)) {
            return response()->json(['message' => 'No puedes eliminar un curso ya publicado.'], 422);
        }

        if ($curso->portada && ! str_starts_with($curso->portada, 'http')) {
            Storage::disk('public')->delete($curso->portada);
        }

        $curso->delete();

        return response()->json(['message' => 'Curso eliminado.']);
    }

    public function estudiantes(Curso $curso)
    {
        abort_unless((int) $curso->instructor_id === $this->obtenerPerfilInstructorId(), 403);

        return view('admin.cursos.estudiantes', compact('curso'));
    }
}