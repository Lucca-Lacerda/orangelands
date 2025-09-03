# 🍊 Orange Lands USA - Website de Terrenos na Flórida

## 📋 Descrição do Projeto

O Orange Lands USA é um website completo para venda de terrenos na Flórida, com sistema de backend em PHP para gerenciamento de propriedades e frontend responsivo com mapa interativo.

## 🏗️ Arquitetura do Sistema

### Frontend
- **HTML5 + CSS3 + JavaScript** com Tailwind CSS
- **Mapa interativo** usando Leaflet.js
- **Design responsivo** para todos os dispositivos
- **Sistema de filtros** por região
- **Páginas individuais** para cada propriedade

### Backend
- **PHP 7.4+** com arquitetura REST
- **MySQL/MariaDB** para persistência de dados
- **APIs RESTful** para CRUD de propriedades
- **Sistema de upload** de imagens
- **Painel administrativo** completo

## 🚀 Funcionalidades

### Para Usuários Finais
- ✅ Visualização de terrenos disponíveis
- ✅ Mapa interativo com localização das propriedades
- ✅ Filtros por região (Interlachen, Sebring, etc.)
- ✅ Informações detalhadas de cada propriedade
- ✅ Sistema de contato integrado
- ✅ Design responsivo para mobile

### Para Administradores
- ✅ Painel administrativo completo
- ✅ Adicionar novas propriedades
- ✅ Editar propriedades existentes
- ✅ Excluir propriedades
- ✅ Upload de imagens
- ✅ Gerenciamento de dados em tempo real

## 📁 Estrutura do Projeto

```
orangelands-new/
├── frontend/                 # Interface do usuário
│   ├── assets/              # Imagens e recursos
│   ├── properties/          # Páginas individuais das propriedades
│   ├── index.html           # Página principal
│   └── server.js            # Servidor de desenvolvimento
├── backend/                  # Sistema backend
│   ├── admin/               # Painel administrativo
│   │   └── painel.php      # Interface de administração
│   ├── api/                 # APIs REST
│   │   ├── listar.php      # Listar propriedades
│   │   ├── adicionar.php   # Adicionar propriedade
│   │   ├── atualizar.php   # Atualizar propriedade
│   │   ├── buscar.php      # Buscar propriedade
│   │   ├── deletar.php     # Deletar propriedade
│   │   └── upload.php      # Upload de imagens
│   ├── config/              # Configurações
│   │   ├── db.php          # Conexão com banco
│   │   └── database.sql    # Script do banco
│   ├── assets/              # Arquivos do backend
│   │   └── uploads/        # Imagens enviadas
│   └── .htaccess           # Configurações Apache
└── README.md                # Esta documentação
```

## 🛠️ Tecnologias Utilizadas

### Frontend
- **HTML5** - Estrutura semântica
- **CSS3** - Estilização avançada
- **Tailwind CSS** - Framework CSS utilitário
- **JavaScript ES6+** - Lógica da aplicação
- **Leaflet.js** - Biblioteca de mapas
- **Bootstrap 5** - Componentes UI (painel admin)

### Backend
- **PHP 7.4+** - Linguagem do servidor
- **MySQL/MariaDB** - Banco de dados
- **MySQLi** - Driver de conexão
- **Apache** - Servidor web

## 📦 Instalação e Configuração

### Pré-requisitos
- PHP 7.4 ou superior
- MySQL 5.7 ou MariaDB 10.2+
- Apache com mod_rewrite habilitado
- Extensões PHP: mysqli, gd, fileinfo

### Passo a Passo

1. **Clone o repositório**
   ```bash
   git clone [url-do-repositorio]
   cd orangelands-new
   ```

2. **Configure o banco de dados**
   ```bash
   # Acesse o MySQL
   mysql -u root -p
   
   # Execute o script de criação
   source backend/config/database.sql
   ```

3. **Configure as credenciais do banco**
   ```php
   # Edite backend/config/db.php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'seu_usuario');
   define('DB_PASS', 'sua_senha');
   define('DB_NAME', 'imobiliaria');
   ```

4. **Configure o servidor web**
   - Aponte o DocumentRoot para a pasta do projeto
   - Certifique-se que o mod_rewrite está habilitado
   - Verifique as permissões das pastas

5. **Teste a instalação**
   - Acesse: `http://localhost/backend/test-api.php`
   - Verifique se todas as APIs estão funcionando

## 🔧 Configuração do Ambiente

### Desenvolvimento Local
```bash
# Iniciar servidor PHP embutido
cd backend
php -S localhost:8080

# Em outro terminal, iniciar frontend
cd frontend
php -S localhost:3000
```

### Produção
- Configure um servidor Apache/Nginx
- Ajuste as configurações de segurança
- Configure SSL/HTTPS
- Otimize as configurações PHP

## 📡 APIs Disponíveis

### Base URL
```
http://localhost:8080/api/
```

### Endpoints

| Método | Endpoint | Descrição | Parâmetros |
|--------|----------|-----------|------------|
| GET | `/listar.php` | Listar todas as propriedades | - |
| POST | `/adicionar.php` | Adicionar nova propriedade | JSON com dados |
| POST | `/atualizar.php` | Atualizar propriedade | JSON com ID + dados |
| GET | `/buscar.php?id=X` | Buscar propriedade por ID | id (query) |
| POST | `/deletar.php` | Deletar propriedade | JSON com ID |
| POST | `/upload.php` | Upload de imagem | FormData com arquivo |

### Exemplo de Uso

```javascript
// Listar propriedades
const response = await fetch('http://localhost:8080/api/listar.php');
const data = await response.json();

// Adicionar propriedade
const novaPropriedade = {
    titulo: "Novo Terreno",
    endereco: "123 Main St, Orlando, FL",
    acres: 0.5,
    parcel: "123-45-67-890",
    preco: 25000,
    descricao: "Excelente terreno..."
};

const response = await fetch('http://localhost:8080/api/adicionar.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(novaPropriedade)
});
```

## 🎨 Personalização

### Cores e Estilo
- Edite as variáveis CSS no arquivo `frontend/index.html`
- Modifique as classes Tailwind CSS
- Ajuste o tema do mapa no JavaScript

### Conteúdo
- Adicione novas propriedades via painel admin
- Modifique textos e descrições
- Atualize informações de contato

### Funcionalidades
- Adicione novos filtros no mapa
- Implemente sistema de favoritos
- Crie sistema de notificações

## 🔒 Segurança

### Implementado
- ✅ Validação de entrada de dados
- ✅ Prepared statements para SQL
- ✅ Sanitização de dados
- ✅ Validação de tipos de arquivo
- ✅ Limite de tamanho de upload
- ✅ Headers CORS configurados

### Recomendações para Produção
- 🔒 Implementar autenticação JWT
- 🔒 Rate limiting nas APIs
- 🔒 Logs de auditoria
- 🔒 Backup automático do banco
- 🔒 Monitoramento de performance

## 🧪 Testes

### Teste das APIs
Acesse: `http://localhost:8080/test-api.php`

### Teste do Frontend
Acesse: `http://localhost:3000`

### Teste do Painel Admin
Acesse: `http://localhost:8080/admin/painel.php`

## 🚀 Deploy

### Checklist de Produção
- [ ] Configurar servidor web (Apache/Nginx)
- [ ] Configurar SSL/HTTPS
- [ ] Otimizar configurações PHP
- [ ] Configurar backup automático
- [ ] Implementar monitoramento
- [ ] Configurar CDN para imagens
- [ ] Testar todas as funcionalidades

### Comandos Úteis
```bash
# Backup do banco
mysqldump -u usuario -p imobiliaria > backup.sql

# Verificar logs
tail -f /var/log/apache2/error.log

# Verificar permissões
chmod -R 755 /var/www/orangelands
chown -R www-data:www-data /var/www/orangelands
```

## 📊 Monitoramento

### Métricas Importantes
- Tempo de resposta das APIs
- Uso de memória e CPU
- Espaço em disco (uploads)
- Número de propriedades ativas
- Acessos ao painel admin

### Logs
- Erros de PHP: `/var/log/php_errors.log`
- Acesso Apache: `/var/log/apache2/access.log`
- Erros Apache: `/var/log/apache2/error.log`

## 🤝 Contribuição

### Como Contribuir
1. Fork o projeto
2. Crie uma branch para sua feature
3. Commit suas mudanças
4. Push para a branch
5. Abra um Pull Request

### Padrões de Código
- Use PSR-12 para PHP
- Comente funções complexas
- Mantenha consistência no JavaScript
- Teste suas mudanças

## 📝 Licença

Este projeto é proprietário da Orange Lands USA.

## 📞 Suporte

Para suporte técnico ou dúvidas:
- Email: [email@orangelands.com]
- Telefone: [+1 (XXX) XXX-XXXX]
- Website: [www.orangelands.com]

## 🔄 Changelog

### Versão 2.0.0
- ✅ Sistema backend completo em PHP
- ✅ APIs REST para gerenciamento
- ✅ Painel administrativo
- ✅ Upload de imagens
- ✅ Banco de dados MySQL
- ✅ Sistema de filtros no mapa
- ✅ Design responsivo completo

### Versão 1.0.0
- ✅ Frontend básico
- ✅ Mapa estático
- ✅ Lista de propriedades

---

**Desenvolvido com ❤️ para Orange Lands USA**
