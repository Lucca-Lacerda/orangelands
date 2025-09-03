# 🏠 GUIA COMPLETO - UPLOAD NO HOSTINGER

## 📦 ARQUIVO PARA UPLOAD

**📁 Nome:** `orange-lands-usa-hostinger-20250902-193615.zip`
**📏 Tamanho:** 19MB
**📅 Data:** 02/09/2025 19:36

## 🚀 INSTRUÇÕES PASSO A PASSO

### **1. 📤 UPLOAD DOS ARQUIVOS**

#### Acessar File Manager
1. Faça login no painel do Hostinger
2. Vá em **"Gerenciador de Arquivos"**
3. Navegue até a pasta `public_html`

#### Upload do Arquivo
1. Clique em **"Upload de Arquivos"**
2. Selecione o arquivo `orange-lands-usa-hostinger-20250902-193615.zip`
3. Aguarde o upload completar

#### Extrair Arquivos
1. Clique com botão direito no arquivo ZIP
2. Selecione **"Extrair"**
3. Aguarde a extração
4. **IMPORTANTE:** Mova todos os arquivos extraídos para `public_html`

### **2. 🗄️ CONFIGURAR BANCO DE DADOS**

#### Criar Banco de Dados
1. No painel Hostinger, vá em **"Bancos de Dados MySQL"**
2. Clique em **"Criar Novo Banco de Dados"**
3. Anote as informações:
   - **Nome do banco:** `u123456789_orangelands`
   - **Usuário:** `u123456789_admin`
   - **Senha:** (a que você definiu)
   - **Host:** `localhost`

#### Importar Schema
1. Acesse **"phpMyAdmin"**
2. Selecione seu banco de dados
3. Vá na aba **"Importar"**
4. Selecione o arquivo `backend/config/database.sql`
5. Clique em **"Executar"**

### **3. ⚙️ CONFIGURAR APLICAÇÃO**

#### Editar Configuração
1. No File Manager, abra `backend/config/db-hostinger.php`
2. Substitua as credenciais:
   ```php
   define('DB_NAME', 'seu_nome_banco');
   define('DB_USER', 'seu_usuario');
   define('DB_PASS', 'sua_senha');
   ```

### **4. 🔧 CONFIGURAR PERMISSÕES**

#### Definir Permissões
1. Selecione as pastas:
   - `backend/assets/uploads`
   - `frontend/assets/uploads`
   - `backend/logs`
2. Clique com botão direito → **"Permissões"**
3. Defina como **755**

### **5. 🧪 EXECUTAR INSTALAÇÃO**

#### Instalador Web
1. Acesse: `seu-dominio.com/install-hostinger.php?install=1`
2. Verifique se todos os requisitos estão OK
3. Se houver erros, corrija antes de continuar

#### Teste de Funcionamento
1. Acesse: `seu-dominio.com/test-hostinger.php`
2. Verifique se todos os testes passaram
3. Se houver erros, consulte a seção de troubleshooting

### **6. 🎉 FINALIZAR INSTALAÇÃO**

#### Acessar o Sistema
- **Frontend:** `seu-dominio.com/frontend/index.html`
- **Admin Panel:** `seu-dominio.com/backend/admin/login.php`

#### Credenciais Padrão
- **Usuário:** admin
- **Senha:** admin123

## 🔐 CONFIGURAÇÕES ADICIONAIS

### **SSL (Recomendado)**
1. No painel Hostinger, vá em **"SSL"**
2. Ative o SSL gratuito
3. Force HTTPS (já configurado no .htaccess)

### **Cache**
1. Ative o cache no painel Hostinger
2. Configure cache de 1 mês para assets

### **Backup**
1. Configure backup automático
2. Faça backup antes de atualizações

## 🛠️ TROUBLESHOOTING

### **Erro de Conexão com Banco**
- ✅ Verifique as credenciais em `db-hostinger.php`
- ✅ Confirme se o banco foi criado
- ✅ Verifique se o usuário tem permissões

### **Erro 500**
- ✅ Verifique os logs de erro no painel
- ✅ Confirme se PHP 8.1+ está ativo
- ✅ Verifique permissões das pastas

### **Imagens não Carregam**
- ✅ Verifique permissões da pasta `uploads`
- ✅ Confirme se o .htaccess está funcionando
- ✅ Teste o arquivo `serve-image.php`

### **Páginas não Abrem**
- ✅ Verifique se o .htaccess está na raiz
- ✅ Confirme se mod_rewrite está ativo
- ✅ Teste URLs diretas

## 📱 FUNCIONALIDADES INCLUÍDAS

### ✅ Sistema Completo
- **Login com JWT:** Tokens seguros
- **Sistema de Roles:** Admin, Editor, Viewer
- **Gerenciamento de Propriedades:** CRUD completo
- **Upload de Imagens:** Sistema robusto
- **Páginas Dinâmicas:** Geração automática
- **Layout Responsivo:** Mobile-first

### ✅ Admin Panel
- **Dashboard:** Visão geral do sistema
- **Propriedades:** Gerenciamento completo
- **Usuários:** Controle de acesso
- **Configurações:** Personalização

### ✅ Frontend Público
- **Listagem de Propriedades:** Scroll infinito
- **Páginas de Descrição:** Layout profissional
- **Mapas Interativos:** Leaflet.js
- **WhatsApp Integration:** Links diretos

## 🎯 ESTRUTURA DE ARQUIVOS

```
public_html/
├── frontend/                 # Frontend público
│   ├── index.html           # Página principal
│   ├── properties/          # Páginas de propriedades
│   └── assets/              # Imagens e recursos
├── backend/                 # Backend e APIs
│   ├── admin/               # Painel administrativo
│   ├── api/                 # APIs RESTful
│   ├── config/              # Configurações
│   └── assets/              # Uploads
├── .htaccess               # Configuração Apache
├── install-hostinger.php   # Instalador web
└── test-hostinger.php      # Testes de funcionamento
```

## 📞 SUPORTE

### 📚 Documentação
- **README-HOSTINGER.md:** Instruções detalhadas
- **VERSION-HOSTINGER.txt:** Informações da versão
- **Logs:** `backend/logs/`

### 🔍 Testes
- **install-hostinger.php:** Verificação de requisitos
- **test-hostinger.php:** Testes de funcionamento
- **Páginas de teste:** Incluídas no pacote

## 🎉 RESULTADO FINAL

Após a instalação, você terá:

- ✅ **Sistema completo** funcionando no Hostinger
- ✅ **Admin panel** para gerenciamento
- ✅ **Frontend público** com propriedades
- ✅ **Sistema de usuários** com roles
- ✅ **Upload de imagens** funcionando
- ✅ **Páginas dinâmicas** geradas automaticamente
- ✅ **Layout responsivo** e profissional
- ✅ **SSL e cache** configurados

---

**🏠 Orange Lands USA** - Otimizado para Hostinger
**📅 Versão:** 1.0.0-Hostinger
**📦 Tamanho:** 19MB
**🚀 Status:** Pronto para produção no Hostinger
