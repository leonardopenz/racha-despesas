<?php

namespace App\Dominio;

use InvalidArgumentException;

/**
 * Gera as transferências que zeram os saldos dos grupos de pagamento.
 *
 * Serviço puro de domínio: não conhece HTTP, banco nem Eloquent.
 * A regra completa, com exemplos, está em docs/negocio/saldos-e-acertos.md.
 */
class GeradorDeAcertos
{
    /**
     * @param  array<int, int>  $saldosDosGrupos  mapa grupo_id => saldo em centavos; a ordem desempata
     * @return list<array{devedor_grupo_id: int, credor_grupo_id: int, valor_centavos: int}>
     */
    public function gerar(array $saldosDosGrupos): array
    {
        if (array_sum($saldosDosGrupos) !== 0) {
            throw new InvalidArgumentException('Os saldos dos grupos precisam somar zero.');
        }

        $acertos = [];

        // Maior devedor com maior credor: cada transferência zera ao menos um dos dois.
        while ($saldosDosGrupos !== [] && max($saldosDosGrupos) > 0) {
            // array_search devolve o primeiro da lista, o que resolve os empates.
            $credor = array_search(max($saldosDosGrupos), $saldosDosGrupos, true);
            $devedor = array_search(min($saldosDosGrupos), $saldosDosGrupos, true);
            $valor = min($saldosDosGrupos[$credor], -$saldosDosGrupos[$devedor]);

            $acertos[] = [
                'devedor_grupo_id' => $devedor,
                'credor_grupo_id' => $credor,
                'valor_centavos' => $valor,
            ];

            $saldosDosGrupos[$credor] -= $valor;
            $saldosDosGrupos[$devedor] += $valor;
        }

        return $acertos;
    }
}
