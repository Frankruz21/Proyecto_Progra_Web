<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Solicitud_Instructor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use RuntimeException;
use Throwable;

class PostulacionInstructorController extends Controller
{
    public function store(Request $request)
    {
        $usuario = Auth::user();

        // VALIDACIÓN DE LOS DATOS
        $validador = Validator::make($request->all(), [
            'telefono' => ['required', 'string', 'max:20'],
            'especialidad' => ['required', 'string', 'max:100'],
            'biografia' => ['required', 'string'],
            'curriculum' => [
                'required',
                'file',
                function ($attribute, $file, $fail) {

                    // 1. Comprobar que la subida terminó correctamente
                    if (
                        !$file instanceof UploadedFile ||
                        $file->getError() !== UPLOAD_ERR_OK ||
                        !$file->isValid()
                    ) {
                        $fail('El archivo no se pudo subir correctamente.');
                        return;
                    }

                    // 2. Tamaño máximo de 4 MB
                    if ($file->getSize() > 4 * 1024 * 1024) {
                        $fail('El currículum no puede superar los 4 MB.');
                        return;
                    }

                    // 3. Comprobar extensión PDF
                    if (strtolower($file->getClientOriginalExtension()) !== 'pdf') {
                        $fail('El currículum debe tener extensión PDF.');
                        return;
                    }

                    // 4. Comprobar el MIME real del archivo
                    $rutaTemporal = $file->getRealPath();

                    $finfo = finfo_open(FILEINFO_MIME_TYPE);

                    if (!$finfo) {
                        $fail('No fue posible verificar el tipo de archivo.');
                        return;
                    }

                    $mime = finfo_file($finfo, $rutaTemporal);

                    finfo_close($finfo);

                    if ($mime !== 'application/pdf') {
                        $fail('El contenido del archivo no corresponde a un PDF válido.');
                    }
                },
            ],
        ], [
            'telefono.required' => 'Debes proporcionar un número de teléfono.',
            'especialidad.required' => 'Debes indicar tu especialidad.',
            'biografia.required' => 'Debes escribir tu biografía y experiencia.',
            'curriculum.required' => 'Debes adjuntar tu currículum.',
        ]);

        if ($validador->fails()) {
            return back()
                ->withErrors($validador)
                ->withInput()
                ->with('abrir_modal_postulacion', true);
        }

        // DATOS DEL ARCHIVO VALIDADO
        $archivo = $request->file('curriculum');

        $rutaArchivo = null;

        try {

            $creada = DB::transaction(function () use (
                $usuario,
                $request,
                $archivo,
                &$rutaArchivo
            ) {

                // Bloquear el usuario para evitar solicitudes simultáneas
                User::whereKey($usuario->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Comprobar que no exista una postulación anterior
                $existe = Solicitud_Instructor::where('user_id', $usuario->id)
                    ->orWhere('email', $usuario->email)
                    ->exists();

                if ($existe) {
                    return false;
                }

                // GENERAR NOMBRE ÚNICO Y GUARDAR EN ALMACENAMIENTO PRIVADO
                $nombreArchivo = bin2hex(random_bytes(16)) . '.pdf';

                $rutaArchivo = $archivo->storeAs(
                    'curriculums/instructores',
                    $nombreArchivo,
                    'local'
                );

                if (!$rutaArchivo) {
                    throw new RuntimeException('No se pudo guardar el currículum.');
                }

                // REGISTRAR LA POSTULACIÓN
                Solicitud_Instructor::create([
                    'primer_nombre' => $usuario->primer_nombre,
                    'segundo_nombre' => $usuario->segundo_nombre,
                    'primer_apellido' => $usuario->primer_apellido,
                    'segundo_apellido' => $usuario->segundo_apellido,
                    'email' => $usuario->email,
                    'telefono' => $request->telefono,
                    'especialidad' => $request->especialidad,
                    'biografia' => $request->biografia,
                    'curriculum' => $rutaArchivo,
                    'estado' => 'pendiente',
                    'user_id' => $usuario->id,
                    'fecha_revision' => null,
                    'revisado_por' => null,
                    'observaciones' => null,
                ]);

                return true;
            });

        } catch (Throwable $e) {

            // Si falla el registro, eliminar el archivo para evitar residuos
            if ($rutaArchivo) {
                Storage::disk('local')->delete($rutaArchivo);
            }

            throw $e;
        }

        if (!$creada) {
            return redirect()
                ->route('student.dashboard')
                ->with('error', 'Ya has presentado una postulación y no puedes enviar otra.');
        }

        return redirect()
            ->route('student.dashboard')
            ->with('success', 'Tu postulación fue enviada correctamente. Está pendiente de revisión.');
    }
}

