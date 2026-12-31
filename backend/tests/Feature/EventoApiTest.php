<?php

namespace Tests\Feature;

use App\Models\Evento;
use App\Models\GrupoPagamento;
use App\Models\Participante;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class EventoApiTest extends TestCase
{
    use RefreshDatabase;

    private User $ana;

    protected function setUp(): void
    {
        parent::setUp();

        $this->ana = User::factory()->create();
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function rotas(): array
    {
        return [
            'listar' => ['GET', '/api/v1/eventos'],
            'criar' => ['POST', '/api/v1/eventos'],
            'ver' => ['GET', '/api/v1/eventos/{evento}'],
            'editar' => ['PUT', '/api/v1/eventos/{evento}'],
            'excluir' => ['DELETE', '/api/v1/eventos/{evento}'],
            'cadastrar participante' => ['POST', '/api/v1/eventos/{evento}/participantes'],
            'remover participante' => ['DELETE', '/api/v1/eventos/{evento}/participantes/{participante}'],
        ];
    }

    #[DataProvider('rotas')]
    public function test_sem_sessao_toda_rota_responde_401_em_json(string $metodo, string $rota): void
    {
        $rota = $this->preencher($rota, Participante::factory()->create());

        $this->json($metodo, $rota)->assertUnauthorized()->assertJsonStructure(['message']);
        $this->assertSame(1, Evento::count());
        $this->assertSame(1, Participante::count());
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function rotasDeUmEvento(): array
    {
        return array_slice(self::rotas(), 2);
    }

    #[DataProvider('rotasDeUmEvento')]
    public function test_evento_de_outro_organizador_ou_sem_dono_responde_403(string $metodo, string $rota): void
    {
        $donos = [User::factory()->create()->id, null];

        foreach ($donos as $dono) {
            $evento = Evento::factory()->create(['usuario_id' => $dono, 'titulo' => 'Original']);
            $participante = Participante::factory()->create(['evento_id' => $evento->id]);

            // Corpo vazio: a policy responde antes da validação.
            $this->actingAs($this->ana, 'web')
                ->json($metodo, $this->preencher($rota, $participante))
                ->assertForbidden()
                ->assertExactJson(['message' => 'Você não tem acesso a este recurso.']);

            $this->assertSame('Original', $evento->fresh()->titulo);
            $this->assertSame(1, $evento->participantes()->count());
        }
    }

    public function test_cria_evento_para_quem_esta_logado_ignorando_campos_protegidos(): void
    {
        $outro = User::factory()->create();

        $resposta = $this->actingAs($this->ana, 'web')->postJson('/api/v1/eventos', [
            'titulo' => 'Noite de hambúrguer',
            'data_evento' => '2026-12-17',
            'usuario_id' => $outro->id,
            'status' => 'fechado',
            'fechado_em' => '2026-12-18 10:00:00',
        ]);

        $evento = Evento::sole();
        $resposta->assertCreated()->assertExactJson(['data' => [
            'id' => $evento->id,
            'titulo' => 'Noite de hambúrguer',
            'descricao' => null,
            'data_evento' => '2026-12-17',
            'status' => 'aberto',
            'fechado_em' => null,
        ]]);
        $this->assertSame($this->ana->id, $evento->usuario_id);
    }

    public function test_criar_exige_titulo_e_data_no_formato_certo(): void
    {
        $this->actingAs($this->ana, 'web');

        $this->postJson('/api/v1/eventos', [])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'O campo título é obrigatório. (e mais 1 erro)')
            ->assertJsonPath('errors.data_evento.0', 'O campo data do evento é obrigatório.');

        $this->postJson('/api/v1/eventos', ['titulo' => 'X', 'data_evento' => '17/12/2026'])
            ->assertUnprocessable()
            ->assertJsonPath('errors.data_evento.0', 'Informe data do evento no formato AAAA-MM-DD.');

        $this->assertSame(0, Evento::count());
    }

    public function test_lista_so_os_proprios_eventos_do_mais_recente_para_o_mais_antigo(): void
    {
        $antigo = $this->eventoDaAna(['data_evento' => '2026-01-10']);
        $recente = $this->eventoDaAna(['data_evento' => '2026-12-10']);
        $mesmoDiaCadastradoDepois = $this->eventoDaAna(['data_evento' => '2026-01-10']);
        Evento::factory()->create(['usuario_id' => User::factory()->create()->id]);
        Evento::factory()->create(['usuario_id' => null]);

        $resposta = $this->actingAs($this->ana, 'web')->getJson('/api/v1/eventos')->assertOk();

        $this->assertSame(
            [$recente->id, $mesmoDiaCadastradoDepois->id, $antigo->id],
            $resposta->json('data.*.id'),
        );
        $resposta->assertJsonPath('meta.total', 3)->assertJsonStructure(['data', 'links', 'meta']);
    }

    public function test_lista_e_paginada_de_15_em_15(): void
    {
        Evento::factory()->count(16)->create(['usuario_id' => $this->ana->id]);
        $this->actingAs($this->ana, 'web');

        $this->getJson('/api/v1/eventos')->assertJsonCount(15, 'data');
        $this->getJson('/api/v1/eventos?page=2')->assertJsonCount(1, 'data');
    }

    public function test_ve_o_detalhe_com_grupos_e_participantes(): void
    {
        $evento = $this->eventoDaAna();
        $grupo = GrupoPagamento::factory()->casal()->create(['evento_id' => $evento->id, 'nome' => 'Casal Silva']);
        [$joao, $joana] = Participante::factory()->count(2)
            ->sequence(['nome' => 'João'], ['nome' => 'Joana'])
            ->create(['evento_id' => $evento->id, 'grupo_pagamento_id' => $grupo->id]);

        $this->actingAs($this->ana, 'web')
            ->getJson("/api/v1/eventos/{$evento->id}")
            ->assertOk()
            ->assertJsonPath('data.grupos_pagamento', [[
                'id' => $grupo->id,
                'tipo' => 'casal',
                'nome' => 'Casal Silva',
                'participantes' => [
                    ['id' => $joao->id, 'nome' => 'João'],
                    ['id' => $joana->id, 'nome' => 'Joana'],
                ],
            ]]);
    }

    public function test_edita_mantendo_o_que_nao_foi_enviado(): void
    {
        $evento = $this->eventoDaAna(['descricao' => 'Com cebola', 'data_evento' => '2026-12-17']);
        $this->actingAs($this->ana, 'web');

        $this->putJson("/api/v1/eventos/{$evento->id}", ['titulo' => 'Novo', 'status' => 'fechado'])
            ->assertOk()
            ->assertJsonPath('data.titulo', 'Novo')
            ->assertJsonPath('data.descricao', 'Com cebola')
            ->assertJsonPath('data.data_evento', '2026-12-17')
            ->assertJsonPath('data.status', 'aberto');

        $this->putJson("/api/v1/eventos/{$evento->id}", ['titulo' => 'Novo', 'descricao' => null])
            ->assertOk()
            ->assertJsonPath('data.descricao', null);
    }

    public function test_edita_sem_enviar_o_titulo(): void
    {
        $evento = $this->eventoDaAna(['titulo' => 'Original', 'data_evento' => '2026-12-17']);
        $this->actingAs($this->ana, 'web');

        $this->putJson("/api/v1/eventos/{$evento->id}", ['data_evento' => '2026-12-20'])
            ->assertOk()
            ->assertJsonPath('data.titulo', 'Original')
            ->assertJsonPath('data.data_evento', '2026-12-20');

        $this->putJson("/api/v1/eventos/{$evento->id}", ['descricao' => 'Sem cebola'])
            ->assertOk()
            ->assertJsonPath('data.titulo', 'Original')
            ->assertJsonPath('data.data_evento', '2026-12-20')
            ->assertJsonPath('data.descricao', 'Sem cebola');
    }

    public function test_edicao_nao_apaga_titulo_nem_data(): void
    {
        $evento = $this->eventoDaAna(['titulo' => 'Original']);

        $this->actingAs($this->ana, 'web')
            ->putJson("/api/v1/eventos/{$evento->id}", ['titulo' => '', 'data_evento' => null])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['titulo', 'data_evento']);

        $this->assertSame('Original', $evento->fresh()->titulo);
    }

    public function test_excluir_apaga_participantes_e_grupos_so_daquele_evento(): void
    {
        $evento = $this->eventoDaAna();
        Participante::factory()->count(2)->create(['evento_id' => $evento->id]);
        $outro = Participante::factory()->create(['evento_id' => $this->eventoDaAna()->id]);

        $this->actingAs($this->ana, 'web')
            ->deleteJson("/api/v1/eventos/{$evento->id}")
            ->assertNoContent();

        $this->assertModelMissing($evento);
        $this->assertSame([$outro->id], Participante::pluck('id')->all());
        $this->assertSame([$outro->grupo_pagamento_id], GrupoPagamento::pluck('id')->all());
    }

    public function test_evento_inexistente_responde_404_sem_expor_detalhes(): void
    {
        $this->actingAs($this->ana, 'web');

        foreach (['999999', 'abc'] as $id) {
            $this->getJson("/api/v1/eventos/{$id}")
                ->assertNotFound()
                ->assertExactJson(['message' => 'Não encontrado.']);
        }
    }

    /**
     * @param  array<string, mixed>  $atributos
     */
    private function eventoDaAna(array $atributos = []): Evento
    {
        return Evento::factory()->create(['usuario_id' => $this->ana->id, ...$atributos]);
    }

    private function preencher(string $rota, Participante $participante): string
    {
        return strtr($rota, ['{evento}' => $participante->evento_id, '{participante}' => $participante->id]);
    }
}
