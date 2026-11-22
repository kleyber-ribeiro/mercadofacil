-- ============================================================================
-- Migration 008 — Usuários e permissões MySQL (referência: 14USUARIO.sql)
-- Requer privilégio CREATE USER e GRANT.
-- Substitua o nome do banco pelo configurado em config/database.php.
-- ============================================================================

SET @db_name = 'c40_isaac';

-- =============================================================================
-- PASSO 1: Usuário "atendente" — coleta de preços limitada (INSERT + SELECT)
-- =============================================================================

DROP USER IF EXISTS 'atendente_mercado'@'localhost';

CREATE USER 'atendente_mercado'@'localhost' IDENTIFIED BY 'altere_senha_forte';

-- Cadastro de novos preços e leitura para relatórios
SET @sql_grant_insert = CONCAT(
    'GRANT INSERT ON `', @db_name, '`.precos TO ''atendente_mercado''@''localhost'''
);
PREPARE stmt FROM @sql_grant_insert;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql_grant_select_precos = CONCAT(
    'GRANT SELECT ON `', @db_name, '`.precos TO ''atendente_mercado''@''localhost'''
);
PREPARE stmt FROM @sql_grant_select_precos;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql_grant_select_historico = CONCAT(
    'GRANT SELECT ON `', @db_name, '`.historico_precos TO ''atendente_mercado''@''localhost'''
);
PREPARE stmt FROM @sql_grant_select_historico;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Consulta de produtos e supermercados (necessário para FK na coleta)
SET @sql_grant_select_prod = CONCAT(
    'GRANT SELECT ON `', @db_name, '`.produtos TO ''atendente_mercado''@''localhost'''
);
PREPARE stmt FROM @sql_grant_select_prod;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql_grant_select_sup = CONCAT(
    'GRANT SELECT ON `', @db_name, '`.supermercados TO ''atendente_mercado''@''localhost'''
);
PREPARE stmt FROM @sql_grant_select_sup;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

FLUSH PRIVILEGES;

-- Teste A (como atendente_mercado): SELECT em precos — deve funcionar
-- Teste B: SELECT em usuarios — deve negar (1142)

SHOW GRANTS FOR 'atendente_mercado'@'localhost';

-- =============================================================================
-- PASSO 2: Usuário da aplicação (CRUD no banco do MercadoFácil)
-- =============================================================================

DROP USER IF EXISTS 'app_mercadofacil'@'localhost';

CREATE USER 'app_mercadofacil'@'localhost' IDENTIFIED BY 'altere_senha_forte';

SET @sql_grant_app = CONCAT(
    'GRANT SELECT, INSERT, UPDATE, DELETE, EXECUTE ON `',
    @db_name,
    '`.* TO ''app_mercadofacil''@''localhost'''
);
PREPARE stmt FROM @sql_grant_app;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

FLUSH PRIVILEGES;

SHOW GRANTS FOR 'app_mercadofacil'@'localhost';

-- =============================================================================
-- DOWN (opcional)
-- =============================================================================
-- DROP USER IF EXISTS 'atendente_mercado'@'localhost';
-- DROP USER IF EXISTS 'app_mercadofacil'@'localhost';
-- FLUSH PRIVILEGES;