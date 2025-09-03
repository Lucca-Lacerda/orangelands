# 🚀 Guia de Deploy para Produção - Orange Lands USA

## 📋 Pré-requisitos

### Servidor
- **Sistema Operacional:** Ubuntu 20.04+ ou CentOS 8+
- **RAM:** Mínimo 2GB (Recomendado: 4GB+)
- **Armazenamento:** Mínimo 20GB (Recomendado: 50GB+)
- **CPU:** Mínimo 2 cores (Recomendado: 4 cores+)

### Domínio
- Domínio registrado e configurado
- DNS apontando para o servidor

## 🔧 Instalação

### 1. Preparar o Servidor

```bash
# Atualizar sistema
sudo apt update && sudo apt upgrade -y

# Instalar dependências
sudo apt install -y apache2 php8.1 php8.1-mysql php8.1-curl php8.1-gd php8.1-mbstring php8.1-xml php8.1-zip mysql-server git curl unzip

# Habilitar mod_rewrite
sudo a2enmod rewrite
sudo a2enmod php8.1
```

### 2. Configurar MySQL

```bash
# Iniciar MySQL
sudo systemctl start mysql
sudo systemctl enable mysql

# Configurar banco de dados
sudo mysql -e "CREATE DATABASE imobiliaria;"
sudo mysql -e "CREATE USER 'orangelands'@'localhost' IDENTIFIED BY 'OrangeLands2024!';"
sudo mysql -e "GRANT ALL PRIVILEGES ON imobiliaria.* TO 'orangelands'@'localhost';"
sudo mysql -e "FLUSH PRIVILEGES;"
```

### 3. Configurar Apache

```bash
# Criar virtual host
sudo nano /etc/apache2/sites-available/orangelands.conf
```

Conteúdo do arquivo:
```apache
<VirtualHost *:80>
    ServerName seu-dominio.com
    DocumentRoot /var/www/orangelands
    
    <Directory /var/www/orangelands>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/orangelands_error.log
    CustomLog ${APACHE_LOG_DIR}/orangelands_access.log combined
</VirtualHost>
```

```bash
# Habilitar site
sudo a2ensite orangelands.conf
sudo a2dissite 000-default.conf
sudo systemctl restart apache2
```

### 4. Deploy da Aplicação

```bash
# Clonar repositório
cd /var/www
sudo git clone https://github.com/seu-usuario/orangelands.git
sudo mv orangelands orangelands

# Configurar permissões
sudo chown -R www-data:www-data /var/www/orangelands
sudo chmod -R 755 /var/www/orangelands
sudo chmod -R 755 /var/www/orangelands/backend/assets/uploads/
```

### 5. Configurar Banco de Dados

```bash
# Importar estrutura do banco
cd /var/www/orangelands
sudo mysql -u orangelands -p'OrangeLands2024!' imobiliaria < database/schema.sql

# Importar dados iniciais (se houver)
sudo mysql -u orangelands -p'OrangeLands2024!' imobiliaria < database/initial_data.sql
```

### 6. Configurar SSL (Let's Encrypt)

```bash
# Instalar Certbot
sudo apt install -y certbot python3-certbot-apache

# Configurar SSL
sudo certbot --apache -d seu-dominio.com
```

### 7. Configurar Firewall

```bash
# Configurar UFW
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw --force enable
```

## 🔒 Configurações de Segurança

### 1. Configurar Arquivo de Produção

```bash
# Copiar configuração de produção
sudo cp /var/www/orangelands/backend/config/db-production.php /var/www/orangelands/backend/config/db.php
```

### 2. Configurar Permissões

```bash
# Configurar permissões seguras
sudo find /var/www/orangelands -type d -exec chmod 755 {} \;
sudo find /var/www/orangelands -type f -exec chmod 644 {} \;
sudo chmod 600 /var/www/orangelands/backend/config/db.php
```

### 3. Configurar Backup Automático

```bash
# Criar script de backup
sudo nano /usr/local/bin/backup-orangelands.sh
```

Conteúdo do script:
```bash
#!/bin/bash
BACKUP_DIR="/var/backups/orangelands"
DATE=$(date +%Y%m%d_%H%M%S)

# Criar diretório de backup
mkdir -p $BACKUP_DIR

# Backup do banco de dados
mysqldump -u orangelands -p'OrangeLands2024!' imobiliaria > $BACKUP_DIR/database_$DATE.sql

# Backup dos arquivos
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/orangelands

# Remover backups antigos (mais de 30 dias)
find $BACKUP_DIR -name "*.sql" -mtime +30 -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +30 -delete

echo "Backup concluído: $DATE"
```

```bash
# Tornar executável
sudo chmod +x /usr/local/bin/backup-orangelands.sh

# Configurar cron para backup diário
sudo crontab -e
```

Adicionar linha:
```
0 2 * * * /usr/local/bin/backup-orangelands.sh
```

## 📊 Monitoramento

### 1. Configurar Logs

```bash
# Configurar logrotate
sudo nano /etc/logrotate.d/orangelands
```

Conteúdo:
```
/var/log/apache2/orangelands_*.log {
    daily
    missingok
    rotate 52
    compress
    delaycompress
    notifempty
    create 644 www-data www-data
}
```

### 2. Monitoramento de Sistema

```bash
# Instalar ferramentas de monitoramento
sudo apt install -y htop iotop nethogs

# Configurar alertas por email
sudo apt install -y mailutils
```

## 🔄 Atualizações

### 1. Script de Atualização

```bash
# Criar script de atualização
sudo nano /usr/local/bin/update-orangelands.sh
```

Conteúdo:
```bash
#!/bin/bash
cd /var/www/orangelands

# Fazer backup antes da atualização
/usr/local/bin/backup-orangelands.sh

# Atualizar código
sudo git pull origin main

# Atualizar permissões
sudo chown -R www-data:www-data /var/www/orangelands
sudo chmod -R 755 /var/www/orangelands

# Limpar cache
sudo rm -rf /var/www/orangelands/backend/cache/*

echo "Atualização concluída"
```

### 2. Configurar Deploy Automático

```bash
# Tornar executável
sudo chmod +x /usr/local/bin/update-orangelands.sh

# Configurar webhook do GitHub (opcional)
sudo apt install -y nodejs npm
sudo npm install -g pm2
```

## 🧪 Testes

### 1. Testes de Funcionalidade

```bash
# Testar conexão com banco
mysql -u orangelands -p'OrangeLands2024!' -e "USE imobiliaria; SHOW TABLES;"

# Testar Apache
curl -I http://seu-dominio.com

# Testar SSL
curl -I https://seu-dominio.com
```

### 2. Testes de Performance

```bash
# Instalar ferramentas de teste
sudo apt install -y apache2-utils

# Teste de carga
ab -n 1000 -c 10 http://seu-dominio.com/
```

## 🚨 Troubleshooting

### Problemas Comuns

1. **Erro 500 - Internal Server Error**
   ```bash
   # Verificar logs
   sudo tail -f /var/log/apache2/error.log
   sudo tail -f /var/log/apache2/orangelands_error.log
   ```

2. **Erro de Permissões**
   ```bash
   # Corrigir permissões
   sudo chown -R www-data:www-data /var/www/orangelands
   sudo chmod -R 755 /var/www/orangelands
   ```

3. **Erro de Banco de Dados**
   ```bash
   # Verificar conexão
   mysql -u orangelands -p'OrangeLands2024!' -e "SELECT 1;"
   ```

4. **Erro de SSL**
   ```bash
   # Renovar certificado
   sudo certbot renew --dry-run
   ```

## 📞 Suporte

### Contatos
- **Email:** suporte@seu-dominio.com
- **Telefone:** +1 (555) 123-4567
- **Documentação:** https://docs.seu-dominio.com

### Logs Importantes
- **Apache Error:** `/var/log/apache2/error.log`
- **Apache Access:** `/var/log/apache2/access.log`
- **Application:** `/var/log/apache2/orangelands_app.log`
- **MySQL:** `/var/log/mysql/error.log`

## 🔄 Manutenção

### Tarefas Diárias
- [ ] Verificar logs de erro
- [ ] Verificar espaço em disco
- [ ] Verificar status dos serviços

### Tarefas Semanais
- [ ] Verificar backups
- [ ] Atualizar sistema
- [ ] Verificar performance

### Tarefas Mensais
- [ ] Revisar logs de acesso
- [ ] Verificar certificados SSL
- [ ] Otimizar banco de dados

---

**🎉 Parabéns! Sua aplicação Orange Lands USA está pronta para produção!**
