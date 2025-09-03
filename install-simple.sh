#!/bin/bash

echo "🚀 INSTALADOR SIMPLES ORANGELANDS USA"
echo "====================================="
echo ""

# Verificar se MySQL está rodando
echo "🔍 Verificando MySQL..."
if ! mysqladmin ping -u root --silent; then
    echo "❌ MySQL não está rodando!"
    echo "Inicie o MySQL primeiro:"
    echo "  - Mac: brew services start mysql"
    echo "  - Ubuntu: sudo systemctl start mysql"
    exit 1
fi

echo "✅ MySQL está rodando!"
echo ""

# Criar banco e tabelas diretamente
echo "🗄️ Criando banco de dados..."
mysql -u root -e "CREATE DATABASE IF NOT EXISTS imobiliaria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

echo "📋 Criando tabelas..."
mysql -u root imobiliaria -e "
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
"

echo "👤 Criando usuário admin..."
mysql -u root imobiliaria -e "
INSERT INTO usuarios (nome, email, senha, tipo, status) VALUES 
('Administrador', 'admin@orangelands.com', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'ativo')
ON DUPLICATE KEY UPDATE id=id;
"

echo "🏠 Criando propriedades de exemplo..."
mysql -u root imobiliaria -e "
INSERT INTO propriedades (titulo, descricao, preco, endereco, cidade, estado, quartos, banheiros, area_total, tipo_propriedade) VALUES
('Casa Moderna em Orlando', 'Linda casa com acabamento de luxo', 450000.00, '123 Main St', 'Orlando', 'FL', 4, 3, 2500.00, 'Casa'),
('Apartamento no Centro', 'Apartamento bem localizado', 280000.00, '456 Central Ave', 'Orlando', 'FL', 2, 2, 1200.00, 'Apartamento')
ON DUPLICATE KEY UPDATE id=id;
"

echo "✅ Banco de dados criado com sucesso!"
echo ""

echo "🔧 Configurando permissões..."
chmod 755 backend/
chmod 644 backend/config/db.php
chmod 644 backend/api/auth.php

echo "✅ Permissões configuradas!"
echo ""

echo "🎯 INSTALAÇÃO CONCLUÍDA COM SUCESSO!"
echo ""
echo "📋 PRÓXIMOS PASSOS:"
echo "1. Inicie o servidor: ./start.sh"
echo "2. Acesse: http://localhost:8000/admin/login.php"
echo "3. Login: admin@orangelands.com / admin123"
echo ""
echo "🚀 Sistema pronto para uso!"
