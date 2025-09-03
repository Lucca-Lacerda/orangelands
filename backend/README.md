# 🚀 Orange Lands USA - Backend PHP + MySQL

## 📋 Descrição
Backend completo em PHP + MySQL para gerenciar propriedades da Orange Lands USA. Sistema CRUD completo com API REST e painel administrativo.

## 🛠️ Tecnologias
- **Backend:** PHP 8.1+
- **Banco de Dados:** MySQL 8.0+
- **Frontend Admin:** HTML, CSS (Bootstrap 5), JavaScript
- **Arquitetura:** API REST com respostas JSON
- **Segurança:** Prepared Statements, Validação de Inputs, Headers de Segurança

## 📁 Estrutura do Projeto
```
backend/
├── config/                 # Configurações
│   ├── db.php            # Conexão com banco de dados
│   └── database.sql      # Script de criação do banco
├── api/                   # APIs REST
│   ├── listar.php        # GET - Listar todas as propriedades
│   ├── adicionar.php     # POST - Adicionar nova propriedade
│   ├── atualizar.php     # POST - Atualizar propriedade
│   ├── deletar.php       # POST - Deletar propriedade
│   └── buscar.php        # GET - Buscar propriedade por ID
├── admin/                 # Painel administrativo
│   └── painel.php        # Interface de gerenciamento
├── assets/                # Arquivos estáticos
│   └── uploads/          # Imagens enviadas
├── index.php             # Página principal do backend
├── .htaccess             # Configurações do Apache
└── README.md             # Este arquivo
```

## 🚀 Instalação

### Pré-requisitos
- **PHP 8.1+** com extensões:
  - `mysqli` (para conexão MySQL)
  - `json` (para APIs JSON)
  - `mbstring` (para manipulação de strings)
- **MySQL 8.0+** ou **MariaDB 10.5+**
- **Servidor Web:** Apache ou Nginx
- **Composer** (opcional, para dependências)

### Passos de Instalação

#### 1. **Configurar Banco de Dados**
```bash
# Acessar MySQL
mysql -u root -p

# Executar script SQL
source backend/config/database.sql
```

#### 2. **Configurar Conexão**
Editar `backend/config/db.php`:
```php
define('DB_HOST', 'localhost');        // Host do MySQL
define('DB_NAME', 'imobiliaria');      // Nome do banco
define('DB_USER', 'root');            // Usuário MySQL
define('DB_PASS', 'sua_senha');       // Senha MySQL
```

#### 3. **Configurar Servidor Web**
```bash
# Apache (recomendado)
sudo a2enmod rewrite
sudo systemctl restart apache2

# Nginx
# Configurar arquivo de configuração para incluir .htaccess
```

#### 4. **Definir Permissões**
```bash
chmod 755 backend/assets/uploads/
chmod 644 backend/.htaccess
```

## 🔐 Configuração do Banco

### Tabela `propriedades`
```sql
CREATE TABLE `propriedades` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `titulo` VARCHAR(255) NOT NULL,
    `endereco` VARCHAR(500) NOT NULL,
    `acres` DECIMAL(10,2) NOT NULL,
    `parcel` VARCHAR(100) NOT NULL,
    `preco` DECIMAL(12,2) NOT NULL,
    `descricao` TEXT NOT NULL,
    `imagem_url` VARCHAR(500) DEFAULT NULL,
    `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `atualizado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_titulo` (`titulo`),
    INDEX `idx_endereco` (`endereco`),
    INDEX `idx_preco` (`preco`),
    INDEX `idx_criado_em` (`criado_em`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Dados de Exemplo
O script `database.sql` inclui 9 propriedades de exemplo baseadas no frontend existente.

## 🌐 APIs REST

### **1. Listar Propriedades**
```http
GET /api/listar.php
```

**Resposta:**
```json
{
  "success": true,
  "message": "Propriedades listadas com sucesso",
  "data": {
    "total": 9,
    "propriedades": [
      {
        "id": 1,
        "titulo": "324 Sandpiper St",
        "endereco": "324 Sandpiper St, Lake Placid, Flórida 33852",
        "acres": 0.5,
        "parcel": "C-20-36-30-140-0180-0170",
        "preco": 15500.0,
        "descricao": "Excelente terreno...",
        "imagem_url": "assets/terreno1.jpeg",
        "preco_formatado": "$15,500",
        "acres_formatado": "0.5 acres",
        "slug": "324-sandpiper-st"
      }
    ]
  },
  "timestamp": "2024-01-01 12:00:00"
}
```

### **2. Adicionar Propriedade**
```http
POST /api/adicionar.php
Content-Type: application/json

{
  "titulo": "Nova Propriedade",
  "endereco": "123 Main St, Orlando, FL 32801",
  "acres": 0.75,
  "parcel": "C-20-36-30-140-0180-0190",
  "preco": 25000.00,
  "descricao": "Excelente terreno residencial...",
  "imagem_url": "assets/terreno11.jpeg"
}
```

### **3. Atualizar Propriedade**
```http
POST /api/atualizar.php
Content-Type: application/json

{
  "id": 1,
  "titulo": "Propriedade Atualizada",
  "endereco": "123 Main St, Orlando, FL 32801",
  "acres": 0.80,
  "parcel": "C-20-36-30-140-0180-0190",
  "preco": 28000.00,
  "descricao": "Descrição atualizada...",
  "imagem_url": "assets/terreno11.jpeg"
}
```

### **4. Deletar Propriedade**
```http
POST /api/deletar.php
Content-Type: application/json

{
  "id": 1
}
```

### **5. Buscar Propriedade**
```http
GET /api/buscar.php?id=1
```

## 🎛️ Painel Administrativo

### Acesso
```
http://seudominio.com/backend/admin/painel.php
```

### Funcionalidades
- ✅ **Dashboard** com estatísticas
- ✅ **Listagem** de todas as propriedades
- ✅ **Adicionar** novas propriedades
- ✅ **Editar** propriedades existentes
- ✅ **Excluir** propriedades com confirmação
- ✅ **Busca** e filtros
- ✅ **Interface responsiva** com Bootstrap 5

### Características
- **Design moderno** com tema Orange Lands
- **Validação em tempo real** dos formulários
- **Feedback visual** para todas as operações
- **Confirmações** para ações destrutivas
- **Responsivo** para todos os dispositivos

## 🔒 Segurança

### Medidas Implementadas
- **Prepared Statements** para prevenir SQL Injection
- **Validação de Inputs** com sanitização
- **Headers de Segurança** (XSS, Clickjacking, etc.)
- **Validação de Tipos** para campos numéricos
- **Verificação de Duplicatas** para títulos
- **Logs de Erro** para auditoria

### Configurações de Segurança
- **HTTPS** recomendado para produção
- **Cookies seguros** para sessões
- **Upload de arquivos** restrito
- **Rate limiting** (configurável)

## 🚀 Deploy

### Produção
1. **Configurar HTTPS** com certificado SSL
2. **Definir variáveis de ambiente** para credenciais
3. **Configurar backup automático** do banco
4. **Monitorar logs** de erro e acesso
5. **Configurar CDN** para assets estáticos

### Desenvolvimento
```bash
# Servidor PHP embutido
cd backend
php -S localhost:8080

# Acessar: http://localhost:8080
```

## 🔧 Configurações

### PHP
```ini
; php.ini
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 300
memory_limit = 256M
```

### Apache (.htaccess)
- **Rewrite Engine** habilitado
- **Headers de segurança** configurados
- **Compressão GZIP** ativada
- **Cache de assets** configurado

## 🐛 Troubleshooting

### Problemas Comuns

#### **1. Erro de Conexão MySQL**
```bash
# Verificar se MySQL está rodando
sudo systemctl status mysql

# Verificar credenciais em config/db.php
# Testar conexão manual
mysql -u root -p
```

#### **2. Erro de Permissão**
```bash
# Verificar permissões dos diretórios
ls -la backend/assets/uploads/
chmod 755 backend/assets/uploads/
```

#### **3. Erro de Upload**
```bash
# Verificar configurações PHP
php -i | grep upload
# Ajustar php.ini se necessário
```

#### **4. API não retorna JSON**
```bash
# Verificar se Content-Type está correto
# Verificar se não há erros PHP
# Verificar logs do servidor
```

## 📊 Monitoramento

### Logs
- **Erros PHP:** `error_log()` configurado
- **Acesso Apache:** logs padrão do servidor
- **Banco de Dados:** logs do MySQL

### Métricas
- **Total de propriedades**
- **Valor total do portfólio**
- **Total de acres**
- **Última atualização**

## 🔄 Integração com Frontend

### Dados Compatíveis
O backend retorna dados no mesmo formato usado pelo frontend:
- **Slugs** gerados automaticamente
- **Preços formatados** ($15,500)
- **Acres formatados** (0.5 acres)
- **URLs de imagem** compatíveis

### Uso no Frontend
```javascript
// Exemplo de integração
fetch('/backend/api/listar.php')
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      // Renderizar propriedades
      renderizarPropriedades(data.data.propriedades);
    }
  });
```

## 📈 Roadmap

### Versões Futuras
- [ ] **Sistema de usuários** com autenticação
- [ ] **Upload de imagens** com redimensionamento
- [ ] **API de busca** avançada
- [ ] **Cache Redis** para performance
- [ ] **Webhooks** para integrações
- [ ] **Relatórios** e analytics
- [ ] **Backup automático** do banco
- [ ] **Logs estruturados** (JSON)

## 🤝 Contribuindo

1. **Fork** o projeto
2. **Crie** uma branch para sua feature
3. **Commit** suas mudanças
4. **Push** para a branch
5. **Abra** um Pull Request

## 📄 Licença

Este projeto é de uso interno da Orange Lands USA.

## 📞 Suporte

### Desenvolvimento
- **Issues:** Abra uma issue no repositório
- **Documentação:** Consulte este README
- **Logs:** Verifique logs do servidor e PHP

### Produção
- **Monitoramento:** Configure alertas para erros
- **Backup:** Configure backup automático do banco
- **Segurança:** Mantenha PHP e MySQL atualizados

---

**Desenvolvido com ❤️ para Orange Lands USA**

### 🔗 Links Úteis
- **Backend:** `http://seudominio.com/backend/`
- **Painel Admin:** `http://seudominio.com/backend/admin/painel.php`
- **API Docs:** `http://seudominio.com/backend/`
- **Frontend:** `http://seudominio.com/frontend/`


