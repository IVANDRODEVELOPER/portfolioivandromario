-- Banco de dados: portfolio_db

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Inserir usuário padrão (senha: admin123)
-- A hash deve ser gerada via PHP password_hash(). Aqui está um exemplo de hash para 'admin123'
INSERT INTO admin (username, password) VALUES 
('admin', '$2y$10$XxRCylW6IOjrc9NoFgp6FukM9rlX01Mak6hB1bouuNuGkBdjeXHbu') 
ON DUPLICATE KEY UPDATE id=id;

CREATE TABLE IF NOT EXISTS projetos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    descricao TEXT NOT NULL,
    imagem VARCHAR(255),
    link_projeto VARCHAR(255),
    link_repo VARCHAR(255),
    tags VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL,
    nivel INT NOT NULL COMMENT '0 a 100',
    tipo VARCHAR(50) DEFAULT 'Tecnologia'
);

CREATE TABLE IF NOT EXISTS sobre (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100),
    descricao TEXT,
    foto_perfil VARCHAR(255),
    email VARCHAR(100),
    telefone VARCHAR(20),
    linkedin VARCHAR(255),
    github VARCHAR(255),
    endereco VARCHAR(255)
);

-- Dados iniciais para 'sobre'
INSERT INTO sobre (id, titulo, descricao) VALUES (1, 'Sobre Mim', 'Olá, sou um desenvolvedor apaixonado...') ON DUPLICATE KEY UPDATE id=id;

CREATE TABLE IF NOT EXISTS mensagens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    mensagem TEXT NOT NULL,
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
