<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Solicitud_Instructor;
use App\Models\User;
use App\Models\Rol;
use App\Models\Perfil_Instructor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PostulacionController extends Controller
{
    public function index(Request $request)
    {
        $consulta = Solicitud_Instructor::query();

        if ($request->filled('buscar')) {
            $buscar = trim($request->input('buscar'));

            $consulta->where(function ($query) use ($buscar) {
                $query->where('primer_nombre', 'like', "%{$buscar}%")
                    ->orWhere('segundo_nombre', 'like', "%{$buscar}%")
                    ->orWhere('primer_apellido', 'like', "%{$buscar}%")
                    ->orWhere('segundo_apellido', 'like', "%{$buscar}%")
                    ->orWhere('email', 'like', "%{$buscar}%");
            });
        }

        if ($request->filled('estado')) {
            $consulta->where('estado', $request->estado);
        }

        $postulaciones = $consulta
            ->orderByRaw("CASE WHEN estado = 'pendiente' THEN 0 ELSE 1 END")
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('manager.postulaciones.index', compact('postulaciones'));
    }

    public function show(Solicitud_Instructor $postulacion)
    {
        return view('manager.postulaciones.show', compact('postulacion'));
    }

    public function aprobar(Solicitud_Instructor $postulacion)
    {
        DB::transaction(function () use ($postulacion) {
            $postulacion = Solicitud_Instructor::whereKey($postulacion->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($postulacion->estado !== 'pendiente') {
                abort(422, 'Esta postulación ya fue revisada.');
            }

            $usuario = User::findOrFail($postulacion->user_id);

            $rolInstructor = Rol::where('nombre', 'Instructor')->firstOrFail();

            if (!Perfil_Instructor::where('user_id', $usuario->id)->exists()) {
                Perfil_Instructor::insert([
                    'user_id' => $usuario->id,
                    'biografia' => $postulacion->biografia,
                    'especialidad' => $postulacion->especialidad,
                    'fotografia' => null,
                    'linkedin' => null,
                    'fecha_aprobacion' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $usuario->update([
                'rol_id' => $rolInstructor->id,
            ]);

            $postulacion->update([
                'estado' => 'aprobada',
                'fecha_revision' => now(),
                'revisado_por' => auth()->id(),
                'observaciones' => null,
            ]);
        });

        return redirect()
            ->route('manager.postulaciones.show', $postulacion->id)
            ->with('success', 'La postulación fue aprobada correctamente.');
    }

    public function rechazar(Request $request, Solicitud_Instructor $postulacion)
    {
        $request->validate([
            'observaciones' => ['required', 'string'],
        ], [
            'observaciones.required' => 'Debes indicar el motivo del rechazo.',
        ]);

        DB::transaction(function () use ($postulacion, $request) {
            $postulacion = Solicitud_Instructor::whereKey($postulacion->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($postulacion->estado !== 'pendiente') {
                abort(422, 'Esta postulación ya fue revisada.');
            }

            $postulacion->update([
                'estado' => 'rechazada',
                'fecha_revision' => now(),
                'revisado_por' => auth()->id(),
                'observaciones' => $request->observaciones,
            ]);
        });

        return redirect()
            ->route('manager.postulaciones.show', $postulacion->id)
            ->with('success', 'La postulación fue rechazada correctamente.');
    }

    public function descargarCurriculum(Solicitud_Instructor $postulacion)
    {
        $ruta = $postulacion->curriculum;

        if (!$ruta || !Storage::disk('local')->exists($ruta)) {
            abort(404, 'El currículum no está disponible.');
        }

        return Storage::disk('local')->download(
            $ruta,
            'Curriculum_' . $postulacion->primer_nombre . '_' .
            $postulacion->primer_apellido . '.pdf'
        );
    }
}


