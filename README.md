# Cadastro de Clientes

Projeto desenvolvido para praticar operações CRUD (Cadastrar, Consultar, Atualizar e Excluir) usando PHP e MySQL/MariaDB. A estrutura parte do exemplo trabalhado em aula, com as telas e os arquivos separados para facilitar a organização.


## Funcionalidades

- Cadastro de clientes.
- Listagem e pesquisa de clientes.
- Consulta de um cliente pelo ID.
- Atualização dos dados.
- Exclusão de clientes.

Os dados do cliente são: nome, endereço, telefone e e-mail.


## Tecnologias

- HTML
- CSS
- JavaScript
- PHP (`mysqli`)
- MySQL / MariaDB


## Estrutura do projeto

```text
projeto-clientes/
├── backend/
│   ├── conexao.php
│   └── cliente/
│       ├── cadastrar.php
│       ├── listar.php
│       ├── consultar.php
│       ├── atualizar.php
│       └── excluir.php
├── banco/
│   └── bdms.sql
├── frontend/
│   ├── index.html
│   ├── cadastrar.html
│   ├── consultar.html
│   ├── atualizar.html
│   ├── css/
│   │   └── style.css
│   └── js/
│       ├── cadastrar.js
│       ├── consultar.js
│       └── atualizar.js
└── README.md
```


## Como executar localmente

1. Instale e abra o XAMPP.
2. Inicie os serviços Apache e MySQL.
3. Copie a pasta do projeto para `C:\xampp\htdocs\`.
4. Acesse o phpMyAdmin em `http://localhost/phpmyadmin`.
5. Importe o arquivo `banco/bdms.sql` para criar o banco e a tabela.
6. Se necessário, confira os dados de acesso ao banco em `backend/conexao.php`.
7. Abra o projeto pelo navegador:


   `http://localhost/projeto-clientes/frontend/`

> Não abra os arquivos HTML diretamente pelo explorador. A aplicação precisa estar rodando pelo Apache para que as requisições aos arquivos PHP funcionem.


## Endpoints


| Arquivo | Método | Função |
|---|---|---|
| `backend/cliente/cadastrar.php` | POST | Cadastra um cliente |
| `backend/cliente/listar.php` | GET | Lista clientes e permite pesquisa pelo parâmetro `busca` |
| `backend/cliente/consultar.php` | GET | Busca um cliente pelo parâmetro `id` |
| `backend/cliente/atualizar.php` | POST | Atualiza os dados de um cliente |
| `backend/cliente/excluir.php` | POST | Exclui um cliente pelo ID |


## Observação

Este projeto é acadêmico e utiliza uma configuração local de banco de dados como exemplo. Antes de usar em outro ambiente, ajuste os dados de conexão em `backend/conexao.php`.
