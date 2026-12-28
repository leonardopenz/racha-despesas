# 0003 — Autenticação da SPA por cookie de sessão

Data: 28/12/2026

## Contexto

A SPA precisa autenticar o organizador. Um token guardado no
`localStorage` pode ser lido por qualquer script que rode na página.

## Decisão

Usar o Sanctum no modo SPA: sessão no servidor e cookie `HttpOnly`,
`SameSite=lax` e, em produção, `Secure`. Nenhum token pessoal é emitido e
nada da conta é guardado no navegador; ao carregar, a SPA pergunta à API
quem está logado.

Em desenvolvimento, o proxy do Vite mantém SPA e API na mesma origem
aparente. Em produção, as duas ficam no mesmo domínio.

O token CSRF é exigido em toda escrita feita pela SPA. Por padrão, o
Laravel dispensaria o token quando o navegador informa
`Sec-Fetch-Site: same-origin`; o middleware `ExigirTokenCsrf` desliga esse
atalho, para a proteção ser a da especificação: token somado ao `SameSite`.

## Consequências

- Cada endereço da SPA precisa estar em `SANCTUM_STATEFUL_DOMAINS`. Sem
  isso não há sessão, e `registro` e `entrar` respondem 400.
- A SPA busca `/sanctum/csrf-cookie` antes de registrar ou entrar e, ao
  receber 419, busca de novo e repete a chamada uma única vez.
- Sair invalida a sessão no servidor.
