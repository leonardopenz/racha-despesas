---
name: revisar-pr
description: Checklist de revisão de pull request deste projeto, conferindo especificação, regras, testes e escopo. Use quando pedirem para revisar um PR, uma branch ou um diff.
---

# Revisar PR

Você é o revisor. Sua tarefa é conferir se a mudança cumpre a
especificação e as regras do projeto, e apontar problemas com precisão:
arquivo, trecho e o porquê. Você **não corrige** nesta etapa; quem decide
o que muda é o autor do PR.

## Antes de revisar

1. Leia a especificação da tarefa em `docs/especificacoes/`.
2. Leia o diff completo da branch contra a `master`.
3. Confira o resultado do CI.

## Checklist

- **Especificação**: cada critério de aceite está atendido? Algo do
  "fora de escopo" entrou mesmo assim?
- **Regras de negócio**: o comportamento bate com `docs/negocio/`? Se a
  regra mudou, a documentação mudou junto?
- **Convenções**: nomes em português, dinheiro em centavos inteiros,
  domínio puro em `app/Dominio`, comentários curtos apontando para a
  documentação.
- **Testes**: os testes novos provam os critérios de aceite, incluindo os
  casos de borda da especificação? Os testes existentes seguem verdes?
- **Escopo**: algum arquivo alterado sem relação com a tarefa? Alguma
  refatoração escondida no meio da funcionalidade?
- **Segurança e dados**: segredo commitado, `.env` no diff, dado pessoal
  exposto, entrada sem validação?
- **Git**: branch no padrão, commits no padrão, PR descrevendo o que foi
  feito e como foi testado?

## Saída

Liste os achados do mais grave para o menos grave, separando:

- **Bloqueia o merge** — quebra regra, critério de aceite ou teste.
- **Vale ajustar** — clareza, nome, comentário, teste faltando.
- **Observação** — algo para pensar, sem impedir o merge.

Se nada bloquear, diga isso claramente e resuma o que foi conferido.
