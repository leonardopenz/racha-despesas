<?php

namespace Tests\Feature;

use App\Models\Evento;
use Database\Seeders\NoiteHamburguerSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RelacionamentosEventoTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_da_noite_de_hamburguer_recria_o_cenario_completo(): void
    {
        $this->seed(NoiteHamburguerSeeder::class);

        $evento = Evento::where('titulo', 'Noite de hambúrguer')->firstOrFail();

        $this->assertCount(10, $evento->participantes);
        $this->assertCount(6, $evento->gruposPagamento);

        $casais = $evento->gruposPagamento->where('tipo', 'casal');
        $sozinhos = $evento->gruposPagamento->where('tipo', 'sozinho');

        $this->assertCount(4, $casais);
        $this->assertCount(2, $sozinhos);

        foreach ($casais as $casal) {
            $this->assertCount(2, $casal->participantes);
        }

        foreach ($sozinhos as $sozinho) {
            $this->assertCount(1, $sozinho->participantes);
        }

        $this->assertCount(2, $evento->despesas);

        foreach ($evento->despesas as $despesa) {
            $this->assertCount(10, $despesa->participantes);
            $this->assertSame(
                $despesa->valor_centavos,
                $despesa->participantes->sum('pivot.parte_centavos'),
            );
            $this->assertSame($evento->id, $despesa->pagador->evento_id);
        }
    }

    public function test_seeder_nao_duplica_o_cenario_ao_rodar_de_novo(): void
    {
        $this->seed(NoiteHamburguerSeeder::class);
        $this->seed(NoiteHamburguerSeeder::class);

        $this->assertSame(1, Evento::count());
        $this->assertSame(10, Evento::firstOrFail()->participantes()->count());
    }
}
