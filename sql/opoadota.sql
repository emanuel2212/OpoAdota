-- OPO Adota — Base de dados MySQL (Sessão 10)
-- Importar no phpMyAdmin (http://localhost/phpmyadmin) ou:  mysql -u root < sql/opoadota.sql

-- 1. Base de dados com suporte universal UTF-8
CREATE DATABASE IF NOT EXISTS `opo_adota`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `opo_adota`;

-- 2. Tabelas (ordem: primeiro as independentes, depois as que têm FK)
