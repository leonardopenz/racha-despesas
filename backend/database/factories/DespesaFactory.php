<?php

namespace Database\Factories;

use App\Models\Despesa;
use App\Models\Evento;
use App\Models\Participante;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Despesa>
 */
class DespesaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'evento_id' => Evento::factory(),
            // Quem pagou precisa ser participante do mesmo evento.
            'pagador_participante_id' => function (array $atributos) {
                return Participante::factory()
                    ->create(['evento_id' => $atributos['evento_id']])
                    ->id;
            },
            'criado_por_participante_id' => null,
            'descricao' => fake()->randomElement([
                'Ingredientes do hambúrguer',
                'Bebidas',
                'Sobremesa',
                'Carvão e gelo',
            ]),
            'valor_centavos' => fake()->numberBetween(1000, 30000),
            'categoria' => fake()->randomElement([
                'comida',
                'bebida',
                'mercado',
                'outros',
            ]),
            'caminho_comprovante' => null,
        ];
    }
}
