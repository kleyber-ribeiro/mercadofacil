# Migrations — MercadoFácil

Scripts SQL ordenados para criar o schema do comparador de preços e material didático alinhado às aulas de banco de dados (REGEXP, queries, views, rotinas, triggers, transações e usuários).

## Ordem de execução

| Arquivo | Referência didática | Conteúdo |
|---------|---------------------|----------|
| `001_schema_comparador_precos.sql` | `comparador_precos.sql` | Tabelas, índices e dados iniciais |
| `002_exemplos_select_regexp.sql` | `dbcontrolebancario-08SELECT-REGEXP.sql` | Consultas REGEXP no domínio do projeto |
| `003_exemplos_queries.sql` | `dbcontrolebancario-09QUERYS.sql` | SELECT, JOINs, agregações e subqueries |
| `004_views.sql` | `dbcontrolebancario-10VIEWS.sql` | Views de preços e comparador |
| `005_functions_stored_procedures.sql` | `dbcontrolebancario-11FUNCTION-STOREPROCEDURE.sql` | Functions e procedures |
| `006_triggers.sql` | `dbcontrolebancario-12TRIGGERS.sql` | Histórico automático e desativação |
| `007_exemplos_transacoes_commit.sql` | `dbcontrolebancario-13COMMIT.sql` | COMMIT e ROLLBACK |
| `008_usuario_permissoes.sql` | `dbcontrolebancario-14USUARIO.sql` | Usuários MySQL e GRANT |
| `009_seed_dados_demonstracao.sql` | — | Dados demo (exceto `usuarios`) para telas e SQL didático |

## Como aplicar

No MySQL/MariaDB (ajuste o nome do banco conforme `config/database.php`, ex.: `c40_isaac` ou `comparador_precos`):

```bash
mysql -u SEU_USUARIO -p SEU_BANCO < database/migrations/001_schema_comparador_precos.sql
mysql -u SEU_USUARIO -p SEU_BANCO < database/migrations/004_views.sql
mysql -u SEU_USUARIO -p SEU_BANCO < database/migrations/005_functions_stored_procedures.sql
mysql -u SEU_USUARIO -p SEU_BANCO < database/migrations/006_triggers.sql
mysql -u SEU_USUARIO -p SEU_BANCO < database/migrations/009_seed_dados_demonstracao.sql
# 002, 003, 007 e 008: consultas didáticas ou permissões MySQL, conforme a aula
```

O seed **009** exige pelo menos um usuário já cadastrado (o admin criado na `001`). Ele não insere em `usuarios`; usa `usuario_id` existente em `precos` e `listas_compra`. Preferível rodar após a `006` para o histórico espelhar os preços via trigger.

Arquivos `002`, `003` e `007` são predominantemente consultas e exemplos transacionais: execute no cliente SQL (Workbench, DBeaver, etc.) para estudo; não alteram objetos permanentes além dos dados de teste em `007`.

Rotinas (`004`–`006`) e usuários (`008`) exigem privilégios de `CREATE`, `TRIGGER`, `CREATE USER` e `GRANT`.

## Rollback (views, functions, triggers)

Cada arquivo `004`–`006` inclui seção `-- DOWN` no final para remoção dos objetos criados.