CREATE DATABASE IF NOT EXISTS sistema_eventos_verde;
USE sistema_eventos_verde;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    user_type ENUM('operacional', 'supervisor', 'gerencial') DEFAULT 'operacional',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo ENUM('criminal', 'domestic', 'traffic', 'fire', 'natural', 'other') NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    descricao TEXT NOT NULL,
    localizacao VARCHAR(200) NOT NULL,
    provincia VARCHAR(50) NOT NULL,
    data_ocorrencia DATETIME NOT NULL,
    status ENUM('pendente', 'andamento', 'resolvido', 'arquivado') DEFAULT 'pendente',
    imagem_base64 LONGTEXT NULL,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES usuarios(id)
);

INSERT INTO usuarios (nome, email, senha, user_type) VALUES 
('Administrador', 'admin@sistema.com', 'admin123', 'operacional');