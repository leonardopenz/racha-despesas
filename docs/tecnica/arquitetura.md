# Arquitetura

## Stack

- **Backend**: Laravel (API REST versionada em `/api/v1`), PHP 8.4.1+.
- **Frontend**: Vue 3 com TypeScript nas bordas (props, emits e payloads da
  API), SPA separada consumindo a API.
- **Banco**: MySQL 8, rodando em Docker no ambiente local.
- **Testes**: PHPUnit no backend, Vitest no frontend.
- **CI**: GitHub Actions a cada push e pull request, com um job de backend
  (testes contra MySQL) e um de frontend (testes e build).

A escolha de API REST + SPA, em vez de renderização no servidor, é
deliberada: o projeto também serve de portfólio e precisa evidenciar
desenho de API.

## Estrutura do repositório

```text
racha-despesas/
├── backend/            API Laravel
│   └── app/Dominio/    regras de negócio puras, sem HTTP nem banco
├── frontend/           SPA Vue
├── docs/               esta documentação
├── docker-compose.yml  MySQL local
└── .github/workflows/  CI
```

## Regras de domínio isoladas

As regras de cálculo vivem em `backend/app/Dominio` como serviços puros:
recebem valores simples, devolvem valores simples e não conhecem HTTP,
banco nem Eloquent. Isso as torna testáveis isoladamente, sem subir
servidor. O primeiro é o `RateadorDeDespesa`; a regra que ele implementa
está em [../negocio/regras-rateio.md](../negocio/regras-rateio.md).

## Convenções

- Tudo que for possível é nomeado em **português**: tabelas, colunas,
  models, rotas e valores de domínio. Fica em inglês só o que o framework
  impõe, como a tabela `users` e os timestamps `created_at`/`updated_at`.
  Ver [decisões/0001](decisoes/0001-portugues-no-projeto.md).
- Dinheiro é sempre **centavo inteiro**, nunca float.
  Ver [decisões/0002](decisoes/0002-dinheiro-em-centavos.md).
- Comentário no código explica o porquê de um trecho. A regra completa
  mora em `docs/negocio/`, a decisão técnica em `docs/tecnica/decisoes/`.

## Ambiente local

- MySQL no Docker, porta `3307` na máquina. O banco e o usuário são
  criados pelo container na primeira subida, isolados de outros projetos.
- Backend em `http://localhost:8000` e frontend em `http://localhost:5173`
  por padrão. O proxy do Vite encaminha `/api` e `/sanctum` para o backend,
  então a SPA chama a API na mesma origem.
- Para usar outras portas, sem versionar: em `frontend/.env.local`, defina
  `FRONTEND_PORTA` e `BACKEND_URL`; em `backend/.env`, ajuste `APP_URL` e
  `SANCTUM_STATEFUL_DOMAINS`; e suba o backend com
  `php artisan serve --port=<porta>`.
- Autenticação por cookie de sessão:
  [decisões/0003](decisoes/0003-autenticacao-por-cookie.md).
- Testes do backend rodam contra um banco MySQL separado,
  `racha_despesas_test`, configurado em `.env.testing` local. Nunca contra
  o banco de desenvolvimento: os testes recriam as tabelas.
- O seeder de demonstração `NoiteHamburguerSeeder` não roda por padrão;
  só quando chamado explicitamente:
  `php artisan db:seed --class=NoiteHamburguerSeeder`.
