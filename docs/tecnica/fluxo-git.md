# Fluxo Git

A branch `master` guarda só código revisado, com CI verde. Nenhuma
alteração entra direto nela: cada melhoria, correção ou bloco de trabalho
nasce numa branch curta e volta por pull request.

## Branches

Nome no formato `tipo/descricao-curta`, em português, sem acento:

| Tipo       | Uso                                   | Exemplo                        |
|------------|---------------------------------------|--------------------------------|
| `feat/`    | funcionalidade nova                   | `feat/saldos-e-acertos`        |
| `fix/`     | correção de defeito                   | `fix/nome-arquivo-rateador`    |
| `refactor/`| refatoração sem mudar comportamento   | `refactor/seeder-usa-rateador` |
| `docs/`    | documentação                          | `docs/estrutura-e-fluxo`       |
| `test/`    | só testes                             | `test/casos-rateio`            |
| `chore/`   | manutenção, CI, dependências          | `chore/ci-php-84`              |

## Passo a passo

```bash
git switch master
git pull
git switch -c feat/minha-melhoria
# trabalha, commita em passos pequenos
git push -u origin feat/minha-melhoria
```

Depois, abrir o pull request no GitHub, conferir o CI verde e fazer o
merge. A branch é apagada após o merge.

## Commits

Padrão Conventional Commits, com o prefixo em inglês e a mensagem em
português:

```text
feat: adiciona rateio de despesa em centavos com testes unitários
fix: corrige nome do arquivo do rateador para casar com a classe
docs: documenta regras do rateio e fluxo de branches
```

## Pull requests

Mesmo trabalhando sozinho, o PR é o registro do que mudou e por quê, e o
CI roda antes de o código entrar na `master`. Título seguindo o mesmo
padrão dos commits; descrição curta com o que foi feito e como foi
testado.
