<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVacanteRequest extends FormRequest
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
            'titulo' => 'required|string|max:255',
            'tipo' => 'required|in:servicio_social,residencia,bolsa_de_trabajo',
            'modalidad' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'empresa_nombre' => 'required|string|max:255',
            'empresa_ubicacion' => 'required|string|max:255',
            'carreras' => 'required|array|min:1',
            'carreras.*' => 'exists:carreras,id',
            'reclutador_nombre' => 'required|string|max:255',
            'reclutador_email' => 'required|email|max:255',
            'empresa_sector' => 'nullable|string|max:255',
            'empresa_website' => 'nullable|url|max:255',
            'empresa_descripcion' => 'nullable|string',
            'reclutador_telefono' => 'nullable|string|max:255',
            'reclutador_linkedin' => 'nullable|url|max:255',
            'duracion' => 'nullable|string|max:255',
            'horario' => 'nullable|string|max:255',
            'numero_posiciones' => 'required|integer|min:1',
            'remuneracion_texto' => 'nullable|string|max:255',
            'habilidades' => 'required|string',
            'requisitos_academicos' => 'required|string',
            'beneficios_adicionales' => 'nullable|string',
            'documentos_requeridos' => 'nullable|string',
            'proceso_seleccion' => 'nullable|string',
            'fecha_inicio_estimada' => 'nullable|date',
        ];
    }
}
