<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GrupoPagamentoResource extends JsonResource
{
    /**
     * Lista fechada: a chave Pix não sai na resposta.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tipo' => $this->tipo,
            'nome' => $this->nome,
            'participantes' => ParticipanteResource::collection($this->whenLoaded('participantes')),
        ];
    }
}
