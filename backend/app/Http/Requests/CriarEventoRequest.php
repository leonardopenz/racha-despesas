<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CriarEventoRequest extends FormRequest
{
    /**
     * Só estes campos chegam ao model: dono, status e fechamento não vêm do corpo.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string', 'max:10000'],
            'data_evento' => ['required', 'date_format:Y-m-d'],
        ];
    }
}
