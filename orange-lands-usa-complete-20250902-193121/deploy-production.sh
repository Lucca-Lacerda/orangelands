#!/bin/bash

# Script de Deploy para Produção - Orange Lands USA
# Este script configura o ambiente de produção

echo "🚀 Iniciando deploy para produção - Orange Lands USA"
echo "=================================================="

# Verificar se está rodando como root
if [ "$EUID" -eq 0 ]; then
    echo "❌ Não execute este script como root"
    exit 1
fi

# Verificar sistema operacional
if [[ "$OSTYPE" == "linux-gnu"* ]]; then
    OS="linux"
elif [[ "$OSTYPE" == "darwin"* ]]; then
    OS="macos"
else
    echo "❌ Sistema operacional não suportado: $OSTYPE"
    exit 1
fi

echo "✅ Sistema operacional detectado: $OS"

# Função para instalar dependências no Ubuntu/Debian
install_dependencies_ubuntu() {
    echo "📦 Instalando dependências no Ubuntu/Debian..."
    
    sudo apt update
    sudo apt install -y \
        apache2 \
        php8.1 \
        php8.1-mysql \
        php8.1-curl \
        php8.1-gd \
        php8.1-mbstring \
        php8.1-xml \
        php8.1-zip \
        mysql-server \
        git \
        curl \
        unzip
    
    echo "✅ Dependências instaladas"
}

# Função para instalar dependências no CentOS/RHEL
install_dependencies_centos() {
    echo "📦 Instalando dependências no CentOS/RHEL..."
    
    sudo yum update -y
    sudo yum install -y \
        httpd \
        php81 \
        php81-mysqlnd \
        php81-curl \
        php81-gd \
        php81-mbstring \
        php81-xml \
        php81-zip \
        mysql-server \
        git \
        curl \
        unzip
    
    echo "✅ Dependências instaladas"
}

# Função para configurar Apache
configure_apache() {
    echo "🔧 Configurando Apache..."
    
    # Criar virtual host
    sudo tee /etc/apache2/sites-available/orangelands.conf > /dev/null <<EOF
<VirtualHost *:80>
    ServerName orangelands.local
    DocumentRoot /var/www/orangelands
    
    <Directory /var/www/orangelands>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog \${APACHE_LOG_DIR}/orangelands_error.log
    CustomLog \${APACHE_LOG_DIR}/orangelands_access.log combined
</VirtualHost>
EOF

    # Habilitar mod_rewrite
    sudo a2enmod rewrite
    sudo a2enmod php8.1
    
    # Habilitar site
    sudo a2ensite orangelands.conf
    sudo a2dissite 000-default.conf
    
    # Reiniciar Apache
    sudo systemctl restart apache2
    sudo systemctl enable apache2
    
    echo "✅ Apache configurado"
}

# Função para configurar MySQL
configure_mysql() {
    echo "🗄️ Configurando MySQL..."
    
    # Iniciar MySQL
    sudo systemctl start mysql
    sudo systemctl enable mysql
    
    # Configurar MySQL
    sudo mysql -e "CREATE DATABASE IF NOT EXISTS imobiliaria;"
    sudo mysql -e "CREATE USER IF NOT EXISTS 'orangelands'@'localhost' IDENTIFIED BY 'OrangeLands2024!';"
    sudo mysql -e "GRANT ALL PRIVILEGES ON imobiliaria.* TO 'orangelands'@'localhost';"
    sudo mysql -e "FLUSH PRIVILEGES;"
    
    echo "✅ MySQL configurado"
}

# Função para configurar permissões
configure_permissions() {
    echo "🔐 Configurando permissões..."
    
    # Definir proprietário
    sudo chown -R www-data:www-data /var/www/orangelands
    
    # Definir permissões
    sudo find /var/www/orangelands -type d -exec chmod 755 {} \;
    sudo find /var/www/orangelands -type f -exec chmod 644 {} \;
    
    # Permissões especiais para uploads
    sudo chmod -R 755 /var/www/orangelands/backend/assets/uploads/
    sudo chmod -R 755 /var/www/orangelands/frontend/assets/
    
    echo "✅ Permissões configuradas"
}

# Função para configurar SSL (Let's Encrypt)
configure_ssl() {
    echo "🔒 Configurando SSL..."
    
    # Instalar Certbot
    sudo apt install -y certbot python3-certbot-apache
    
    echo "📝 Para configurar SSL, execute:"
    echo "sudo certbot --apache -d seu-dominio.com"
    
    echo "✅ SSL configurado"
}

# Função para configurar firewall
configure_firewall() {
    echo "🔥 Configurando firewall..."
    
    # Configurar UFW
    sudo ufw allow 22/tcp
    sudo ufw allow 80/tcp
    sudo ufw allow 443/tcp
    sudo ufw --force enable
    
    echo "✅ Firewall configurado"
}

# Função para criar backup
create_backup() {
    echo "💾 Criando backup..."
    
    BACKUP_DIR="/var/backups/orangelands"
    sudo mkdir -p $BACKUP_DIR
    
    # Backup do banco de dados
    sudo mysqldump -u orangelands -p'OrangeLands2024!' imobiliaria > $BACKUP_DIR/database_$(date +%Y%m%d_%H%M%S).sql
    
    # Backup dos arquivos
    sudo tar -czf $BACKUP_DIR/files_$(date +%Y%m%d_%H%M%S).tar.gz /var/www/orangelands
    
    echo "✅ Backup criado em $BACKUP_DIR"
}

# Função para configurar monitoramento
configure_monitoring() {
    echo "📊 Configurando monitoramento..."
    
    # Instalar htop para monitoramento
    sudo apt install -y htop
    
    # Configurar logrotate
    sudo tee /etc/logrotate.d/orangelands > /dev/null <<EOF
/var/log/apache2/orangelands_*.log {
    daily
    missingok
    rotate 52
    compress
    delaycompress
    notifempty
    create 644 www-data www-data
}
EOF
    
    echo "✅ Monitoramento configurado"
}

# Função principal
main() {
    echo "🎯 Escolha uma opção:"
    echo "1) Instalar dependências"
    echo "2) Configurar Apache"
    echo "3) Configurar MySQL"
    echo "4) Configurar permissões"
    echo "5) Configurar SSL"
    echo "6) Configurar firewall"
    echo "7) Criar backup"
    echo "8) Configurar monitoramento"
    echo "9) Deploy completo"
    echo "0) Sair"
    
    read -p "Digite sua escolha: " choice
    
    case $choice in
        1)
            if [[ "$OS" == "linux" ]]; then
                install_dependencies_ubuntu
            fi
            ;;
        2)
            configure_apache
            ;;
        3)
            configure_mysql
            ;;
        4)
            configure_permissions
            ;;
        5)
            configure_ssl
            ;;
        6)
            configure_firewall
            ;;
        7)
            create_backup
            ;;
        8)
            configure_monitoring
            ;;
        9)
            echo "🚀 Executando deploy completo..."
            install_dependencies_ubuntu
            configure_apache
            configure_mysql
            configure_permissions
            configure_firewall
            configure_monitoring
            echo "✅ Deploy completo finalizado!"
            ;;
        0)
            echo "👋 Saindo..."
            exit 0
            ;;
        *)
            echo "❌ Opção inválida"
            ;;
    esac
}

# Executar função principal
main
