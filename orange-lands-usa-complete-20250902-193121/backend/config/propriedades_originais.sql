-- =====================================================
-- Propriedades Originais da Orange Lands USA
-- Dados limpos e corretos
-- =====================================================

-- Limpar tabela primeiro
TRUNCATE TABLE propriedades;

-- Inserir apenas as propriedades originais e corretas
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

-- Verificar dados inseridos
SELECT 
    id,
    titulo,
    endereco,
    acres,
    preco,
    criado_em
FROM propriedades 
ORDER BY id;
