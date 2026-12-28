# Especificação: Bloco 5 — autenticação do organizador

Status: aprovada
Branch: `feat/autenticacao-organizador`

## Objetivo

O organizador cria conta, entra, sai e só enxerga o que é dele. É o bloco
que transforma o esqueleto em sistema com usuário de verdade: backend com
sessão, telas de acesso na SPA e a primeira regra de autorização provada
por teste. Convidados continuam sem login, como definido no conceito; o
acesso deles entra em bloco próprio.

## Regras

### Conta e sessão

- Registro com nome, e-mail e senha. E-mail único; senha com no mínimo
  8 caracteres e confirmação. Senha guardada só como hash, nunca devolvida
  em resposta.
- Autenticação da SPA por cookie de sessão com Sanctum, sem token no
  `localStorage`. Em desenvolvimento, o proxy do Vite mantém frontend e
  API na mesma origem aparente; em produção, mesmo domínio. O cookie de
  sessão é `HttpOnly`, para o JavaScript da página não conseguir lê-lo, e
  em produção também `Secure`, para só viajar por HTTPS. A proteção
  contra CSRF vem do token do Sanctum somado ao `SameSite` do cookie.
- Fluxo CSRF do Sanctum: a SPA busca o cookie em `/sanctum/csrf-cookie`
  antes de registrar ou entrar. Resposta 419 é tratada como sessão ou
  token expirado, com nova busca do cookie e uma nova tentativa, sem
  laço infinito.
- Entrar com credencial errada devolve erro de validação genérico, sem
  revelar se o e-mail existe.
- Sair invalida a sessão no servidor, não só limpa a tela.
- Recarregar a página mantém a sessão: a SPA pergunta quem está logado ao
  carregar, em vez de guardar usuário no navegador.

### Rotas da API

Nomes em português, seguindo a convenção do projeto:

| Rota                    | Quem pode          | O que faz                                 |
| ----------------------- | ------------------ | ----------------------------------------- |
| `POST /api/v1/registro` | visitante          | cria a conta e já inicia a sessão         |
| `POST /api/v1/entrar`   | visitante          | inicia a sessão                           |
| `POST /api/v1/sair`     | organizador logado | encerra a sessão                          |
| `GET /api/v1/perfil`    | organizador logado | devolve nome e e-mail de quem está logado |

- Rota protegida sem sessão devolve 401, em JSON, sem redirecionar para
  página HTML.
- Validação via Form Requests, com mensagens de erro por campo no formato
  padrão do Laravel, para a tela exibir junto ao campo.
- Resposta do usuário sem campos sensíveis: nada de senha, hash ou token.

### Telas e guarda de rota

- Telas de entrar e de registro, mobile-first, com erro por campo,
  estado de carregando no botão e link de uma para a outra.
- Store de autenticação no Pinia guardando só o usuário atual e o estado
  de verificação inicial.
- Rota protegida sem sessão redireciona para a tela de entrar, lembrando
  o destino para voltar depois do login.
- Quem já está logado e abre a tela de entrar ou registro é levado para a
  página inicial.
- A página inicial logada mostra o nome do organizador e o botão sair. A
  lista de eventos é do próximo bloco; aqui ela pode continuar simples,
  mas precisa provar a sessão de ponta a ponta.
- Resposta 401 numa chamada qualquer limpa o usuário da store e volta
  para a tela de entrar.

### Autorização

- Policy de evento: só o organizador dono do evento pode ver, editar e
  excluir o evento dele.
- O teste que importa: organizador A não acessa evento do organizador B,
  mesmo sabendo o id. Como os endpoints de evento são do próximo bloco, a
  policy nasce agora com teste direto dela, e o próximo bloco a aplica
  nos endpoints.
- Evento sem dono, como o da demonstração criada pelo seeder, não é
  acessível por nenhum organizador logado.

## Fora de escopo

- Recuperação de senha e verificação de e-mail. Entram antes da v1
  pública, não neste bloco.
- Login social e autenticação em dois fatores.
- Endpoints e telas de eventos, participantes e despesas. São os blocos
  seguintes; aqui só a conta e a guarda.
- Acesso de convidado por link. Bloco próprio, sem login.
- Perfil, troca de senha e exclusão de conta.

## Critérios de aceite

- [ ] Registrar cria a conta, inicia a sessão e devolve o usuário sem
      campos sensíveis.
- [ ] E-mail repetido, senha curta e confirmação diferente devolvem erro
      de validação por campo.
- [ ] Entrar com credencial certa inicia a sessão; com credencial errada,
      erro genérico sem revelar se o e-mail existe.
- [ ] `GET /api/v1/perfil` sem sessão devolve 401 em JSON; com sessão,
      devolve nome e e-mail.
- [ ] Sair encerra a sessão no servidor: chamada seguinte a rota
      protegida devolve 401.
- [ ] Na SPA: registrar, sair, entrar de novo e recarregar a página
      mantendo a sessão.
- [ ] Rota protegida sem login redireciona para entrar e volta ao destino
      depois do login.
- [ ] Teste da policy: dono pode, outro organizador não pode, evento sem
      dono ninguém pode.
- [ ] Suítes verdes: `php artisan test` no backend e testes unitários e
      build no frontend.

## Restrições

- Sanctum em modo SPA por cookie; nada de token pessoal guardado no
  navegador.
- Portas locais do Leonardo continuam frontend 5174 e backend 8001, com
  `SANCTUM_STATEFUL_DOMAINS` e proxy do Vite coerentes. O README público
  mantém o padrão 5173/8000 para quem clonar.
- Nomes em português onde o framework permite: rotas, telas e mensagens.
  `users`, `password` e demais nomes impostos pelo Laravel ficam como
  estão.
- Não alterar domínio, models de evento, seeder nem testes existentes,
  exceto o ajuste mínimo que a autenticação exigir.
- Registrar a decisão de autenticação por cookie em
  `docs/tecnica/decisoes/` na mesma branch.
