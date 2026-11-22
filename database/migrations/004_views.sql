-- ============================================================================
-- Migration 004 — Views (referência: dbcontrolebancario-10VIEWS.sql)
-- UP: cria views | DOWN: remove views (final do arquivo)
-- ============================================================================

DROP VIEW IF EXISTS vw_relatorio_comparador;
DROP VIEW IF EXISTS vw_historico_resumo;
DROP VIEW IF EXISTS vw_precos_por_categoria;
DROP VIEW IF EXISTS vw_totais_por_supermercado;
DROP VIEW IF EXISTS vw_ultimo_preco_produto;
DROP VIEW IF EXISTS vw_precos_anual;
DROP VIEW IF EXISTS vw_precos_mensal;

-- 1. Coletas mensais por supermercado e produto
CREATE VIEW vw_precos_mensal AS
SELECT
    pr.supermercado_id,
    s.nome AS Supermercado,
    pr.produto_id,
    p.nome AS Produto,
    YEAR(pr.data_coleta) AS Ano,
    MONTH(pr.data_coleta) AS Mes,
    pr.preco,
    pr.data_coleta,
    pr.usuario_id
FROM precos pr
JOIN supermercados s ON s.id = pr.supermercado_id
JOIN produtos p ON p.id = pr.produto_id
ORDER BY supermercado_id, produto_id, Ano, Mes, pr.data_coleta;

-- 2. Coletas anuais
CREATE VIEW vw_precos_anual AS
SELECT
    pr.supermercado_id,
    s.nome AS Supermercado,
    pr.produto_id,
    p.nome AS Produto,
    YEAR(pr.data_coleta) AS Ano,
    pr.preco,
    pr.data_coleta
FROM precos pr
JOIN supermercados s ON s.id = pr.supermercado_id
JOIN produtos p ON p.id = pr.produto_id
ORDER BY supermercado_id, Ano, pr.data_coleta;

-- 3. Último preço registrado por produto e supermercado
CREATE VIEW vw_ultimo_preco_produto AS
SELECT
    pr.produto_id,
    p.nome AS Produto,
    pr.supermercado_id,
    s.nome AS Supermercado,
    pr.preco,
    pr.data_coleta
FROM precos pr
INNER JOIN (
    SELECT produto_id, supermercado_id, MAX(data_coleta) AS max_data
    FROM precos
    GROUP BY produto_id, supermercado_id
) ult ON ult.produto_id = pr.produto_id
     AND ult.supermercado_id = pr.supermercado_id
     AND ult.max_data = pr.data_coleta
JOIN produtos p ON p.id = pr.produto_id
JOIN supermercados s ON s.id = pr.supermercado_id;

-- 4. Totais e médias por supermercado
CREATE VIEW vw_totais_por_supermercado AS
SELECT
    s.id AS supermercado_id,
    s.nome AS Supermercado,
    COUNT(pr.id) AS QtdeColetas,
    SUM(pr.preco) AS SomaPrecos,
    AVG(pr.preco) AS MediaPreco,
    MIN(pr.preco) AS MenorPreco,
    MAX(pr.preco) AS MaiorPreco
FROM supermercados s
LEFT JOIN precos pr ON pr.supermercado_id = s.id
GROUP BY s.id, s.nome;

-- 5. Preços agrupados por categoria
CREATE VIEW vw_precos_por_categoria AS
SELECT
    c.id AS categoria_id,
    c.nome AS Categoria,
    COUNT(DISTINCT p.id) AS QtdeProdutos,
    COUNT(pr.id) AS QtdeColetas,
    AVG(pr.preco) AS MediaPrecoCategoria
FROM categorias c
JOIN produtos p ON p.categoria_id = c.id
LEFT JOIN precos pr ON pr.produto_id = p.id
GROUP BY c.id, c.nome;

-- 6. Resumo do histórico automático
CREATE VIEW vw_historico_resumo AS
SELECT
    h.produto_id,
    p.nome AS Produto,
    h.supermercado_id,
    s.nome AS Supermercado,
    MIN(h.data_registro) AS PrimeiraColeta,
    MAX(h.data_registro) AS UltimaColeta,
    MIN(h.preco) AS MenorHistorico,
    MAX(h.preco) AS MaiorHistorico
FROM historico_precos h
JOIN produtos p ON p.id = h.produto_id
JOIN supermercados s ON s.id = h.supermercado_id
GROUP BY h.produto_id, h.supermercado_id, p.nome, s.nome;

-- 7. Relatório estilo comparador (útil para BI / relatórios)
CREATE VIEW vw_relatorio_comparador AS
SELECT
    c.nome AS Categoria,
    p.nome AS Produto,
    s.nome AS Supermercado,
    pr.preco AS Valor,
    DATE_FORMAT(pr.data_coleta, '%d/%m/%Y') AS DataColeta,
    u.nome AS Coletor
FROM precos pr
JOIN produtos p ON p.id = pr.produto_id
JOIN categorias c ON c.id = p.categoria_id
JOIN supermercados s ON s.id = pr.supermercado_id
JOIN usuarios u ON u.id = pr.usuario_id
ORDER BY Categoria, Produto, Supermercado, pr.data_coleta DESC;

-- ============================================================================
-- DOWN
-- ============================================================================
-- DROP VIEW IF EXISTS vw_relatorio_comparador;
-- DROP VIEW IF EXISTS vw_historico_resumo;
-- DROP VIEW IF EXISTS vw_precos_por_categoria;
-- DROP VIEW IF EXISTS vw_totais_por_supermercado;
-- DROP VIEW IF EXISTS vw_ultimo_preco_produto;
-- DROP VIEW IF EXISTS vw_precos_anual;
-- DROP VIEW IF EXISTS vw_precos_mensal;