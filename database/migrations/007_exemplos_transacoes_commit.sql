-- ============================================================================
-- Migration 007 — Transações COMMIT / ROLLBACK (referência: 13COMMIT.sql)
-- Execute em ambiente de teste. Ajuste IDs conforme seu banco.
-- ============================================================================

SET SQL_SAFE_UPDATES = 0;

-- =============================================================================
-- EXEMPLO 1: Registrar lote de preços com sucesso (COMMIT)
-- Objetivo: inserir dois preços na mesma transação; ambos persistem.
-- =============================================================================

START TRANSACTION;

INSERT INTO precos (produto_id, supermercado_id, usuario_id, preco, observacao)
VALUES (1, 1, 1, 12.50, 'Promoção semana');

INSERT INTO precos (produto_id, supermercado_id, usuario_id, preco, observacao)
VALUES (1, 2, 1, 11.90, 'Coleta comparativa');

COMMIT;

SELECT id, produto_id, supermercado_id, preco, observacao
FROM precos
ORDER BY id DESC
LIMIT 5;

-- =============================================================================
-- EXEMPLO 2: Coleta inválida — preço negativo (ROLLBACK)
-- Objetivo: simular validação de negócio e desfazer tudo.
-- =============================================================================

START TRANSACTION;

INSERT INTO precos (produto_id, supermercado_id, usuario_id, preco)
VALUES (1, 1, 1, 8.00);

-- Validação didática: preço não pode ser <= 0
SET @novo_preco = -1.00;

INSERT INTO precos (produto_id, supermercado_id, usuario_id, preco)
VALUES (1, 1, 1, @novo_preco);

-- Se chegou aqui com preço inválido, desfaz a transação inteira:
-- (na aplicação PHP, faria o ROLLBACK antes do segundo INSERT)
ROLLBACK;

-- Confirmação: o insert de R$ 8,00 também foi desfeito
SELECT COUNT(*) AS ultimos_da_transacao
FROM precos
WHERE produto_id = 1 AND supermercado_id = 1 AND preco = 8.00
  AND data_coleta >= NOW() - INTERVAL 1 MINUTE;

-- =============================================================================
-- EXEMPLO 3: Lista de compras + itens atomicamente (COMMIT)
-- =============================================================================

START TRANSACTION;

INSERT INTO listas_compra (usuario_id, nome, descricao)
VALUES (1, 'Feira do mês', 'Transação de teste');

SET @lista_id = LAST_INSERT_ID();

INSERT INTO listas_compra_itens (lista_id, produto_id, quantidade)
VALUES (@lista_id, 1, 2);

INSERT INTO listas_compra_itens (lista_id, produto_id, quantidade)
VALUES (@lista_id, 2, 1);

COMMIT;

SELECT lc.nome, lci.produto_id, lci.quantidade
FROM listas_compra lc
JOIN listas_compra_itens lci ON lci.lista_id = lc.id
WHERE lc.nome = 'Feira do mês';

SET SQL_SAFE_UPDATES = 1;