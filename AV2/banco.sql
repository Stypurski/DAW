CREATE DATABASE IF NOT EXISTS sistema
DEFAULT CHARACTER SET utf8mb4
DEFAULT COLLATE utf8mb4_unicode_ci;

USE sistema;

DROP TABLE IF EXISTS reserva;
DROP TABLE IF EXISTS cama;
DROP TABLE IF EXISTS quarto;
DROP TABLE IF EXISTS cliente;
DROP TABLE IF EXISTS adm;

CREATE TABLE adm (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE quarto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(20) NOT NULL,
    capacidade INT NOT NULL DEFAULT 4,
    banheiro VARCHAR(10) NOT NULL DEFAULT 'sim',
    sol VARCHAR(30) NOT NULL DEFAULT 'manha',
    valor_diaria DECIMAL(10,2) NOT NULL DEFAULT 50.00,
    descricao VARCHAR(255)
);

CREATE TABLE cama (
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
    data_entrada DATETIME NOT NULL,
    data_saida DATETIME NOT NULL,
    dias INT NOT NULL,
    valor_total DECIMAL(10,2) NOT NULL DEFAULT 0,
    cartao_titular VARCHAR(100) NOT NULL,
    cartao_final VARCHAR(4) NOT NULL,
    pagamento_status VARCHAR(20) NOT NULL DEFAULT 'aprovado',
    status ENUM('ativa', 'finalizada', 'cancelada') DEFAULT 'ativa',
    FOREIGN KEY (id_cliente) REFERENCES cliente(id),
    FOREIGN KEY (id_cama) REFERENCES cama(id)
);

INSERT INTO adm (email, senha) VALUES ('adm@123.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO quarto (numero, capacidade, banheiro, sol, valor_diaria, descricao) VALUES
('01', 4, 'sim', 'manha', 80.00, NULL),
('02', 8, 'nao', 'tarde', 50.00, NULL),
('03', 12, 'sim', 'nenhum', 70.00, NULL);

INSERT INTO cama (id_quarto, tipo, posicao, localizacao, status) VALUES
(1, 'beliche', 'baixo', 'perto da janela', 'disponivel'),
(1, 'beliche', 'cima', 'perto da janela', 'disponivel'),
(1, 'beliche', 'baixo', 'perto da porta', 'disponivel'),
(1, 'beliche', 'cima', 'perto da porta', 'disponivel'),

(2, 'beliche', 'baixo', 'perto da janela', 'disponivel'),
(2, 'beliche', 'cima', 'perto da janela', 'disponivel'),
(2, 'beliche', 'baixo', 'perto da porta', 'disponivel'),
(2, 'beliche', 'cima', 'perto da porta', 'disponivel'),
(2, 'beliche', 'baixo', 'canto quarto', 'disponivel'),
(2, 'beliche', 'cima', 'canto quarto', 'disponivel'),
(2, 'beliche', 'baixo', 'meio do quarto', 'disponivel'),
(2, 'beliche', 'cima', 'meio do quarto', 'disponivel'),

(3, 'beliche', 'baixo', 'perto da janela', 'disponivel'),
(3, 'beliche', 'cima', 'perto da janela', 'disponivel'),
(3, 'beliche', 'baixo', 'perto da porta', 'disponivel'),
(3, 'beliche', 'cima', 'perto da porta', 'disponivel'),
(3, 'beliche', 'baixo', 'canto quarto', 'disponivel'),
(3, 'beliche', 'cima', 'canto quarto', 'disponivel'),
(3, 'beliche', 'baixo', 'meio do quarto', 'disponivel'),
(3, 'beliche', 'cima', 'meio do quarto', 'disponivel'),
(3, 'beliche', 'baixo', 'perto do banheiro', 'disponivel'),
(3, 'beliche', 'cima', 'perto do banheiro', 'disponivel'),
(3, 'beliche', 'baixo', 'perto da parede', 'disponivel'),
(3, 'beliche', 'cima', 'perto da parede', 'disponivel');
