# Validação do projeto

Antes da preparação desta versão pública, foram feitas verificações estáticas e manuais no código.

## Verificações realizadas

- `php -l` em todos os arquivos PHP: sem erros de sintaxe.
- Revisão das ações destrutivas: exclusões administrativas usam `POST`.
- Revisão de autenticação e autorização: páginas administrativas exigem usuário com perfil de administrador.
- Revisão de proteção CSRF em formulários de escrita.
- Revisão do uso de `password_hash()` e `password_verify()`.
- Revisão de consultas com PDO/prepared statements.
- Verificação das tabelas, chaves estrangeiras e índices principais do schema.
- Verificação dos assets essenciais da interface.

## Limite atual

O projeto ainda não possui uma suíte de testes unitários/integração automatizada. Adicionar testes automatizados é uma evolução planejada e foi mantida explicitamente fora desta versão para não apresentar como concluído algo que ainda não foi implementado.
