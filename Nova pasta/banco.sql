CREATE DATABASE futebol;

USE futebol;

CREATE TABLE jogadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    nacionalidade VARCHAR(100) NOT NULL,
    posicao VARCHAR(50) NOT NULL,
    quantiddegol INT
);