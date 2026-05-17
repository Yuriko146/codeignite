-- ============================================================
-- BASE DE DATOS: Gestión de Flota - CodeIgniter 3
-- Práctica 2 - Leonardo Roque Limachi Machaca
-- ============================================================

CREATE DATABASE IF NOT EXISTS vehiculos_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE vehiculos_db;

DROP TABLE IF EXISTS vehiculos;

CREATE TABLE vehiculos (
    id           INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    marca        VARCHAR(100)     NOT NULL,
    modelo       VARCHAR(100)     NOT NULL,
    placa        VARCHAR(20)      NOT NULL UNIQUE,
    anio_fabricacion YEAR(4)      NOT NULL,
    created_at   TIMESTAMP        DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Datos de ejemplo
INSERT INTO vehiculos (marca, modelo, placa, anio_fabricacion) VALUES
('Toyota',      'Hilux',        'ABC-123', 2020),
('Ford',        'Ranger',       'DEF-456', 2019),
('Chevrolet',   'D-MAX',        'GHI-789', 2021),
('Mitsubishi',  'L200',         'JKL-012', 2018),
('Volkswagen',  'Amarok',       'MNO-345', 2022);
