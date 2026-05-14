<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * FormRequest para validar el registro de clientes (POST /api/v1/clientes).
 *
 * Devuelve automáticamente HTTP 422 (Unprocessable Entity) cuando la
 * validación falla, cumpliendo el contrato exigido en el Sprint 1.
 */
class StoreClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'rut'      => ['required', 'string', 'max:12', 'unique:clientes,rut'],
            'nombre'   => ['required', 'string', 'max:80'],
            'apellido' => ['required', 'string', 'max:80'],
            'email'    => ['required', 'email', 'max:150', 'unique:clientes,email'],
            'telefono' => ['nullable', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'rut.unique'   => 'El RUT ya se encuentra registrado.',
            'email.unique' => 'El email ya se encuentra registrado.',
            'email.email'  => 'El email no tiene un formato válido.',
        ];
    }

    /**
     * Forzamos respuesta JSON 422 ante fallos de validación.
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'message' => 'Los datos enviados no son válidos.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
