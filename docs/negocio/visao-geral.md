# Visão geral

O Racha Despesas divide as despesas de um evento entre as pessoas que
participaram: uma noite de hambúrguer, um churrasco, uma viagem. Em vez de
cada um fazer conta de cabeça no fim, o sistema registra quem pagou o quê,
quem divide cada despesa e, no fechamento, quem paga quanto para quem —
em poucas transferências.

## Conceitos

### Evento

É o racha em si: tem título, data e a lista de participantes e despesas.
Enquanto está **aberto**, despesas podem ser lançadas e editadas. Ao
**fechar**, as despesas congelam e o sistema gera os acertos.

Título e data são obrigatórios; a descrição é opcional. A lista de eventos
mostra primeiro o de data mais recente. Excluir um evento apaga junto os
participantes e grupos dele, sem como recuperar.

### Participante

É uma pessoa que consome e entra na divisão. Um participante pode existir
só como nome na lista, sem conta no sistema. Quem organiza o evento tem
conta e login; convidados podem participar por link individual, sem login.

### Grupo de pagamento

É a unidade que acerta junta. Cada participante pertence a exatamente um
grupo por evento:

- **Sozinho** — grupo de 1 pessoa, acerta por si. O nome é opcional.
- **Casal** — grupo de exatamente 2 pessoas, acerta junto, com um nome,
  por exemplo "Casal Silva".
- **Grupo/família** — 2 ou mais pessoas com um nome, por exemplo
  "Família Silva".

O grupo é criado junto com as pessoas dele. Ao remover alguém, o grupo que
fica vazio deixa de existir; casal ou família que fica com 1 pessoa passa
a ser **sozinho** e perde o nome. Duas pessoas podem ter o mesmo nome no
evento.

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

## Conta do organizador

- A conta é criada com nome, e-mail e senha. Cada e-mail só tem uma conta,
  e a senha precisa de pelo menos 8 caracteres, digitada duas vezes.
- Quem cria a conta já entra. Sair encerra o acesso de verdade, não só na
  tela.
- Errar o e-mail ou a senha dá a mesma mensagem, para não revelar quem tem
  conta. No cadastro, o sistema avisa quando o e-mail já está em uso.
- Para dificultar tentativas em série, são aceitas 5 por minuto: para
  entrar, contadas por e-mail e endereço de internet; para criar conta, por
  endereço de internet. Passando disso, é preciso esperar.
- Quem já entrou precisa sair para entrar com outra conta ou criar uma nova.
- Cada evento só pode ser visto, editado e excluído pelo organizador dono
  dele. Evento sem dono, como o de demonstração, não é de ninguém.

## Como o racha fecha

Para cada participante, o saldo é o que ele pagou menos a parte dele nas
despesas. Saldo positivo recebe, saldo negativo paga. Os saldos individuais
são somados por grupo de pagamento, e o sistema combina grupos devedores e
credores nas transferências finais.

Exemplo: 10 pessoas, João pagou R$ 200,00 e José pagou R$ 50,00, tudo
dividido entre os 10. A parte de cada um é R$ 25,00. João tem R$ 175,00 a
receber, José tem R$ 25,00 a receber e as outras 8 pessoas devem
R$ 25,00 cada.
