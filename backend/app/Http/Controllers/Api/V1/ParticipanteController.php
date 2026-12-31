<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\CadastrarParticipantesRequest;
use App\Http\Resources\GrupoPagamentoResource;
use App\Models\Evento;
use App\Models\GrupoPagamento;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

/**
 * Participante nasce e morre junto com o grupo de pagamento dele:
 * regras em docs/negocio/visao-geral.md.
 */
class ParticipanteController extends Controller
{
    public function store(CadastrarParticipantesRequest $request, Evento $evento): GrupoPagamentoResource
    {
        $dados = $request->validated();

        $grupo = DB::transaction(function () use ($evento, $dados) {
            $grupo = $evento->gruposPagamento()->create([
                'tipo' => $dados['forma'],
                'nome' => $dados['nome_grupo'] ?? null,
            ]);

            foreach ($dados['participantes'] as $participante) {
                $grupo->participantes()->create([
                    'evento_id' => $evento->id,
                    'nome' => $participante['nome'],
                ]);
            }

            return $grupo;
        });

        return new GrupoPagamentoResource($grupo->load('participantes'));
    }

    public function destroy(Evento $evento, string $participante): Response
    {
        DB::transaction(function () use ($evento, $participante) {
            // Procurado só dentro do evento: de outro evento é 404.
            $removido = $evento->participantes()->findOrFail($participante);

            // Trava o grupo para duas remoções simultâneas não o deixarem vazio.
            $grupo = GrupoPagamento::query()->lockForUpdate()->findOrFail($removido->grupo_pagamento_id);
            $removido->delete();
            $restantes = $grupo->participantes()->lockForUpdate()->count();

            if ($restantes === 0) {
                $grupo->delete();
            } elseif ($restantes === 1) {
                $grupo->update(['tipo' => 'sozinho', 'nome' => null]);
            }
        });

        return response()->noContent();
    }
}
