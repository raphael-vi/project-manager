# Project Manager API

API RESTful para gerenciamento de projetos, tarefas e categorias, desenvolvida como parte do desafio técnico do processo seletivo de estágio da PROEG/UFPA.

## Sobre o projeto

A aplicação permite que usuários autenticados gerenciem seus próprios projetos e tarefas, organizando atividades por meio de prioridades, status, prazos e categorias reutilizáveis.

## Funcionalidades

- Cadastro e autenticação de usuários.
- Emissão e revogação de tokens de acesso.
- Gerenciamento de projetos.
- Gerenciamento de tarefas.
- Cadastro e consulta de categorias compartilhadas.
- Associação de múltiplas categorias a uma tarefa.
- Controle de status, prioridade e prazo das tarefas.
- Isolamento dos recursos pertencentes a diferentes usuários.
- Validação de dados das requisições.
- Testes automatizados.
- Execução em ambiente Docker.

## Tecnologias utilizadas

- PHP 8.4
- Laravel 12
- Laravel Sanctum
- Eloquent ORM
- SQLite
- PHPUnit
- Composer
- Docker e Docker Compose
- Postman
- Git

## Arquitetura

A aplicação utiliza a estrutura convencional do Laravel, com separação de responsabilidades entre Models, Controllers, Policies, rotas e migrations.

| Models
| Controllers
| Policies 
| Migrations 
| Factories 
| Middleware | Proteção das rotas autenticadas: Sanctum

### Relacionamentos

- User e Project: um para muitos (1:N).
- Project e Task: um para muitos (1:N).
- Task e Category: muitos para muitos (N:N).

O relacionamento entre tarefas e categorias é implementado por meio da tabela pivô `category_task`.

As chaves estrangeiras garantem a integridade dos registros, com exclusão em cascata nos relacionamentos definidos pelas migrations.

## Instalação e execução

### Opção 1 — Execução local, sem Docker

#### Pré-requisitos

- PHP 8.4
- Composer
- Git
- Extensões PHP necessárias ao Laravel, incluindo PDO SQLite, SQLite3, Mbstring e Fileinfo.

Clone o repositório e acesse o diretório do projeto.

Instale as dependências:

```bash
composer install
```

Crie o arquivo de configuração do ambiente:

**Linux/macOS:**

```bash
cp .env.example .env
```

**Windows (PowerShell):**

```powershell
Copy-Item .env.example .env
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

Crie o banco de dados SQLite, caso ainda não exista.

**Linux/macOS:**

```bash
touch database/database.sqlite
```

**Windows (PowerShell):**

```powershell
if (!(Test-Path database/database.sqlite)) {
    New-Item database/database.sqlite -ItemType File
}
```

Execute as migrations:

```bash
php artisan migrate
```

Inicie o servidor:

```bash
php artisan serve
```

A API estará disponível em:

```
http://127.0.0.1:8000/api
```

### Opção 2 — Execução com Docker

#### Pré-requisitos

- Docker
- Docker Compose

Crie o arquivo `.env` a partir do `.env.example`, conforme os comandos apresentados anteriormente.

Construa a imagem:

```bash
docker compose build
```

Caso ainda não possua uma chave de aplicação no arquivo `.env`, gere uma utilizando o próprio Docker:

```bash
docker compose run --rm app php artisan key:generate --show
```

Copie a chave gerada e atribua seu valor à variável `APP_KEY` no arquivo `.env`.

Inicie a aplicação:

```bash
docker compose up -d
```

As migrations serão executadas automaticamente durante a inicialização do contêiner.

A API estará disponível em:

```
http://127.0.0.1:8001/api
```

O banco de dados SQLite é armazenado em um volume Docker, garantindo a persistência dos registros após a recriação do contêiner.

Para consultar os logs:

```bash
docker compose logs app
```

Para encerrar a aplicação:

```bash
docker compose down
```

Atenção: a opção `docker compose down -v` também remove o volume do banco de dados.

O servidor utilizado no contêiner é destinado à execução local e à avaliação do projeto, não constituindo uma configuração de produção.

## Documentação da API

### Autenticação

| Método | Endpoint | Descrição |
|---|---|---|
| POST | /api/register | Cadastrar usuário |
| POST | /api/login | Autenticar usuário e emitir token |
| POST | /api/logout | Revogar o token atual |
| GET | /api/user | Consultar usuário autenticado |

### Projetos

| Método | Endpoint | Descrição |
|---|---|---|
| GET | /api/projects | Listar projetos do usuário |
| POST | /api/projects | Criar projeto |
| GET | /api/projects/{project} | Consultar projeto |
| PUT/PATCH | /api/projects/{project} | Atualizar projeto |
| DELETE | /api/projects/{project} | Excluir projeto |

### Tarefas

| Método | Endpoint | Descrição |
|---|---|---|
| GET | /api/tasks | Listar tarefas do usuário |
| POST | /api/tasks | Criar tarefa |
| GET | /api/tasks/{task} | Consultar tarefa |
| PUT/PATCH | /api/tasks/{task} | Atualizar tarefa |
| DELETE | /api/tasks/{task} | Excluir tarefa |

### Categorias

| Método | Endpoint | Descrição |
|---|---|---|
| GET | /api/categories | Listar categorias |
| POST | /api/categories | Criar categoria |
| GET | /api/categories/{category} | Consultar categoria |

Apenas as rotas de cadastro e login são públicas. As demais exigem autenticação.

## Exemplos de requisições

Utilize o cabeçalho `Accept: application/json` nas requisições. Para requisições com corpo JSON, utilize também `Content-Type: application/json`.

### Cadastro

`POST /api/register`

```json
{
    "name": "Usuario de teste",
    "email": "teste@example.com",
    "password": "teste123456",
    "password_confirmation": "teste123456"
}
```

### Login

`POST /api/login`

```json
{
    "email": "teste@example.com",
    "password": "teste123456"
}
```

O endpoint retorna os dados do usuário e um token de acesso.

As requisições protegidas devem incluir o cabeçalho:

```http
Authorization: Bearer SEU_TOKEN
```

### Criação de projeto

`POST /api/projects`

```json
{
    "title": "Desenvolvimento de API",
    "description": "Projeto de gerenciamento de tarefas"
}
```

O proprietário do projeto é identificado automaticamente por meio do usuário autenticado.

### Criação de categoria

`POST /api/categories`

```json
{
    "description": "Backend"
}
```

### Criação de tarefa

`POST /api/tasks`

```json
{
    "project_id": 1,
    "title": "Implementar autenticação",
    "description": "Configurar Laravel Sanctum",
    "status": "pendente",
    "priority": "alta",
    "due_date": "2026-12-11",
    "category_ids": [1]
}
```

Os identificadores de projetos e categorias devem corresponder a registros existentes no banco de dados.

### Atualização de tarefa

`PATCH /api/tasks/{task}`

```json
{
    "status": "concluida"
}
```

### Atualização das categorias de uma tarefa

`PATCH /api/tasks/{task}`

```json
{
    "category_ids": [1, 2]
}
```

Para remover todas as associações:

```json
{
    "category_ids": []
}
```

Quando o atributo `category_ids` não é informado durante uma atualização, as associações existentes são preservadas.

## Regras de negócio

### Projetos

- Cada projeto pertence a um usuário.
- Usuários podem consultar, atualizar e excluir apenas seus próprios projetos.
- O proprietário é definido a partir da autenticação, e não pelo corpo da requisição.

### Tarefas

- Cada tarefa pertence a um projeto.
- Usuários podem gerenciar apenas tarefas de seus próprios projetos.
- Uma tarefa pode possuir múltiplas categorias.
- A descrição e o prazo são opcionais.
- Os status e prioridades são limitados aos valores definidos pela aplicação.

### Status disponíveis

| Valor | Descrição |
|---|---|
| pendente | Tarefa ainda não iniciada |
| em_andamento | Tarefa em execução |
| concluida | Tarefa finalizada |

### Prioridades disponíveis

| Valor | Descrição |
|---|---|
| baixa | Baixa prioridade |
| media | Prioridade intermediária |
| alta | Alta prioridade |

### Categorias

As categorias são compartilhadas e reutilizáveis entre diferentes tarefas.

A atualização e a exclusão de categorias não são disponibilizadas pela API, evitando que um usuário modifique ou remova classificações utilizadas por outros usuários.

## Segurança

A autenticação é implementada utilizando Laravel Sanctum, com tokens de acesso enviados por meio do cabeçalho Authorization.

As senhas são armazenadas utilizando hash, e as informações confidenciais do usuário são ocultadas nas respostas JSON.

O controle de acesso aos projetos e tarefas utiliza Policies, que verificam a propriedade dos recursos antes de autorizar operações.

Também são utilizados mecanismos de validação de requisições e limitação de tentativas nas rotas de autenticação.

## Integridade dos dados

A criação e atualização de tarefas com categorias utilizam transações de banco de dados.

Dessa forma, caso ocorra uma falha durante a associação das categorias, as alterações realizadas na mesma transação podem ser revertidas, evitando inconsistências.

Os relacionamentos são carregados utilizando os recursos de eager loading do Eloquent.

## Códigos HTTP

| Código | Significado |
|---|---|
| 200 | Operação realizada com sucesso |
| 201 | Recurso criado |
| 204 | Operação concluída sem conteúdo |
| 401 | Usuário não autenticado ou credenciais inválidas |
| 403 | Operação não autorizada |
| 404 | Recurso não encontrado |
| 422 | Erro de validação |
| 429 | Limite de requisições excedido |

## Testes automatizados

O projeto possui testes automatizados desenvolvidos com PHPUnit e os recursos de testes do Laravel.

Os testes abrangem:

- Cadastro de usuários.
- Login válido e inválido.
- Revogação de tokens.
- Proteção de rotas autenticadas.
- Criação de projetos.
- Restrição de acesso a projetos de outros usuários.
- Validação de prioridades.
- Criação de tarefas com categorias.
- Exclusão de tarefas próprias.
- Restrição de criação e exclusão de tarefas em recursos de outros usuários.
- Preservação de categorias durante a atualização de tarefas.

Para executar os testes localmente:

```bash
php artisan test
```

Para executar os testes utilizando Docker:

```bash
docker compose exec app php artisan test
```

Os testes utilizam um banco SQLite em memória, separado do banco de desenvolvimento.

### Resultado da suíte de testes

```
Tests: 16 passed (37 assertions)
```

## Padronização do código

O projeto utiliza Laravel Pint para padronização do código PHP.

Para aplicar a formatação:

```bash
php vendor/bin/pint
```

Para verificar a conformidade sem modificar os arquivos:

```bash
php vendor/bin/pint --test
```

## Coleção Postman

A coleção de requisições está disponível em:

```
docs/postman/ProjectManager.postman_collection.json
```

A coleção contém os endpoints organizados em autenticação, projetos, tarefas e categorias, utilizando variáveis para o endereço da API, token e identificadores dos recursos.

Para utilizá-la:

1. Importe o arquivo no Postman.
2. Configure a variável `base_url` de acordo com o ambiente utilizado.
3. Execute a requisição de cadastro.
4. Execute o login para preencher automaticamente o token.
5. Crie um projeto e uma categoria.
6. Crie uma tarefa e utilize as demais operações.
7. Execute o logout ao finalizar.

## Decisões técnicas

- **SQLite:** escolhido pela simplicidade de configuração e portabilidade.
- **Laravel Sanctum:** utilizado para autenticação por tokens sem adicionar complexidade desnecessária.
- **Policies:** utilizadas para centralizar as regras de autorização.
- **Tabela pivô:** permite reutilizar categorias em múltiplas tarefas.
- **Transações:** garantem a atomicidade das operações envolvendo tarefas e categorias.
- **Docker:** permite reproduzir o ambiente de execução.
- **Feature Tests:** verificam o comportamento da API, incluindo validação, persistência e controle de acesso.

## Autor

**Raphael Brito de Menezes**

Projeto desenvolvido para o desafio técnico do processo seletivo de estágio da PROEG — Universidade Federal do Pará (UFPA), 2026.
