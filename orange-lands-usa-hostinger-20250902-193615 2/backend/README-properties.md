# Sistema Dinâmico de Propriedades - Orange Lands USA

## 🎯 **Visão Geral**

O sistema agora usa **APENAS UM ARQUIVO** (`property.php`) para servir todas as páginas de propriedades, tornando-o completamente dinâmico e baseado no banco de dados.

## 🔄 **Como Funciona**

### **1. URLs Amigáveis**
```
http://localhost:8000/properties/lot-10.html
http://localhost:8000/properties/324-sandpiper-st.html
http://localhost:8000/properties/123-roebuck-st.html
```

### **2. Redirecionamento Automático**
O sistema redireciona automaticamente para:
```
http://localhost:8000/property.php?id=10
http://localhost:8000/property.php?id=1
http://localhost:8000/property.php?id=2
```

### **3. Busca Dinâmica**
- **Por ID:** `property.php?id=10`
- **Por Slug:** `property.php?slug=lot-10`

## 🗄️ **Estrutura do Banco de Dados**

### **Tabela `propriedades`:**
```sql
CREATE TABLE propriedades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    endereco VARCHAR(300),
    acres DECIMAL(10,2),
    parcel VARCHAR(100),
    preco DECIMAL(10,2),
    descricao TEXT,
    imagem_url VARCHAR(255),
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

## 🚀 **Vantagens do Sistema Dinâmico**

### **✅ Benefícios:**
1. **Manutenção Centralizada** - Apenas um arquivo para atualizar
2. **Dados Sempre Atualizados** - Informações vêm direto do banco
3. **SEO Dinâmico** - Títulos e descrições baseados nos dados reais
4. **Escalabilidade** - Adicionar novas propriedades sem criar arquivos
5. **Consistência** - Todas as páginas seguem o mesmo padrão
6. **Performance** - Sem arquivos estáticos desnecessários

### **🔧 Funcionalidades Automáticas:**
- **Cálculo de Preços** - Desconto de 6% e financiamento
- **Geocoding Inteligente** - Mapa baseado no endereço
- **WhatsApp Personalizado** - Links com informações da propriedade
- **Responsividade** - Layout adaptativo para todos os dispositivos

## 📱 **Como Usar**

### **1. Acessar Propriedade por ID:**
```
http://localhost:8000/property.php?id=10
```

### **2. Acessar Propriedade por Slug:**
```
http://localhost:8000/property.php?slug=lot-10
```

### **3. URLs Amigáveis (Recomendado):**
```
http://localhost:8000/properties/lot-10.html
```

## 🎨 **Personalização**

### **Modificar Layout:**
- Edite apenas `backend/property.php`
- Todas as propriedades herdam as mudanças automaticamente

### **Adicionar Campos:**
1. Adicione coluna no banco de dados
2. Atualize `property.php` para usar o novo campo
3. Todas as propriedades mostram o novo campo

### **Modificar Estilo:**
- CSS está centralizado no arquivo
- Mudanças aplicam-se a todas as propriedades

## 🔍 **Mapeamento de URLs**

| **URL Amigável** | **ID da Propriedade** | **Título** |
|------------------|------------------------|------------|
| `/properties/lot-10.html` | 10 | Lot 10 |
| `/properties/324-sandpiper-st.html` | 1 | 324 Sandpiper St |
| `/properties/123-roebuck-st.html` | 2 | 123 Roebuck St |
| `/properties/408-mourning-dove-rd.html` | 3 | 408 Mourning Dove Rd |
| `/properties/5142-pueblo-ave.html` | 4 | 5142 Pueblo Ave |
| `/properties/adrian-ave-interlachen.html` | 5 | Adrian Ave, Interlachen |
| `/properties/caribbean-st-interlachen.html` | 6 | Caribbean St, Interlachen |
| `/properties/delta-ct-interlachen.html` | 7 | Delta Ct, Interlachen |
| `/properties/easy-ln.html` | 8 | Easy Ln |
| `/properties/lake-lucy-cir-interlachen.html` | 9 | Lake Lucy Cir, Interlachen |

## 🛠️ **Manutenção**

### **Adicionar Nova Propriedade:**
1. Inserir no banco de dados
2. Adicionar mapeamento no `router.php` (opcional)
3. **Pronto!** A página funciona automaticamente

### **Modificar Propriedade Existente:**
1. Atualizar no banco de dados
2. **Pronto!** A página mostra as mudanças automaticamente

### **Remover Propriedade:**
1. Deletar do banco de dados
2. **Pronto!** A página retorna 404 automaticamente

## 🎯 **Resultado Final**

**ANTES:** 10 arquivos HTML estáticos separados
**AGORA:** 1 arquivo PHP dinâmico que serve todas as propriedades

**Sistema 100% dinâmico, escalável e fácil de manter!** 🚀
