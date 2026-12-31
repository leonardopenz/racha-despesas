<?php

namespace Tests\Feature;

use App\Models\Evento;
use App\Models\GrupoPagamento;
use App\Models\Participante;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ParticipanteApiTest extends TestCase
{
    use RefreshDatabase;

    private Evento $evento;

    protected function setUp(): void
    {
        parent::setUp();

        $ana = User::factory()->create();
        $this->evento = Evento::factory()->create(['usuario_id' => $ana->id]);
        $this->actingAs($ana, 'web');
    }

    /**
     * @return array<string, array{string, ?string, array<int, string>}>
     */
    public static function formasValidas(): array
    {
        return [
            'sozinho sem nome' => ['sozinho', null, ['Iris']],
            'sozinho com nome' => ['sozinho', 'Só a Iris', ['Iris']],
            'casal' => ['casal', 'Casal Silva', ['João', 'Joana']],
            'irmãs juntas' => ['grupo', 'Irmãs Souza', ['Bruna', 'Maria']],
            'família de três' => ['grupo', 'Família Santos', ['Ana', 'Bia', 'Caio']],
            'nomes repetidos' => ['casal', 'Casal Lima', ['Alex', 'Alex']],
        ];
    }

    /**
     * @param  array<int, string>  $nomes
     */
    #[DataProvider('formasValidas')]
    public function test_cadastra_cada_forma_de_acerto_criando_o_grupo(string $forma, ?string $nomeGrupo, array $nomes): void
    {
        $resposta = $this->cadastrar($forma, $nomeGrupo, $nomes)->assertCreated();

        $grupo = GrupoPagamento::sole();
        $this->assertSame([$this->evento->id, $forma, $nomeGrupo], [$grupo->evento_id, $grupo->tipo, $grupo->nome]);
        $this->assertSame($nomes, $grupo->participantes()->orderBy('id')->pluck('nome')->all());
        $resposta->assertJsonPath('data.tipo', $forma)
            ->assertJsonPath('data.nome', $nomeGrupo)
            ->assertJsonCount(count($nomes), 'data.participantes');

        // Cada participante tem um único grupo, do mesmo evento.
        foreach (Participante::all() as $participante) {
            $this->assertSame($grupo->id, $participante->grupo_pagamento_id);
            $this->assertSame($this->evento->id, $participante->evento_id);
        }
    }

    /**
     * @return array<string, array{array<string, mixed>, string, string}>
     */
    public static function cadastrosInvalidos(): array
    {
        $pessoas = fn (string ...$nomes) => array_map(fn (string $nome) => ['nome' => $nome], $nomes);
        $casal = ['forma' => 'casal', 'nome_grupo' => 'Casal Silva'];
        $grupo = ['forma' => 'grupo', 'nome_grupo' => 'Irmãs Souza'];

        return [
            'casal com 1' => [[...$casal, 'participantes' => $pessoas('A')], 'participantes', 'Casal precisa de exatamente 2 pessoas.'],
            'casal com 3' => [[...$casal, 'participantes' => $pessoas('A', 'B', 'C')], 'participantes', 'Casal precisa de exatamente 2 pessoas.'],
            'casal sem nome' => [['forma' => 'casal', 'participantes' => $pessoas('A', 'B')], 'nome_grupo', 'Informe o nome do casal ou do grupo.'],
            'grupo sem nome' => [['forma' => 'grupo', 'nome_grupo' => '  ', 'participantes' => $pessoas('A', 'B')], 'nome_grupo', 'Informe o nome do casal ou do grupo.'],
            'grupo com 1' => [[...$grupo, 'participantes' => $pessoas('A')], 'participantes', 'Grupo/família precisa de 2 ou mais pessoas.'],
            'sozinho com 2' => [['forma' => 'sozinho', 'participantes' => $pessoas('A', 'B')], 'participantes', 'Sozinho é exatamente 1 pessoa.'],
            'forma desconhecida' => [['forma' => 'trio', 'participantes' => $pessoas('A')], 'forma', 'O valor de forma de acerto não é válido.'],
            'sem participantes' => [['forma' => 'sozinho'], 'participantes', 'O campo participantes é obrigatório.'],
            'participante sem nome' => [[...$casal, 'participantes' => [['nome' => 'A'], ['nome' => '']]], 'participantes.1.nome', 'O campo nome do participante é obrigatório.'],
        ];
    }

    /**
     * @param  array<string, mixed>  $corpo
     */
    #[DataProvider('cadastrosInvalidos')]
    public function test_cadastro_invalido_devolve_erro_no_campo_sem_gravar(array $corpo, string $campo, string $mensagem): void
    {
        $resposta = $this->postJson("/api/v1/eventos/{$this->evento->id}/participantes", $corpo)
            ->assertUnprocessable();

        $this->assertContains($mensagem, $resposta->json('errors')[$campo] ?? []);
        $this->assertSame(0, GrupoPagamento::count());
        $this->assertSame(0, Participante::count());
    }

    public function test_recria_a_noite_de_hamburguer_pela_api(): void
    {
        $evento = $this->postJson('/api/v1/eventos', ['titulo' => 'Noite de hambúrguer', 'data_evento' => '2026-12-17'])
            ->assertCreated()
            ->json('data.id');
        $rota = "/api/v1/eventos/{$evento}/participantes";

        foreach ([['Ana', 'Bruno'], ['Carla', 'Diego'], ['Elisa', 'Felipe'], ['Gabi', 'Heitor']] as [$um, $outro]) {
            $this->postJson($rota, [
                'forma' => 'casal',
                'nome_grupo' => "{$um} e {$outro}",
                'participantes' => [['nome' => $um], ['nome' => $outro]],
            ])->assertCreated();
        }

        foreach (['Iris', 'Julia'] as $irma) {
            $this->postJson($rota, ['forma' => 'sozinho', 'participantes' => [['nome' => $irma]]])->assertCreated();
        }

        $grupos = collect($this->getJson("/api/v1/eventos/{$evento}")->assertOk()->json('data.grupos_pagamento'));

        $this->assertCount(6, $grupos);
        $this->assertSame(['casal' => 4, 'sozinho' => 2], $grupos->countBy('tipo')->all());
        $this->assertCount(10, $grupos->flatMap(fn (array $grupo) => $grupo['participantes']));
    }

    /**
     * @return array<string, array{string, array<int, string>, string, ?string}>
     */
    public static function remocoes(): array
    {
        return [
            'casal vira sozinho' => ['casal', ['A', 'B'], 'sozinho', null],
            'família de 2 vira sozinho' => ['grupo', ['A', 'B'], 'sozinho', null],
            'família de 3 continua' => ['grupo', ['A', 'B', 'C'], 'grupo', 'Nome'],
        ];
    }

    /**
     * @param  array<int, string>  $nomes
     */
    #[DataProvider('remocoes')]
    public function test_remover_membro_ajusta_o_grupo(string $forma, array $nomes, string $tipo, ?string $nome): void
    {
        $this->cadastrar($forma, 'Nome', $nomes);
        $participante = Participante::firstOrFail();

        $this->remover($participante->id)->assertNoContent();

        $grupo = GrupoPagamento::sole();
        $this->assertSame([$tipo, $nome], [$grupo->tipo, $grupo->nome]);
        $this->assertSame(count($nomes) - 1, $grupo->participantes()->count());
    }

    public function test_remover_o_ultimo_do_grupo_remove_o_grupo(): void
    {
        $this->cadastrar('sozinho', null, ['Iris']);

        $this->remover(Participante::sole()->id)->assertNoContent();

        $this->assertSame(0, Participante::count());
        $this->assertSame(0, GrupoPagamento::count());
    }

    public function test_participante_de_outro_evento_responde_404_e_nao_e_removido(): void
    {
        // Mesmo dono, outro evento.
        $outro = Evento::factory()->create(['usuario_id' => $this->evento->usuario_id]);
        $participante = Participante::factory()->create(['evento_id' => $outro->id]);

        $this->remover($participante->id)->assertNotFound()->assertExactJson(['message' => 'Não encontrado.']);

        $this->assertModelExists($participante);
    }

    public function test_nenhuma_resposta_expoe_pix_nem_hash_do_convite(): void
    {
        $grupo = GrupoPagamento::factory()->create(['evento_id' => $this->evento->id, 'chave_pix' => 'pix-do-grupo']);
        Participante::factory()->create([
            'evento_id' => $this->evento->id,
            'grupo_pagamento_id' => $grupo->id,
            'chave_pix' => 'pix-da-pessoa',
            'hash_token_convite' => 'hash-secreto',
        ]);

        $respostas = [
            $this->getJson('/api/v1/eventos'),
            $this->getJson("/api/v1/eventos/{$this->evento->id}"),
            $this->putJson("/api/v1/eventos/{$this->evento->id}", ['titulo' => 'Novo']),
            $this->cadastrar('sozinho', null, ['Iris']),
        ];

        foreach ($respostas as $resposta) {
            $resposta->assertSuccessful();

            foreach (['chave_pix', 'pix-do', 'pix-da', 'hash_token_convite', 'hash-secreto', 'usuario_id'] as $proibido) {
                $this->assertStringNotContainsString($proibido, $resposta->getContent());
            }
        }
    }

    /**
     * @param  array<int, string>  $nomes
     */
    private function cadastrar(string $forma, ?string $nomeGrupo, array $nomes): TestResponse
    {
        return $this->postJson("/api/v1/eventos/{$this->evento->id}/participantes", [
            'forma' => $forma,
            'nome_grupo' => $nomeGrupo,
            'participantes' => array_map(fn (string $nome) => ['nome' => $nome], $nomes),
        ]);
    }

    private function remover(int $participanteId): TestResponse
    {
        return $this->deleteJson("/api/v1/eventos/{$this->evento->id}/participantes/{$participanteId}");
    }
}
