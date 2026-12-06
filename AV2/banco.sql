CREATE DATABASE IF NOT EXISTS sistema
DEFAULT CHARACTER SET utf8mb4
DEFAULT COLLATE utf8mb4_unicode_ci;

USE sistema;

CREATE TABLE IF NOT EXISTS adm(
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);


CREATE TABLE IF NOT EXISTS quarto(
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(20) NOT NULL,
    capacidade INT NOT NULL DEFAULT 4,
    banheiro VARCHAR(10) NOT NULL DEFAULT 'sim',
    sol VARCHAR(30) NOT NULL DEFAULT 'manha',
    descricao VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS cama(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_quarto INT NOT NULL,
    tipo VARCHAR(30) NOT NULL DEFAULT 'beliche',
    posicao VARCHAR(20) NULL DEFAULT 'baixo',
    localizacao VARCHAR(100) NOT NULL DEFAULT 'canto quarto',
    status VARCHAR(20) NOT NULL DEFAULT 'disponivel',
    FOREIGN KEY (id_quarto) REFERENCES quarto(id) ON DELETE CASCADE
);

CREATE TABLE cliente (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cpf VARCHAR(14) NOT NULL UNIQUE,
    telefone VARCHAR(20) NOT NULL,
    email VARCHAR(100)
);

CREATE TABLE reserva (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_cama INT NOT NULL,
    data_entrada DATE NOT NULL,
    data_saida DATE NOT NULL,
    status ENUM('ativa', 'finalizada', 'cancelada') DEFAULT 'ativa',
    FOREIGN KEY (id_cliente) REFERENCES cliente(id),
    FOREIGN KEY (id_cama) REFERENCES cama(id)
);


INSERT INTO adm (email, senha) VALUES ('adm123.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
INSERT INTO quarto (numero, capacidade, banheiro) VALUES ('01', 8, 'nao'), ('02', 12, 'sim');
INSERT INTO cama (id_quarto, tipo, posicao, status) VALUES (1, 'beliche', 'baixo', 'disponivel'), (1, 'beliche', 'cima', 'ocupada'), (2, 'solteiro', NULL, 'disponivel');
