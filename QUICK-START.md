# 🚀 Início Rápido - Orange Lands USA

## ⚡ Configuração em 5 Minutos

### 1. Pré-requisitos
- ✅ PHP 7.4+ instalado
- ✅ MySQL/MariaDB instalado e rodando
- ✅ Git instalado

### 2. Clone e Configuração
```bash
# Clone o projeto
git clone [URL_DO_REPOSITORIO]
cd orangelands-new

# Configure o banco de dados
cp backend/config/db.example.php backend/config/db.php
# Edite backend/config/db.php com suas credenciais

# Crie o banco de dados
mysql -u root -p
CREATE DATABASE imobiliaria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit

# Execute o script de criação
mysql -u root -p imobiliaria < backend/config/database.sql
```

### 3. Iniciar Desenvolvimento
```bash
# Torne o script executável
chmod +x start-development.sh

# Execute o script
./start-development.sh
```

### 4. Acessar o Sistema
- 🌐 **Frontend:** http://localhost:3000
- 🔧 **Backend:** http://localhost:8080
- 👨‍💼 **Admin:** http://localhost:8080/admin/painel.php
- 🧪 **Teste APIs:** http://localhost:8080/test-api.php

## 🎯 Funcionalidades Principais

### Para Usuários
- ✅ Visualizar terrenos disponíveis
- ✅ Mapa interativo com filtros
- ✅ Informações detalhadas de cada propriedade
- ✅ Sistema de contato integrado

### Para Administradores
- ✅ Painel administrativo completo
- ✅ Adicionar/editar/excluir propriedades
- ✅ Upload de imagens
- ✅ Gerenciamento em tempo real

## 🔧 Estrutura do Projeto

```
orangelands-new/
├── frontend/          # Interface do usuário
├── backend/           # Sistema backend + APIs
│   ├── admin/        # Painel administrativo
│   ├── api/          # APIs REST
│   └── config/       # Configurações
└── start-development.sh  # Script de inicialização
```

## 📱 APIs Disponíveis

| Endpoint | Método | Descrição |
|----------|--------|-----------|
| `/api/listar.php` | GET | Listar propriedades |
| `/api/adicionar.php` | POST | Adicionar propriedade |
| `/api/atualizar.php` | POST | Atualizar propriedade |
| `/api/buscar.php?id=X` | GET | Buscar por ID |
| `/api/deletar.php` | POST | Deletar propriedade |
| `/api/upload.php` | POST | Upload de imagem |

## 🚨 Solução de Problemas

### Erro de Conexão com Banco
```bash
# Verifique se MySQL está rodando
sudo service mysql status

# Teste a conexão
mysql -u root -p
```

### Erro de Permissões
```bash
# Ajuste permissões
chmod -R 755 backend/assets/uploads
chown -R www-data:www-data backend/assets/uploads
```

### Porta já em uso
```bash
# Encontre processos usando as portas
lsof -i :8080
lsof -i :3000

# Mate os processos
kill -9 [PID]
```

## 📚 Próximos Passos

1. **Personalizar Design**
   - Edite cores no `frontend/index.html`
   - Modifique classes Tailwind CSS
   - Ajuste tema do mapa

2. **Adicionar Propriedades**
   - Acesse o painel admin
   - Use o formulário de adição
   - Faça upload de imagens

3. **Configurar Produção**
   - Configure servidor Apache/Nginx
   - Ajuste configurações de segurança
   - Configure SSL/HTTPS

## 🆘 Suporte

- 📖 **Documentação completa:** README.md
- 🧪 **Teste das APIs:** http://localhost:8080/test-api.php
- 📧 **Email:** [email@orangelands.com]

---

**🎉 Parabéns! Seu sistema Orange Lands USA está funcionando!**
