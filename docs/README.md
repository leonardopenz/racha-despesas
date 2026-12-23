# Documentação do Racha Despesas

Esta pasta guarda a documentação do projeto, dividida em duas partes:

- **[Negócio](negocio/)** — as regras do produto em linguagem simples, sem
  termos técnicos. É a fonte oficial de como o racha funciona e, no futuro,
  pode virar a ajuda dentro do sistema para os usuários.
- **[Técnica](tecnica/)** — arquitetura, fluxo de trabalho e registros de
  decisão para quem desenvolve o projeto.

## Negócio

- [Visão geral](negocio/visao-geral.md) — o problema, os conceitos
  (participante, grupo de pagamento, despesa, acerto) e como o racha fecha.
- [Regras do rateio](negocio/regras-rateio.md) — como cada despesa é dividida,
  centavo a centavo, com exemplos.
- [Saldos e acertos](negocio/saldos-e-acertos.md) — quem paga quanto para
  quem, a partir das despesas do evento.

## Técnica

- [Arquitetura](tecnica/arquitetura.md) — stack, estrutura do repositório,
  portas, banco de dados, testes e CI.
- [Fluxo Git](tecnica/fluxo-git.md) — branches, commits e pull requests.
- [Decisões](tecnica/decisoes/) — registros curtos das decisões importantes,
  um por arquivo, com o contexto e o porquê.

## Como manter

- Mudou uma regra de negócio? Atualize o documento em `negocio/` na mesma
  branch da mudança de código.
- Tomou uma decisão técnica relevante? Registre em `tecnica/decisoes/` com o
  próximo número da sequência.
- Comentário no código explica o **porquê** de um trecho específico. A regra
  completa mora aqui, para não existirem duas versões dela.
