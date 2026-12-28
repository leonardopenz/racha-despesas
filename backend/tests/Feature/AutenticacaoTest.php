<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AutenticacaoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Fixado aqui para não depender do .env de quem roda (o CI usa o .env.example).
        config(['sanctum.stateful' => ['localhost:5173']]);
        $this->withHeader('Origin', 'http://localhost:5173');
    }

    public function test_registro_cria_a_conta_inicia_a_sessao_e_nao_devolve_campos_sensiveis(): void
    {
        $resposta = $this->postJson('/api/v1/registro', $this->dadosDeRegistro());

        $resposta->assertCreated()->assertExactJson([
            'data' => ['name' => 'Ana', 'email' => 'ana@example.com'],
        ]);

        $usuario = User::sole();
        $this->assertNotSame('segredo-123', $usuario->password);
        $this->assertTrue(Hash::check('segredo-123', $usuario->password));
        $this->assertAuthenticatedAs($usuario, 'web');
    }

    /**
     * @return array<string, array{array<string, string>, string, string}>
     */
    public static function registrosInvalidos(): array
    {
        return [
            'e-mail repetido' => [['email' => 'repetido@example.com'], 'email', 'Este e-mail já está em uso.'],
            'senha curta' => [
                ['password' => '1234567', 'password_confirmation' => '1234567'],
                'password',
                'O campo senha precisa de pelo menos 8 caracteres.',
            ],
            'confirmação diferente' => [
                ['password_confirmation' => 'outra-senha'],
                'password',
                'A confirmação de senha não confere.',
            ],
            'nome vazio' => [['name' => ''], 'name', 'O campo nome é obrigatório.'],
        ];
    }

    /**
     * @param  array<string, string>  $alteracoes
     */
    #[DataProvider('registrosInvalidos')]
    public function test_registro_invalido_devolve_erro_no_campo(array $alteracoes, string $campo, string $mensagem): void
    {
        User::factory()->create(['email' => 'repetido@example.com']);

        $this->postJson('/api/v1/registro', [...$this->dadosDeRegistro(), ...$alteracoes])
            ->assertUnprocessable()
            ->assertJsonPath("errors.{$campo}.0", $mensagem);

        $this->assertSame(1, User::count());
        $this->assertGuest('web');
    }

    public function test_entrar_com_credencial_certa_inicia_a_sessao(): void
    {
        $usuario = User::factory()->create(['name' => 'Ana', 'email' => 'ana@example.com']);

        $this->postJson('/api/v1/entrar', ['email' => 'ana@example.com', 'password' => 'password'])
            ->assertOk()
            ->assertExactJson(['data' => ['name' => 'Ana', 'email' => 'ana@example.com']]);

        $this->assertAuthenticatedAs($usuario, 'web');
    }

    public function test_entrar_nao_revela_se_o_email_existe(): void
    {
        User::factory()->create(['email' => 'ana@example.com']);

        $senhaErrada = $this->postJson('/api/v1/entrar', ['email' => 'ana@example.com', 'password' => 'errada']);
        $semConta = $this->postJson('/api/v1/entrar', ['email' => 'ninguem@example.com', 'password' => 'errada']);

        $senhaErrada->assertUnprocessable()->assertJsonPath('errors.email.0', 'E-mail ou senha incorretos.');
        $semConta->assertUnprocessable();
        $this->assertSame($senhaErrada->json(), $semConta->json());
        $this->assertGuest('web');
    }

    public function test_perfil_sem_sessao_devolve_401_em_json_sem_redirecionar(): void
    {
        $this->getJson('/api/v1/perfil')->assertUnauthorized()->assertJsonStructure(['message']);

        // Sem o cabeçalho Accept, como um navegador abrindo o endereço.
        $this->get('/api/v1/perfil')
            ->assertUnauthorized()
            ->assertHeader('Content-Type', 'application/json');
    }

    public function test_perfil_com_sessao_devolve_nome_e_email(): void
    {
        $usuario = User::factory()->create(['name' => 'Ana', 'email' => 'ana@example.com']);

        $this->actingAs($usuario, 'web')
            ->getJson('/api/v1/perfil')
            ->assertOk()
            ->assertExactJson(['data' => ['name' => 'Ana', 'email' => 'ana@example.com']]);
    }

    public function test_sair_invalida_a_sessao_no_servidor(): void
    {
        config(['session.driver' => 'database']);
        User::factory()->create(['email' => 'ana@example.com']);
        $nomeDoCookie = config('session.cookie');

        $cookie = $this->postJson('/api/v1/entrar', ['email' => 'ana@example.com', 'password' => 'password'])
            ->assertOk()
            ->getCookie($nomeDoCookie)
            ->getValue();

        $this->esquecerEstadoEmMemoria();
        $this->withCredentials()->withCookie($nomeDoCookie, $cookie);

        $this->getJson('/api/v1/perfil')->assertOk();

        $this->esquecerEstadoEmMemoria();
        $this->postJson('/api/v1/sair')->assertNoContent();

        // O cookie antigo, guardado por alguém, não vale mais.
        $this->esquecerEstadoEmMemoria();
        $this->getJson('/api/v1/perfil')->assertUnauthorized();
    }

    public function test_quem_ja_esta_logado_nao_registra_nem_entra(): void
    {
        $this->actingAs(User::factory()->create(), 'web');

        $this->postJson('/api/v1/registro', $this->dadosDeRegistro())->assertForbidden();
        $this->postJson('/api/v1/entrar', ['email' => 'ana@example.com', 'password' => 'password'])
            ->assertForbidden();

        $this->assertSame(1, User::count());
    }

    public function test_entrar_limita_cinco_tentativas_por_minuto_por_email(): void
    {
        $dados = ['email' => 'ana@example.com', 'password' => 'errada'];

        for ($tentativa = 1; $tentativa <= 5; $tentativa++) {
            $this->postJson('/api/v1/entrar', $dados)->assertUnprocessable();
        }

        $this->postJson('/api/v1/entrar', $dados)->assertTooManyRequests()->assertHeader('Retry-After');
        // Maiúsculas não abrem uma contagem nova.
        $this->postJson('/api/v1/entrar', [...$dados, 'email' => 'ANA@example.com'])->assertTooManyRequests();
        $this->postJson('/api/v1/entrar', [...$dados, 'email' => 'bruno@example.com'])->assertUnprocessable();

        $this->travel(61)->seconds();
        $this->postJson('/api/v1/entrar', $dados)->assertUnprocessable();
    }

    public function test_registro_limita_cinco_tentativas_por_minuto_por_ip(): void
    {
        for ($tentativa = 1; $tentativa <= 5; $tentativa++) {
            $this->postJson('/api/v1/registro', [])->assertUnprocessable();
        }

        // Dados válidos e outro e-mail: o limite é do IP.
        $this->postJson('/api/v1/registro', $this->dadosDeRegistro())
            ->assertTooManyRequests()
            ->assertHeader('Retry-After');
        $this->assertSame(0, User::count());

        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.2'])
            ->postJson('/api/v1/registro', $this->dadosDeRegistro())
            ->assertCreated();
    }

    public function test_origem_desconhecida_nao_cria_conta_nem_sessao(): void
    {
        $this->flushHeaders();

        $this->postJson('/api/v1/registro', $this->dadosDeRegistro())->assertBadRequest();
        $this->postJson('/api/v1/entrar', ['email' => 'ana@example.com', 'password' => 'password'])
            ->assertBadRequest();

        $this->assertSame(0, User::count());
    }

    public function test_chamada_da_propria_origem_sem_token_csrf_recebe_419(): void
    {
        // O Laravel não confere CSRF no ambiente de teste; aqui precisa conferir.
        $this->app['env'] = 'production';

        $this->withHeader('Sec-Fetch-Site', 'same-origin')
            ->postJson('/api/v1/registro', $this->dadosDeRegistro())
            ->assertStatus(419);

        $this->assertSame(0, User::count());
    }

    public function test_cookie_de_sessao_e_http_only_e_same_site(): void
    {
        $cookie = $this->postJson('/api/v1/registro', $this->dadosDeRegistro())
            ->getCookie(config('session.cookie'), false);

        $this->assertTrue($cookie->isHttpOnly());
        $this->assertSame('lax', $cookie->getSameSite());
    }

    public function test_cookie_de_sessao_e_secure_em_producao(): void
    {
        $original = $_SERVER['APP_ENV'] ?? null;
        $_SERVER['APP_ENV'] = 'production';

        try {
            $this->assertTrue((require config_path('session.php'))['secure']);
        } finally {
            $_SERVER['APP_ENV'] = $original;
        }
    }

    /**
     * @return array<string, string>
     */
    private function dadosDeRegistro(): array
    {
        return [
            'name' => 'Ana',
            'email' => 'ana@example.com',
            'password' => 'segredo-123',
            'password_confirmation' => 'segredo-123',
        ];
    }

    // O teste reaproveita a aplicação entre chamadas; sem isto, o usuário
    // continuaria logado pela memória, e não pelo cookie.
    private function esquecerEstadoEmMemoria(): void
    {
        $this->app['auth']->forgetGuards();
        $this->app['session']->forgetDrivers();
    }
}
