<?php

namespace Database\Factories;

use App\Models\Evento;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Evento>
 */
class EventoFactory extends Factory
{
    public function definition(): array
    {
        return [
            // A autenticação do organizador entra no Bloco 5.
            'usuario_id' => null,
            'titulo' => fake()->randomElement([
                'Noite de hambúrguer',
                'Churrasco da turma',
                'Aniversário em família',
                'Pizza de sexta-feira',
            ]),
            'descricao' => null,
            'data_evento' => fake()->dateTimeBetween('-1 month', '+1 month')->format('Y-m-d'),
            'status' => 'aberto',
            'fechado_em' => null,
        ];
    }
}
