-- ============================================================================
-- Migration 003 — Queries SQL (referência: dbcontrolebancario-09QUERYS.sql)
-- Domínio MercadoFácil — consultas didáticas (não altera schema).
-- ============================================================================

-- 1. SELECT * 
SELECT * FROM produtos;

-- 2. Campos específicos
SELECT nome, marca, unidade_medida FROM produtos;

-- 3. Apelidos (AS)
SELECT nome AS Produto, marca AS Marca FROM produtos;

-- 4. Apelido de tabela
SELECT p.nome, p.marca FROM produtos p;

-- 5. Apelidos em campos e tabela
SELECT p.nome AS Produto, c.nome AS Categoria
FROM produtos AS p
INNER JOIN categorias c ON c.id = p.categoria_id;

-- 6. WHERE — preços acima de um valor
SELECT pr.id, pr.preco, pr.data_coleta
FROM precos pr
WHERE pr.preco > 10.00;

-- 7. Várias tabelas — extrato de preços entre datas
SELECT
    u.nome AS Coletor,
    s.nome AS Supermercado,
    p.nome AS Produto,
    pr.data_coleta,
    DATE_FORMAT(pr.data_coleta, '%d/%m/%Y') AS DataColeta,
    pr.preco
FROM precos pr
JOIN usuarios u ON u.id = pr.usuario_id
JOIN supermercados s ON s.id = pr.supermercado_id
JOIN produtos p ON p.id = pr.produto_id
WHERE pr.data_coleta BETWEEN '2025-01-01' AND '2025-12-31';

-- 8. Operadores relacionais
SELECT produto_id, supermercado_id, preco FROM precos WHERE preco >= 5 AND preco < 50;

-- 9. IN
SELECT id, nome FROM produtos WHERE id IN (1, 3, 5);

-- 10. NOT IN
SELECT id, nome FROM produtos WHERE id NOT IN (1, 3, 5);

-- 11. IN + NOT IN + lógicos
SELECT id, nome, categoria_id FROM produtos
WHERE categoria_id IN (1, 2, 3)
  AND id NOT IN (99, 100)
  AND ativo = 1;

-- 12. ORDER BY em relatório multi-tabela
SELECT s.nome AS Supermercado, p.nome AS Produto, pr.preco, pr.data_coleta
FROM precos pr
JOIN supermercados s ON s.id = pr.supermercado_id
JOIN produtos p ON p.id = pr.produto_id
WHERE pr.data_coleta BETWEEN '2025-01-01' AND '2025-12-31'
ORDER BY s.nome;

-- 13. ORDER BY ASC e DESC
SELECT s.nome, pr.preco, pr.data_coleta
FROM precos pr
JOIN supermercados s ON s.id = pr.supermercado_id
ORDER BY s.nome ASC, pr.preco DESC;

-- 14. GROUP BY — total coletado por produto
SELECT produto_id, SUM(preco) AS SomaPrecos
FROM precos
GROUP BY produto_id;

-- 15. DISTINCT
SELECT DISTINCT unidade_medida FROM produtos;

-- 16–19. SUM, AVG, MAX, MIN
SELECT SUM(preco) AS TotalRegistrado FROM precos;
SELECT AVG(preco) AS PrecoMedio FROM precos;
SELECT MAX(preco) AS MaiorPreco FROM precos;
SELECT MIN(preco) AS MenorPreco FROM precos;

SELECT MAX(preco) AS Maior, MIN(preco) AS Menor FROM precos;

-- 20. YEAR + GROUP BY
SELECT YEAR(data_coleta) AS Ano, COUNT(*) AS QtdeColetas
FROM precos
GROUP BY YEAR(data_coleta);

-- 21–23. Datas, IF, CASE
SELECT * FROM precos WHERE data_coleta > '2025-06-01';

SELECT nome,
       IF(ativo = 1, 'Ativo', 'Inativo') AS Situacao
FROM produtos;

SELECT nome,
       CASE
           WHEN preco >= 50 THEN 'Caro'
           WHEN preco >= 20 THEN 'Médio'
           ELSE 'Barato'
       END AS Faixa
FROM precos pr
JOIN produtos p ON p.id = pr.produto_id;

-- 24. COUNT
SELECT COUNT(*) AS TotalProdutos FROM produtos;

-- 25–27. BETWEEN
SELECT * FROM precos WHERE preco BETWEEN 5 AND 25;
SELECT * FROM precos WHERE preco NOT BETWEEN 100 AND 200;
SELECT * FROM precos
WHERE preco BETWEEN 5 AND 25 OR preco NOT BETWEEN 200 AND 300;

-- 28. Formatação brasileira
SELECT
    DATE_FORMAT(data_coleta, '%d/%m/%Y') AS DataBR,
    CONCAT('R$ ', FORMAT(preco, 2, 'pt_BR')) AS PrecoFormatado
FROM precos;

-- 29–33. BETWEEN em datas / CAST
SELECT * FROM precos
WHERE data_coleta BETWEEN '2025-01-01' AND '2025-03-31';

SELECT * FROM precos
WHERE data_coleta NOT BETWEEN '2025-01-01' AND '2025-03-31';

SELECT * FROM precos WHERE data_coleta >= '2026-01-01';

SELECT * FROM precos
WHERE CAST(data_coleta AS DATE)
      BETWEEN CAST('2025-01-01' AS DATE) AND CAST('2025-12-31' AS DATE);

-- 34. LIKE
SELECT nome FROM produtos WHERE nome LIKE 'Ar%';
SELECT nome FROM produtos WHERE nome LIKE '%kg';
SELECT nome FROM produtos WHERE nome LIKE '%leite%';

-- 35–36. IS NULL / IS NOT NULL
SELECT * FROM supermercados WHERE telefone IS NULL;
SELECT * FROM supermercados WHERE telefone IS NOT NULL;

-- 37. GROUP BY — quantidade de produtos por categoria
SELECT categoria_id, COUNT(*) AS QtdeProdutos
FROM produtos
GROUP BY categoria_id;

-- 38–40. JOIN + NULL
SELECT p.nome, s.telefone
FROM produtos p
CROSS JOIN supermercados s
WHERE s.telefone IS NULL
LIMIT 20;

-- 41–43. HAVING
SELECT supermercado_id, AVG(preco) AS MediaPreco
FROM precos
GROUP BY supermercado_id
HAVING MediaPreco > 10;

SELECT produto_id, SUM(preco) AS Total
FROM precos
GROUP BY produto_id
HAVING SUM(preco) >= 100;

SELECT produto_id, COUNT(*) AS Qtde
FROM precos
GROUP BY produto_id
HAVING COUNT(*) > 1 AND COUNT(*) < 100;

-- 44–47. JOINs
SELECT p.nome, c.nome AS Categoria
FROM produtos p
INNER JOIN categorias c ON c.id = p.categoria_id;

SELECT p.nome, pr.preco
FROM produtos p
LEFT JOIN precos pr ON pr.produto_id = p.id;

SELECT pr.preco, p.nome
FROM precos pr
RIGHT JOIN produtos p ON p.id = pr.produto_id;

-- CROSS JOIN (amostra limitada)
SELECT p.nome AS Produto, s.nome AS Supermercado
FROM produtos p
CROSS JOIN supermercados s
LIMIT 50;

-- 48. SELF JOIN — produtos com mesmo nome e marcas diferentes
SELECT a.nome AS Produto1, b.nome AS Produto2, a.marca, b.marca
FROM produtos a
JOIN produtos b ON a.nome = b.nome AND a.id < b.id;

-- 49. UNION — nomes de entidades cadastradas
SELECT id, nome, 'usuario' AS tipo FROM usuarios
UNION
SELECT id, nome, 'supermercado' AS tipo FROM supermercados;

-- 50. Subquery
SELECT COUNT(*) FROM precos WHERE produto_id = 1;

SELECT
    s.id,
    s.nome,
    (SELECT COUNT(*) FROM precos pr WHERE pr.supermercado_id = s.id) AS QtdePrecos
FROM supermercados s;

SELECT id, nome
FROM produtos
WHERE id IN (
    SELECT DISTINCT produto_id FROM precos WHERE preco < 5
);

-- Relatório completo (equivalente ao extrato PF do material bancário)
SELECT
    p.id AS produto_id,
    p.nome AS Produto,
    c.nome AS Categoria,
    s.nome AS Supermercado,
    CONCAT('R$ ', FORMAT(pr.preco, 2, 'pt_BR')) AS Preco,
    DATE_FORMAT(pr.data_coleta, '%d/%m/%Y %H:%i') AS Coleta,
    u.nome AS RegistradoPor
FROM precos pr
JOIN produtos p ON p.id = pr.produto_id
JOIN categorias c ON c.id = p.categoria_id
JOIN supermercados s ON s.id = pr.supermercado_id
JOIN usuarios u ON u.id = pr.usuario_id
WHERE pr.data_coleta BETWEEN '2024-01-01' AND '2025-12-31'
ORDER BY p.nome, s.nome, pr.data_coleta;