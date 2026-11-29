<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Student\AccesoEstudiante;
use App\Models\Certificado;
use App\Models\Matricula;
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
                'disponible' => filled($c->url_certificado),
            ]);

        $stats = [
            'obtenidos' => $certificados->count(),
            'completados' => Matricula::where('user_id', Auth::id())->where('estado', 'finalizado')->count(),
            'disponibles' => $certificados->where('disponible', true)->count(),
        ];

        return view('student.certificados.index', [
            'certificados' => $certificados,
            'stats' => $stats,
            'estudiante' => Auth::user()->nombre_completo,
        ]);
    }

    // Abrir el PDF en una pestaña nueva
    public function ver(Certificado $certificado)
    {
        $this->autorizar($certificado);

        return $this->entregar($certificado->url_certificado, "certificado-{$certificado->codigo}.pdf", false);
    }

    public function descargar(Certificado $certificado)
    {
        $this->autorizar($certificado);

        return $this->entregar($certificado->url_certificado, "certificado-{$certificado->codigo}.pdf", true);
    }

    // Solo el dueño puede ver o descargar su certificado
    private function autorizar(Certificado $certificado): void
    {
        abort_unless((int) $certificado->user_id === (int) Auth::id(), 403);
        abort_unless($certificado->estado === 'emitido', 404);
    }
}
