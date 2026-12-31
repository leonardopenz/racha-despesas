<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EditarEventoRequest extends FormRequest
{
    /**
     * Campo omitido mantém o valor; a data, se vier, não pode ser vazia.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:255'],
            'descricao' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'data_evento' => ['sometimes', 'required', 'date_format:Y-m-d'],
        ];
    }
}
