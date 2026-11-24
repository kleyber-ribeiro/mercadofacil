-- ============================================================================
-- Migration 009 — Dados de demonstração (todas as tabelas exceto usuarios)
-- Pré-requisito: 001 aplicada e ao menos um registro em usuarios (ex.: admin).
-- Recomendado: aplicar após 006 (trigger preenche historico_precos ao inserir precos).
-- Reexecutável: usa NOT EXISTS / chaves naturais para evitar duplicar demo.
-- ============================================================================

SET NAMES utf8mb4;
SET @usuario_id := (
    SELECT id FROM usuarios WHERE email = 'admin@mercadofacil.com' LIMIT 1
);
SET @usuario_id := COALESCE(@usuario_id, (SELECT id FROM usuarios ORDER BY id LIMIT 1));

-- --------------------------------------------------------------------------
-- CATEGORIAS (complementa descrições do 001)
-- --------------------------------------------------------------------------

UPDATE categorias SET descricao = 'Grãos e cereais' WHERE nome = 'Arroz' AND descricao IS NULL;
UPDATE categorias SET descricao = 'Leguminosas' WHERE nome = 'Feijão' AND descricao IS NULL;
UPDATE categorias SET descricao = 'Massas secas e frescas' WHERE nome = 'Massas' AND descricao IS NULL;
UPDATE categorias SET descricao = 'Cortes e proteínas' WHERE nome = 'Carnes' AND descricao IS NULL;
UPDATE categorias SET descricao = 'Leite, queijos e iogurtes' WHERE nome = 'Laticínios' AND descricao IS NULL;
UPDATE categorias SET descricao = 'Refrigerantes, sucos e água' WHERE nome = 'Bebidas' AND descricao IS NULL;
UPDATE categorias SET descricao = 'Cuidados pessoais' WHERE nome = 'Higiene' AND descricao IS NULL;
UPDATE categorias SET descricao = 'Produtos de limpeza doméstica' WHERE nome = 'Limpeza' AND descricao IS NULL;
UPDATE categorias SET descricao = 'Pães e confeitaria' WHERE nome = 'Padaria' AND descricao IS NULL;
UPDATE categorias SET descricao = 'Frutas, verduras e legumes' WHERE nome = 'Hortifruti' AND descricao IS NULL;

-- --------------------------------------------------------------------------
-- SUPERMERCADOS
-- --------------------------------------------------------------------------

INSERT INTO supermercados (nome, endereco, numero, bairro, cidade, estado, cep, telefone, ativo)
SELECT * FROM (
    SELECT 'Mercado São Luís' AS nome, 'Av. Daniel de La Touche' AS endereco, '2466' AS numero, 'Cohama' AS bairro, 'São Luís' AS cidade, 'MA' AS estado, '65074-000' AS cep, '(98) 3211-1000' AS telefone, 1 AS ativo
    UNION ALL SELECT 'Atacadão Norte', 'Av. Jerônimo de Albuquerque', 'S/N', 'Turu', 'São Luís', 'MA', '65066-600', '(98) 3214-2200', 1
    UNION ALL SELECT 'Supermercado Bom Preço', 'Rua do Preguiço', '45', 'Centro', 'São Luís', 'MA', '65010-110', '(98) 3222-3300', 1
    UNION ALL SELECT 'Extra Cidade Operária', 'Av. Guajajaras', '1200', 'Cidade Operária', 'São Luís', 'MA', '65058-480', '(98) 3233-4400', 1
) AS demo
WHERE NOT EXISTS (
    SELECT 1 FROM supermercados s WHERE s.nome = demo.nome
);

-- --------------------------------------------------------------------------
-- PRODUTOS
-- --------------------------------------------------------------------------

INSERT INTO produtos (categoria_id, nome, marca, unidade_medida, codigo_barras, descricao, ativo)
SELECT c.id, v.nome, v.marca, v.unidade, v.ean, v.descricao, 1
FROM (
    SELECT 'Arroz' AS cat, 'Arroz branco tipo 1 5kg' AS nome, 'Tio João' AS marca, 'Pacote' AS unidade, '7891234560010' AS ean, 'Arroz agulhinha para o dia a dia' AS descricao
    UNION ALL SELECT 'Arroz', 'Arroz integral 1kg', 'Camil', 'Pacote', '7891234560011', 'Integral rico em fibras'
    UNION ALL SELECT 'Feijão', 'Feijão carioca 1kg', 'Kicaldo', 'Pacote', '7891234560020', 'Feijão selecionado'
    UNION ALL SELECT 'Feijão', 'Feijão preto 1kg', 'Urbano', 'Pacote', '7891234560021', 'Ideal para feijoada'
    UNION ALL SELECT 'Massas', 'Espaguete 500g', 'Adria', 'Pacote', '7891234560030', 'Massa seca tradicional'
    UNION ALL SELECT 'Massas', 'Macarrão parafuso 500g', 'Isabela', 'Pacote', '7891234560031', 'Formato parafuso'
    UNION ALL SELECT 'Carnes', 'Peito de frango 1kg', 'Perdigão', 'Kg', '7891234560040', 'Resfriado'
    UNION ALL SELECT 'Carnes', 'Carne bovina patinho 1kg', 'Friboi', 'Kg', '7891234560041', 'Corte magro'
    UNION ALL SELECT 'Laticínios', 'Leite integral 1L', 'Itambé', 'Litro', '7891234560050', 'UHT integral'
    UNION ALL SELECT 'Laticínios', 'Queijo mussarela fatiado 200g', 'Polenghi', 'Pacote', '7891234560051', 'Fatias para sanduíche'
    UNION ALL SELECT 'Bebidas', 'Refrigerante cola 2L', 'Coca-Cola', 'Garrafa', '7891234560060', 'Refrigerante pet'
    UNION ALL SELECT 'Bebidas', 'Suco de laranja 1L', 'Del Valle', 'Caixa', '7891234560061', 'Integral'
    UNION ALL SELECT 'Higiene', 'Sabonete líquido 250ml', 'Protex', 'Frasco', '7891234560070', 'Antibacteriano'
    UNION ALL SELECT 'Limpeza', 'Detergente líquido 500ml', 'Ypê', 'Frasco', '7891234560080', 'Limão'
    UNION ALL SELECT 'Padaria', 'Pão francês unidade', 'Padaria local', 'Un', '7891234560090', 'Pão fresquinho'
    UNION ALL SELECT 'Hortifruti', 'Banana prata kg', 'Hortifruti', 'Kg', '7891234560100', 'Fruta da estação'
    UNION ALL SELECT 'Hortifruti', 'Tomate salada kg', 'Hortifruti', 'Kg', '7891234560101', 'Salada e molho'
) AS v
INNER JOIN categorias c ON c.nome = v.cat
WHERE NOT EXISTS (
    SELECT 1 FROM produtos p WHERE p.nome = v.nome AND p.marca = v.marca
);

-- --------------------------------------------------------------------------
-- PREÇOS (várias datas para comparador, views e agregações)
-- @usuario_id vem de usuarios existente — não insere em usuarios.
-- --------------------------------------------------------------------------

INSERT INTO precos (produto_id, supermercado_id, usuario_id, preco, data_coleta, observacao)
SELECT p.id, s.id, @usuario_id, dados.preco, dados.coleta, dados.obs
FROM (
    SELECT 'Arroz branco tipo 1 5kg' AS prod, 'Mercado São Luís' AS sup, 24.90 AS preco, '2025-11-01 10:00:00' AS coleta, 'Oferta shelf' AS obs
    UNION ALL SELECT 'Arroz branco tipo 1 5kg', 'Atacadão Norte', 22.50, '2025-11-05 11:30:00', 'Atacado'
    UNION ALL SELECT 'Arroz branco tipo 1 5kg', 'Supermercado Bom Preço', 23.10, '2025-11-10 09:15:00', NULL
    UNION ALL SELECT 'Arroz branco tipo 1 5kg', 'Extra Cidade Operária', 25.20, '2025-11-15 16:00:00', 'Preço cheio'
    UNION ALL SELECT 'Feijão carioca 1kg', 'Mercado São Luís', 8.49, '2025-10-20 14:00:00', NULL
    UNION ALL SELECT 'Feijão carioca 1kg', 'Atacadão Norte', 7.99, '2025-10-22 08:00:00', 'Menor preço'
    UNION ALL SELECT 'Feijão carioca 1kg', 'Supermercado Bom Preço', 8.29, '2025-11-01 12:00:00', NULL
    UNION ALL SELECT 'Feijão carioca 1kg', 'Extra Cidade Operária', 8.59, '2025-11-08 18:30:00', NULL
    UNION ALL SELECT 'Leite integral 1L', 'Mercado São Luís', 5.19, '2025-11-12 07:45:00', NULL
    UNION ALL SELECT 'Leite integral 1L', 'Atacadão Norte', 4.89, '2025-11-12 07:50:00', 'Promo'
    UNION ALL SELECT 'Leite integral 1L', 'Supermercado Bom Preço', 4.99, '2025-11-13 10:00:00', NULL
    UNION ALL SELECT 'Leite integral 1L', 'Extra Cidade Operária', 5.29, '2025-11-14 11:00:00', NULL
    UNION ALL SELECT 'Refrigerante cola 2L', 'Mercado São Luís', 11.50, '2025-09-01 15:00:00', NULL
    UNION ALL SELECT 'Refrigerante cola 2L', 'Mercado São Luís', 10.90, '2025-11-01 15:00:00', 'Reajuste'
    UNION ALL SELECT 'Refrigerante cola 2L', 'Atacadão Norte', 9.99, '2025-11-02 16:00:00', NULL
    UNION ALL SELECT 'Refrigerante cola 2L', 'Supermercado Bom Preço', 10.50, '2025-11-03 17:00:00', NULL
    UNION ALL SELECT 'Espaguete 500g', 'Mercado São Luís', 4.29, '2025-11-05 13:00:00', NULL
    UNION ALL SELECT 'Espaguete 500g', 'Atacadão Norte', 3.89, '2025-11-06 13:00:00', NULL
    UNION ALL SELECT 'Espaguete 500g', 'Extra Cidade Operária', 4.49, '2025-11-07 13:00:00', NULL
    UNION ALL SELECT 'Peito de frango 1kg', 'Mercado São Luís', 18.90, '2025-11-09 08:00:00', NULL
    UNION ALL SELECT 'Peito de frango 1kg', 'Supermercado Bom Preço', 17.50, '2025-11-09 08:30:00', 'Açougue'
    UNION ALL SELECT 'Banana prata kg', 'Mercado São Luís', 6.99, '2025-11-11 07:00:00', NULL
    UNION ALL SELECT 'Banana prata kg', 'Extra Cidade Operária', 5.89, '2025-11-11 07:30:00', NULL
    UNION ALL SELECT 'Detergente líquido 500ml', 'Atacadão Norte', 2.49, '2025-11-16 19:00:00', NULL
    UNION ALL SELECT 'Detergente líquido 500ml', 'Supermercado Bom Preço', 2.69, '2025-11-16 19:10:00', NULL
) AS dados
INNER JOIN produtos p ON p.nome = dados.prod
INNER JOIN supermercados s ON s.nome = dados.sup
WHERE @usuario_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1 FROM precos pr
      WHERE pr.produto_id = p.id
        AND pr.supermercado_id = s.id
        AND pr.data_coleta = dados.coleta
  );

-- Histórico complementar (útil se 006 ainda não foi aplicada ou para série antiga)
INSERT INTO historico_precos (produto_id, supermercado_id, preco, data_registro)
SELECT p.id, s.id, h.preco, h.registro
FROM (
    SELECT 'Arroz integral 1kg' AS prod, 'Mercado São Luís' AS sup, 12.80 AS preco, '2024-06-15 10:00:00' AS registro
    UNION ALL SELECT 'Arroz integral 1kg', 'Mercado São Luís', 13.40, '2025-01-10 10:00:00'
    UNION ALL SELECT 'Feijão preto 1kg', 'Atacadão Norte', 9.10, '2024-08-01 12:00:00'
    UNION ALL SELECT 'Feijão preto 1kg', 'Atacadão Norte', 8.70, '2025-03-20 12:00:00'
    UNION ALL SELECT 'Queijo mussarela fatiado 200g', 'Extra Cidade Operária', 14.50, '2024-12-05 09:00:00'
) AS h
INNER JOIN produtos p ON p.nome = h.prod
INNER JOIN supermercados s ON s.nome = h.sup
WHERE NOT EXISTS (
    SELECT 1 FROM historico_precos hp
    WHERE hp.produto_id = p.id
      AND hp.supermercado_id = s.id
      AND hp.data_registro = h.registro
);

-- --------------------------------------------------------------------------
-- LISTAS DE COMPRA + ITENS
-- --------------------------------------------------------------------------

INSERT INTO listas_compra (usuario_id, nome, descricao, data_criacao)
SELECT @usuario_id, 'Compras da semana', 'Lista demo para cálculo por supermercado', '2025-11-18 08:00:00'
FROM DUAL
WHERE @usuario_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1 FROM listas_compra WHERE nome = 'Compras da semana' AND usuario_id = @usuario_id
  );

SET @lista_semana := (
    SELECT id FROM listas_compra
    WHERE nome = 'Compras da semana' AND usuario_id = @usuario_id
    LIMIT 1
);

INSERT INTO listas_compra_itens (lista_id, produto_id, quantidade, observacao)
SELECT @lista_semana, p.id, v.qtd, v.obs
FROM (
    SELECT 'Arroz branco tipo 1 5kg' AS prod, 2.00 AS qtd, 'Pacotes' AS obs
    UNION ALL SELECT 'Feijão carioca 1kg', 2.00, NULL
    UNION ALL SELECT 'Leite integral 1L', 6.00, 'Caixa mensal'
    UNION ALL SELECT 'Espaguete 500g', 3.00, NULL
    UNION ALL SELECT 'Detergente líquido 500ml', 1.00, NULL
) AS v
INNER JOIN produtos p ON p.nome = v.prod
WHERE @lista_semana IS NOT NULL
  AND NOT EXISTS (
      SELECT 1 FROM listas_compra_itens i
      WHERE i.lista_id = @lista_semana AND i.produto_id = p.id
  );

INSERT INTO listas_compra (usuario_id, nome, descricao, data_criacao)
SELECT @usuario_id, 'Churrasco de domingo', 'Carnes e bebidas', '2025-11-20 12:00:00'
FROM DUAL
WHERE @usuario_id IS NOT NULL
  AND NOT EXISTS (
      SELECT 1 FROM listas_compra WHERE nome = 'Churrasco de domingo' AND usuario_id = @usuario_id
  );

SET @lista_churrasco := (
    SELECT id FROM listas_compra
    WHERE nome = 'Churrasco de domingo' AND usuario_id = @usuario_id
    LIMIT 1
);

INSERT INTO listas_compra_itens (lista_id, produto_id, quantidade, observacao)
SELECT @lista_churrasco, p.id, v.qtd, v.obs
FROM (
    SELECT 'Carne bovina patinho 1kg' AS prod, 3.00 AS qtd, 'Para grelha' AS obs
    UNION ALL SELECT 'Peito de frango 1kg', 2.00, NULL
    UNION ALL SELECT 'Refrigerante cola 2L', 4.00, 'Com gelo'
    UNION ALL SELECT 'Pão francês unidade', 20.00, 'Unidades'
) AS v
INNER JOIN produtos p ON p.nome = v.prod
WHERE @lista_churrasco IS NOT NULL
  AND NOT EXISTS (
      SELECT 1 FROM listas_compra_itens i
      WHERE i.lista_id = @lista_churrasco AND i.produto_id = p.id
  );

-- Resumo rápido (opcional: remova comentário para validar após o seed)
-- SELECT 'categorias' AS tabela, COUNT(*) AS total FROM categorias
-- UNION ALL SELECT 'supermercados', COUNT(*) FROM supermercados
-- UNION ALL SELECT 'produtos', COUNT(*) FROM produtos
-- UNION ALL SELECT 'precos', COUNT(*) FROM precos
-- UNION ALL SELECT 'historico_precos', COUNT(*) FROM historico_precos
-- UNION ALL SELECT 'listas_compra', COUNT(*) FROM listas_compra
-- UNION ALL SELECT 'listas_compra_itens', COUNT(*) FROM listas_compra_itens;