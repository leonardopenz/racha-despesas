# Saldos e acertos

Como as despesas de um evento viram uma lista de quem paga quanto para
quem. Esta é a regra oficial; o código que a implementa são os serviços
`CalculadoraDeSaldos` e `GeradorDeAcertos`, cobertos por testes unitários.
Todo valor é em centavos inteiros, como no [rateio](regras-rateio.md).

## Saldo de cada pessoa

É o que a pessoa pagou menos a soma das partes dela nas despesas. Saldo
positivo tem a receber, negativo deve, zero está quite.

Quem pagou pode estar fora da divisão: se alguém pagou R$ 100,00 por uma
despesa dividida entre outras duas pessoas, tem R$ 100,00 a receber e cada
uma das outras deve a sua parte. Quem não entrou numa despesa não tem parte
nem saldo por ela.

## Saldo do grupo

É a soma dos saldos das pessoas do grupo de pagamento. Quem acerta é o
grupo, não a pessoa: um casal em que só um pagou acerta pelo saldo
conjunto. A soma de todos os saldos, de pessoas ou de grupos, é sempre
zero.

## Acertos

São transferências de grupos que devem para grupos que têm a receber.

- O maior devedor paga ao maior credor, e isso se repete até zerar tudo.
- Em empate de valor, vale a ordem em que os grupos foram informados.
- São poucas transferências: no máximo uma a menos que o número de grupos
  com saldo diferente de zero.
- Grupo quite não aparece na lista, e ninguém transfere para si mesmo.
- Cada grupo recebe ou paga exatamente o saldo dele.
- A mesma entrada gera sempre a mesma lista, na mesma ordem.

Evento sem despesas, ou com um grupo só, não tem nenhum acerto.

## Exemplo: noite de hambúrguer

São 10 pessoas: 4 casais e 2 irmãs que acertam separadas. Ana pagou
R$ 200,00 e Carla pagou R$ 50,00, tudo dividido entre os 10. A parte de
cada pessoa é R$ 25,00: Ana tem R$ 175,00 a receber, Carla tem R$ 25,00 e
as outras oito pessoas devem R$ 25,00 cada.

| Grupo                  | Saldo      |
| ---------------------- | ---------- |
| Ana e Bruno (casal)    | +R$ 150,00 |
| Carla e Diego (casal)  | R$ 0,00    |
| Elisa e Felipe (casal) | −R$ 50,00  |
| Gabi e Heitor (casal)  | −R$ 50,00  |
| Iris (sozinha)         | −R$ 25,00  |
| Julia (sozinha)        | −R$ 25,00  |

São 4 transferências, todas para Ana e Bruno: Elisa e Felipe pagam
R$ 50,00, Gabi e Heitor pagam R$ 50,00, Iris paga R$ 25,00 e Julia paga
R$ 25,00. Carla e Diego não aparecem, porque o que ela pagou cobre
exatamente a parte do casal.

## Recusas

O cálculo recusa, em vez de calcular errado:

- despesa com valor zero ou negativo;
- despesa sem ninguém dividindo, ou com parte negativa;
- partes que não somam o valor da despesa;
- alguém que pagou ou divide e não está em nenhum grupo;
- a mesma pessoa em dois grupos, ou repetida no mesmo;
- saldo de quem não está em grupo nenhum, ou pessoa de grupo sem saldo;
- saldos de grupo que não somam zero.
