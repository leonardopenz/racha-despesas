# Racha Despesas

> Nome provisório de um aplicativo em desenvolvimento para dividir despesas de eventos entre amigos, casais, famílias e grupos.

O **Racha Despesas** nasceu de uma situação real: uma noite de hambúrguer com 10 pessoas, formada por 10 amigos, em que diferentes pessoas pagaram as compras e o acerto precisava considerar quem pagaria junto e quem acertaria separadamente.

A proposta é ir além de simplesmente dividir um valor total pelo número de participantes. O aplicativo deverá registrar quem pagou cada despesa, com quem ela deve ser dividida e como cada pessoa ou grupo pretende acertar, calculando ao final quem deve pagar para quem, com o menor número possível de transferências via Pix.

## Status do projeto

🚧 **Em desenvolvimento — estrutura inicial concluída**

Neste momento, o repositório contém o esqueleto da aplicação:

- API em Laravel;
- SPA em Vue 3;
- banco MySQL 8 executando em Docker;
- ambiente local configurado para desenvolvimento.

As regras de negócio e as telas do produto serão implementadas de forma incremental.

## Problema que o projeto resolve

Em encontros com várias pessoas, é comum que:

- uma pessoa pague o mercado, outra pague as bebidas e outra pague a sobremesa;
- algumas despesas sejam de todo o grupo e outras apenas de parte dele;
- casais prefiram acertar juntos;
- familiares ou amigos possam acertar juntos ou separadamente, dependendo da situação;
- no final, alguém precise reunir notas, valores e chaves Pix para descobrir quem deve para quem.

O Racha Despesas pretende organizar esse processo sem exigir que todos os participantes criem uma conta.

## Funcionalidades planejadas

- Criação de um evento ou “racha” pelo organizador;
- cadastro de participantes mesmo sem acesso ao aplicativo;
- definição da forma de acerto de cada participante:
  - sozinho;
  - em casal;
  - em grupo ou família;
- registro de despesas informando quem pagou e com quem o valor será dividido;
- divisão de uma despesa entre todos os participantes ou apenas entre pessoas selecionadas;
- cálculo dos saldos individuais e dos saldos agregados por grupo de pagamento;
- compensação dos valores já pagos para gerar poucas transferências no fechamento;
- chave Pix por grupo de pagamento, com possibilidade de informar também a chave de quem pagou;
- convite de participantes por link individual, sem necessidade de login;
- envio de despesas pelos convidados;
- upload opcional do comprovante fiscal da despesa;
- envio do comprovante de pagamento via Pix;
- resumo do acerto pronto para compartilhar, por exemplo pelo WhatsApp.

Futuramente, o projeto poderá usar OCR ou IA para ler um cupom fiscal e sugerir o valor da despesa, sempre com confirmação de uma pessoa antes de salvar.

## Regras importantes do domínio

O modelo do projeto separa quatro conceitos:

- **Participante:** pessoa que participa do evento e entra na divisão das despesas.
- **Grupo de pagamento:** unidade que acerta junta. Uma pessoa sozinha forma um grupo de um integrante, um casal forma um grupo de dois e uma família ou grupo pode ter dois ou mais integrantes.
- **Despesa:** valor pago por alguém e dividido entre participantes selecionados.
- **Acerto:** transferência necessária entre um grupo devedor e um grupo credor ao final do evento.

Outras decisões já definidas:

- valores monetários serão armazenados em **centavos inteiros**, evitando erros de arredondamento com números de ponto flutuante;
- o resto de uma divisão será distribuído de forma determinística entre os participantes;
- quem pagou uma despesa pode não participar da divisão dela;
- participantes adicionados depois não entram retroativamente em despesas antigas sem uma edição explícita;
- parentesco não significa automaticamente que duas pessoas acertarão juntas: a formação de um grupo será sempre uma escolha explícita;
- a chave Pix do grupo de pagamento terá prioridade sobre a chave individual de quem pagou;
- enviar um comprovante de Pix não marcará o pagamento como confirmado automaticamente.

Essas regras foram validadas no primeiro uso real do conceito: os casais acertaram juntos, enquanto as irmãs preferiram acertar separadamente.

## Stack

### Backend

- PHP 8.3+
- Laravel
- Laravel Sanctum
- MySQL 8
- PHPUnit

### Frontend

- Vue 3
- TypeScript
- Vite
- Vue Router
- Pinia
- Axios
- Vitest

### Infraestrutura de desenvolvimento

- Docker Compose para o MySQL
- Git e GitHub
- GitHub Actions para integração contínua, planejado para a próxima etapa

## Arquitetura

O projeto utiliza uma **API REST em Laravel** consumida por uma **SPA em Vue 3**.

Essa separação foi escolhida para praticar e demonstrar:

- desenho de APIs REST;
- autenticação e autorização;
- modelagem de banco de dados;
- regras de negócio testáveis;
- integração entre frontend e backend;
- permissões diferentes para organizador e convidados.

O organizador terá uma conta com login. Os convidados acessarão o evento por links individuais com token, sem precisar criar conta, podendo apenas realizar as ações permitidas para o próprio participante ou grupo.

Em produção, a intenção é publicar frontend e API no mesmo domínio. Em desenvolvimento, o Vite faz proxy das chamadas da API para o Laravel.

## Estrutura do repositório

```text
racha-despesas/
├── backend/            # API Laravel
├── frontend/           # SPA Vue 3
├── docker-compose.yml  # MySQL 8 para desenvolvimento
└── README.md
```

## Pré-requisitos

Para executar o projeto localmente, é necessário ter instalado:

- PHP 8.3 ou superior;
- Composer;
- Node.js 22.18+ ou 24.12+;
- npm;
- Docker com o plugin Docker Compose;
- Git.

Também é necessário que a extensão `pdo_mysql` esteja habilitada no PHP.

## Como executar localmente

### 1. Subir o banco de dados

Na raiz do repositório:

```bash
docker compose up -d
docker compose ps
```

O serviço `mysql` deve aparecer como `healthy`. O banco ficará disponível em `127.0.0.1:3307`.

Na primeira execução, o Docker criará automaticamente, dentro do container:

- database: `racha_despesas`;
- usuário: `racha`;
- senha de desenvolvimento: `racha_dev`.

Essas credenciais são exclusivas do ambiente local e não devem ser utilizadas em produção.

### 2. Configurar e executar o backend

Em outro terminal:

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Configure as variáveis de banco de dados no arquivo `backend/.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=racha_despesas
DB_USERNAME=racha
DB_PASSWORD=racha_dev
```

Depois execute as migrations e inicie o servidor:

```bash
php artisan migrate
php artisan serve
```

A API ficará disponível em `http://localhost:8000`.

Para verificar se o backend está no ar, acesse:

```text
http://localhost:8000/up
```

### 3. Executar o frontend

Em um terceiro terminal, a partir da raiz do repositório:

```bash
cd frontend
npm install
npm run dev
```

A aplicação ficará disponível em `http://localhost:5173`.

## Testes

### Backend

```bash
cd backend
php artisan test
```

### Frontend

```bash
cd frontend
npm run test:unit -- --run
npm run build
```

## Roteiro de desenvolvimento

- [x] Definir o problema, o escopo e as principais regras de negócio;
- [x] Validar o conceito em um evento real;
- [x] Criar a estrutura inicial com Laravel, Vue 3 e MySQL em Docker;
- [ ] Modelar eventos, participantes, grupos de pagamento e despesas;
- [ ] Implementar e testar o rateio de despesas em centavos;
- [ ] Implementar e testar o cálculo de saldos e acertos;
- [ ] Implementar autenticação do organizador;
- [ ] Criar a API de eventos, participantes e grupos;
- [ ] Criar as telas de eventos e participantes;
- [ ] Criar a API e as telas de despesas e saldos;
- [ ] Permitir que convidados lancem despesas sem login;
- [ ] Implementar fechamento do racha e comprovantes de Pix;
- [ ] Implementar upload de comprovante fiscal;
- [ ] Publicar uma versão de demonstração;
- [ ] Definir o nome definitivo do produto.

## Objetivo do projeto

Este é um projeto pessoal de portfólio, desenvolvido de forma incremental a partir de um problema real. Além de resolver o racha de despesas, ele serve para aprofundar conhecimentos em Laravel, Vue.js, APIs REST, modelagem de dados, testes automatizados e desenho de regras de negócio.

---

Desenvolvido por **Leonardo Penz**.
