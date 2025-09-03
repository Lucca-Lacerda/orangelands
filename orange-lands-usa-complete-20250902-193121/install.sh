#!/bin/bash

echo "🚀 INSTALADOR AUTOMÁTICO ORANGELANDS USA"
echo "========================================="
echo ""

# Verificar se MySQL está instalado
if ! command -v mysql &> /dev/null; then
    echo "❌ MySQL não está instalado!"
    echo "Instale o MySQL primeiro:"
    echo "  - Mac: brew install mysql"
    echo "  - Ubuntu: sudo apt install mysql-server"
    echo "  - Windows: Baixe do site oficial"
    exit 1
fi

# Verificar se PHP está instalado
if ! command -v php &> /dev/null; then
    echo "❌ PHP não está instalado!"
    echo "Instale o PHP primeiro:"
    echo "  - Mac: brew install php"
    echo "  - Ubuntu: sudo apt install php php-mysql"
    echo "  - Windows: Baixe do site oficial"
    exit 1
fi

echo "✅ MySQL e PHP encontrados!"
echo ""

# Criar banco de dados
echo "🗄️ Criando banco de dados..."
mysql -u root -p < backend/config/database-simple.sql

if [ $? -eq 0 ]; then
    echo "✅ Banco de dados criado com sucesso!"
else
    echo "❌ Erro ao criar banco de dados!"
    echo "Verifique se a senha do MySQL está correta"
    exit 1
fi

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
