-- OPO Adota — Base de dados MySQL (Sessão 10)
-- Importar no phpMyAdmin (http://localhost/phpmyadmin) ou:  mysql -u root < sql/opoadota.sql

-- 1. Base de dados com suporte universal UTF-8
CREATE DATABASE IF NOT EXISTS `opo_adota`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `opo_adota`;

-- 2. Tabelas (ordem: primeiro as independentes, depois as que têm FK)

-- Contas de utilizador (usadas por login.php e registar.php)
CREATE TABLE IF NOT EXISTS `utilizadores` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `nome`          VARCHAR(120) NOT NULL,
  `email`         VARCHAR(150) NOT NULL UNIQUE,
  `palavra_passe` VARCHAR(255) NOT NULL,   -- hash (password_hash), nunca texto simples
  `criado_em`     DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Catálogo mestre de espécies (1) -> animais (N)
CREATE TABLE IF NOT EXISTS `especies` (
  `id`    INT AUTO_INCREMENT PRIMARY KEY,
  `nome`  VARCHAR(40) NOT NULL UNIQUE,
  `classe` VARCHAR(10) NOT NULL DEFAULT 'outro'   -- cao | gato | outro (filtro CSS)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `animais` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `nome`          VARCHAR(80)  NOT NULL,
  `especie_id`    INT          NOT NULL,
  `idade_meses`   INT          NOT NULL DEFAULT 0,
  `localizacao`   VARCHAR(80)  NOT NULL,
  `porte`         VARCHAR(20)  NULL,
  `descricao`     TEXT         NULL,
  `vacinado`      BOOLEAN      NOT NULL DEFAULT 0,
  `esterilizado`  BOOLEAN      NOT NULL DEFAULT 0,
  `foto`          VARCHAR(255) NULL,
  `objetivo`      DECIMAL(10,2) NOT NULL DEFAULT 300.00,
  `angariado`     DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `criado_em`     DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`especie_id`) REFERENCES `especies`(`id`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `perdidos` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `nome`        VARCHAR(80)  NOT NULL,
  `localizacao` VARCHAR(80)  NOT NULL,
  `data_visto`  DATE         NOT NULL,
  `contacto`    VARCHAR(120) NOT NULL,
  `descricao`   TEXT         NULL,
  `foto`        VARCHAR(255) NULL,
  `criado_em`   DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Formulário "Quero Adotar" (animal.php)
CREATE TABLE IF NOT EXISTS `pedidos_adocao` (
  `id`        INT AUTO_INCREMENT PRIMARY KEY,
  `animal_id` INT          NOT NULL,
  `nome`      VARCHAR(120) NOT NULL,
  `contacto`  VARCHAR(120) NOT NULL,
  `mensagem`  TEXT         NOT NULL,
  `criado_em` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`animal_id`) REFERENCES `animais`(`id`)
) ENGINE=InnoDB;

-- Caixa de doação (animal.php)
CREATE TABLE IF NOT EXISTS `doacoes` (
  `id`        INT AUTO_INCREMENT PRIMARY KEY,
  `animal_id` INT           NOT NULL,
  `valor`     DECIMAL(10,2) NOT NULL,
  `anonima`   BOOLEAN       NOT NULL DEFAULT 0,
  `criado_em` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`animal_id`) REFERENCES `animais`(`id`)
) ENGINE=InnoDB;

-- 3. Dados iniciais (podes voltar a importar o script: atualiza as fotos sem duplicar linhas)
INSERT INTO `especies` (`id`, `nome`, `classe`) VALUES
  (1, 'Cão',    'cao'),
  (2, 'Gato',   'gato'),
  (3, 'Coelho', 'outro')
ON DUPLICATE KEY UPDATE `nome` = VALUES(`nome`), `classe` = VALUES(`classe`);
