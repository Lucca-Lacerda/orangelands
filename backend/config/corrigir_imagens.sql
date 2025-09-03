-- =====================================================
-- Corrigir Caminhos das Imagens
-- Orange Lands USA - Backend
-- =====================================================

-- Atualizar os caminhos das imagens para funcionar corretamente
UPDATE propriedades SET imagem_url = 'assets/terreno1.jpeg' WHERE id = 1;
UPDATE propriedades SET imagem_url = 'assets/terreno10.jpeg' WHERE id = 2;
UPDATE propriedades SET imagem_url = 'assets/terreno4.jpeg' WHERE id = 3;
UPDATE propriedades SET imagem_url = 'assets/terreno6.jpeg' WHERE id = 4;
UPDATE propriedades SET imagem_url = 'assets/terreno5.jpeg' WHERE id = 5;
UPDATE propriedades SET imagem_url = 'assets/terreno2.jpeg' WHERE id = 6;
UPDATE propriedades SET imagem_url = 'assets/terreno9.jpeg' WHERE id = 7;
UPDATE propriedades SET imagem_url = 'assets/terreno3.jpeg' WHERE id = 8;
UPDATE propriedades SET imagem_url = 'assets/terreno8.jpeg' WHERE id = 9;

-- Verificar se foi corrigido
SELECT id, titulo, imagem_url FROM propriedades ORDER BY id;
