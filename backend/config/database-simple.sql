-- Script SQL Simples para Orange Lands USA
-- Execute este script para criar o banco e tabelas

-- Criar banco se não existir
CREATE DATABASE IF NOT EXISTS imobiliaria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE imobiliaria;

-- Tabela de usuários
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('admin', 'editor', 'viewer') DEFAULT 'viewer',
    status ENUM('ativo', 'bloqueado') DEFAULT 'ativo',
    ultimo_login DATETIME NULL,
    ip_ultimo_login VARCHAR(45) NULL,
    isDeleted BOOLEAN DEFAULT FALSE,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela de propriedades
CREATE TABLE IF NOT EXISTS propriedades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2),
    endereco VARCHAR(300),
    cidade VARCHAR(100),
    estado VARCHAR(50),
    cep VARCHAR(20),
    quartos INT,
    banheiros INT,
    area_total DECIMAL(10,2),
    area_construida DECIMAL(10,2),
    tipo_propriedade VARCHAR(100),
    status ENUM('disponivel', 'vendida', 'reservada') DEFAULT 'disponivel',
    imagem_principal VARCHAR(255),
    isDeleted BOOLEAN DEFAULT FALSE,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Inserir usuário admin padrão
-- Senha: admin123 (hash bcrypt)
INSERT INTO usuarios (nome, email, senha, tipo, status) VALUES 
('Administrador', 'admin@orangelands.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'ativo');

-- Inserir propriedades de exemplo
INSERT INTO propriedades (titulo, descricao, preco, endereco, cidade, estado, quartos, banheiros, area_total, tipo_propriedade) VALUES
('Casa Moderna em Orlando', 'Linda casa com acabamento de luxo', 450000.00, '123 Main St', 'Orlando', 'FL', 4, 3, 2500.00, 'Casa'),
('Apartamento no Centro', 'Apartamento bem localizado', 280000.00, '456 Central Ave', 'Orlando', 'FL', 2, 2, 1200.00, 'Apartamento');

-- Verificar se foi criado
SELECT 'Usuários criados:' as info;
SELECT id, nome, email, tipo, status FROM usuarios WHERE isDeleted = FALSE;

SELECT 'Propriedades criadas:' as info;
SELECT id, titulo, preco, cidade, estado FROM propriedades WHERE isDeleted = FALSE;
