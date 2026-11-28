-- =====================================================================
--  Brechó Online - Trabalho Final Programação III 2026
--  Script de criação do banco (RNF02) + dados iniciais (RNF03)
--  Importe no phpMyAdmin (XAMPP) ou: mysql -u root < trabalho_final.sql
-- =====================================================================
CREATE DATABASE IF NOT EXISTS brecho CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE brecho;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS recuperacoes_senha;
DROP TABLE IF EXISTS fotos_produtos;
DROP TABLE IF EXISTS produtos;
DROP TABLE IF EXISTS marcas;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS usuarios;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
CREATE TABLE usuarios (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome        VARCHAR(120) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    senha       VARCHAR(255) NOT NULL,              -- hash (password_hash)
    telefone    VARCHAR(20)  NOT NULL,
    tipo        ENUM('admin','vendedor') NOT NULL DEFAULT 'vendedor',
    created_at  DATETIME NULL,
    updated_at  DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_usuarios_email (email)             -- RF05
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categorias (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome        VARCHAR(100) NOT NULL,
    descricao   TEXT NULL,
    created_at  DATETIME NULL,
    updated_at  DATETIME NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE marcas (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome        VARCHAR(100) NOT NULL,
    created_at  DATETIME NULL,
    updated_at  DATETIME NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE produtos (
    id                  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    titulo              VARCHAR(150) NOT NULL,
    descricao           TEXT NULL,
    preco               DECIMAL(10,2) NOT NULL,
    tamanho             VARCHAR(20) NOT NULL,
    estado_conservacao  ENUM('novo','seminovo','usado') NOT NULL DEFAULT 'seminovo',
    status              ENUM('disponivel','reservado','vendido') NOT NULL DEFAULT 'disponivel',
    categoria_id        INT UNSIGNED NOT NULL,
    marca_id            INT UNSIGNED NOT NULL,
    usuario_id          INT UNSIGNED NOT NULL,
    created_at          DATETIME NULL,
    updated_at          DATETIME NULL,
    PRIMARY KEY (id),
    KEY idx_produtos_status (status),
    CONSTRAINT chk_produtos_preco CHECK (preco > 0),                           -- RN05
    -- RF28: categoria/marca com produtos não podem ser excluídas
    CONSTRAINT fk_produtos_categoria FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_produtos_marca     FOREIGN KEY (marca_id)     REFERENCES marcas(id)     ON DELETE RESTRICT ON UPDATE CASCADE,
    -- RN08: usuário com produtos não pode ser excluído
    CONSTRAINT fk_produtos_usuario   FOREIGN KEY (usuario_id)   REFERENCES usuarios(id)   ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE fotos_produtos (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    produto_id    INT UNSIGNED NOT NULL,
    nome_arquivo  VARCHAR(255) NOT NULL,
    caminho       VARCHAR(255) NOT NULL,
    capa          TINYINT(1) NOT NULL DEFAULT 0,
    created_at    DATETIME NULL,
    updated_at    DATETIME NULL,
    PRIMARY KEY (id),
    KEY idx_fotos_produto (produto_id),
    -- RF20: excluir o produto remove as fotos do banco
    CONSTRAINT fk_fotos_produto FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- RF07 (extra): tokens de recuperação de senha
CREATE TABLE recuperacoes_senha (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    usuario_id  INT UNSIGNED NOT NULL,
    token_hash  CHAR(64) NOT NULL,
    expira_em   DATETIME NOT NULL,
    created_at  DATETIME NULL,
    PRIMARY KEY (id),
    KEY idx_rec_token (token_hash),
    CONSTRAINT fk_rec_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
--  DADOS INICIAIS (RNF03)
--  Admin:  admin@brecho.com   |   senha: admin123   (troque depois!)
-- ---------------------------------------------------------------------
INSERT INTO usuarios (nome, email, senha, telefone, tipo, created_at, updated_at) VALUES
('Administrador', 'admin@brecho.com', '$2y$10$8IEFnK.9MokJibPqrowVv.WfJ0j/mg02L6bJvKVPDaUcuj0Iz268.', '55999999999', 'admin', NOW(), NOW());

INSERT INTO categorias (nome, descricao, created_at, updated_at) VALUES
('Camisetas',  'Camisetas, blusas e regatas', NOW(), NOW()),
('Calças',     'Jeans, moletom e alfaiataria', NOW(), NOW()),
('Vestidos',   'Vestidos e saias', NOW(), NOW()),
('Casacos',    'Jaquetas, casacos e moletons', NOW(), NOW()),
('Calçados',   'Tênis, sapatos, sandálias e botas', NOW(), NOW()),
('Acessórios', 'Bolsas, cintos, bonés e bijuterias', NOW(), NOW());

INSERT INTO marcas (nome, created_at, updated_at) VALUES
('Sem marca', NOW(), NOW()), ('Nike', NOW(), NOW()), ('Adidas', NOW(), NOW()),
('Levi''s', NOW(), NOW()), ('Zara', NOW(), NOW()), ('Renner', NOW(), NOW()),
('C&A', NOW(), NOW()), ('Hering', NOW(), NOW()), ('Farm', NOW(), NOW());
