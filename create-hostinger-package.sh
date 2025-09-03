#!/bin/bash

# Script para criar pacote específico para Hostinger
# Orange Lands USA - Otimizado para Hostinger

echo "🏠 Criando pacote específico para Hostinger..."

# Nome do arquivo de saída
PACKAGE_NAME="orange-lands-usa-hostinger-$(date +%Y%m%d-%H%M%S).zip"

# Diretório temporário
TEMP_DIR="temp-hostinger-package"

# Criar diretório temporário
mkdir -p "$TEMP_DIR"

echo "📁 Copiando arquivos otimizados para Hostinger..."

# Copiar estrutura principal
cp -r frontend "$TEMP_DIR/"
cp -r backend "$TEMP_DIR/"

# Copiar arquivos de configuração específicos para Hostinger
cp .htaccess "$TEMP_DIR/" 2>/dev/null || echo "⚠️  .htaccess não encontrado"

# Criar arquivo de configuração específico para Hostinger
cat > "$TEMP_DIR/backend/config/db-hostinger.php" << 'EOF'
<?php
/**
 * Configuração de Banco de Dados para Hostinger
 * Orange Lands USA
 */

// Configurações do banco de dados Hostinger
define('DB_HOST', 'localhost');
define('DB_NAME', 'u123456789_orangelands'); // Substitua pelo seu nome de banco
define('DB_USER', 'u123456789_admin');       // Substitua pelo seu usuário
define('DB_PASS', 'sua_senha_aqui');         // Substitua pela sua senha
define('DB_CHARSET', 'utf8mb4');

// Função para conectar ao banco
function getDB() {
    static $db = null;
    
    if ($db === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $db = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            error_log("Erro de conexão com banco: " . $e->getMessage());
            die("Erro de conexão com banco de dados");
        }
    }
    
    return $db;
}

// Função para retornar erro JSON
function jsonError($message, $code = 400) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'error' => $message]);
    exit;
}

// Função para retornar sucesso JSON
function jsonSuccess($data = null, $message = 'Sucesso') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => true, 'message' => $message, 'data' => $data]);
    exit;
}
?>
EOF

# Criar arquivo .htaccess otimizado para Hostinger
cat > "$TEMP_DIR/.htaccess" << 'EOF'
# Orange Lands USA - Configuração para Hostinger

# Habilitar mod_rewrite
RewriteEngine On

# Redirecionar HTTP para HTTPS (recomendado para Hostinger)
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Configurações de segurança
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options DENY
Header always set X-XSS-Protection "1; mode=block"

# Configurações de cache
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    ExpiresByType image/svg+xml "access plus 1 year"
</IfModule>

# Compressão GZIP
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE application/xhtml+xml
    AddOutputFilterByType DEFLATE application/rss+xml
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/x-javascript
</IfModule>

# Rotas para o backend
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^api/(.*)$ backend/api/$1 [L,QSA]

RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^admin/(.*)$ backend/admin/$1 [L,QSA]

# Rotas para propriedades
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^properties/(.*)\.html$ frontend/properties/$1.html [L]

# Página principal
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^$ frontend/index.html [L]

# Proteger arquivos sensíveis
<Files "*.php">
    <RequireAll>
        Require all granted
    </RequireAll>
</Files>

<Files "config/*.php">
    Require all denied
</Files>

<Files "*.sql">
    Require all denied
</Files>

<Files "*.log">
    Require all denied
</Files>
EOF

# Criar arquivo de instalação específico para Hostinger
cat > "$TEMP_DIR/install-hostinger.php" << 'EOF'
<?php
/**
 * Instalador para Hostinger
 * Orange Lands USA
 */

// Verificar se está sendo executado via web
if (php_sapi_name() !== 'cli' && !isset($_GET['install'])) {
    die('Acesse: ' . $_SERVER['HTTP_HOST'] . $_SERVER['SCRIPT_NAME'] . '?install=1');
}

echo "<h1>🏠 Orange Lands USA - Instalador Hostinger</h1>";

// Verificar requisitos
echo "<h2>📋 Verificando Requisitos</h2>";

$requirements = [
    'PHP Version' => version_compare(PHP_VERSION, '8.1.0', '>='),
    'PDO Extension' => extension_loaded('pdo'),
    'PDO MySQL' => extension_loaded('pdo_mysql'),
    'JSON Extension' => extension_loaded('json'),
    'FileInfo Extension' => extension_loaded('fileinfo'),
    'GD Extension' => extension_loaded('gd'),
];

foreach ($requirements as $req => $status) {
    echo $status ? "✅ $req" : "❌ $req";
    echo "<br>";
}

// Verificar permissões de escrita
echo "<h2>📁 Verificando Permissões</h2>";

$directories = [
    'backend/assets/uploads',
    'frontend/assets/uploads',
    'backend/logs'
];

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    
    $writable = is_writable($dir);
    echo $writable ? "✅ $dir (gravável)" : "❌ $dir (não gravável)";
    echo "<br>";
}

echo "<h2>🗄️ Configuração do Banco de Dados</h2>";
echo "<p>Para configurar o banco de dados:</p>";
echo "<ol>";
echo "<li>Acesse o painel do Hostinger</li>";
echo "<li>Vá em 'Bancos de Dados MySQL'</li>";
echo "<li>Crie um novo banco de dados</li>";
echo "<li>Edite o arquivo <code>backend/config/db-hostinger.php</code></li>";
echo "<li>Substitua as credenciais pelos seus dados</li>";
echo "</ol>";

echo "<h2>📊 Importar Banco de Dados</h2>";
echo "<p>Importe o arquivo <code>backend/config/database.sql</code> no seu banco de dados.</p>";

echo "<h2>🎉 Instalação Concluída!</h2>";
echo "<p>Seu sistema Orange Lands USA está pronto para uso!</p>";
echo "<p><a href='frontend/index.html'>🏠 Acessar Site</a> | <a href='backend/admin/login.php'>⚙️ Admin Panel</a></p>";
?>
EOF

# Criar arquivo README específico para Hostinger
cat > "$TEMP_DIR/README-HOSTINGER.md" << 'EOF'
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
EOF

# Criar arquivo de configuração específico para Hostinger
cat > "$TEMP_DIR/backend/config/db.php" << 'EOF'
<?php
/**
 * Configuração de Banco de Dados
 * Orange Lands USA - Hostinger
 */

// Incluir configuração específica para Hostinger
require_once __DIR__ . '/db-hostinger.php';

// Função para retornar erro JSON
function jsonError($message, $code = 400) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'error' => $message]);
    exit;
}

// Função para retornar sucesso JSON
function jsonSuccess($data = null, $message = 'Sucesso') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => true, 'message' => $message, 'data' => $data]);
    exit;
}

// Configurações de upload
define('UPLOAD_PATH', __DIR__ . '/../assets/uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
?>
EOF

# Criar arquivo de teste específico para Hostinger
cat > "$TEMP_DIR/test-hostinger.php" << 'EOF'
<?php
/**
 * Teste de Funcionamento - Hostinger
 * Orange Lands USA
 */

echo "<h1>🧪 Teste de Funcionamento - Hostinger</h1>";

// Teste 1: PHP Version
echo "<h2>📋 Teste 1: Versão do PHP</h2>";
echo "Versão atual: " . PHP_VERSION . "<br>";
if (version_compare(PHP_VERSION, '8.1.0', '>=')) {
    echo "✅ PHP 8.1+ OK<br>";
} else {
    echo "❌ PHP 8.1+ necessário<br>";
}

// Teste 2: Extensões
echo "<h2>📋 Teste 2: Extensões PHP</h2>";
$extensions = ['pdo', 'pdo_mysql', 'json', 'fileinfo', 'gd'];
foreach ($extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "✅ $ext OK<br>";
    } else {
        echo "❌ $ext não encontrada<br>";
    }
}

// Teste 3: Conexão com Banco
echo "<h2>📋 Teste 3: Conexão com Banco</h2>";
try {
    require_once 'backend/config/db.php';
    $db = getDB();
    echo "✅ Conexão com banco OK<br>";
    
    // Testar query
    $stmt = $db->query("SELECT COUNT(*) as total FROM propriedades");
    $result = $stmt->fetch();
    echo "✅ Query de teste OK - Propriedades: " . $result['total'] . "<br>";
} catch (Exception $e) {
    echo "❌ Erro de conexão: " . $e->getMessage() . "<br>";
}

// Teste 4: Permissões
echo "<h2>📋 Teste 4: Permissões de Escrita</h2>";
$dirs = ['backend/assets/uploads', 'frontend/assets/uploads', 'backend/logs'];
foreach ($dirs as $dir) {
    if (is_writable($dir)) {
        echo "✅ $dir gravável<br>";
    } else {
        echo "❌ $dir não gravável<br>";
    }
}

// Teste 5: URLs
echo "<h2>📋 Teste 5: URLs de Teste</h2>";
$base_url = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
echo "Base URL: $base_url<br>";
echo "<a href='$base_url/frontend/index.html' target='_blank'>🏠 Frontend</a><br>";
echo "<a href='$base_url/backend/admin/login.php' target='_blank'>⚙️ Admin Panel</a><br>";

echo "<h2>🎉 Teste Concluído!</h2>";
echo "<p>Se todos os testes estão OK, seu sistema está funcionando!</p>";
?>
EOF

# Criar arquivo de versão específico para Hostinger
cat > "$TEMP_DIR/VERSION-HOSTINGER.txt" << EOF
Orange Lands USA - Versão Hostinger
Versão: 1.0.0-Hostinger
Data: $(date)
Build: $(date +%Y%m%d-%H%M%S)

Otimizações para Hostinger:
- Configuração de banco otimizada
- .htaccess específico para Hostinger
- Instalador web integrado
- Testes de funcionamento
- Documentação específica

Requisitos Hostinger:
- PHP 8.1+
- MySQL/MariaDB
- SSL (recomendado)
- Mod_rewrite habilitado

Funcionalidades:
- Sistema de Login com JWT
- Gerenciamento de Propriedades
- Gerenciamento de Usuários
- Upload de Imagens
- Páginas Dinâmicas
- Layout Responsivo
- Admin Panel
- API RESTful

Instalação:
1. Upload dos arquivos
2. Configurar banco de dados
3. Executar install-hostinger.php
4. Testar com test-hostinger.php
EOF

# Compactar tudo
echo "📦 Compactando pacote para Hostinger..."
cd "$TEMP_DIR"
zip -r "../$PACKAGE_NAME" . -x "*.DS_Store" "*.git*" "node_modules/*"
cd ..

# Limpar diretório temporário
rm -rf "$TEMP_DIR"

# Verificar se o arquivo foi criado
if [ -f "$PACKAGE_NAME" ]; then
    echo "✅ Pacote Hostinger criado com sucesso!"
    echo "📁 Arquivo: $PACKAGE_NAME"
    echo "📏 Tamanho: $(du -h "$PACKAGE_NAME" | cut -f1)"
    echo ""
    echo "🏠 Pronto para upload no Hostinger!"
    echo "📤 Faça upload do arquivo: $PACKAGE_NAME"
    echo ""
    echo "📋 Conteúdo específico para Hostinger:"
    echo "   🗄️  Configuração de banco otimizada"
    echo "   ⚙️  .htaccess específico para Hostinger"
    echo "   🧪 Instalador web integrado"
    echo "   📚 Documentação específica"
    echo "   🔧 Testes de funcionamento"
    echo ""
    echo "🎯 Para instalar no Hostinger:"
    echo "   1. Upload do arquivo ZIP"
    echo "   2. Extrair em public_html"
    echo "   3. Configurar banco de dados"
    echo "   4. Executar: install-hostinger.php?install=1"
    echo "   5. Testar: test-hostinger.php"
else
    echo "❌ Erro ao criar pacote Hostinger!"
    exit 1
fi
