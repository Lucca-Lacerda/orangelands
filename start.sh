#!/bin/bash

echo "🚀 INICIANDO SERVIDOR ORANGELANDS USA"
echo "====================================="
echo ""

# Verificar se estamos na pasta correta
if [ ! -d "backend" ]; then
    echo "❌ Pasta 'backend' não encontrada!"
    echo "Execute este script da pasta raiz do projeto"
    exit 1
fi

# Verificar se o arquivo de configuração existe
if [ ! -f "backend/config/db.php" ]; then
    echo "❌ Arquivo de configuração não encontrado!"
    echo "Execute ./install.sh primeiro"
    exit 1
fi

echo "✅ Configuração verificada!"
echo ""

# Navegar para a pasta backend
cd backend

echo "🌐 Iniciando servidor PHP..."
echo "📍 URL: http://localhost:8000"
echo "📁 Pasta: $(pwd)"
echo ""
echo "🛑 Para parar o servidor, pressione Ctrl+C"
echo ""

# Iniciar servidor PHP
php -S localhost:8000
