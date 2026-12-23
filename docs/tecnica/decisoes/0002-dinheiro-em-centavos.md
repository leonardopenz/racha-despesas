# 0002 — Dinheiro em centavos inteiros

Data: 22/12/2026

## Contexto

Dividir R$ 100,00 entre 3 pessoas em número decimal produz três partes de
R$ 33,33, somando R$ 99,99: um centavo some. Em ponto flutuante o problema
é pior, porque valores como 0,1 não têm representação exata.

## Decisão

Todo valor monetário é guardado e calculado em centavos inteiros:
`valor_centavos` e `parte_centavos` são inteiros no banco, e os serviços
de domínio recebem e devolvem centavos. A conversão para reais acontece só
na exibição.

O resto de uma divisão é distribuído de 1 centavo para os primeiros
participantes da lista, de forma determinística. A regra completa, com
exemplos, está em
[../../negocio/regras-rateio.md](../../negocio/regras-rateio.md).

## Consequências

- A soma das partes fecha exatamente com o total, sempre, e isso é
  provado por teste.
- Nenhum cálculo do projeto usa float para dinheiro.
