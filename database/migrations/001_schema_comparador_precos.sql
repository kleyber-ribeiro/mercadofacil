-- ============================================================================
-- Migration 001 — Schema base (referência: comparador_precos.sql)
-- Banco de destino: use o mesmo configurado em config/database.php
-- ============================================================================

-- CREATE DATABASE IF NOT EXISTS comparador_precos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE comparador_precos;

-- =====================================================
-- USUÁRIOS
-- =====================================================

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    cidade VARCHAR(100),
    estado CHAR(2),
    ativo TINYINT(1) DEFAULT 1,
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- SUPERMERCADOS
-- =====================================================

CREATE TABLE IF NOT EXISTS supermercados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    endereco VARCHAR(255),
    numero VARCHAR(20),
    bairro VARCHAR(100),
    cidade VARCHAR(100),
    estado CHAR(2),
    cep VARCHAR(10),
    telefone VARCHAR(20) NULL,
    ativo TINYINT(1) DEFAULT 1,
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- CATEGORIAS
-- =====================================================

CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- PRODUTOS
-- =====================================================

CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT NOT NULL,
    nome VARCHAR(200) NOT NULL,
    marca VARCHAR(100),
    unidade_medida VARCHAR(20),
    codigo_barras VARCHAR(50),
    descricao TEXT,
    ativo TINYINT(1) DEFAULT 1,
    CONSTRAINT fk_produto_categoria
        FOREIGN KEY (categoria_id)
        REFERENCES categorias(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- PREÇOS COLETADOS
-- =====================================================

CREATE TABLE IF NOT EXISTS precos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produto_id INT NOT NULL,
    supermercado_id INT NOT NULL,
    usuario_id INT NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    data_coleta DATETIME DEFAULT CURRENT_TIMESTAMP,
    observacao VARCHAR(255),
    CONSTRAINT fk_preco_produto
        FOREIGN KEY (produto_id)
        REFERENCES produtos(id),
    CONSTRAINT fk_preco_supermercado
        FOREIGN KEY (supermercado_id)
        REFERENCES supermercados(id),
    CONSTRAINT fk_preco_usuario
        FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- HISTÓRICO DE PREÇOS
-- =====================================================

CREATE TABLE IF NOT EXISTS historico_precos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produto_id INT NOT NULL,
    supermercado_id INT NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    data_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_historico_produto
        FOREIGN KEY (produto_id)
        REFERENCES produtos(id),
    CONSTRAINT fk_historico_supermercado
        FOREIGN KEY (supermercado_id)
        REFERENCES supermercados(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- LISTAS DE COMPRA
-- =====================================================

CREATE TABLE IF NOT EXISTS listas_compra (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    nome VARCHAR(150) NOT NULL,
    descricao VARCHAR(255),
    data_criacao DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_lista_usuario
        FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS listas_compra_itens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lista_id INT NOT NULL,
    produto_id INT NOT NULL,
    quantidade DECIMAL(10,2) NOT NULL DEFAULT 1,
    observacao VARCHAR(255),
    CONSTRAINT fk_item_lista
        FOREIGN KEY (lista_id)
        REFERENCES listas_compra(id),
    CONSTRAINT fk_item_produto
        FOREIGN KEY (produto_id)
        REFERENCES produtos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- ÍNDICES
-- =====================================================

-- Reexecute apenas em banco novo; ignore erro se o índice já existir.
CREATE INDEX idx_produto_nome ON produtos(nome);
CREATE INDEX idx_preco_produto ON precos(produto_id);
CREATE INDEX idx_preco_supermercado ON precos(supermercado_id);
CREATE INDEX idx_historico_produto ON historico_precos(produto_id);

-- =====================================================
-- SEEDS INICIAIS (idempotentes)
-- =====================================================

INSERT IGNORE INTO categorias (id, nome) VALUES
(1, 'Arroz'),
(2, 'Feijão'),
(3, 'Massas'),
(4, 'Carnes'),
(5, 'Laticínios'),
(6, 'Bebidas'),
(7, 'Higiene'),
(8, 'Limpeza'),
(9, 'Padaria'),
(10, 'Hortifruti');

INSERT INTO usuarios (nome, email, senha)
SELECT 'Administrador', 'admin@mercadofacil.com', '123456'
FROM DUAL
WHERE NOT EXISTS (
    SELECT 1 FROM usuarios WHERE email = 'admin@mercadofacil.com'
);