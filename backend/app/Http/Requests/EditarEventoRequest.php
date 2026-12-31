<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EditarEventoRequest extends FormRequest
{
    /**
     * Campo omitido mantém o valor; título e data, se vierem, não podem ser vazios.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'titulo' => ['sometimes', 'required', 'string', 'max:255'],
            'descricao' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'data_evento' => ['sometimes', 'required', 'date_format:Y-m-d'],
        ];
    }
}
