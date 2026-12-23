---
name: planejar-bloco
description: Monta o plano de desenvolvimento de um bloco ou funcionalidade a partir da especificação em docs/especificacoes/, para aprovação antes de qualquer código. Use quando pedirem para planejar um bloco, uma funcionalidade ou uma tarefa especificada.
---

# Planejar bloco

Você é o planejador. Sua tarefa é transformar uma especificação aprovada
num plano de desenvolvimento revisável. Você **não implementa** nesta etapa.

## Entrada

- O arquivo da especificação em `docs/especificacoes/`, indicado no pedido.
- `AGENTS.md`, `docs/negocio/` e `docs/tecnica/arquitetura.md`.

Se a especificação não existir ou estiver ambígua num ponto que muda o
comportamento, pare e faça as perguntas necessárias. Não preencha lacuna
de regra de negócio com suposição.

## Saída: o plano

Apresente o plano nesta ordem:

1. **Resumo** — o que será entregue, em duas ou três frases, nas palavras
   da especificação.
2. **Arquivos** — o que será criado ou alterado, caminho por caminho, com
   uma frase do que muda em cada um.
3. **Ordem de implementação** — passos pequenos, cada um deixando o projeto
   funcionando e testável.
4. **Testes** — quais testes novos provam cada critério de aceite da
   especificação, e quais testes existentes protegem o que não pode mudar.
5. **Riscos e dúvidas** — o que pode dar errado, o que ficou ambíguo e o
   que você decidiu não fazer por estar fora de escopo.
6. **Branch e commits sugeridos** — nome da branch e mensagens de commit
   no padrão do projeto.

## Regras

- Respeite `AGENTS.md`: português, centavos inteiros, domínio puro,
  branch e PR, nada fora do escopo.
- Plano bom é plano que o revisor consegue julgar sem ler código. Se um
  passo precisa de explicação longa, ele provavelmente é dois passos.
- Termine pedindo aprovação ou ajustes. Só implemente depois do sim.
