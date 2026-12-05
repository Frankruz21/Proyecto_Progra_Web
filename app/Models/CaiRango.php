<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaiRango extends Model
{
    protected $table = 'cai_rangos';

    protected $fillable = [
        'cai',
        'establecimiento',
        'punto_emision',
        'tipo_documento',
        'rango_inicial',
        'rango_final',
        'correlativo_actual',
        'fecha_limite_emision',
        'activo',
    ];

    protected $casts = [
        'fecha_limite_emision' => 'date',
        'activo' => 'boolean',
        // Se trabaja con la parte numérica (los 8 dígitos finales del correlativo).
        'rango_inicial' => 'integer',
        'rango_final' => 'integer',
        'correlativo_actual' => 'integer',   // último número emitido
    ];

    public function facturas()
    {
        return $this->hasMany(Factura::class, 'cai_id');
    }

    /* ------------------------------------------------------------------
     |  Correlativo con formato SAR: XXX-XXX-XX-XXXXXXXX (19 caracteres)
     |  establecimiento - punto de emisión - tipo de documento - número
     * ------------------------------------------------------------------ */
    public function formatearCorrelativo(int $numero): string
    {
        return sprintf(
            '%s-%s-%s-%08d',
            str_pad((string) $this->establecimiento, 3, '0', STR_PAD_LEFT),
            str_pad((string) $this->punto_emision, 3, '0', STR_PAD_LEFT),
            str_pad((string) $this->tipo_documento, 2, '0', STR_PAD_LEFT),
            $numero
        );
    }

    public function getRangoAutorizadoTextoAttribute(): string
    {
        return $this->formatearCorrelativo($this->rango_inicial)
            . ' al '
            . $this->formatearCorrelativo($this->rango_final);
    }

    /* ------------------------------ Consumo ------------------------------ */

    public function totalAutorizado(): int
    {
        return max(0, $this->rango_final - $this->rango_inicial + 1);
    }

    public function emitidos(): int
    {
        return max(0, $this->correlativo_actual - $this->rango_inicial + 1);
    }

    public function disponibles(): int
    {
        return max(0, $this->rango_final - $this->correlativo_actual);
    }

    public function getPorcentajeUsoAttribute(): float
    {
        $total = $this->totalAutorizado();

        return $total > 0 ? round(($this->emitidos() / $total) * 100, 1) : 0.0;
    }

    /* ----------------------------- Vigencia ------------------------------ */

    // El CAI sirve hasta el final de la fecha límite de emisión (inclusive).
    public function estaVencido(): bool
    {
        return today()->gt($this->fecha_limite_emision);
    }

    public function estaAgotado(): bool
    {
        return $this->correlativo_actual >= $this->rango_final;
    }

    public function puedeEmitir(): bool
    {
        return $this->activo && ! $this->estaVencido() && ! $this->estaAgotado();
    }

    // Negativo si ya venció.
    public function diasParaVencer(): int
    {
        return (int) today()->diffInDays($this->fecha_limite_emision, false);
    }

    public function getEstadoVigenciaAttribute(): string
    {
        return match (true) {
            $this->estaVencido() => 'vencido',
            $this->estaAgotado() => 'agotado',
            ! $this->activo => 'inactivo',
            default => 'vigente',
        };
    }

    /**
     * Avisos para el panel: conviene pedir un nuevo CAI al SAR antes de quedarse sin rango o sin vigencia.
     *
     * @return array<int, array{nivel: string, texto: string}>
     */
    public function alertas(): array
    {
        if (! $this->activo) {
            return [];
        }

        $alertas = [];

        if ($this->estaVencido()) {
            $alertas[] = ['nivel' => 'danger', 'texto' => "El CAI {$this->cai} venció el {$this->fecha_limite_emision->format('d/m/Y')}. No se pueden emitir facturas con él."];
        } elseif ($this->diasParaVencer() <= config('facturacion.alerta_dias_vencimiento')) {
            $dias = $this->diasParaVencer();
            $cuando = $dias === 0 ? 'vence hoy' : "vence en {$dias} " . ($dias === 1 ? 'día' : 'días');
            $alertas[] = ['nivel' => 'warning', 'texto' => "El CAI {$this->cai} {$cuando} ({$this->fecha_limite_emision->format('d/m/Y')})."];
        }

        if ($this->estaAgotado()) {
            $alertas[] = ['nivel' => 'danger', 'texto' => "Se agotó el rango autorizado del CAI {$this->cai}."];
        } else {
            $restante = 100 - $this->porcentaje_uso;

            if ($this->disponibles() <= config('facturacion.alerta_documentos_restantes')
                || $restante <= config('facturacion.alerta_porcentaje_restante')) {
                $alertas[] = ['nivel' => 'warning', 'texto' => "Al CAI {$this->cai} le quedan {$this->disponibles()} facturas disponibles."];
            }
        }

        return $alertas;
    }
}
