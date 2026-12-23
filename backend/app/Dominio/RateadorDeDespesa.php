<?php

namespace App\Dominio;

use InvalidArgumentException;

/**
 * Rateia o valor de uma despesa entre participantes, em centavos inteiros.
 *
 * Dinheiro nunca é float neste projeto: R$ 100,00 entre 3 pessoas não pode
 * virar três partes de R$ 33,33 somando R$ 99,99. Aqui a parte base é a
 * divisão inteira e o resto (sempre menor que o número de participantes)
 * é distribuído de 1 centavo para os primeiros da lista, na ordem recebida.
 * É determinístico: mesma entrada, mesmo resultado, sempre — e a soma das
 * partes fecha exatamente com o total.
 *
 * Serviço puro de domínio: não conhece HTTP, banco nem Eloquent. Recebe
 * valores simples e devolve valores simples, o que o torna testável
 * isoladamente.
 */
class RateadorDeDespesa
{
    /**
     * @param  int  $valorCentavos  valor total da despesa, em centavos
     * @param  array<int, int>  $participanteIds  IDs de quem divide, na ordem do rateio
     * @return array<int, int> mapa participante_id => parte em centavos
     */
    public function ratear(int $valorCentavos, array $participanteIds): array
    {
        if ($valorCentavos <= 0) {
            throw new InvalidArgumentException('O valor da despesa deve ser maior que zero.');
        }

        if ($participanteIds === []) {
            throw new InvalidArgumentException('A despesa precisa de pelo menos um participante dividindo.');
        }

        if (count($participanteIds) !== count(array_unique($participanteIds))) {
            throw new InvalidArgumentException('Um participante não pode entrar duas vezes na mesma despesa.');
        }

        $quantidade = count($participanteIds);
        $parteBase = intdiv($valorCentavos, $quantidade);
        $resto = $valorCentavos % $quantidade;

        $partes = [];

        foreach (array_values($participanteIds) as $indice => $participanteId) {
            $partes[$participanteId] = $parteBase + ($indice < $resto ? 1 : 0);
        }

        return $partes;
    }
}
