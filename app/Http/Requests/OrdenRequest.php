<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrdenRequest extends FormRequest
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
			'nro_orden' => 'required|string',
			'direccion' => 'required|string',
			'fecha' => 'required',
			'cliente_id' => 'required',
			'tarea_id' => 'required',
			'estado_id' => 'required',
			'equipo_trabajo_id' => 'required',
        ];
    }
}
