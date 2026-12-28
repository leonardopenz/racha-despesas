<?php

namespace Tests\Unit\Dominio;

use App\Dominio\CalculadoraDeSaldos;
use App\Dominio\GeradorDeAcertos;
use App\Dominio\RateadorDeDespesa;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class GeradorDeAcertosTest extends TestCase
{
    private GeradorDeAcertos $gerador;

    protected function setUp(): void
    {
        parent::setUp();

        $this->gerador = new GeradorDeAcertos;
    }

    public function test_noite_de_hamburguer_reproduz_saldos_e_quatro_transferencias(): void
    {
        // 1 Ana, 2 Bruno, 3 Carla, 4 Diego, 5 Elisa, 6 Felipe, 7 Gabi, 8 Heitor, 9 Iris, 10 Julia.
        $grupos = [1 => [1, 2], 2 => [3, 4], 3 => [5, 6], 4 => [7, 8], 5 => [9], 6 => [10]];
        $rateador = new RateadorDeDespesa;
        $calculadora = new CalculadoraDeSaldos;

        $saldos = $calculadora->dosParticipantes($grupos, [
            ['pagador_id' => 1, 'valor_centavos' => 20000, 'partes' => $rateador->ratear(20000, range(1, 10))],
            ['pagador_id' => 3, 'valor_centavos' => 5000, 'partes' => $rateador->ratear(5000, range(1, 10))],
        ]);
        $saldosDosGrupos = $calculadora->dosGrupos($grupos, $saldos);

        $this->assertSame(
            [1 => 17500, 2 => -2500, 3 => 2500, 4 => -2500, 5 => -2500, 6 => -2500, 7 => -2500, 8 => -2500, 9 => -2500, 10 => -2500],
            $saldos,
        );
        $this->assertSame(0, array_sum($saldos));
        $this->assertSame([1 => 15000, 2 => 0, 3 => -5000, 4 => -5000, 5 => -2500, 6 => -2500], $saldosDosGrupos);
        $this->assertSame(0, array_sum($saldosDosGrupos));
        $this->assertSame([
            $this->acerto(3, 1, 5000),
            $this->acerto(4, 1, 5000),
            $this->acerto(5, 1, 2500),
            $this->acerto(6, 1, 2500),
        ], $this->gerador->gerar($saldosDosGrupos));
    }

    public function test_varios_credores_e_devedores_fecham_exatamente_os_saldos(): void
    {
        $saldos = [1 => 7000, 2 => -4000, 3 => 3000, 4 => -3500, 5 => 0, 6 => -2500];

        $acertos = $this->gerador->gerar($saldos);

        $restante = $saldos;

        foreach ($acertos as $acerto) {
            $this->assertNotSame($acerto['devedor_grupo_id'], $acerto['credor_grupo_id']);
            $this->assertGreaterThan(0, $acerto['valor_centavos']);
            $this->assertNotContains(5, [$acerto['devedor_grupo_id'], $acerto['credor_grupo_id']]);
            // Quem deve só paga e quem tem a receber só recebe.
            $this->assertLessThan(0, $saldos[$acerto['devedor_grupo_id']]);
            $this->assertGreaterThan(0, $saldos[$acerto['credor_grupo_id']]);

            $restante[$acerto['devedor_grupo_id']] += $acerto['valor_centavos'];
            $restante[$acerto['credor_grupo_id']] -= $acerto['valor_centavos'];
        }

        $this->assertSame(array_fill_keys(array_keys($saldos), 0), $restante);
        // Cinco grupos com saldo diferente de zero: no máximo quatro transferências.
        $this->assertLessThanOrEqual(4, count($acertos));
    }

    public function test_combina_o_maior_devedor_com_o_maior_credor(): void
    {
        $acertos = $this->gerador->gerar([1 => 1000, 2 => -2000, 3 => 4000, 4 => -3000]);

        $this->assertSame([
            $this->acerto(4, 3, 3000),
            $this->acerto(2, 1, 1000),
            $this->acerto(2, 3, 1000),
        ], $acertos);
    }

    public function test_empate_segue_a_ordem_informada_e_nao_o_id(): void
    {
        $saldos = [40 => -500, 30 => 500, 20 => -500, 10 => 500];

        $esperado = [
            $this->acerto(40, 30, 500),
            $this->acerto(20, 10, 500),
        ];

        $this->assertSame($esperado, $this->gerador->gerar($saldos));
        $this->assertSame($esperado, $this->gerador->gerar($saldos));
    }

    public function test_evento_sem_despesas_nao_gera_acerto(): void
    {
        $this->assertSame([], $this->gerador->gerar([1 => 0, 2 => 0]));
        $this->assertSame([], $this->gerador->gerar([]));
    }

    public function test_grupo_unico_nao_gera_acerto(): void
    {
        $this->assertSame([], $this->gerador->gerar([1 => 0]));
    }

    public function test_recusa_saldos_que_nao_somam_zero(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('somar zero');

        $this->gerador->gerar([1 => 100, 2 => -99]);
    }

    /**
     * @return array{devedor_grupo_id: int, credor_grupo_id: int, valor_centavos: int}
     */
    private function acerto(int $devedor, int $credor, int $valorCentavos): array
    {
        return [
            'devedor_grupo_id' => $devedor,
            'credor_grupo_id' => $credor,
            'valor_centavos' => $valorCentavos,
        ];
    }
}
