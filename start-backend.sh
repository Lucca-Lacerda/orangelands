#!/bin/bash

# Script para iniciar o backend Orange Lands USA
# Garante que o servidor rode do diretório correto

echo "🚀 Iniciando Backend Orange Lands USA..."

# Parar qualquer servidor PHP existente na porta 8080
echo "🛑 Parando servidores existentes..."
pkill -f "php -S localhost:8080" 2>/dev/null

# Aguardar um pouco
sleep 2

# Entrar no diretório backend
cd "$(dirname "$0")/backend"

# Verificar se estamos no diretório correto
if [ ! -f "index.php" ]; then
    echo "❌ ERRO: Não foi possível encontrar index.php"
    echo "Diretório atual: $(pwd)"
    exit 1
fi

echo "✅ Diretório correto: $(pwd)"
echo "📁 Arquivos encontrados:"
ls -la

# Iniciar servidor PHP com router
echo "🌐 Iniciando servidor PHP na porta 8080..."
echo "🔗 Acesse: http://localhost:8080/"
echo "⏹️  Para parar: Ctrl+C"
echo ""

php -S localhost:8080 router.php
