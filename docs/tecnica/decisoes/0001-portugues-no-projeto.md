# 0001 — Português em tudo que for possível

Data: 22/12/2026

## Contexto

O projeto é brasileiro, o domínio é brasileiro (racha, casal, chave Pix) e
o autor pensa as regras em português. As primeiras migrations foram
geradas em inglês e precisaram ser refeitas.

## Decisão

Tabelas, colunas, models, rotas, serviços de domínio e valores de domínio
são nomeados em português: `eventos`, `grupos_pagamento`, `participantes`,
`despesas`, `RateadorDeDespesa`, status `aberto`, tipos `sozinho`, `casal`
e `grupo`.

Fica em inglês só o que o framework impõe: a tabela `users`, os timestamps
`created_at`/`updated_at` e os prefixos de commit (`feat:`, `fix:`).

## Consequências

- Onde o Laravel infere nome a partir da classe, a declaração é explícita:
  `protected $table = 'grupos_pagamento'` no model, tabela de destino
  explícita nas chaves estrangeiras das migrations.
- Arquivo novo do projeto nasce em português; entregar em inglês para
  corrigir depois é retrabalho.
