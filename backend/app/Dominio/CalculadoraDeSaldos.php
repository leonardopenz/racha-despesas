<?php

namespace App\Dominio;

use InvalidArgumentException;

/**
 * Calcula os saldos de um evento, por participante e por grupo de pagamento,
 * em centavos inteiros. Saldo positivo tem a receber, negativo deve.
 *
 * Serviço puro de domínio: não conhece HTTP, banco nem Eloquent.
 * A regra completa, com exemplos, está em docs/negocio/saldos-e-acertos.md.
 */
class CalculadoraDeSaldos
{
    /**
     * @param  array<int, array<int, int>>  $grupos  mapa grupo_id => IDs dos participantes
     * @param  array<int, array{pagador_id: int, valor_centavos: int, partes: array<int, int>}>  $despesas
     *                                                                                                      partes é o mapa participante_id => centavos devolvido pelo rateio
     * @return array<int, int> mapa participante_id => saldo em centavos
     */
    public function dosParticipantes(array $grupos, array $despesas): array
    {
        // Quem não aparece em despesa nenhuma também tem saldo: zero.
        $saldos = array_fill_keys(array_keys($this->grupoDeCadaParticipante($grupos)), 0);

        foreach ($despesas as $despesa) {
            $this->validarDespesa($despesa, $saldos);

            $saldos[$despesa['pagador_id']] += $despesa['valor_centavos'];

            foreach ($despesa['partes'] as $participanteId => $parte) {
                $saldos[$participanteId] -= $parte;
            }
        }

        return $saldos;
    }

    /**
     * @param  array<int, array<int, int>>  $grupos  mapa grupo_id => IDs dos participantes
     * @param  array<int, int>  $saldosDosParticipantes  mapa participante_id => saldo em centavos
     * @return array<int, int> mapa grupo_id => saldo em centavos, na ordem dos grupos informados
     */
    public function dosGrupos(array $grupos, array $saldosDosParticipantes): array
    {
        $grupoDe = $this->grupoDeCadaParticipante($grupos);

        if (array_diff_key($saldosDosParticipantes, $grupoDe) !== []) {
            throw new InvalidArgumentException('Há saldo de participante que não está em nenhum grupo.');
        }

        if (array_diff_key($grupoDe, $saldosDosParticipantes) !== []) {
            throw new InvalidArgumentException('Há participante de grupo sem saldo informado.');
        }

        $saldos = array_fill_keys(array_keys($grupos), 0);

        foreach ($grupoDe as $participanteId => $grupoId) {
            $saldos[$grupoId] += $saldosDosParticipantes[$participanteId];
        }

        return $saldos;
    }

    /**
     * @param  array<int, array<int, int>>  $grupos
     * @return array<int, int> mapa participante_id => grupo_id
     */
    private function grupoDeCadaParticipante(array $grupos): array
    {
        $grupoDe = [];

        foreach ($grupos as $grupoId => $participanteIds) {
            foreach ($participanteIds as $participanteId) {
                if (isset($grupoDe[$participanteId])) {
                    throw new InvalidArgumentException('Um participante não pode estar em dois grupos nem repetido no mesmo.');
                }

                $grupoDe[$participanteId] = $grupoId;
            }
        }

        return $grupoDe;
    }

    /**
     * @param  array{pagador_id: int, valor_centavos: int, partes: array<int, int>}  $despesa
     * @param  array<int, int>  $saldos  usado para saber quem está em algum grupo
     */
    private function validarDespesa(array $despesa, array $saldos): void
    {
        if ($despesa['valor_centavos'] <= 0) {
            throw new InvalidArgumentException('O valor da despesa deve ser maior que zero.');
        }

        if ($despesa['partes'] === []) {
            throw new InvalidArgumentException('A despesa precisa de pelo menos um participante dividindo.');
        }

        if (min($despesa['partes']) < 0) {
            throw new InvalidArgumentException('Nenhuma parte da despesa pode ser negativa.');
        }

        if (array_sum($despesa['partes']) !== $despesa['valor_centavos']) {
            throw new InvalidArgumentException('A soma das partes precisa ser igual ao valor da despesa.');
        }

        if (! array_key_exists($despesa['pagador_id'], $saldos)) {
            throw new InvalidArgumentException('Quem pagou a despesa não está em nenhum grupo.');
        }

        if (array_diff_key($despesa['partes'], $saldos) !== []) {
            throw new InvalidArgumentException('Há participante na divisão que não está em nenhum grupo.');
        }
    }
}
