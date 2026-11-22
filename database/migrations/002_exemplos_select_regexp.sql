-- ============================================================================
-- Migration 002 — REGEXP (referência: dbcontrolebancario-08SELECT-REGEXP.sql)
-- Domínio: usuarios, produtos, supermercados (MercadoFácil)
-- Apenas consultas de estudo — não cria objetos no banco.
-- ============================================================================

-- 1. Nomes de usuário que começam com A
SELECT nome FROM usuarios WHERE nome REGEXP '^A';

-- 2. Nomes de supermercado que terminam com o
SELECT nome, cidade FROM supermercados WHERE nome REGEXP 'o$';

-- 3. Produtos cuja descrição ou nome contém a sequência "ria"
SELECT nome FROM produtos WHERE nome REGEXP 'ria' OR descricao REGEXP 'ria';

-- 4. Usuários com "Silva" no nome
SELECT nome FROM usuarios WHERE nome REGEXP 'Silva';

-- 5. Registros com dois espaços consecutivos (possível erro de digitação)
SELECT nome FROM usuarios WHERE nome REGEXP '  ';
SELECT nome FROM supermercados WHERE nome REGEXP '  ';

-- 6. [^abc] — caractere que não seja a, b ou c
SELECT nome FROM produtos WHERE nome REGEXP '[^abc]';

-- 7. Ponto (.) — comprimento aproximado do nome do produto
SELECT nome FROM produtos WHERE nome REGEXP ' .....$';
SELECT nome FROM produtos WHERE nome REGEXP '^... ';
SELECT nome FROM produtos WHERE nome REGEXP '^.....$';

-- 8. * — zero ou mais ocorrências de "a"
SELECT nome FROM produtos WHERE nome REGEXP 'a*';
SELECT nome FROM produtos WHERE nome REGEXP '^aa*';

-- 9. + — uma ou mais ocorrências de "a"
SELECT nome FROM produtos WHERE nome REGEXP 'a+';

-- 10. Somente letras no nome (sem números no início do padrão didático)
SELECT nome FROM usuarios WHERE nome REGEXP '^[A-Za-z]+';

-- 11. CEP com dígitos
SELECT nome, cep FROM supermercados WHERE cep REGEXP '[0-9]';

-- 12. Caracteres repetidos consecutivos (aa, bb, ...)
SELECT nome FROM produtos WHERE nome REGEXP '(.)\\1';

-- Aplicação prática: produtos de marca com padrão numérico no código de barras
SELECT nome, codigo_barras FROM produtos WHERE codigo_barras REGEXP '^[0-9]{8,13}$';

-- E-mails de domínio específico
SELECT nome, email FROM usuarios WHERE email REGEXP '@mercadofacil\\.com$';