-- Criação do Banco de Dados
CREATE DATABASE IF NOT EXISTS exercisehub_db;
USE exercisehub_db;

-- Criação da tabela de usuários
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Criação da tabela de histórico de treinos
CREATE TABLE IF NOT EXISTS historico_treinos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_exercicio VARCHAR(100) NOT NULL,
    carga_kg VARCHAR(50),
    series INT,
    repeticoes INT,
    data_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);