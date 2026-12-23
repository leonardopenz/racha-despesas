# Especificação: Bloco 4 — saldos e acertos

Status: aprovada
Branch: `feat/saldos-e-acertos`

## Objetivo

Transformar as despesas de um evento em saldos por grupo de pagamento e
numa lista curta de acertos: quem paga quanto para quem. Ainda sem tela e
sem API; é domínio puro, como o rateio do Bloco 3.

## Regras

### Saldo do participante

Saldo é o que a pessoa pagou menos a soma das partes dela nas despesas,
tudo em centavos inteiros. Saldo positivo tem a receber, negativo deve,
zero está quite.

### Saldo do grupo

O saldo do grupo de pagamento é a soma dos saldos dos participantes dele.
É o grupo que acerta, não a pessoa: casal em que só um pagou acerta pelo
saldo conjunto. A soma de todos os saldos, individuais e de grupo, é
sempre zero.

### Acertos

A partir dos saldos de grupo, gerar transferências de grupos devedores
para grupos credores:

- nenhuma transferência para si mesmo;
- nenhum valor zero ou negativo;
- grupo com saldo zero não aparece;
- a soma das transferências recebidas por um grupo credor é exatamente o
  saldo dele, e a soma das pagas por um devedor é exatamente a dívida dele;
- poucas transferências: combinar o maior devedor com o maior credor,
  repetindo até zerar, o que gera no máximo uma transferência a menos que
  o número de grupos com saldo diferente de zero;
- resultado determinístico: mesma entrada, mesma lista, na mesma ordem.
  Em empate de valor, vale a ordem em que os grupos foram informados.

### Exemplo completo: noite de hambúrguer

10 participantes, 4 casais e 2 irmãs acertando separadas. Ana pagou
R$ 200,00 e Carla pagou R$ 50,00, tudo dividido entre os 10. A parte de
cada pessoa é R$ 25,00.

Saldos individuais: Ana +R$ 175,00, Carla +R$ 25,00, os outros oito
−R$ 25,00 cada.

Saldos por grupo:

| Grupo                  | Saldo      |
| ---------------------- | ---------- |
| Ana e Bruno (casal)    | +R$ 150,00 |
| Carla e Diego (casal)  | R$ 0,00    |
| Elisa e Felipe (casal) | −R$ 50,00  |
| Gabi e Heitor (casal)  | −R$ 50,00  |
| Iris (sozinha)         | −R$ 25,00  |
| Julia (sozinha)        | −R$ 25,00  |

Acertos esperados, 4 transferências, todas para o grupo da Ana e do Bruno:
Elisa e Felipe pagam R$ 50,00; Gabi e Heitor pagam R$ 50,00; Iris paga
R$ 25,00; Julia paga R$ 25,00. O grupo da Carla e do Diego não aparece,
porque o que ela pagou cobre exatamente a parte do casal.

### Casos de borda

- Quem pagou fora da divisão: pagou R$ 100,00 por uma despesa dividida
  entre outros dois; saldo dele é +R$ 100,00 e os outros devem a parte de
  cada um.
- Despesa só de alguns: quem não entrou não tem parte nem saldo por ela.
- Evento sem despesas: todos os saldos zero e nenhum acerto.
- Um grupo só: saldo zero e nenhum acerto.
- Valores com resto de centavos: as partes já vêm do rateio, então os
  saldos fecham em zero sem arredondamento novo.

## Fora de escopo

- Tela, API e persistência dos acertos. A tabela de acertos entra no bloco
  de fechamento.
- Chave Pix na transferência. Ela entra quando o acerto for persistido e
  exibido; aqui o acerto é só grupo devedor, grupo credor e valor.
- Status e comprovante de pagamento.
- Divisão com pesos diferentes por participante.

## Critérios de aceite

- [ ] Saldo individual calculado como pagou menos partes, em centavos.
- [ ] Saldo de grupo é a soma dos saldos dos participantes do grupo.
- [ ] Soma de todos os saldos é zero em todos os cenários de teste.
- [ ] Exemplo da noite de hambúrguer reproduzido em teste, com os saldos
      da tabela e as 4 transferências esperadas.
- [ ] Nenhuma transferência para si mesmo, zero ou negativa; grupo com
      saldo zero fora da lista.
- [ ] Casos de borda cobertos: pagador fora da divisão, despesa só de
      alguns, evento sem despesas, grupo único.
- [ ] Mesmo cálculo repetido devolve a mesma lista, na mesma ordem.
- [ ] Suíte completa do backend verde: `php artisan test`.

## Restrições

- Serviços puros em `backend/app/Dominio`, sem HTTP, banco ou Eloquent,
  recebendo e devolvendo valores simples, como o `RateadorDeDespesa`.
- Nomes em português e dinheiro em centavos inteiros, conforme
  `AGENTS.md`.
- Não alterar o `RateadorDeDespesa` nem os testes existentes.
- Atualizar `docs/negocio/` com as regras de saldo e acerto na mesma
  branch, se a implementação confirmar as regras desta especificação.
