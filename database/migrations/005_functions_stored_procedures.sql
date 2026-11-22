-- ============================================================================
-- Migration 005 — Functions e Procedures (referência: 11FUNCTION-STOREPROCEDURE)
-- ============================================================================

DROP PROCEDURE IF EXISTS sp_extrato_precos_periodo;
DROP PROCEDURE IF EXISTS sp_maiores_coletas_ano_atual;
DROP FUNCTION IF EXISTS fn_media_preco_produto_supermercado;
DROP FUNCTION IF EXISTS fn_supermercado_maior_preco_historico;

DELIMITER $$

-- Função sem parâmetro: supermercado com o maior preço já registrado
CREATE FUNCTION fn_supermercado_maior_preco_historico()
RETURNS VARCHAR(150)
DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_nome VARCHAR(150);

    SELECT s.nome INTO v_nome
    FROM precos pr
    INNER JOIN supermercados s ON s.id = pr.supermercado_id
    ORDER BY pr.preco DESC
    LIMIT 1;

    RETURN v_nome;
END$$

-- Função com parâmetros: média de preço de um produto em um supermercado
CREATE FUNCTION fn_media_preco_produto_supermercado(
    p_produto_id INT,
    p_supermercado_id INT
)
RETURNS DECIMAL(10,2)
DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE v_media DECIMAL(10,2);

    SELECT COALESCE(AVG(preco), 0) INTO v_media
    FROM precos
    WHERE produto_id = p_produto_id
      AND supermercado_id = p_supermercado_id;

    RETURN v_media;
END$$

-- Procedure sem parâmetro: top 3 supermercados com mais coletas no ano atual
CREATE PROCEDURE sp_maiores_coletas_ano_atual()
BEGIN
    SELECT
        s.id,
        s.nome AS Supermercado,
        s.cidade,
        COUNT(pr.id) AS QtdeColetas,
        AVG(pr.preco) AS MediaPreco,
        MAX(pr.preco) AS MaiorPreco
    FROM supermercados s
    INNER JOIN precos pr ON pr.supermercado_id = s.id
    WHERE YEAR(pr.data_coleta) = YEAR(NOW())
    GROUP BY s.id, s.nome, s.cidade
    ORDER BY QtdeColetas DESC
    LIMIT 3;
END$$

-- Procedure com parâmetros: extrato de preços (datas em DD/MM/AAAA)
CREATE PROCEDURE sp_extrato_precos_periodo(
    IN p_supermercado_id INT,
    IN p_data_inicio VARCHAR(10),
    IN p_data_fim VARCHAR(10)
)
BEGIN
    SET lc_time_names = 'pt_BR';

    SELECT
        u.nome AS Coletor,
        s.nome AS Supermercado,
        p.nome AS Produto,
        DATE_FORMAT(pr.data_coleta, '%d/%m/%Y') AS data_coleta,
        CONCAT('R$ ', FORMAT(pr.preco, 2, 'pt_BR')) AS preco_formatado,
        pr.observacao
    FROM precos pr
    INNER JOIN supermercados s ON s.id = pr.supermercado_id
    INNER JOIN produtos p ON p.id = pr.produto_id
    INNER JOIN usuarios u ON u.id = pr.usuario_id
    WHERE pr.supermercado_id = p_supermercado_id
      AND pr.data_coleta BETWEEN STR_TO_DATE(p_data_inicio, '%d/%m/%Y')
                             AND STR_TO_DATE(p_data_fim, '%d/%m/%Y')
    ORDER BY pr.data_coleta ASC;
END$$

DELIMITER ;

-- Exemplos de uso:
-- SELECT fn_supermercado_maior_preco_historico();
-- SELECT fn_media_preco_produto_supermercado(1, 1);
-- CALL sp_maiores_coletas_ano_atual();
-- CALL sp_extrato_precos_periodo(1, '01/01/2025', '31/12/2025');

-- ============================================================================
-- DOWN
-- ============================================================================
-- DROP PROCEDURE IF EXISTS sp_extrato_precos_periodo;
-- DROP PROCEDURE IF EXISTS sp_maiores_coletas_ano_atual;
-- DROP FUNCTION IF EXISTS fn_media_preco_produto_supermercado;
-- DROP FUNCTION IF EXISTS fn_supermercado_maior_preco_historico;