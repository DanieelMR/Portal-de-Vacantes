<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVacanteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'empresa_nombre' => 'required|string|max:255',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'tipo' => 'required|in:servicio_social,residencia,bolsa_de_trabajo',
            'reclutador_nombre' => 'required|string|max:255',
            'reclutador_email' => 'required|email|max:255',
            'carreras' => 'required|array|min:1',
            'carreras.*' => 'exists:carreras,id',
        ];
    }
}
