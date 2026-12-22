<?php

namespace Database\Factories;

use App\Models\Evento;
use App\Models\GrupoPagamento;
use App\Models\Participante;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Participante>
 */
class ParticipanteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'evento_id' => Evento::factory(),
            'grupo_pagamento_id' => function (array $atributos) {
                return GrupoPagamento::factory()
                    ->create(['evento_id' => $atributos['evento_id']])
                    ->id;
            },
            'usuario_id' => null,
            'nome' => fake()->name(),
            'chave_pix' => null,
            'hash_token_convite' => null,
        ];
    }
}
