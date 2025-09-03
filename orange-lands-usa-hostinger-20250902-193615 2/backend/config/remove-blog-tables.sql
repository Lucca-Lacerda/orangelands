-- =====================================================
-- REMOVER TABELAS DE BLOG
-- =====================================================
-- Este script remove todas as tabelas relacionadas ao blog
-- Execute este script no banco de dados para remover o sistema de blog

-- Remover tabelas de blog (em ordem devido às foreign keys)
DROP TABLE IF EXISTS `blog_links`;
DROP TABLE IF EXISTS `blog_arquivos`;
DROP TABLE IF EXISTS `blogs`;

-- Verificar se as tabelas foram removidas
SHOW TABLES LIKE '%blog%';

-- Mostrar tabelas restantes
SHOW TABLES;
