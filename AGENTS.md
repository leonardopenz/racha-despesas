# Instruções para agents

Este arquivo guarda as regras permanentes do projeto para qualquer agent de
IA que trabalhe neste repositório. A ferramenta principal é o Claude Code,
mas a base é agnóstica: especificações e regras vivem em arquivos comuns.

## Antes de qualquer tarefa

1. Leia a especificação da tarefa em `docs/especificacoes/`. Ela é a fonte
   da verdade do comportamento esperado. Se não houver especificação, pare
   e peça uma; não invente regra de negócio.
2. Leia `docs/negocio/` para as regras em linguagem simples e
   `docs/tecnica/arquitetura.md` para a estrutura do projeto.
3. Monte o plano de desenvolvimento e apresente para aprovação antes de
   implementar. Plano aprovado, aí sim código.

## Regras do projeto

- Tudo que for possível é nomeado em **português**: tabelas, colunas,
  models, rotas, serviços e valores de domínio. Inglês só onde o framework
  impõe (`users`, `created_at`, prefixos de commit).
- Dinheiro é sempre **centavo inteiro**, nunca float.
- Regras de cálculo vivem em `backend/app/Dominio` como serviços puros,
  sem HTTP, banco ou Eloquent, cobertos por testes unitários.
- Comentário no código explica o porquê de um trecho e aponta para a
  documentação. A regra completa mora em `docs/negocio/`.
- Mudou regra de negócio? Atualize `docs/negocio/` na mesma branch.
  Decisão técnica relevante? Registre em `docs/tecnica/decisoes/`.

## Fluxo de trabalho

- Nunca commitar direto na `master`. Toda tarefa nasce numa branch curta
  (`feat/`, `fix/`, `refactor/`, `docs/`, `test/`, `chore/` + descrição em
  português sem acento) e volta por pull request com CI verde.
  Detalhes em `docs/tecnica/fluxo-git.md`.
- Commits no padrão Conventional Commits, prefixo em inglês e mensagem em
  português: `feat: adiciona saldos por grupo de pagamento`.
- Rode os testes antes de abrir o PR: `php artisan test` no backend e
  `npm run test:unit -- --run` no frontend, quando a tarefa tocar nele.
- Não altere arquivos fora do escopo da especificação. Achou algo fora do
  escopo que merece atenção? Relate no PR, não corrija por conta própria.
- Nunca commite `.env`, `.env.testing` ou qualquer segredo.

## Ambiente

- Backend Laravel em `backend/`, frontend Vue em `frontend/`, MySQL 8 em
  Docker na porta 3307.
- Testes do backend rodam contra o banco `racha_despesas_test`
  (`.env.testing` local), nunca contra o banco de desenvolvimento.
- O seeder de demonstração só roda quando chamado explicitamente:
  `php artisan db:seed --class=NoiteHamburguerSeeder`.
