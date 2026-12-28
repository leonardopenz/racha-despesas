<?php

namespace Tests\Feature;

use App\Models\Evento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class EventoPolicyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string}>
     */
    public static function acoes(): array
    {
        return ['ver' => ['view'], 'editar' => ['update'], 'excluir' => ['delete']];
    }

    #[DataProvider('acoes')]
    public function test_so_o_dono_tem_acesso_ao_evento(string $acao): void
    {
        [$dono, $outro] = User::factory()->count(2)->create();
        // Relido do banco para comparar os tipos como numa requisição real.
        $evento = Evento::factory()->create(['usuario_id' => $dono->id])->fresh();

        $this->assertTrue(Gate::forUser($dono)->allows($acao, $evento));
        $this->assertFalse(Gate::forUser($outro)->allows($acao, $evento));
    }

    #[DataProvider('acoes')]
    public function test_evento_sem_dono_ninguem_acessa(string $acao): void
    {
        $evento = Evento::factory()->create(['usuario_id' => null])->fresh();

        $this->assertFalse(Gate::forUser(User::factory()->create())->allows($acao, $evento));
    }
}
