<?php

namespace App\Http\Controllers\Student;

use App\Models\Matricula;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

trait AccesoEstudiante
{
    /** Disco donde se guardan recursos, certificados y facturas (storage/app/public). */
    protected string $discoArchivos = 'public';

    /** Matrícula vigente del estudiante autenticado en un curso (o null si no está matriculado). */
    protected function matriculaActiva(int $cursoId): ?Matricula
    {
        return Matricula::where('user_id', Auth::id())
            ->where('curso_id', $cursoId)
            ->where('estado', '!=', 'cancelado')
            ->first();
    }

    /**
     * Entrega un archivo guardado: lo muestra en el navegador o lo descarga.
     * Si la ruta guardada es una URL externa http(s), redirige a ella.
     */
    protected function entregar(?string $ruta, string $nombre, bool $descargar)
    {
        if ($ruta && preg_match('~^https?://~i', $ruta)) {
            return redirect()->away($ruta);
        }

        $disco = Storage::disk($this->discoArchivos);

        if (! $ruta || ! $disco->exists($ruta)) {
            return back()->with('error', 'El archivo todavía no está disponible.');
        }

        return $descargar ? $disco->download($ruta, $nombre) : $disco->response($ruta, $nombre);
    }

    /** Fecha en español, por ejemplo "10 de noviembre de 2026". */
    protected function fechaLarga($fecha): string
    {
        return $fecha ? $fecha->copy()->locale('es')->translatedFormat('j \d\e F \d\e Y') : '—';
    }
}
