-- =====================================================
-- Script de Criação do Banco de Dados
-- Orange Lands USA - Backend
-- =====================================================

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS `imobiliaria` 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Usar o banco criado
USE `imobiliaria`;

-- =====================================================
-- TABELA DE USUÁRIOS
-- =====================================================
CREATE TABLE IF NOT EXISTS `usuarios` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `nome` VARCHAR(255) NOT NULL COMMENT 'Nome completo do usuário',
    `email` VARCHAR(255) NOT NULL COMMENT 'Email único do usuário',
    `senha` VARCHAR(255) NOT NULL COMMENT 'Hash da senha',
    `tipo` ENUM('admin', 'editor', 'viewer') NOT NULL DEFAULT 'viewer' COMMENT 'Tipo de usuário',
    `status` ENUM('ativo', 'bloqueado', 'inativo') NOT NULL DEFAULT 'ativo' COMMENT 'Status do usuário',
    `ultimo_login` TIMESTAMP NULL COMMENT 'Data do último login',
    `ip_ultimo_login` VARCHAR(45) NULL COMMENT 'IP do último login',
    `isDeleted` BOOLEAN NOT NULL DEFAULT FALSE COMMENT 'Flag de exclusão lógica',
    `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Data de criação',
    `atualizado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Data de atualização',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_email` (`email`),
    INDEX `idx_tipo` (`tipo`),
    INDEX `idx_status` (`status`),
    INDEX `idx_isDeleted` (`isDeleted`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabela de usuários do sistema';

-- =====================================================
-- TABELA DE SESSÕES/JWT TOKENS
-- =====================================================
CREATE TABLE IF NOT EXISTS `sessoes` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `usuario_id` INT(11) NOT NULL COMMENT 'ID do usuário',
    `token` VARCHAR(500) NOT NULL COMMENT 'Token JWT',
    `refresh_token` VARCHAR(500) NULL COMMENT 'Refresh token',
    `ip_address` VARCHAR(45) NOT NULL COMMENT 'IP da sessão',
    `user_agent` TEXT NULL COMMENT 'User agent do navegador',
    `expira_em` TIMESTAMP NOT NULL COMMENT 'Data de expiração do token',
    `refresh_expira_em` TIMESTAMP NULL COMMENT 'Data de expiração do refresh token',
    `status` ENUM('ativo', 'revogado', 'expirado') NOT NULL DEFAULT 'ativo' COMMENT 'Status da sessão',
    `isDeleted` BOOLEAN NOT NULL DEFAULT FALSE COMMENT 'Flag de exclusão lógica',
    `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Data de criação',
    `atualizado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Data de atualização',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_token` (`token`),
    INDEX `idx_usuario_id` (`usuario_id`),
    INDEX `idx_expira_em` (`expira_em`),
    INDEX `idx_status` (`status`),
    INDEX `idx_isDeleted` (`isDeleted`),
    FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabela de sessões e tokens JWT';

-- =====================================================
-- TABELA DE PROPRIEDADES (ATUALIZADA)
-- =====================================================
CREATE TABLE IF NOT EXISTS `propriedades` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `titulo` VARCHAR(255) NOT NULL COMMENT 'Título da propriedade',
    `endereco` VARCHAR(500) NOT NULL COMMENT 'Endereço completo',
    `acres` DECIMAL(10,2) NOT NULL COMMENT 'Área em acres',
    `parcel` VARCHAR(100) NOT NULL COMMENT 'Número do parcel',
    `preco` DECIMAL(12,2) NOT NULL COMMENT 'Preço em dólares',
    `descricao` TEXT NOT NULL COMMENT 'Descrição detalhada',
    `imagem_url` VARCHAR(500) DEFAULT NULL COMMENT 'URL da imagem principal',
    `isDeleted` BOOLEAN NOT NULL DEFAULT FALSE COMMENT 'Flag de exclusão lógica',
    `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Data de criação',
    `atualizado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Data de atualização',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_parcel` (`parcel`),
    INDEX `idx_titulo` (`titulo`),
    INDEX `idx_endereco` (`endereco`),
    INDEX `idx_preco` (`preco`),
    INDEX `idx_acres` (`acres`),
    INDEX `idx_isDeleted` (`isDeleted`),
    INDEX `idx_criado_em` (`criado_em`),
    INDEX `idx_atualizado_em` (`atualizado_em`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabela de propriedades da Orange Lands USA';

-- =====================================================
-- TABELA DE BLOGS
-- =====================================================
CREATE TABLE IF NOT EXISTS `blogs` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `titulo` VARCHAR(255) NOT NULL COMMENT 'Título do post do blog',
    `slug` VARCHAR(255) NOT NULL COMMENT 'Slug para URL amigável',
    `conteudo` LONGTEXT NOT NULL COMMENT 'Conteúdo do post',
    `resumo` TEXT NULL COMMENT 'Resumo do post',
    `imagem_capa` VARCHAR(500) NULL COMMENT 'URL da imagem de capa',
    `meta_title` VARCHAR(255) NULL COMMENT 'Meta tag title para SEO',
    `meta_description` VARCHAR(500) NULL COMMENT 'Meta tag description para SEO',
    `meta_keywords` VARCHAR(500) NULL COMMENT 'Meta tag keywords para SEO',
    `status` ENUM('rascunho', 'publicado', 'arquivado') NOT NULL DEFAULT 'rascunho' COMMENT 'Status do post',
    `autor_id` INT(11) NOT NULL COMMENT 'ID do autor do post',
    `visualizacoes` INT(11) DEFAULT 0 COMMENT 'Número de visualizações',
    `isDeleted` BOOLEAN NOT NULL DEFAULT FALSE COMMENT 'Flag de exclusão lógica',
    `publicado_em` TIMESTAMP NULL COMMENT 'Data de publicação',
    `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Data de criação',
    `atualizado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Data de atualização',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_slug` (`slug`),
    INDEX `idx_titulo` (`titulo`),
    INDEX `idx_status` (`status`),
    INDEX `idx_autor_id` (`autor_id`),
    INDEX `idx_publicado_em` (`publicado_em`),
    INDEX `idx_isDeleted` (`isDeleted`),
    FOREIGN KEY (`autor_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabela de posts do blog';

-- =====================================================
-- TABELA DE ARQUIVOS DO BLOG
-- =====================================================
CREATE TABLE IF NOT EXISTS `blog_arquivos` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `blog_id` INT(11) NOT NULL COMMENT 'ID do post do blog',
    `nome_arquivo` VARCHAR(255) NOT NULL COMMENT 'Nome original do arquivo',
    `caminho_arquivo` VARCHAR(500) NOT NULL COMMENT 'Caminho do arquivo no servidor',
    `tipo_arquivo` VARCHAR(100) NOT NULL COMMENT 'Tipo/MIME do arquivo',
    `tamanho` INT(11) NOT NULL COMMENT 'Tamanho do arquivo em bytes',
    `descricao` VARCHAR(500) NULL COMMENT 'Descrição do arquivo',
    `isDeleted` BOOLEAN NOT NULL DEFAULT FALSE COMMENT 'Flag de exclusão lógica',
    `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Data de criação',
    PRIMARY KEY (`id`),
    INDEX `idx_blog_id` (`blog_id`),
    INDEX `idx_tipo_arquivo` (`tipo_arquivo`),
    INDEX `idx_isDeleted` (`isDeleted`),
    FOREIGN KEY (`blog_id`) REFERENCES `blogs`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabela de arquivos anexados aos posts do blog';

-- =====================================================
-- TABELA DE LINKS DO BLOG
-- =====================================================
CREATE TABLE IF NOT EXISTS `blog_links` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `blog_id` INT(11) NOT NULL COMMENT 'ID do post do blog',
    `titulo` VARCHAR(255) NOT NULL COMMENT 'Título do link',
    `url` VARCHAR(500) NOT NULL COMMENT 'URL do link',
    `descricao` VARCHAR(500) NULL COMMENT 'Descrição do link',
    `tipo` ENUM('interno', 'externo', 'download') NOT NULL DEFAULT 'externo' COMMENT 'Tipo do link',
    `ordem` INT(11) DEFAULT 0 COMMENT 'Ordem de exibição',
    `isDeleted` BOOLEAN NOT NULL DEFAULT FALSE COMMENT 'Flag de exclusão lógica',
    `criado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Data de criação',
    PRIMARY KEY (`id`),
    INDEX `idx_blog_id` (`blog_id`),
    INDEX `idx_tipo` (`tipo`),
    INDEX `idx_ordem` (`ordem`),
    INDEX `idx_isDeleted` (`isDeleted`),
    FOREIGN KEY (`blog_id`) REFERENCES `blogs`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabela de links relacionados aos posts do blog';

-- =====================================================
-- INSERIR USUÁRIO ADMIN PADRÃO
-- =====================================================
-- Senha: admin123 (hash bcrypt)
INSERT INTO `usuarios` (`nome`, `email`, `senha`, `tipo`, `status`) VALUES
('Administrador', 'admin@orangelands.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'ativo');

-- =====================================================
-- INSERIR DADOS DE EXEMPLO NAS PROPRIEDADES
-- =====================================================
INSERT INTO `propriedades` (`titulo`, `endereco`, `acres`, `parcel`, `preco`, `descricao`, `imagem_url`) VALUES
('324 Sandpiper St', '324 Sandpiper St, Lake Placid, FL 33852', 0.52, 'C-20-36-30-140-0180-0170', 15500.00, 'Excelente terreno localizado em Lake Placid, Flórida, com área de 0.52 acres. Este lote residencial oferece uma localização privilegiada com fácil acesso às principais rodovias, próximo a shopping centers, escolas e todas as comodidades necessárias para uma vida confortável. Ideal para construção de residência própria ou investimento imobiliário. A região de Lake Placid é conhecida por sua tranquilidade e qualidade de vida, sendo uma excelente escolha para famílias que buscam o melhor da Flórida.', '../frontend/assets/terreno1.jpeg'),
('123 Roebuck St', '123 Roebuck St, Georgetown, FL 32139', 0.23, '06-13-27-4910-0060-0440', 10900.00, 'Terreno residencial em Georgetown, Flórida, com 0.23 acres. Localização estratégica próxima ao centro da cidade, com fácil acesso a comércios, escolas e serviços. Área plana ideal para construção, com infraestrutura urbana disponível. Excelente oportunidade para investimento ou construção de residência própria.', '../frontend/assets/terreno10.jpeg'),
('408 Mourning Dove Rd', '408 Mourning Dove Rd, Satsuma, FL 32189', 0.23, '12-11-26-8240-0120-0050', 11000.00, 'Lote de 0.23 acres em Satsuma, oferecendo espaço para sua casa dos sonhos. Localização privilegiada em área residencial tranquila, com fácil acesso às principais vias. Área bem arborizada e com topografia favorável para construção.', '../frontend/assets/terreno4.jpeg'),
('5142 Pueblo Ave', '5142 Pueblo Ave, Sebring, FL 33872', 0.23, 'C-04-34-28-080-1080-0100', 17500.00, 'Terreno de 0.23 acres em Sebring, com localização conveniente próxima a shopping centers e rodovias principais. Área plana e bem servida por infraestrutura urbana. Ideal para construção de residência ou investimento imobiliário.', '../frontend/assets/terreno6.jpeg'),
('Adrian Ave, Interlachen', 'Adrian Ave, Interlachen, FL 32148', 0.24, '09-10-24-4068-0480-0190', 12500.00, 'Lote de 0.24 acres em Interlachen, oferecendo tranquilidade e espaço para sua família. Localização em área residencial bem estabelecida, com fácil acesso a comércios e serviços. Área ideal para construção de casa com quintal espaçoso.', '../frontend/assets/terreno5.jpeg'),
('Caribbean St, Interlachen', 'Caribbean St, Interlachen, FL 32148', 0.23, '18-10-24-4074-0450-0260', 10500.00, 'Terreno de 0.23 acres em Interlachen, com localização privilegiada próxima a parques e áreas de lazer. Área bem servida por infraestrutura urbana e com fácil acesso às principais vias da região.', '../frontend/assets/terreno2.jpeg'),
('Delta Ct, Interlachen', 'Delta Ct, Interlachen, FL 32148', 0.26, '08-10-24-4215-0340-0440', 10900.00, 'Lote de 0.26 acres em Interlachen, oferecendo mais espaço para sua casa dos sonhos. Localização em área residencial tranquila, com fácil acesso a comércios e serviços. Área ideal para famílias que buscam espaço e tranquilidade.', '../frontend/assets/terreno9.jpeg'),
('Easy Ln', 'Easy Ln, Crescent City, FL 32112', 0.37, '13-11-26-8244-0300-0200', 5500.00, 'Terreno de 0.37 acres em Crescent City, com localização conveniente e fácil acesso às principais vias. Área plana e bem servida por infraestrutura urbana. Ideal para construção de residência ou investimento.', '../frontend/assets/terreno3.jpeg'),
('Lake Lucy Cir, Interlachen', 'Lake Lucy Cir, Interlachen, FL 32148', 0.26, '07-10-24-4211-0040-0140', 10900.00, 'Lote de 0.26 acres em Interlachen, com localização privilegiada próxima ao lago. Área residencial tranquila, ideal para famílias que buscam qualidade de vida e proximidade com a natureza.', '../frontend/assets/terreno8.jpeg');

-- =====================================================
-- INSERIR POSTS DE EXEMPLO NO BLOG
-- =====================================================
INSERT INTO `blogs` (`titulo`, `slug`, `conteudo`, `resumo`, `meta_title`, `meta_description`, `meta_keywords`, `status`, `autor_id`, `publicado_em`) VALUES
('Investindo em Terrenos na Flórida: Guia Completo', 'investindo-em-terrenos-na-florida-guia-completo', '<h2>Por que investir em terrenos na Flórida?</h2><p>A Flórida é um dos estados mais atrativos para investimentos imobiliários nos Estados Unidos. Com clima tropical, praias deslumbrantes e uma economia em crescimento, o mercado de terrenos oferece excelentes oportunidades.</p><h3>Vantagens do investimento em terrenos:</h3><ul><li>Menor manutenção comparado a imóveis construídos</li><li>Potencial de valorização significativa</li><li>Flexibilidade para uso futuro</li><li>Menor risco de depreciação</li></ul>', 'Descubra as melhores estratégias para investir em terrenos na Flórida e aproveitar as oportunidades deste mercado em crescimento.', 'Investindo em Terrenos na Flórida: Guia Completo 2025', 'Guia completo para investir em terrenos na Flórida. Dicas, estratégias e oportunidades no mercado imobiliário flóridano.', 'terrenos, flórida, investimento, imobiliário, guia, 2025', 'publicado', 1, NOW()),
('Interlachen: A Pérola Escondida da Flórida', 'interlachen-a-perola-escondida-da-florida', '<h2>Conheça Interlachen</h2><p>Interlachen é uma cidade encantadora localizada no condado de Putnam, Flórida. Com uma população de aproximadamente 1.500 habitantes, oferece o equilíbrio perfeito entre tranquilidade e conveniência.</p><h3>Atrações de Interlachen:</h3><ul><li>Lagos cristalinos para pesca e recreação</li><li>Parques estaduais nas proximidades</li><li>Comunidade acolhedora e segura</li><li>Preços de terrenos acessíveis</li></ul>', 'Descubra por que Interlachen é considerada uma das melhores cidades para investir em terrenos na Flórida.', 'Interlachen: A Pérola Escondida da Flórida - Orange Lands USA', 'Conheça Interlachen, uma das melhores cidades para investir em terrenos na Flórida. Descubra suas atrações e oportunidades.', 'interlachen, flórida, terrenos, investimento, lagoas, parques', 'publicado', 1, NOW());

-- =====================================================
-- VERIFICAR TABELAS CRIADAS
-- =====================================================
SELECT 
    TABLE_NAME,
    TABLE_ROWS,
    CREATE_TIME,
    UPDATE_TIME
FROM information_schema.TABLES 
WHERE TABLE_SCHEMA = 'imobiliaria' 
ORDER BY TABLE_NAME;

-- =====================================================
-- VERIFICAR DADOS INSERIDOS
-- =====================================================
SELECT 'Usuários' as tabela, COUNT(*) as total FROM usuarios WHERE isDeleted = FALSE
UNION ALL
SELECT 'Propriedades', COUNT(*) FROM propriedades WHERE isDeleted = FALSE
UNION ALL
SELECT 'Blogs', COUNT(*) FROM blogs WHERE isDeleted = FALSE
UNION ALL
SELECT 'Sessões', COUNT(*) FROM sessoes WHERE isDeleted = FALSE;
