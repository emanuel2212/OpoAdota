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

INSERT INTO `animais`
  (`id`, `nome`, `especie_id`, `idade_meses`, `localizacao`, `porte`, `descricao`, `vacinado`, `esterilizado`, `foto`, `objetivo`, `angariado`)
VALUES
  (1, 'Bolota', 1, 24, 'Porto',             'Médio',   'Cão simpático e brincalhão, à procura de uma família com espaço para correr.',   1, 1, 'https://images.dog.ceo/breeds/kelpie/n02105412_2454.jpg', 300.00, 120.00),
  (2, 'Mimi',   2,  8, 'Gaia',              'Pequeno', 'Gatinha curiosa e carinhosa, ideal para apartamento.',                          1, 0, 'https://cdn2.thecatapi.com/images/dfn.jpg', 150.00,  40.00),
  (3, 'Rex',    1, 60, 'Matosinhos',        'Grande',  'Cão calmo e leal, ótimo companheiro para passeios longos.',                     1, 1, 'https://images.dog.ceo/breeds/dane-great/n02109047_282.jpg', 300.00, 210.00),
  (4, 'Simba',  2, 36, 'Vila do Conde',     'Médio',   'Gato independente e tranquilo, gosta de sol e de colo.',                        1, 1, 'https://cdn2.thecatapi.com/images/e7u.jpg', 200.00,   0.00),
  (5, 'Nino',   3, 12, 'Braga',             'Pequeno', 'Coelho meigo e sociável, precisa de espaço e de companhia.',                    0, 0, 'https://commons.wikimedia.org/wiki/Special:FilePath/Oryctolagus_cuniculus_Tasmania_2.jpg?width=640', 100.00,  25.00),
  (6, 'Filipa', 1, 48, 'Vila Nova de Gaia', 'Médio',   'Cadela energética e muito sociável com crianças e outros animais.',             1, 1, 'https://images.dog.ceo/breeds/bluetick/n02088632_2060.jpg', 250.00,  90.00)
ON DUPLICATE KEY UPDATE `foto` = VALUES(`foto`);

INSERT INTO `perdidos` (`id`, `nome`, `localizacao`, `data_visto`, `contacto`, `foto`) VALUES
  (1, 'Toto', 'Vila Nova de Gaia', DATE_SUB(CURDATE(), INTERVAL 2 DAY), '912 345 678', 'https://images.dog.ceo/breeds/schipperke/n02104365_1837.jpg'),
  (2, 'Luna', 'Porto (Bonfim)',    DATE_SUB(CURDATE(), INTERVAL 5 DAY), '913 222 111', 'https://cdn2.thecatapi.com/images/b76.jpg'),
  (3, 'Piu',  'Matosinhos',        DATE_SUB(CURDATE(), INTERVAL 7 DAY), '916 789 234', 'https://images.dog.ceo/breeds/maltese/n02085936_1556.jpg')
ON DUPLICATE KEY UPDATE `foto` = VALUES(`foto`);

-- 4. Consultas de exemplo (SELECT com colunas explícitas, WHERE e ORDER BY)

-- Animais disponíveis, do mais novo para o mais velho
SELECT a.id, a.nome, e.nome AS especie, a.idade_meses, a.localizacao
FROM animais a
JOIN especies e ON e.id = a.especie_id
ORDER BY a.idade_meses ASC;

-- Só cães
SELECT a.id, a.nome, a.localizacao
FROM animais a
JOIN especies e ON e.id = a.especie_id
WHERE e.classe = 'cao'
ORDER BY a.nome ASC;

-- Perdidos mais recentes primeiro
SELECT id, nome, localizacao, data_visto
FROM perdidos
ORDER BY data_visto DESC;

-- Animais que ainda não atingiram o objetivo de doações
SELECT id, nome, objetivo, angariado
FROM animais
WHERE angariado < objetivo
ORDER BY (objetivo - angariado) DESC;

-- Exemplo de UPDATE (sempre com WHERE!)
-- UPDATE animais SET angariado = angariado + 10.00 WHERE id = 1;
