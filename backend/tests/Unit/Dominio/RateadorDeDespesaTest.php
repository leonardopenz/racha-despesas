<?php

namespace Tests\Unit\Dominio;

use App\Dominio\RateadorDeDespesa;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class RateadorDeDespesaTest extends TestCase
{
    private RateadorDeDespesa $rateador;

    protected function setUp(): void
    {
        parent::setUp();

        $this->rateador = new RateadorDeDespesa;
    }

    public function test_divisao_exata_reparte_igual_para_todos(): void
    {
        $partes = $this->rateador->ratear(20000, [1, 2, 3, 4, 5, 6, 7, 8, 9, 10]);

        $this->assertSame(array_fill_keys(range(1, 10), 2000), $partes);
    }

    public function test_cem_reais_entre_tres_distribui_o_resto_sem_perder_centavo(): void
    {
        // R$ 100,00 entre 3: R$ 33,34 + R$ 33,33 + R$ 33,33.
        $partes = $this->rateador->ratear(10000, [1, 2, 3]);

        $this->assertSame([1 => 3334, 2 => 3333, 3 => 3333], $partes);
        $this->assertSame(10000, array_sum($partes));
    }

    public function test_despesa_de_um_centavo_vai_para_o_primeiro_da_lista(): void
    {
        $partes = $this->rateador->ratear(1, [1, 2, 3]);

        $this->assertSame([1 => 1, 2 => 0, 3 => 0], $partes);
        $this->assertSame(1, array_sum($partes));
    }

    public function test_uma_pessoa_so_fica_com_o_valor_inteiro(): void
    {
        $this->assertSame([7 => 12345], $this->rateador->ratear(12345, [7]));
    }

    public function test_mesmo_calculo_repetido_da_sempre_o_mesmo_resultado(): void
    {
        $primeira = $this->rateador->ratear(10001, [3, 1, 2]);
        $segunda = $this->rateador->ratear(10001, [3, 1, 2]);

        $this->assertSame($primeira, $segunda);
        // O resto segue a ordem da lista recebida, não a ordem dos IDs.
        $this->assertSame([3 => 3334, 1 => 3334, 2 => 3333], $primeira);
    }

    public function test_soma_das_partes_sempre_fecha_com_o_total(): void
    {
        foreach ([1, 2, 99, 100, 101, 9999, 10000, 25001] as $valor) {
            foreach ([1, 2, 3, 7, 10] as $quantidade) {
                $partes = $this->rateador->ratear($valor, range(1, $quantidade));

                $this->assertSame($valor, array_sum($partes), "Falhou para {$valor} centavos entre {$quantidade}.");
            }
        }
    }

    public function test_valor_zero_ou_negativo_e_recusado(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->rateador->ratear(0, [1, 2]);
    }

    public function test_lista_vazia_de_participantes_e_recusada(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->rateador->ratear(10000, []);
    }

    public function test_participante_repetido_e_recusado(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->rateador->ratear(10000, [1, 2, 1]);
    }
}
