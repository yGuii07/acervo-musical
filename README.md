
HEAD

Aplicação web desenvolvida em **PHP, MySQL, HTML, CSS e JavaScript** para catalogar artistas, álbuns e músicas. O projeto nasceu de um CRUD acadêmico e foi evoluído para incluir autenticação, permissões, favoritos, pesquisa, filtros e um painel administrativo.

## Demonstração

### Página inicial

![Página inicial do Acervo Musical](docs/screenshots/home.png)

### Catálogo de artistas

![Catálogo de artistas](docs/screenshots/artistas.png)

### Catálogo de músicas

![Catálogo de músicas com filtros](docs/screenshots/catalogo-musicas.png)

### Painel administrativo

![Painel administrativo do Acervo Musical](docs/screenshots/painel-administrativo.png)

## Objetivo do projeto

O principal objetivo foi praticar desenvolvimento web full stack com PHP e MySQL, indo além de operações CRUD básicas e trabalhando conceitos presentes em sistemas reais: autenticação, autorização, modelagem relacional, segurança de formulários, filtros e organização de código reutilizável.

## Funcionalidades

- Cadastro, login e logout com sessão PHP.
- Senhas armazenadas com `password_hash()` e validadas com `password_verify()`.
- Perfis de acesso de usuário e administrador.
- Catálogo de artistas, álbuns, músicas e gêneros.
- Relacionamentos entre artista → álbum → música.
- Favoritos por usuário.
- Pesquisa global por música, álbum e artista.
- Filtros combináveis no catálogo de músicas.
- Perfil com edição de nome, foto e senha.
- Painel administrativo para gerenciar músicas, artistas, álbuns e gêneros.
- Proteção CSRF nas ações de escrita.
- Consultas com PDO e prepared statements.
- Interface responsiva com identidade visual inspirada em estética retrô.

## Tecnologias

- **Backend:** PHP
- **Banco de dados:** MySQL
- **Acesso ao banco:** PDO
- **Frontend:** HTML5, CSS3 e JavaScript
- **Autenticação:** sessões PHP
- **Versionamento:** Git / GitHub

## Estrutura do projeto

```text
Acervo_Musical/
├── admin/                       # painel e CRUD administrativo
├── albuns/                      # catálogo e detalhes de álbuns
├── artistas/                    # catálogo e detalhes de artistas
├── assets/
│   ├── css/app.css
│   ├── js/app.js
│   └── img/
├── config/
│   ├── database.php            # configuração compartilhável
│   └── database.local.example.php
├── docs/
│   ├── screenshots/                # imagens de demonstração do projeto
│   ├── EVOLUCAO.md
│   └── VALIDACAO.md
├── includes/                    # autenticação, helpers e layout compartilhado
├── musicas/                     # catálogo e detalhes de músicas
├── usuario/                     # perfil do usuário
├── cadastro.php
├── favoritos.php
├── favorite_toggle.php
├── generos.php
├── index.php
├── login.php
├── logout.php
├── search.php
└── database.sql
```

## Como executar localmente

### Requisitos

- PHP com extensão PDO MySQL.
- MySQL ou MariaDB.
- Apache/Nginx ou um pacote local como XAMPP.

### 1. Clone o repositório

```bash
git clone https://github.com/yGuii07/acervo-musical.git
```

Coloque o projeto no diretório servido pelo seu ambiente local. Em uma instalação padrão do XAMPP no Windows, por exemplo:

```text
C:\xampp\htdocs\Acervo_Musical
```

### 2. Crie o banco

Importe o arquivo `database.sql` pelo phpMyAdmin ou pelo cliente MySQL. O script cria o banco `acervo_musical`, suas tabelas, relacionamentos e dados iniciais do catálogo.

### 3. Configure sua conexão local

Copie:

```text
config/database.local.example.php
```

para:

```text
config/database.local.php
```

Depois ajuste host, porta, usuário e senha do seu MySQL. Esse arquivo está no `.gitignore`, portanto suas credenciais locais não serão enviadas ao GitHub.

Também é possível usar as variáveis de ambiente `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` e `DB_PASS`.

### 4. Crie um usuário administrador

Cadastre uma conta normalmente pela aplicação e, no banco, altere o perfil dessa conta:

```sql
UPDATE usuarios
SET tipo = 'administrador'
WHERE email = 'seu-email@exemplo.com';
```

Isso evita manter uma senha de administrador conhecida dentro de um repositório público.

### 5. Abra a aplicação

Se estiver usando XAMPP com a pasta indicada acima:

```text
http://localhost/Acervo_Musical/
```

## Segurança aplicada

O projeto inclui algumas práticas importantes para uma aplicação acadêmica/publicável:

- Prepared statements com PDO para dados recebidos do usuário.
- Escape de saída com `htmlspecialchars()`.
- Tokens CSRF em operações de escrita.
- Exclusões administrativas via `POST`.
- Senhas com hash seguro.
- Regeneração do ID da sessão após login.
- Autorização separada para rotas administrativas.
- Credenciais locais fora do versionamento.

> Este é um projeto de portfólio/estudo. Antes de uma implantação pública de produção, ainda seriam necessários itens como configuração HTTPS, políticas de cookies/sessão, rate limiting, logs centralizados, gestão de segredos e uma suíte de testes automatizados.

## Modelagem de dados

As principais entidades são:

- `usuarios`
- `artistas`
- `albuns`
- `musicas`
- `generos`
- `favoritos`

O banco utiliza chaves estrangeiras para representar os relacionamentos e índices nas colunas mais usadas em busca e associação.

## Decisões técnicas que vale observar

- `includes/init.php`: inicialização compartilhada da aplicação.
- `includes/auth.php`: regras de autenticação e autorização.
- `includes/functions.php`: helpers, CSRF, escaping e utilidades.
- `login.php`: fluxo de autenticação.
- `cadastro.php`: criação de usuário e hash de senha.
- `musicas/index.php`: filtros e joins do catálogo.
- `favorite_toggle.php`: relação muitos-para-muitos entre usuários e músicas.
- `admin/musica_form.php`: criação/edição com regras administrativas.
- `database.sql`: schema, relacionamentos e índices.

## Evolução e validação

A documentação da evolução do CRUD original está em [`docs/EVOLUCAO.md`](docs/EVOLUCAO.md).

As verificações realizadas antes da publicação estão em [`docs/VALIDACAO.md`](docs/VALIDACAO.md).

## Próximas melhorias

- Adicionar testes unitários e de integração.
- Criar pipeline de CI com GitHub Actions.
- Adicionar paginação nos catálogos maiores.
- Evoluir a configuração para ambientes de desenvolvimento/produção.
- Criar uma API REST para algumas entidades.

## Status

Projeto de portfólio em evolução. A versão atual demonstra fundamentos de desenvolvimento web full stack com PHP e MySQL e será usada como base para estudos posteriores de APIs, testes e arquitetura backend.
72321b5 (docs: adiciona screenshots do projeto ao README)
