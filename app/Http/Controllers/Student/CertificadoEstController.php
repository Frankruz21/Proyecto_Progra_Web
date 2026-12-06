<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Student\AccesoEstudiante;
use App\Models\Certificado;
use App\Models\Matricula;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class CertificadoEstController extends Controller
{
    use AccesoEstudiante;

    public function index()
    {
        $certificados = Certificado::where('user_id', Auth::id())
            ->where('estado', 'emitido')
            ->with('curso:id,titulo')
            ->orderByDesc('fecha_emision')
            ->get()
            ->map(fn (Certificado $c) => [
                'id' => $c->id,
                'curso' => $c->curso?->titulo ?? 'Curso',
                'codigo' => $c->codigo,
                'fecha' => $this->fechaLarga($c->fecha_emision),
                'fecha_iso' => $c->fecha_emision->format('Y-m-d'),
                'disponible' => $c->estado === 'emitido',
            ]);

        $stats = [
            'obtenidos' => $certificados->count(),
            'completados' => Matricula::where('user_id', Auth::id())->where('estado', 'finalizado')->count(),
            'disponibles' => $certificados->count(),
        ];

        return view('student.certificados.index', [
            'certificados' => $certificados,
            'stats' => $stats,
            'estudiante' => Auth::user()->nombre_completo,
        ]);
    }

    public function ver(Certificado $certificado): Response
    {
        $this->autorizar($certificado);

        return response()->view('components.certificado-vista', $this->datos($certificado, false));
    }

    public function descargar(Certificado $certificado): Response
    {
        $this->autorizar($certificado);

        $html = view('components.certificado-vista', $this->datos($certificado, true))->render();

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="certificado-' . $certificado->codigo . '.html"',
        ]);
    }

    private function autorizar(Certificado $certificado): void
    {
        abort_unless((int) $certificado->user_id === (int) Auth::id(), 403);
        abort_unless($certificado->estado === 'emitido', 404);
    }

    private function datos(Certificado $certificado, bool $esDescarga): array
    {
        $certificado->loadMissing(['user', 'curso']);

        return [
            'estudiante' => $certificado->user?->nombre_completo ?? 'Estudiante',
            'curso' => $certificado->curso?->titulo ?? 'Curso',
            'codigo' => $certificado->codigo,
            'fecha' => $this->fechaLarga($certificado->fecha_emision),
            'plantilla' => asset('images/certificado-base.png'),
            'esDescarga' => $esDescarga,
        ];
    }
}