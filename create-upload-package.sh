#!/bin/bash

# Script para criar pacote completo do projeto Orange Lands USA
# Data: $(date)

echo "🚀 Criando pacote completo do projeto Orange Lands USA..."

# Nome do arquivo de saída
PACKAGE_NAME="orange-lands-usa-complete-$(date +%Y%m%d-%H%M%S).zip"

# Diretório temporário
TEMP_DIR="temp-upload-package"

# Criar diretório temporário
mkdir -p "$TEMP_DIR"

echo "📁 Copiando arquivos do projeto..."

# Copiar estrutura principal
cp -r frontend "$TEMP_DIR/"
cp -r backend "$TEMP_DIR/"

# Copiar arquivos de configuração
cp .htaccess "$TEMP_DIR/" 2>/dev/null || echo "⚠️  .htaccess não encontrado"
cp DEPLOY-GUIDE.md "$TEMP_DIR/" 2>/dev/null || echo "⚠️  DEPLOY-GUIDE.md não encontrado"
cp deploy-production.sh "$TEMP_DIR/" 2>/dev/null || echo "⚠️  deploy-production.sh não encontrado"

# Copiar scripts de instalação
cp install.sh "$TEMP_DIR/" 2>/dev/null || echo "⚠️  install.sh não encontrado"
cp start-server.sh "$TEMP_DIR/" 2>/dev/null || echo "⚠️  start-server.sh não encontrado"

# Copiar arquivos de banco de dados
cp database.sql "$TEMP_DIR/" 2>/dev/null || echo "⚠️  database.sql não encontrado"

# Criar arquivo README para o pacote
cat > "$TEMP_DIR/README-UPLOAD.md" << 'EOF'
# 🏠 Orange Lands USA - Projeto Completo

## 📋 Conteúdo do Pacote

Este pacote contém o projeto completo do Orange Lands USA, incluindo:

### 🎨 Frontend
- **Páginas principais:** `index.html`, `property.php`
- **Páginas de propriedades:** `properties/*.html`
- **Assets:** `assets/` (imagens, CSS, JS)
- **Layout responsivo** com Tailwind CSS

### ⚙️ Backend
- **APIs:** `api/` (autenticação, propriedades, usuários)
- **Admin Panel:** `admin/` (dashboard, gerenciamento)
- **Configurações:** `config/` (banco de dados, roles)
- **Templates:** `template-property-exact.html`

### 🗄️ Banco de Dados
- **Schema:** `database.sql`
- **Configuração:** `config/db.php`

### 🚀 Deploy
- **Scripts:** `deploy-production.sh`, `install.sh`
- **Configuração:** `.htaccess`
- **Guia:** `DEPLOY-GUIDE.md`

## 🛠️ Instalação

1. **Extrair arquivos** no servidor
2. **Configurar banco de dados** (MySQL/MariaDB)
3. **Executar:** `bash install.sh`
4. **Iniciar servidor:** `bash start-server.sh`

## 📱 Funcionalidades

- ✅ **Sistema de Login** com JWT e roles
- ✅ **Gerenciamento de Propriedades** (CRUD completo)
- ✅ **Gerenciamento de Usuários** (Admin, Editor, Viewer)
- ✅ **Páginas de Descrição** dinâmicas
- ✅ **Upload de Imagens** para propriedades
- ✅ **Layout Responsivo** e moderno
- ✅ **Sistema de Permissões** baseado em roles
- ✅ **Deploy Automatizado** para produção

## 🎯 Tecnologias

- **Backend:** PHP 8.1+, MySQL/MariaDB
- **Frontend:** HTML5, CSS3, JavaScript, Tailwind CSS
- **APIs:** RESTful com JSON
- **Autenticação:** JWT com roles
- **Deploy:** Apache/Nginx, SSL

## 📞 Suporte

Para suporte técnico, consulte o `DEPLOY-GUIDE.md` ou entre em contato.

---
**Orange Lands USA** - Especialistas em terrenos na Flórida
EOF

# Criar arquivo de versão
cat > "$TEMP_DIR/VERSION.txt" << EOF
Orange Lands USA - Projeto Completo
Versão: 1.0.0
Data: $(date)
Build: $(date +%Y%m%d-%H%M%S)

Funcionalidades:
- Sistema de Login com JWT e roles
- Gerenciamento completo de propriedades
- Gerenciamento de usuários
- Páginas de descrição dinâmicas
- Upload de imagens
- Layout responsivo
- Sistema de permissões
- Deploy automatizado

Tecnologias:
- PHP 8.1+
- MySQL/MariaDB 8.0+
- HTML5, CSS3, JavaScript
- Tailwind CSS
- RESTful APIs
- JWT Authentication
EOF

# Criar arquivo de checksum
echo "🔍 Calculando checksums..."
find "$TEMP_DIR" -type f -name "*.php" -o -name "*.html" -o -name "*.css" -o -name "*.js" -o -name "*.sql" | while read file; do
    echo "$(md5sum "$file" | cut -d' ' -f1) $(basename "$file")" >> "$TEMP_DIR/checksums.txt"
done

# Criar arquivo de estrutura
echo "📊 Gerando estrutura do projeto..."
tree "$TEMP_DIR" -I 'node_modules|.git' > "$TEMP_DIR/PROJECT-STRUCTURE.txt" 2>/dev/null || find "$TEMP_DIR" -type f | sort > "$TEMP_DIR/PROJECT-STRUCTURE.txt"

# Compactar tudo
echo "📦 Compactando projeto..."
cd "$TEMP_DIR"
zip -r "../$PACKAGE_NAME" . -x "*.DS_Store" "*.git*" "node_modules/*"
cd ..

# Limpar diretório temporário
rm -rf "$TEMP_DIR"

# Verificar se o arquivo foi criado
if [ -f "$PACKAGE_NAME" ]; then
    echo "✅ Pacote criado com sucesso!"
    echo "📁 Arquivo: $PACKAGE_NAME"
    echo "📏 Tamanho: $(du -h "$PACKAGE_NAME" | cut -f1)"
    echo ""
    echo "🚀 Pronto para upload!"
    echo "📤 Você pode fazer upload do arquivo: $PACKAGE_NAME"
    echo ""
    echo "📋 Conteúdo do pacote:"
    echo "   🎨 Frontend completo"
    echo "   ⚙️  Backend completo"
    echo "   🗄️  Banco de dados"
    echo "   🚀 Scripts de deploy"
    echo "   📚 Documentação"
    echo ""
    echo "🎯 Para instalar:"
    echo "   1. Extrair o arquivo ZIP"
    echo "   2. Executar: bash install.sh"
    echo "   3. Executar: bash start-server.sh"
else
    echo "❌ Erro ao criar pacote!"
    exit 1
fi
