-- ============================================================================
-- Migration 006 — Triggers (referência: dbcontrolebancario-12TRIGGERS.sql)
-- ============================================================================

DROP TRIGGER IF EXISTS tg_historico_apos_inserir_preco;
DROP TRIGGER IF EXISTS tg_desativar_supermercado_precos;

DELIMITER $$

/*
=============================================================================
TRIGGER: tg_historico_apos_inserir_preco
EVENTO: AFTER INSERT em precos
OBJETIVO: Espelhar cada nova coleta na tabela historico_precos (auditoria).
          Equivalente didático ao bónus automático na abertura de poupança.
=============================================================================
*/
CREATE TRIGGER tg_historico_apos_inserir_preco
AFTER INSERT ON precos
FOR EACH ROW
BEGIN
    INSERT INTO historico_precos (
        produto_id,
        supermercado_id,
        preco,
        data_registro
    ) VALUES (
        NEW.produto_id,
        NEW.supermercado_id,
        NEW.preco,
        NEW.data_coleta
    );
END$$

/*
=============================================================================
TRIGGER: tg_desativar_supermercado_precos
EVENTO: BEFORE UPDATE em supermercados
OBJETIVO: Ao desativar supermercado (ativo = 0), limpa telefone de contato
          no mesmo evento (regra didática análoga a zerar saldo ao bloquear).
=============================================================================
*/
CREATE TRIGGER tg_desativar_supermercado_precos
BEFORE UPDATE ON supermercados
FOR EACH ROW
BEGIN
    IF NEW.ativo = 0 AND OLD.ativo <> 0 THEN
        SET NEW.telefone = NULL;
    END IF;
END$$

DELIMITER ;

-- Teste manual (tg_historico):
-- INSERT INTO precos (produto_id, supermercado_id, usuario_id, preco)
-- VALUES (1, 1, 1, 9.99);
-- SELECT * FROM historico_precos ORDER BY id DESC LIMIT 5;

-- Teste manual (tg_desativar):
-- UPDATE supermercados SET telefone = '9899999999', ativo = 1 WHERE id = 1;
-- UPDATE supermercados SET ativo = 0 WHERE id = 1;
-- SELECT telefone, ativo FROM supermercados WHERE id = 1;

-- ============================================================================
-- DOWN
-- ============================================================================
-- DROP TRIGGER IF EXISTS tg_historico_apos_inserir_preco;
-- DROP TRIGGER IF EXISTS tg_desativar_supermercado_precos;