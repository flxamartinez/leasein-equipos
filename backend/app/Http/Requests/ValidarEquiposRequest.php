<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ValidarEquiposRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $codigos = $this->input('codigos');

        if (! is_array($codigos)) {
            return;
        }

        $limpios = [];
        $vistos = [];

            foreach ($codigos as $codigo) {
            // Laravel convierte "" en null antes de llegar aquí (middleware ConvertEmptyStringsToNull),
            // así que un null es una línea vacía: se ignora.
            if ($codigo === null) {
                continue;
            }

            if (! is_string($codigo)) {
                $limpios[] = $codigo;
                continue;
            }

            $codigo = trim($codigo);
            $clave = mb_strtoupper($codigo);

            if ($codigo === '' || isset($vistos[$clave])) {
                continue;
            }

            $vistos[$clave] = true;
            $limpios[] = $codigo;
        }

        $this->merge(['codigos' => $limpios]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'codigos' => ['required', 'array', 'max:500'],
            'codigos.*' => ['required', 'string', 'max:50'],
        ];
    }

    /**
     * Mensajes de error
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'codigos.required' => 'Envía al menos un código en el campo "codigos".',
            'codigos.array' => 'El campo "codigos" debe ser una lista, por ejemplo ["EQ001", "EQ002"].',
            'codigos.max' => 'Puedes validar hasta :max códigos por consulta.',
            'codigos.*.required' => 'Los códigos no pueden estar vacíos.',
            'codigos.*.string' => 'Cada código debe ser un texto.',
            'codigos.*.max' => 'Cada código puede tener como máximo :max caracteres.',
        ];
    }
}
