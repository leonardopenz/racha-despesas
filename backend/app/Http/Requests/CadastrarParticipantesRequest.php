<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Formas de acerto: docs/negocio/visao-geral.md.
 */
class CadastrarParticipantesRequest extends FormRequest
{
    private const FORMAS = [
        'sozinho' => ['quantidade' => 'size:1', 'erro' => 'Sozinho é exatamente 1 pessoa.'],
        'casal' => ['quantidade' => 'size:2', 'erro' => 'Casal precisa de exatamente 2 pessoas.'],
        'grupo' => ['quantidade' => 'min:2', 'erro' => 'Grupo/família precisa de 2 ou mais pessoas.'],
    ];

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $forma = $this->forma();

        return [
            'forma' => ['required', 'string', 'in:'.implode(',', array_keys(self::FORMAS))],
            // Obrigatório onde há 2 ou mais pessoas.
            'nome_grupo' => ['nullable', 'required_if:forma,casal,grupo', 'string', 'max:255'],
            'participantes' => ['required', 'array', 'list', ...($forma ? [$forma['quantidade']] : [])],
            'participantes.*' => ['array'],
            'participantes.*.nome' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $erroDeQuantidade = $this->forma()['erro'] ?? '';

        return [
            'nome_grupo.required_if' => 'Informe o nome do casal ou do grupo.',
            'participantes.size' => $erroDeQuantidade,
            'participantes.min' => $erroDeQuantidade,
        ];
    }

    /**
     * @return array{quantidade: string, erro: string}|null
     */
    private function forma(): ?array
    {
        $forma = $this->input('forma');

        return is_string($forma) ? self::FORMAS[$forma] ?? null : null;
    }
}
