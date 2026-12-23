# Especificação: seeder usa o RateadorDeDespesa

Status: aprovada
Branch: `refactor/seeder-usa-rateador`

Primeiro experimento do fluxo com agent: tarefa pequena e cercada, com
teste existente garantindo que o comportamento não muda.

## Objetivo

O `NoiteHamburguerSeeder` hoje calcula a divisão das despesas com lógica
própria duplicada. Esta tarefa troca essa conta por uma chamada ao serviço
`RateadorDeDespesa`, que já implementa a mesma regra com testes unitários.
O cenário gerado pelo seeder deve continuar idêntico.

## Regras

- As duas despesas do cenário continuam as mesmas: ingredientes de
  R$ 200,00 pagos pela Ana e bebidas e sobremesa de R$ 50,00 pagos pela
  Carla, divididas entre os 10 participantes.
- A parte de cada participante continua R$ 20,00 na primeira despesa e
  R$ 5,00 na segunda, totalizando R$ 25,00 por pessoa.
- O seeder continua fora do `DatabaseSeeder`, rodando só quando chamado
  explicitamente, e continua sem duplicar o cenário ao rodar de novo.

## Fora de escopo

- Qualquer mudança no cenário: participantes, grupos, valores, pagadores.
- Qualquer mudança no `RateadorDeDespesa` ou nos testes dele.
- Qualquer outra refatoração no seeder além da troca da conta.

## Critérios de aceite

- [ ] O seeder não contém mais cálculo de divisão próprio; a divisão vem
      do `RateadorDeDespesa`.
- [ ] `RelacionamentosEventoTest` passa sem alteração no teste.
- [ ] Suíte completa do backend verde: `php artisan test`.

## Restrições

- Não alterar `backend/tests/` nesta tarefa.
- Não alterar o `RateadorDeDespesa`.
- Comentários curtos, apontando para `docs/negocio/regras-rateio.md` se
  precisar explicar a regra.
