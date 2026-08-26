# Evolução do projeto

O **Acervo Musical** começou como um CRUD acadêmico de discos e foi expandido para uma aplicação web com autenticação, permissões, relacionamentos entre entidades e funcionalidades de usuário.

## Versão inicial

- CRUD de discos em PHP/PDO.
- Uma única tabela com título, artista, gênero, ano e formato.
- Busca e filtro simples no front-end.
- Identidade visual retrô.

## Problemas identificados

- Dados de artista e gênero duplicados na mesma tabela.
- Ausência de autenticação e autorização.
- Exclusão por requisição GET.
- Ausência de proteção CSRF.
- Configuração de banco acoplada ao ambiente local.
- Pouco reaproveitamento de regras de acesso e inicialização.

## Evolução aplicada

- Normalização do banco em usuários, artistas, álbuns, músicas, gêneros e favoritos.
- Relacionamentos com chaves estrangeiras.
- Autenticação baseada em sessão.
- Papéis de usuário e administrador.
- CRUD administrativo separado da navegação pública.
- Ações de escrita protegidas por CSRF.
- Consultas com PDO e prepared statements.
- Pesquisa global e filtros combináveis.
- Configuração local de banco separada do código versionado.

A evolução do projeto foi guiada pela ideia de transformar um exercício de CRUD em uma aplicação mais próxima de um sistema web real.
