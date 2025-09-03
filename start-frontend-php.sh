#!/bin/bash

echo "🚀 Iniciando Orange Lands Frontend com suporte PHP..."

# Verificar se PHP está instalado
if ! command -v php &> /dev/null; then
    echo "❌ PHP não encontrado. Instalando..."
    brew install php
fi

# Verificar se MySQL está rodando
if ! pgrep -x "mysqld" > /dev/null; then
    echo "⚠️  MySQL não está rodando. Iniciando..."
    brew services start mysql
fi

# Verificar se o backend está rodando
if ! curl -s http://localhost:8080 > /dev/null; then
    echo "⚠️  Backend não está rodando. Iniciando..."
    cd backend && php -S localhost:8080 &
    sleep 2
    cd ..
fi

echo "✅ Iniciando servidor PHP para frontend..."
echo "🌐 Frontend: http://localhost:3001"
echo "🔌 Backend: http://localhost:8080"
echo "📱 Pressione Ctrl+C para parar"

# Iniciar servidor PHP para o frontend
cd frontend && php -S localhost:3001


