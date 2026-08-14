-- Banco de Dados Glees Commerce com suporte utf8mb4
CREATE DATABASE IF NOT EXISTS carrinho_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE carrinho_db;

-- Re-criar a Tabela de Produtos
DROP TABLE IF EXISTS produtos;

CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    categoria VARCHAR(50) DEFAULT 'Audio',
    descricao TEXT,
    preco DECIMAL(10, 2) NOT NULL,
    imagem VARCHAR(500),
    badge VARCHAR(30) DEFAULT 'NOVO',
    badge_color VARCHAR(30) DEFAULT '#6366f1',
    avaliacoes INT DEFAULT 150,
    nota DECIMAL(2,1) DEFAULT 4.9,
    estoque INT DEFAULT 50
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserção dos 6 produtos com imagens HD de alta confiabilidade e caracteres acentuados corrigidos
INSERT INTO produtos (nome, categoria, descricao, preco, imagem, badge, badge_color, avaliacoes, nota, estoque) VALUES
('Earbud Y168A', 'Audio TWS', 'Fone TWS com cancelamento ativo de ruído, som cristalino e bateria de 30h.', 270.00, 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=600&auto=format&fit=crop', 'BEST SELLER', '#6366f1', 320, 4.9, 50),
('Headphones Pro X168A', 'Headphones', 'Headphone Hi-Fi Bluetooth 5.3 com áudio espacial 3D e hastes ergonômicas.', 250.00, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&auto=format&fit=crop', 'TRENDING', '#3b82f6', 210, 5.0, 40),
('Speaker P168A', 'Speakers', 'Caixa de som Bluetooth à prova d\'água com grave profundo e iluminação RGB.', 240.00, 'https://images.unsplash.com/photo-1545454675-3531b543be5d?w=600&auto=format&fit=crop', 'NEW ARRIVAL', '#10b981', 150, 4.8, 60),
('Smartwatch Watch X', 'Wearables', 'Relógio inteligente AMOLED com monitor cardíaco, GPS e resistência à água 50m.', 450.00, 'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=600&auto=format&fit=crop', 'POPULAR', '#8b5cf6', 190, 4.9, 35),
('Wireless Charger Pad', 'Acessórios', 'Carregador rápido sem fio 15W Qi com proteção contra superaquecimento.', 120.00, 'https://images.unsplash.com/photo-1586816879360-004f5b0c51e3?w=600&auto=format&fit=crop', 'FAST CHARGE', '#ec4899', 88, 4.7, 80),
('Teclado Mecânico RGB Pro', 'Gamer', 'Teclado mecânico switch exclusivo com retroiluminação RGB por tecla.', 380.00, 'https://images.unsplash.com/photo-1618384887929-16ec33fab9ef?w=600&auto=format&fit=crop', 'GAMER CHOICE', '#f59e0b', 245, 5.0, 30);
