# Visão geral

O Racha Despesas divide as despesas de um evento entre as pessoas que
participaram: uma noite de hambúrguer, um churrasco, uma viagem. Em vez de
cada um fazer conta de cabeça no fim, o sistema registra quem pagou o quê,
quem divide cada despesa e, no fechamento, quem paga quanto para quem —
com o menor número de transferências possível.

## Conceitos

### Evento

É o racha em si: tem título, data e a lista de participantes e despesas.
Enquanto está **aberto**, despesas podem ser lançadas e editadas. Ao
**fechar**, as despesas congelam e o sistema gera os acertos.

### Participante

É uma pessoa que consome e entra na divisão. Um participante pode existir
só como nome na lista, sem conta no sistema. Quem organiza o evento tem
conta e login; convidados podem participar por link individual, sem login.

### Grupo de pagamento

É a unidade que acerta junta. Cada participante pertence a exatamente um
grupo por evento:

- **Sozinho** — grupo de 1 pessoa, acerta por si.
- **Casal** — grupo de exatamente 2 pessoas, acerta junto.
- **Grupo/família** — 2 ou mais pessoas com um nome, por exemplo
  "Família Silva".

O sistema nunca presume parentesco: duas irmãs podem acertar juntas ou
separadas, quem cadastra decide. Cada grupo pode ter uma chave Pix para
receber; a chave do grupo tem prioridade sobre a chave individual de quem
pagou uma despesa.

### Despesa

É um gasto do evento: quem pagou, o valor e a lista de quem divide. Nem
toda despesa precisa ser dividida entre todos — uma sobremesa pode ser só
de parte do grupo. Quem pagou pode estar fora da divisão. A lista de quem
divide fica gravada no momento do cadastro: participante adicionado depois
não entra retroativamente em despesa antiga.

### Acerto

É o resultado do fechamento: uma transferência de um grupo que deve para um
grupo que tem a receber, com valor, chave Pix de destino e status
(pendente, comprovante enviado, confirmado). Enviar o comprovante do Pix
não confirma o pagamento sozinho; quem recebeu confirma.

## Como o racha fecha

Para cada participante, o saldo é o que ele pagou menos a parte dele nas
despesas. Saldo positivo recebe, saldo negativo paga. Os saldos individuais
são somados por grupo de pagamento, e o sistema combina grupos devedores e
credores nas transferências finais.

Exemplo: 10 pessoas, João pagou R$ 200,00 e José pagou R$ 50,00, tudo
dividido entre os 10. A parte de cada um é R$ 25,00. João tem R$ 175,00 a
receber, José tem R$ 25,00 a receber e as outras 8 pessoas devem
R$ 25,00 cada.
