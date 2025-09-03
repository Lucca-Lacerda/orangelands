#!/bin/bash

# SCRIPT FORÇADO PARA INICIAR O BACKEND CORRETAMENTE
echo "🔥 INICIANDO BACKEND FORÇADO! 🔥"

# Parar todos os servidores PHP existentes
echo "🛑 Parando servidores existentes..."
pkill -f "php -S localhost:8080" 2>/dev/null
sleep 2

# Verificar se estamos na pasta correta
if [ ! -f "index.php" ]; then
    echo "❌ ERRO: index.php não encontrado!"
    echo "📍 Mudando para pasta backend..."
    cd "$(dirname "$0")/backend" || {
        echo "❌ FALHA: Não foi possível entrar na pasta backend!"
        exit 1
    }
fi

# Verificar se index.php existe
if [ ! -f "index.php" ]; then
    echo "❌ ERRO: index.php ainda não encontrado!"
    echo "📍 Diretório atual: $(pwd)"
    echo "📍 Arquivos disponíveis:"
    ls -la
    exit 1
fi

echo "✅ index.php encontrado em: $(pwd)"
echo "🚀 Iniciando servidor PHP na porta 8080..."

# Iniciar servidor PHP
php -S localhost:8080 &

echo "🎯 SERVIDOR INICIADO!"
echo "🌐 Acesse: http://localhost:8080/"
echo "📁 Pasta: $(pwd)"
echo "📋 Para parar: pkill -f 'php -S localhost:8080'"


