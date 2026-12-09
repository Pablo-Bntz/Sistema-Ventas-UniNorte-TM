-- =====================================================================
-- SISTEMA DE VENTAS - UNINORTE
-- Script de creación de la base de datos
-- ---------------------------------------------------------------------
-- LOCAL: ejecutar completo en phpMyAdmin (crea la base "ventas").
-- HOSTING (InfinityFree): la base ya se crea desde el panel; seleccione
-- su base (if0_XXXX_ventas) en phpMyAdmin e importe este archivo SIN las
-- dos líneas CREATE DATABASE / USE (o bórrelas antes de importar).
--
-- IMPORTANTE: este script NO inserta usuarios. El primer usuario se
-- registra desde el módulo de usuarios del sistema.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS ventas CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE ventas;

-- ---------------------------------------------------------------------
-- Tabla de productos
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS tm_producto (
  prod_id   INT(11)      NOT NULL AUTO_INCREMENT,
  prod_nom  VARCHAR(150) NOT NULL,
  fech_crea DATETIME     DEFAULT NULL,
  fech_modi DATETIME     DEFAULT NULL,
  fech_elim DATETIME     DEFAULT NULL,
  est       INT(1)       NOT NULL DEFAULT 1,
  PRIMARY KEY (prod_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Tabla de usuarios (estructura indicada en el punto 3.1)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS tm_usuario (
  usu_id     INT(11)      NOT NULL AUTO_INCREMENT,
  usu_nom    VARCHAR(150) NOT NULL,
  usu_sesion VARCHAR(150) NOT NULL,
  usu_clave  VARCHAR(255) NOT NULL,
  fech_crea  DATETIME     DEFAULT NULL,
  fech_modi  DATETIME     DEFAULT NULL,
  fech_elim  DATETIME     DEFAULT NULL,
  est        INT(1)       NOT NULL DEFAULT 1,
  PRIMARY KEY (usu_id),
  UNIQUE KEY uk_usu_sesion (usu_sesion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Productos de ejemplo (activos e inactivos para el Dashboard)
-- ---------------------------------------------------------------------
INSERT INTO tm_producto (prod_nom, fech_crea, fech_modi, fech_elim, est) VALUES
('Gaseosa Pulp Pomelo 1L',  NOW(), NULL, NULL, 1),
('Agua en botella 1.5L',    NOW(), NULL, NULL, 1),
('Galletitas de chocolate', NOW(), NULL, NULL, 1),
('Yerba mate 500g',         NOW(), NULL, NULL, 1),
('Leche entera 1L',         NOW(), NULL, NULL, 1),
('Arroz 1kg',               NOW(), NULL, NOW(), 0);
