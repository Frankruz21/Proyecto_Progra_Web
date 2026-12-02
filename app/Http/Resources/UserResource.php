<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'primer_nombre' => $this->primer_nombre,
            'primer_apellido' => $this->primer_apellido,
            'nombre_completo' => trim("{$this->primer_nombre} {$this->primer_apellido}"),
            'email' => $this->email,
            'telefono' => $this->telefono,
            // Si la foto no existe devolvemos null
            'fotografia_url' => $this->fotografia ? asset('storage/' . $this->fotografia) : null,
            
            //relación del perfil del instructor
            'perfil_instructor' => $this->whenLoaded('perfilInstructor', function () {
                return [
                    'especialidad' => $this->perfilInstructor->especialidad,
                    'biografia' => $this->perfilInstructor->biografia,
                    'experiencia_anos' => $this->perfilInstructor->experiencia_anos,
                    'verificado' => $this->perfilInstructor->verificado,
                ];
            }),
        ];
    }
}