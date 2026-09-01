# Sistema de Contratação e Prestação de Serviços

Sistema web desenvolvido como **Trabalho de Conclusão de Curso (TCC)** do curso de **Técnico pelo Colégio Seta**.

O projeto tem como objetivo facilitar a **contratação e prestação de serviços**, conectando clientes e prestadores por meio de uma plataforma web.

## Sobre o projeto

A aplicação permite que usuários realizem o cadastro, consultem serviços disponíveis e efetuem solicitações de contratação.

O sistema foi desenvolvido com o objetivo de aplicar conhecimentos de desenvolvimento web, programação, banco de dados e modelagem de sistemas adquiridos durante a formação acadêmica.

## Funcionalidades

* Cadastro de usuários
* Cadastro de prestadores de serviços
* Cadastro de Empresas
* Cadastro de serviços
* Consulta de serviços
* Solicitação de contratação
* Gerenciamento de contratações
* Armazenamento de dados em banco de dados
* Interface web para interação com o sistema
  

## Tecnologias utilizadas

* **HTML5** — Estrutura das páginas
* **CSS** — Estilização e layout
* **JavaScript** — Interações e funcionalidades no front-end
* **PHP** — Desenvolvimento do back-end
* **MySQL** — Banco de dados
* **XAMPP** — Ambiente de desenvolvimento local

## Banco de dados

O sistema utiliza **MySQL** para armazenamento e gerenciamento dos dados da aplicação.

A estrutura do banco contempla informações relacionadas a:

* Usuários
* Prestadores de serviços
* Serviços
* Solicitações
* Contratações

## Como executar o projeto

### Pré-requisitos

Para executar o projeto localmente, é necessário instalar o **XAMPP**, que fornece o ambiente necessário para execução do PHP e do MySQL.

### 1. Instalar e iniciar o XAMPP

Após instalar o XAMPP, abra o **XAMPP Control Panel** e inicie:

* Apache
* MySQL

### 2. Configurar o projeto

Clone o repositório dentro da pasta `htdocs` do XAMPP:

```bash
git clone URL_DO_REPOSITORIO
```

Ou copie os arquivos do projeto diretamente para:

```text
C:\xampp\htdocs\
```

Exemplo:

```text
C:\xampp\htdocs\projeto-tcc\
```

### 3. Configurar o banco de dados

Acesse o **phpMyAdmin** pelo navegador:

```text
http://localhost/phpmyadmin
```

Crie o banco de dados utilizado pelo projeto e importe o arquivo `.sql` disponibilizado no repositório.

Depois, verifique as configurações de conexão com o banco no arquivo PHP responsável pela conexão.

### 4. Executar o sistema

Com o Apache e o MySQL ativos no XAMPP, acesse:

```text
http://localhost/projeto-tcc/
```

O sistema deverá ser carregado no navegador.

## Estrutura do projeto

```text
projeto-tcc/
├── css/
├── js/
├── imagens/
├── php/
├── banco/
├── index.php
└── README.md
```

> A estrutura apresentada pode variar de acordo com a organização dos arquivos no repositório.

## Objetivo acadêmico

Este projeto foi desenvolvido como **Trabalho de Conclusão de Curso (TCC)** do curso de **Análise e Desenvolvimento de Sistemas**.

Durante o desenvolvimento foram aplicados conhecimentos relacionados a:

* Desenvolvimento web
* PHP
* HTML
* CSS
* JavaScript
* Banco de dados MySQL
* Modelagem de dados
* Integração entre aplicação e banco de dados

Projeto desenvolvido para fins acadêmicos e de portfólio.

## Status

**Concluído**
