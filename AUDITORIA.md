# Auditoria do projeto original

## O que existia
- CRUD de `discos` em PHP/PDO: cadastrar, visualizar, editar e excluir.
- Uma tabela única `discos` com título, artista, gênero, ano e formato.
- Catálogo com busca e filtro de gênero no JavaScript.
- Identidade visual retrô/anos 80 já bem definida, com logo própria e capas SVG.
- Uso de `htmlspecialchars()` na saída e consultas preparadas no CRUD.

## Problemas encontrados
- Conexão presa a credenciais e porta específicas do ambiente local, em vez de uma configuração separada e segura.
- Banco não normalizado: artista e gênero eram textos repetidos em cada disco.
- Ausência de usuários, autenticação, autorização e painel administrativo.
- Exclusão era feita por GET, o que permite uma ação destrutiva por simples URL.
- Sem CSRF nos formulários.
- Não havia entidade de músicas: o item chamado “disco” se comportava mais como álbum.
- Header/footer reaproveitados, mas a arquitetura ainda era pequena e muito ligada ao CRUD inicial.
- CSS acumulou estilos antigos e novos no mesmo arquivo, com regras sobrepostas.
- Não havia tratamento de perfil, favoritos, pesquisa global ou relacionamentos.

## Decisões da v2
A v2 preserva a marca, o clima retrô e as capas ilustrativas, mas normaliza o banco e separa usuários, artistas, álbuns, músicas, gêneros e favoritos. O antigo “disco” foi preservado conceitualmente na entidade de álbum, inclusive com o campo `formato` (Vinil/CD/Fita/Digital).
