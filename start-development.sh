#!/bin/bash

# =====================================================
# Script de Inicialização do Ambiente de Desenvolvimento
# Orange Lands USA
# =====================================================

echo "🍊 Iniciando ambiente de desenvolvimento Orange Lands USA..."
echo ""

# Verificar se PHP está instalado
if ! command -v php &> /dev/null; then
    echo "❌ PHP não está instalado. Por favor, instale o PHP 7.4+ primeiro."
    exit 1
fi

# Verificar se MySQL está rodando
if ! command -v mysql &> /dev/null; then
    echo "⚠️  MySQL não está instalado. O backend não funcionará sem ele."
    echo "   Por favor, instale o MySQL/MariaDB primeiro."
    echo ""
fi

# Verificar versão do PHP
PHP_VERSION=$(php -r "echo PHP_VERSION;")
echo "✅ PHP $PHP_VERSION detectado"

# Criar diretório de uploads se não existir
if [ ! -d "backend/assets/uploads" ]; then
    echo "📁 Criando diretório de uploads..."
    mkdir -p backend/assets/uploads
    chmod 755 backend/assets/uploads
fi

# Verificar se o banco de dados está configurado
echo "🔍 Verificando configuração do banco de dados..."
if [ -f "backend/config/db.php" ]; then
    echo "✅ Arquivo de configuração do banco encontrado"
else
    echo "❌ Arquivo de configuração do banco não encontrado"
    echo "   Crie o arquivo backend/config/db.php primeiro"
    exit 1
fi

echo ""
echo "🚀 Iniciando servidores..."
echo ""

# Iniciar backend em background
echo "🔧 Iniciando backend na porta 8080..."
cd backend
php -S localhost:8080 > ../backend.log 2>&1 &
BACKEND_PID=$!
cd ..

# Aguardar um pouco para o backend inicializar
sleep 2

# Iniciar frontend em background
echo "🎨 Iniciando frontend na porta 3000..."
cd frontend
php -S localhost:3000 > ../frontend.log 2>&1 &
FRONTEND_PID=$!
cd ..

echo ""
echo "✅ Servidores iniciados com sucesso!"
echo ""
echo "🌐 URLs de acesso:"
echo "   🏠 Frontend: http://localhost:3000"
echo "   🔧 Backend: http://localhost:8080"
echo "   👨‍💼 Admin: http://localhost:8080/admin/painel.php"
echo "   🧪 Teste APIs: http://localhost:8080/test-api.php"
echo ""
echo "📋 Logs:"
echo "   Backend: backend.log"
echo "   Frontend: frontend.log"
echo ""
echo "🛑 Para parar os servidores, execute:"
echo "   kill $BACKEND_PID $FRONTEND_PID"
echo ""

# Função para limpar ao sair
cleanup() {
    echo ""
    echo "🛑 Parando servidores..."
    kill $BACKEND_PID $FRONTEND_PID 2>/dev/null
    echo "✅ Servidores parados"
    exit 0
}

# Capturar sinal de interrupção
trap cleanup SIGINT SIGTERM

# Manter script rodando
echo "⏳ Pressione Ctrl+C para parar os servidores..."
wait
