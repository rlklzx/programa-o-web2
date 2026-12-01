CREATE DATABASE IF NOT EXISTS gameloc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gameloc;
CREATE TABLE IF NOT EXISTS cliente (id_cliente INT AUTO_INCREMENT PRIMARY KEY, nome VARCHAR(120) NOT NULL, cpf VARCHAR(14) NOT NULL UNIQUE, email VARCHAR(150), telefone VARCHAR(25));
CREATE TABLE IF NOT EXISTS plataforma (id_plataforma INT AUTO_INCREMENT PRIMARY KEY, nome VARCHAR(80) NOT NULL UNIQUE);
CREATE TABLE IF NOT EXISTS jogo (id_jogo INT AUTO_INCREMENT PRIMARY KEY, titulo VARCHAR(150) NOT NULL, genero VARCHAR(80), id_plataforma INT NOT NULL, valor_diaria DECIMAL(10,2) NOT NULL DEFAULT 0, FOREIGN KEY(id_plataforma) REFERENCES plataforma(id_plataforma));
CREATE TABLE IF NOT EXISTS exemplar (id_exemplar INT AUTO_INCREMENT PRIMARY KEY, codigo VARCHAR(50) NOT NULL UNIQUE, id_jogo INT NOT NULL, disponivel TINYINT(1) NOT NULL DEFAULT 1, FOREIGN KEY(id_jogo) REFERENCES jogo(id_jogo));
CREATE TABLE IF NOT EXISTS locacao (id_locacao INT AUTO_INCREMENT PRIMARY KEY, id_cliente INT NOT NULL, data_locacao DATE NOT NULL, data_prevista DATE NOT NULL, data_devolucao DATE DEFAULT NULL, FOREIGN KEY(id_cliente) REFERENCES cliente(id_cliente));
CREATE TABLE IF NOT EXISTS locacao_exemplar (id_locacao INT NOT NULL, id_exemplar INT NOT NULL, PRIMARY KEY(id_locacao,id_exemplar), FOREIGN KEY(id_locacao) REFERENCES locacao(id_locacao), FOREIGN KEY(id_exemplar) REFERENCES exemplar(id_exemplar));
