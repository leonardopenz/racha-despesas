# Especificação: Bloco 6 — API de eventos, participantes e grupos

Status: aprovada
Branch sugerida: `feat/api-eventos-participantes`

## Objetivo

O organizador logado monta um racha completo de pessoas só pela API:
cria o evento e cadastra os participantes já na forma de acerto que ele
definiu — sozinho, casal ou grupo/família. É o bloco em que a policy de
evento do Bloco 5 passa a proteger endpoints de verdade. A tela é do
Bloco 7; despesas e saldos pela API são do Bloco 8.

Resultado que fecha o bloco: via API, recriar a noite de hambúrguer
inteira — 1 evento, 4 casais e as 2 irmãs, cada irmã no seu grupo,
porque agrupar família é escolha explícita, nunca inferência.

## Regras

### Eventos

- Todo endpoint exige organizador logado; sem sessão, 401 em JSON.
- O organizador só enxerga os próprios eventos. Evento de outro
  organizador, mesmo sabendo o id, responde 403 pela policy do
  Bloco 5 — e evento sem dono, como o da demonstração, continua
  inacessível para qualquer um.
- Criar evento: `titulo` e `data_evento` obrigatórios; `descricao`
  opcional. O dono é sempre quem está logado — `usuario_id` nunca
  vem do corpo da requisição.
- Listagem só dos eventos do organizador, paginada, mais recentes
  primeiro pela data do evento; na mesma data, o cadastrado por último.
- Editar título, descrição e data. Campo não enviado mantém o valor,
  inclusive o título; `descricao` nula apaga a descrição, e o título e a
  data não podem ser apagados.
  `status` e `fechado_em` não são
  editáveis neste bloco: fechar evento entra quando houver despesas
  para fechar.
- Excluir evento exclui junto participantes e grupos dele, de forma
  definitiva, sem lixeira. Como ainda não há endpoint de despesas, não
  há despesa órfã para tratar; a regra de excluir evento com despesas
  é decisão do Bloco 8. A tela do Bloco 7 deve pedir dupla confirmação
  antes de chamar a exclusão, deixando claro que participantes e
  grupos também serão apagados.

### Participantes e grupos de pagamento

- Participante sempre nasce dentro de um grupo de pagamento do evento;
  não existe participante solto. A forma de acerto é escolhida no
  cadastro:
  - **sozinho**: 1 pessoa, cria grupo de 1; o nome do grupo é
    opcional.
  - **casal**: exatamente 2 pessoas, nome do grupo obrigatório.
  - **grupo/família**: nome do grupo obrigatório, 2 ou mais pessoas.
- Casal com 1 ou 3 pessoas, casal sem nome e grupo sem nome ou com 1
  pessoa retornam erro de validação claro, por campo, em português.
- Um participante pertence a um único grupo por evento — garantido pela
  estrutura (um `grupo_pagamento_id` por participante) e provado por
  teste, não só pela tela.
- Nomes de participante repetidos no mesmo evento são permitidos: duas
  pessoas podem se chamar igual, e quem distingue é o id.
- Chave Pix do participante e do grupo ficam fora deste bloco; entram
  com os acertos, onde a prioridade grupo > participante foi decidida.
- Token de convite fica fora: convidado sem login é bloco próprio, e
  `hash_token_convite` não é exposto em resposta nenhuma.
- Remover participante: se o grupo ficar vazio, o grupo é removido
  junto; casal que perde um membro é permitido e vira grupo de 1 — o
  tipo acompanha a realidade em vez de mentir. Casal ou grupo/família
  que fica com 1 pessoa vira `sozinho` e perde o nome. Mover
  participante de grupo e editar grupo ficam fora deste bloco, para não abrir regra de reagrupamento
  antes de a tela pedir.

## Rotas da API

Nomes em português, seguindo a convenção do projeto:

| Rota                                                           | O que faz                                              |
| -------------------------------------------------------------- | ------------------------------------------------------ |
| `GET /api/v1/eventos`                                          | lista os eventos do organizador, paginado              |
| `POST /api/v1/eventos`                                         | cria evento do organizador logado                      |
| `GET /api/v1/eventos/{evento}`                                 | detalhe, com participantes e grupos                    |
| `PUT /api/v1/eventos/{evento}`                                 | edita título, descrição e data                         |
| `DELETE /api/v1/eventos/{evento}`                              | exclui evento, participantes e grupos                  |
| `POST /api/v1/eventos/{evento}/participantes`                  | cadastra na forma de acerto escolhida, criando o grupo |
| `DELETE /api/v1/eventos/{evento}/participantes/{participante}` | remove participante, e o grupo se ficar vazio          |

- Respostas com API Resources, formato consistente de sucesso e erro,
  e códigos no padrão: 201 ao criar, 204 ao excluir, 422 na validação,
  401 sem sessão, 403 para evento de outro organizador.
- Validação via Form Requests, mensagens em português. Regra de
  negócio que cruza campos (casal com exatamente 2, grupo com nome)
  pode morar em serviço próprio, desde que o erro volte por campo.
- Participante de outro evento na rota aninhada responde 404, não vaza
  existência entre eventos.

## Critérios de aceite

- Criar, listar, ver, editar e excluir evento do próprio organizador;
  listagem não traz evento de outro.
- Organizador B recebe 403 em ver, editar, excluir e cadastrar
  participante no evento do organizador A, mesmo sabendo o id.
- Sem sessão, todo endpoint responde 401 em JSON.
- Sozinho cria grupo de 1; casal cria grupo de 2; grupo/família com
  nome cria grupo com todos os informados.
- Casal com 1 ou 3 pessoas, grupo sem nome e grupo com 1 pessoa
  retornam 422 com erro no campo certo.
- Recriar a noite de hambúrguer via API em teste de feature: 10
  participantes, 6 grupos (4 casais + 2 irmãs separadas).
- Remover o último participante de um grupo remove o grupo; remover
  um membro do casal deixa grupo de 1.
- Nenhuma resposta expõe `hash_token_convite` nem chave Pix.
- Suítes completas verdes e CI verde no PR.

## Fora de escopo

- Telas (Bloco 7), despesas e saldos pela API (Bloco 8), fechar
  evento, chave Pix, token de convite e acesso de convidado.
- Mover participante entre grupos, editar nome/tipo de grupo e
  transformar sozinho em casal depois do cadastro.
- Domínio puro dos Blocos 3 e 4 e autenticação do Bloco 5 não mudam;
  migrations novas só se alguma regra acima exigir, com justificativa
  no plano.

## Decisões confirmadas pelo Leonardo

1. Excluir o evento todo é permitido e apaga participantes e grupos
   junto, sem lixeira. A tela deve apresentar mensagem de dupla
   confirmação antes da exclusão.
2. Casal que perde um membro pode virar grupo de 1 pessoa.
3. Editar e excluir eventos entram neste bloco.
4. A data do evento é obrigatória; a descrição é opcional.
5. A listagem ordena pela data do evento, a mais recente primeiro.
6. Na edição, campo não enviado mantém o valor.
7. Com 2 ou mais pessoas, o nome do grupo é obrigatório, também para
   casal (exemplos: "Casal Silva", "Irmãs Souza"). Com 1 pessoa é
   opcional.
8. Família que fica com 1 pessoa vira `sozinho`, sem nome; o casal
   segue a mesma regra.
