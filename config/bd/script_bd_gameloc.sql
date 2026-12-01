-- Banco de dados do projeto GameLoc
CREATE DATABASE IF NOT EXISTS bd_gameloc
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bd_gameloc;

CREATE TABLE IF NOT EXISTS cliente (
  id_cliente INT NOT NULL AUTO_INCREMENT,
  nome VARCHAR(100) NOT NULL,
  cpf VARCHAR(14) NOT NULL,
  telefone VARCHAR(20) NOT NULL,
  email VARCHAR(120) NOT NULL,
  PRIMARY KEY (id_cliente),
  UNIQUE KEY uk_cliente_cpf (cpf),
  UNIQUE KEY uk_cliente_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categoria (
  id_categoria INT NOT NULL AUTO_INCREMENT,
  descricao VARCHAR(60) NOT NULL,
  PRIMARY KEY (id_categoria),
  UNIQUE KEY uk_categoria_descricao (descricao)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS jogo (
  id_jogo INT NOT NULL AUTO_INCREMENT,
  titulo VARCHAR(120) NOT NULL,
  plataforma VARCHAR(60) NOT NULL,
  ano_lancamento YEAR NULL,
  descricao TEXT NULL,
  valor_diaria DECIMAL(8,2) NOT NULL DEFAULT 0.00,
  quantidade_total INT NOT NULL DEFAULT 1,
  quantidade_disponivel INT NOT NULL DEFAULT 1,
  id_categoria INT NOT NULL,
  PRIMARY KEY (id_jogo),
  KEY idx_jogo_categoria (id_categoria),
  CONSTRAINT fk_jogo_categoria FOREIGN KEY (id_categoria)
    REFERENCES categoria (id_categoria) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_jogo_quantidades CHECK (quantidade_total >= 0 AND quantidade_disponivel >= 0 AND quantidade_disponivel <= quantidade_total)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS locacao (
  id_locacao INT NOT NULL AUTO_INCREMENT,
  data_locacao DATE NOT NULL,
  data_prev_devolucao DATE NOT NULL,
  data_devolucao DATE NULL,
  valor_total DECIMAL(8,2) NOT NULL DEFAULT 0.00,
  status ENUM('aberta','finalizada','atrasada','cancelada') NOT NULL DEFAULT 'aberta',
  id_cliente INT NOT NULL,
  PRIMARY KEY (id_locacao),
  KEY idx_locacao_cliente (id_cliente),
  CONSTRAINT fk_locacao_cliente FOREIGN KEY (id_cliente)
    REFERENCES cliente (id_cliente) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS locacao_jogo (
  id_locacao INT NOT NULL,
  id_jogo INT NOT NULL,
  quantidade INT NOT NULL DEFAULT 1,
  valor_diaria DECIMAL(8,2) NOT NULL,
  PRIMARY KEY (id_locacao, id_jogo),
  KEY idx_locacao_jogo_jogo (id_jogo),
  CONSTRAINT fk_locacao_jogo_locacao FOREIGN KEY (id_locacao)
    REFERENCES locacao (id_locacao) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_locacao_jogo_jogo FOREIGN KEY (id_jogo)
    REFERENCES jogo (id_jogo) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_locacao_jogo_quantidade CHECK (quantidade > 0)
) ENGINE=InnoDB;

INSERT IGNORE INTO categoria (id_categoria, descricao) VALUES
(1, 'Ação'), (2, 'Aventura'), (3, 'Esportes'), (4, 'Corrida'), (5, 'RPG');
