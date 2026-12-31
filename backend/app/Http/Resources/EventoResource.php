<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventoResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titulo' => $this->titulo,
            'descricao' => $this->descricao,
            'data_evento' => $this->data_evento?->format('Y-m-d'),
            'status' => $this->status,
            'fechado_em' => $this->fechado_em,
            'grupos_pagamento' => GrupoPagamentoResource::collection($this->whenLoaded('gruposPagamento')),
        ];
    }
}
