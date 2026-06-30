-- =====================================================
-- Banner Dinâmico + Cronograma de Eventos
-- Script de criação do banco de dados
-- =====================================================

CREATE DATABASE IF NOT EXISTS eventos_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE eventos_db;

-- Tabela de usuários (admin / visitante)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('admin', 'visitante') NOT NULL DEFAULT 'visitante',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de eventos
CREATE TABLE IF NOT EXISTS eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    data_evento DATE NOT NULL,
    hora_evento TIME NOT NULL,
    local VARCHAR(150) NOT NULL,
    descricao TEXT,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_data_hora (data_evento, hora_evento)
);

-- Alguns eventos de exemplo (datas relativas a 2026, ajuste se necessário)
INSERT INTO eventos (nome, data_evento, hora_evento, local, descricao) VALUES
('Workshop de PHP e MySQL', '2026-07-10', '14:00:00', 'Auditório Central', 'Workshop prático sobre desenvolvimento back-end com PHP e MySQL.'),
('Feira de Tecnologia', '2026-07-22', '09:00:00', 'Centro de Convenções', 'Exposição de startups e novas tecnologias da região.'),
('Meetup de Desenvolvedores', '2026-08-05', '19:00:00', 'Coworking Tech Hub', 'Encontro mensal da comunidade de desenvolvedores locais.');

-- Observação: o usuário admin é criado pelo script setup_admin.php,
-- pois a senha precisa ser gerada com password_hash() do PHP.
