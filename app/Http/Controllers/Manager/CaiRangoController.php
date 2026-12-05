<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\CaiRango;
use App\Services\FacturacionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CaiRangoController extends Controller
{
    public function index()
    {
        $rangos = CaiRango::withCount('facturas')
            ->orderByDesc('activo')
            ->orderByDesc('fecha_limite_emision')
            ->get();

        $alertas = $rangos->flatMap(fn (CaiRango $r) => $r->alertas())->values();

        return view('manager.cai.index', compact('rangos', 'alertas'));
    }

    public function store(Request $request)
    {
        $request->merge(['cai' => strtoupper(trim((string) $request->input('cai')))]);

        $datos = $request->validate([
            // El CAI son 32 caracteres hexadecimales: XXXXXX-XXXXXX-XXXXXX-XXXXXX-XXXXXX-XX
            'cai' => ['required', 'regex:/^[0-9A-F]{6}(-[0-9A-F]{6}){4}-[0-9A-F]{2}$/', 'unique:cai_rangos,cai'],
            'establecimiento' => ['required', 'digits:3'],
            'punto_emision' => ['required', 'digits:3'],
            'rango_inicial' => ['required', 'integer', 'min:1', 'max:99999999'],
            'rango_final' => ['required', 'integer', 'gte:rango_inicial', 'max:99999999'],
            'fecha_limite_emision' => ['required', 'date', 'after_or_equal:today'],
            'activo' => ['nullable', 'boolean'],
        ], [
            'cai.regex' => 'El CAI debe tener el formato XXXXXX-XXXXXX-XXXXXX-XXXXXX-XXXXXX-XX (letras A-F y números).',
            'cai.unique' => 'Ese CAI ya está registrado.',
            'establecimiento.digits' => 'El establecimiento debe tener 3 dígitos (ej. 000).',
            'punto_emision.digits' => 'El punto de emisión debe tener 3 dígitos (ej. 001).',
            'rango_final.gte' => 'El rango final no puede ser menor que el inicial.',
            'fecha_limite_emision.after_or_equal' => 'La fecha límite de emisión no puede estar en el pasado.',
        ]);

        $datos['tipo_documento'] = FacturacionService::TIPO_FACTURA;
        $activar = (bool) ($datos['activo'] ?? false);

        // Dos autorizaciones del mismo establecimiento y punto de emisión no pueden traslaparse.
        $traslape = CaiRango::where('establecimiento', $datos['establecimiento'])
            ->where('punto_emision', $datos['punto_emision'])
            ->where('tipo_documento', $datos['tipo_documento'])
            ->where('rango_inicial', '<=', $datos['rango_final'])
            ->where('rango_final', '>=', $datos['rango_inicial'])
            ->exists();

        if ($traslape) {
            throw ValidationException::withMessages([
                'rango_inicial' => 'Este rango se traslapa con otro CAI del mismo establecimiento y punto de emisión.',
            ]);
        }

        DB::transaction(function () use ($datos, $activar) {
            if ($activar) {
                $this->desactivarGrupo($datos['establecimiento'], $datos['punto_emision'], $datos['tipo_documento']);
            }

            CaiRango::create([
                ...$datos,
                // correlativo_actual guarda el último número emitido: arranca uno antes del inicial.
                'correlativo_actual' => $datos['rango_inicial'] - 1,
                'activo' => $activar,
            ]);
        });

        return back()->with('success', 'El rango CAI se registró correctamente.');
    }

    public function toggle(CaiRango $cai)
    {
        if (! $cai->activo) {
            if ($cai->estaVencido()) {
                return back()->with('error', 'No se puede activar un CAI vencido.');
            }

            if ($cai->estaAgotado()) {
                return back()->with('error', 'No se puede activar un CAI con el rango agotado.');
            }

            DB::transaction(function () use ($cai) {
                $this->desactivarGrupo($cai->establecimiento, $cai->punto_emision, $cai->tipo_documento);
                $cai->update(['activo' => true]);
            });

            return back()->with('success', 'El CAI se activó. Las nuevas facturas usarán este rango.');
        }

        $cai->update(['activo' => false]);

        return back()->with('success', 'El CAI se desactivó.');
    }

    public function destroy(CaiRango $cai)
    {
        // Con facturas emitidas el CAI es evidencia fiscal: no se borra.
        if ($cai->facturas()->exists()) {
            return back()->with('error', 'No se puede eliminar un CAI que ya tiene facturas emitidas.');
        }

        $cai->delete();

        return back()->with('success', 'El rango CAI se eliminó.');
    }

    // Solo un CAI activo por establecimiento, punto de emisión y tipo de documento.
    private function desactivarGrupo(string $establecimiento, string $punto, string $tipo): void
    {
        CaiRango::where('establecimiento', $establecimiento)
            ->where('punto_emision', $punto)
            ->where('tipo_documento', $tipo)
            ->where('activo', true)
            ->update(['activo' => false]);
    }
}
