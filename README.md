# Cadastro de Jogadores de Futebol

Projeto acadêmico desenvolvido como **P2 da disciplina Linguagem de Programação IV**, com o objetivo de praticar o desenvolvimento de uma aplicação web em PHP integrada a um banco de dados MySQL.

## Sobre o projeto

A aplicação propõe um cadastro de jogadores de futebol, armazenando informações como nome, nacionalidade, posição em campo e quantidade de gols. O formulário HTML envia os dados para o backend em PHP, que utiliza PDO para se conectar ao MySQL.

## Tecnologias utilizadas

- **HTML5** — estrutura do formulário de cadastro.
- **PHP** — processamento das informações e funções de acesso aos dados.
- **PDO** — conexão e consultas ao banco de dados.
- **MySQL** — armazenamento dos jogadores.
- **SQL** — criação do banco e da tabela.

## Estrutura do projeto

```text
p2/
├── Nova pasta/
│   ├── index.html          # Formulário de cadastro
│   ├── processamento.php  # Recebe e processa os dados enviados
│   ├── funcoes.php         # Conexão e funções de banco de dados
│   └── banco.sql           # Script de criação do banco e da tabela
└── README.md
```

## Banco de dados

O script `banco.sql` cria o banco `futebol` e a tabela `jogadores`, com os seguintes campos:

| Campo | Descrição |
|---|---|
| `id` | Identificador do jogador, gerado automaticamente |
| `nome` | Nome do jogador |
| `nacionalidade` | Nacionalidade do jogador |
| `posicao` | Posição em campo |
| `quantiddegol` | Quantidade de gols |

## Como preparar o ambiente

1. Instale um ambiente local com PHP e MySQL, como o XAMPP.
2. Inicie o Apache e o MySQL.
3. Abra o phpMyAdmin ou um cliente MySQL.
4. Execute o script `Nova pasta/banco.sql` para criar o banco e a tabela.
5. Coloque os arquivos PHP e HTML dentro de uma pasta no diretório web do servidor local, por exemplo `htdocs/p2/`.
6. Confira as credenciais de conexão em `funcoes.php`. O projeto está configurado para `localhost`, usuário `root`, senha vazia e banco `futebol`.
7. Acesse `http://localhost/p2/` no navegador.

## Campos do cadastro

O formulário foi pensado para coletar:

- Nome;
- Nacionalidade;
- Posição: guarda-redes, defesa, médio ou avançado;
- Quantidade de gols.

## Objetivos de aprendizagem

- Praticar a integração entre HTML, PHP e MySQL;
- Receber dados de formulários enviados por `POST`;
- Organizar funções de acesso ao banco de dados;
- Utilizar PDO para preparar e executar consultas;
- Criar uma estrutura relacional simples com SQL.

## Observações sobre o estado atual

Este repositório corresponde a um trabalho acadêmico e pode precisar de ajustes antes de ser executado. Na versão atual do código, o campo de gols do formulário não envia o nome esperado pelo PHP, a instrução SQL de inserção não inclui corretamente todos os valores e o link de listagem aponta para `listar.php`, arquivo que não está presente no projeto. Esses pontos devem ser corrigidos para que o fluxo de cadastro e listagem funcione integralmente.

---

**Contexto:** trabalho acadêmico — P2 de Linguagem de Programação IV.
