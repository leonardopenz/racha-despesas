<?php

namespace Tests\Unit\Dominio;

use App\Dominio\CalculadoraDeSaldos;
use App\Dominio\RateadorDeDespesa;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class CalculadoraDeSaldosTest extends TestCase
{
    private CalculadoraDeSaldos $calculadora;

    protected function setUp(): void
    {
        parent::setUp();

        $this->calculadora = new CalculadoraDeSaldos;
    }

    public function test_saldo_e_o_que_pagou_menos_as_partes(): void
    {
        $saldos = $this->calculadora->dosParticipantes([10 => [1], 20 => [2], 30 => [3]], [
            $this->despesa(1, 3000, [1, 2, 3]),
            $this->despesa(1, 1000, [1, 2]),
            $this->despesa(2, 600, [1, 2, 3]),
        ]);

        $this->assertSame([1 => 2300, 2 => -1100, 3 => -1200], $saldos);
        $this->assertSame(0, array_sum($saldos));
    }

    public function test_saldo_do_grupo_soma_os_saldos_dos_participantes(): void
    {
        // Casal em que só um pagou, uma pessoa sozinha e uma família de três.
        $grupos = [10 => [1, 2], 20 => [3], 30 => [4, 5, 6]];

        $saldos = $this->calculadora->dosParticipantes($grupos, [
            $this->despesa(1, 6000, [1, 2, 3, 4, 5, 6]),
        ]);
        $saldosDosGrupos = $this->calculadora->dosGrupos($grupos, $saldos);

        $this->assertSame([10 => 4000, 20 => -1000, 30 => -3000], $saldosDosGrupos);
        $this->assertSame(0, array_sum($saldos));
        $this->assertSame(0, array_sum($saldosDosGrupos));
    }

    public function test_saldos_dos_grupos_seguem_a_ordem_informada(): void
    {
        $saldos = $this->calculadora->dosGrupos([30 => [3], 10 => [1]], [1 => 500, 3 => -500]);

        $this->assertSame([30 => -500, 10 => 500], $saldos);
    }

    public function test_pagador_fora_da_divisao_recebe_o_valor_inteiro(): void
    {
        $saldos = $this->calculadora->dosParticipantes([10 => [1], 20 => [2], 30 => [3]], [
            $this->despesa(1, 10000, [2, 3]),
        ]);

        $this->assertSame([1 => 10000, 2 => -5000, 3 => -5000], $saldos);
        $this->assertSame(0, array_sum($saldos));
    }

    public function test_quem_nao_entrou_na_despesa_fica_com_saldo_zero(): void
    {
        $saldos = $this->calculadora->dosParticipantes([10 => [1], 20 => [2], 30 => [3]], [
            $this->despesa(1, 2000, [1, 2]),
        ]);

        $this->assertSame([1 => 1000, 2 => -1000, 3 => 0], $saldos);
        $this->assertSame(0, array_sum($saldos));
    }

    public function test_evento_sem_despesas_tem_todos_os_saldos_zerados(): void
    {
        $grupos = [10 => [1, 2], 20 => [3]];

        $saldos = $this->calculadora->dosParticipantes($grupos, []);

        $this->assertSame([1 => 0, 2 => 0, 3 => 0], $saldos);
        $this->assertSame([10 => 0, 20 => 0], $this->calculadora->dosGrupos($grupos, $saldos));
    }

    public function test_grupo_unico_fica_quite(): void
    {
        $grupos = [10 => [1, 2]];

        $saldos = $this->calculadora->dosParticipantes($grupos, [$this->despesa(1, 5000, [1, 2])]);

        $this->assertSame(0, array_sum($saldos));
        $this->assertSame([10 => 0], $this->calculadora->dosGrupos($grupos, $saldos));
    }

    public function test_resto_de_centavos_do_rateio_fecha_em_zero(): void
    {
        $saldos = $this->calculadora->dosParticipantes([10 => [1], 20 => [2], 30 => [3]], [
            $this->despesa(1, 10000, [1, 2, 3]),
            $this->despesa(2, 1, [1, 2, 3]),
        ]);

        $this->assertSame([1 => 6665, 2 => -3332, 3 => -3333], $saldos);
        $this->assertSame(0, array_sum($saldos));
    }

    /**
     * @return array<string, array{array<int, array<int, int>>, array<int, mixed>, string}>
     */
    public static function despesasRecusadas(): array
    {
        $grupos = [10 => [1], 20 => [2]];
        $despesa = fn (int $pagador, int $valor, array $partes) => [
            ['pagador_id' => $pagador, 'valor_centavos' => $valor, 'partes' => $partes],
        ];

        return [
            'valor zero' => [$grupos, $despesa(1, 0, [1 => 0]), 'maior que zero'],
            'valor negativo' => [$grupos, $despesa(1, -100, [1 => -100]), 'maior que zero'],
            'sem partes' => [$grupos, $despesa(1, 100, []), 'pelo menos um participante'],
            'parte negativa' => [$grupos, $despesa(1, 100, [1 => 200, 2 => -100]), 'negativa'],
            'soma das partes menor' => [$grupos, $despesa(1, 100, [1 => 50, 2 => 49]), 'soma das partes'],
            'soma das partes maior' => [$grupos, $despesa(1, 100, [1 => 50, 2 => 51]), 'soma das partes'],
            'pagador sem grupo' => [$grupos, $despesa(9, 100, [1 => 100]), 'Quem pagou'],
            'divisão com alguém sem grupo' => [$grupos, $despesa(1, 100, [9 => 100]), 'na divisão'],
            'participante em dois grupos' => [[10 => [1], 20 => [1]], [], 'dois grupos'],
            'participante repetido no grupo' => [[10 => [1, 1]], [], 'repetido'],
        ];
    }

    /**
     * @param  array<int, array<int, int>>  $grupos
     * @param  array<int, mixed>  $despesas
     */
    #[DataProvider('despesasRecusadas')]
    public function test_recusa_entrada_inconsistente(array $grupos, array $despesas, string $mensagem): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($mensagem);

        $this->calculadora->dosParticipantes($grupos, $despesas);
    }

    public function test_recusa_saldo_de_quem_nao_esta_em_nenhum_grupo(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('não está em nenhum grupo');

        $this->calculadora->dosGrupos([10 => [1]], [1 => 0, 9 => 0]);
    }

    public function test_recusa_participante_de_grupo_sem_saldo(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('sem saldo');

        $this->calculadora->dosGrupos([10 => [1, 2]], [1 => 0]);
    }

    /**
     * @param  array<int, int>  $participanteIds
     * @return array{pagador_id: int, valor_centavos: int, partes: array<int, int>}
     */
    private function despesa(int $pagadorId, int $valorCentavos, array $participanteIds): array
    {
        return [
            'pagador_id' => $pagadorId,
            'valor_centavos' => $valorCentavos,
            'partes' => (new RateadorDeDespesa)->ratear($valorCentavos, $participanteIds),
        ];
    }
}
