<?php

namespace Database\Seeders;

use App\Models\Despesa;
use App\Models\Evento;
use App\Models\GrupoPagamento;
use App\Models\Participante;
use Illuminate\Database\Seeder;

class NoiteHamburguerSeeder extends Seeder
{
    public function run(): void
    {
        $evento = Evento::firstOrCreate(
            ['titulo' => 'Noite de hambúrguer'],
            [
                'descricao' => 'Evento de demonstração: 4 casais e 2 irmãs dividindo as despesas.',
                'data_evento' => '2026-12-17',
                'status' => 'aberto',
            ],
        );

        // Rodar o seeder de novo não duplica o cenário.
        if ($evento->participantes()->exists()) {
            return;
        }

        $casais = [
            ['Ana', 'Bruno'],
            ['Carla', 'Diego'],
            ['Elisa', 'Felipe'],
            ['Gabi', 'Heitor'],
        ];

        $participantes = collect();

        foreach ($casais as $nomesDoCasal) {
            $grupo = GrupoPagamento::create([
                'evento_id' => $evento->id,
                'tipo' => 'casal',
            ]);

            foreach ($nomesDoCasal as $nome) {
                $participantes->push(Participante::create([
                    'evento_id' => $evento->id,
                    'grupo_pagamento_id' => $grupo->id,
                    'nome' => $nome,
                ]));
            }
        }

        // As irmãs acertam separadas: cada uma é um grupo de uma pessoa só.
        foreach (['Iris', 'Julia'] as $nome) {
            $grupo = GrupoPagamento::create([
                'evento_id' => $evento->id,
                'tipo' => 'sozinho',
            ]);

            $participantes->push(Participante::create([
                'evento_id' => $evento->id,
                'grupo_pagamento_id' => $grupo->id,
                'nome' => $nome,
            ]));
        }

        $ana = $participantes->firstWhere('nome', 'Ana');
        $carla = $participantes->firstWhere('nome', 'Carla');

        $this->criarDespesaDivididaEntreTodos(
            evento: $evento,
            pagador: $ana,
            descricao: 'Ingredientes do hambúrguer',
            valorCentavos: 20000,
            participantes: $participantes,
        );

        $this->criarDespesaDivididaEntreTodos(
            evento: $evento,
            pagador: $carla,
            descricao: 'Bebidas e sobremesa',
            valorCentavos: 5000,
            participantes: $participantes,
        );
    }

    private function criarDespesaDivididaEntreTodos(
        Evento $evento,
        Participante $pagador,
        string $descricao,
        int $valorCentavos,
        $participantes,
    ): void {
        $despesa = Despesa::create([
            'evento_id' => $evento->id,
            'pagador_participante_id' => $pagador->id,
            'criado_por_participante_id' => $pagador->id,
            'descricao' => $descricao,
            'valor_centavos' => $valorCentavos,
        ]);

        $parteBase = intdiv($valorCentavos, $participantes->count());
        $resto = $valorCentavos % $participantes->count();

        $divisao = $participantes->values()->mapWithKeys(
            fn (Participante $participante, int $indice) => [
                $participante->id => [
                    'parte_centavos' => $parteBase + ($indice < $resto ? 1 : 0),
                ],
            ],
        );

        $despesa->participantes()->attach($divisao);
    }
}
