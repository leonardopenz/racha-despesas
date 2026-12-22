<?php

namespace Database\Factories;

use App\Models\Evento;
use App\Models\GrupoPagamento;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GrupoPagamento>
 */
class GrupoPagamentoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'evento_id' => Evento::factory(),
            'tipo' => 'sozinho',
            'nome' => null,
            'chave_pix' => null,
        ];
    }

    public function casal(): static
    {
        return $this->state(fn () => [
            'tipo' => 'casal',
            'nome' => null,
        ]);
    }

    public function grupo(): static
    {
        return $this->state(fn () => [
            'tipo' => 'grupo',
            'nome' => fake()->randomElement([
                'Família Silva',
                'Família Santos',
                'Turma do futebol',
            ]),
        ]);
    }
}
