# 🏠 Orange Lands USA - Instalação no Hostinger

## 📋 Pré-requisitos

- ✅ Conta Hostinger ativa
- ✅ PHP 8.1+ habilitado
- ✅ MySQL/MariaDB disponível
- ✅ SSL habilitado (recomendado)

## 🚀 Instalação Passo a Passo

### 1. 📤 Upload dos Arquivos

1. Acesse o **File Manager** do Hostinger
2. Navegue até a pasta `public_html`
3. Faça upload do arquivo ZIP
4. Extraia o arquivo ZIP
5. Mova todos os arquivos para `public_html`

### 2. 🗄️ Configurar Banco de Dados

1. Acesse o painel do Hostinger
2. Vá em **Bancos de Dados MySQL**
3. Crie um novo banco de dados
4. Anote as credenciais:
   - **Host:** localhost
   - **Nome do banco:** u123456789_orangelands
   - **Usuário:** u123456789_admin
   - **Senha:** sua_senha

### 3. ⚙️ Configurar Aplicação

1. Edite o arquivo `backend/config/db-hostinger.php`
2. Substitua as credenciais:
   ```php
   define('DB_NAME', 'seu_nome_banco');
   define('DB_USER', 'seu_usuario');
   define('DB_PASS', 'sua_senha');
   ```

### 4. 📊 Importar Banco de Dados

1. Acesse **phpMyAdmin** no Hostinger
2. Selecione seu banco de dados
3. Vá em **Importar**
4. Selecione o arquivo `backend/config/database.sql`
5. Clique em **Executar**

### 5. 🔧 Configurar Permissões

1. No File Manager, selecione as pastas:
   - `backend/assets/uploads`
   - `frontend/assets/uploads`
   - `backend/logs`
2. Clique com botão direito → **Permissões**
3. Defina como **755**

### 6. 🎉 Finalizar Instalação

1. Acesse: `seu-dominio.com/install-hostinger.php?install=1`
2. Verifique se todos os requisitos estão OK
3. Acesse: `seu-dominio.com/frontend/index.html`

## 🔐 Acesso ao Admin

- **URL:** `seu-dominio.com/backend/admin/login.php`
- **Usuário padrão:** admin
- **Senha padrão:** admin123

## 📱 Configurações Adicionais

### SSL (Recomendado)
1. No painel Hostinger, vá em **SSL**
2. Ative o SSL gratuito
3. Force HTTPS (já configurado no .htaccess)

### Cache
1. Ative o cache no painel Hostinger
2. Configure cache de 1 mês para assets

### Backup
1. Configure backup automático
2. Faça backup antes de atualizações

## 🛠️ Troubleshooting

### Erro de Conexão com Banco
- Verifique as credenciais em `db-hostinger.php`
- Confirme se o banco foi criado
- Verifique se o usuário tem permissões

### Erro 500
- Verifique os logs de erro no painel
- Confirme se PHP 8.1+ está ativo
- Verifique permissões das pastas

### Imagens não Carregam
- Verifique permissões da pasta `uploads`
- Confirme se o .htaccess está funcionando
- Teste o arquivo `serve-image.php`

## 📞 Suporte

- **Documentação:** README-HOSTINGER.md
- **Logs:** backend/logs/
- **Testes:** Páginas de teste incluídas

---

**🏠 Orange Lands USA** - Otimizado para Hostinger
