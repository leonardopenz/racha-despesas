# Regras do rateio

Como o valor de uma despesa é dividido entre os participantes que entram
nela. Esta é a regra oficial; o código que a implementa é o serviço
`RateadorDeDespesa`, coberto por testes unitários.

## Dinheiro é centavo inteiro

Todo valor é guardado e calculado em centavos inteiros, nunca em número
decimal. É o que garante que nenhum centavo se perca ou apareça na
divisão: a soma das partes é sempre exatamente o total da despesa.

## Divisão igual, resto para os primeiros

A despesa é dividida igualmente entre quem entra nela. Quando a divisão
não é exata, o resto é distribuído de 1 centavo para os primeiros
participantes da lista, na ordem em que foram informados. O resultado é
sempre o mesmo para a mesma entrada.

Exemplo: R$ 100,00 entre 3 pessoas vira R$ 33,34 + R$ 33,33 + R$ 33,33.
Nunca três partes de R$ 33,33 somando R$ 99,99.

Exemplo extremo: uma despesa de R$ 0,01 entre 3 pessoas dá 1 centavo para
o primeiro da lista e zero para os outros dois. A soma continua fechando.

## Quem divide

- Só entra na divisão quem foi marcado na despesa. Despesa de parte do
  grupo divide só entre aquela parte.
- Quem pagou pode estar fora da divisão.
- A lista de quem divide é gravada no cadastro da despesa e não muda
  sozinha depois.

## Recusas

O rateio recusa, em vez de calcular errado:

- valor zero ou negativo;
- despesa sem nenhum participante dividindo;
- o mesmo participante entrando duas vezes na mesma despesa.
