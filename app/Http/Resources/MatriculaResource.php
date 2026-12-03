<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MatriculaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'estudiante' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'nombre' => trim($this->user->primer_nombre . ' ' . $this->user->primer_apellido),
                'email' => $this->user->email,
                'fotografia' => $this->user->fotografia,
            ]),
            'estado' => $this->estado,
            'fecha_matricula' => $this->fecha_matricula?->toDateString(),
            'fecha_finalizacion' => $this->fecha_finalizacion?->toDateString(),
            // Ajusta 'porcentaje' al nombre real de la columna en tu tabla de progreso
            'progreso' => $this->whenLoaded('progreso', fn () => (float) ($this->progreso->porcentaje ?? 0), 0),
        ];
    }
}