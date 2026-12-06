<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        // El RTN puede venir con guiones o espacios (0801-1990-123456).
        $rtn = preg_replace('/\D/', '', (string) $this->input('rtn'));

        $this->merge([
            'nombre_razon_social' => trim((string) $this->input('nombre_razon_social')),
            'direccion' => trim((string) $this->input('direccion')),
            'rtn' => $rtn === '' ? null : $rtn,
        ]);
    }

    public function rules(): array
    {
        return [
            'nombre_razon_social' => ['required', 'string', 'max:255'],
            'rtn' => ['nullable', 'digits:14'],
            'direccion' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'email:rfc', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'metodo' => ['required', 'in:tarjeta,transferencia,paypal'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_razon_social.required' => 'Ingresa tu nombre o razón social.',
            'rtn.digits' => 'El RTN debe tener 14 dígitos.',
            'direccion.required' => 'Ingresa tu dirección fiscal.',
            'correo.required' => 'Ingresa tu correo electrónico.',
            'correo.email' => 'Ingresa un correo electrónico válido.',
            'telefono.regex' => 'Ingresa un teléfono válido (por ejemplo 9999-9999).',
            'metodo.required' => 'Selecciona un método de pago.',
            'metodo.in' => 'El método de pago seleccionado no es válido.',
        ];
    }
}
