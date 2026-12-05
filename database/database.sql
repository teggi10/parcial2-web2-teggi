-- ============================================================
-- Base de datos: catálogo de actores de Guardianes de la Galaxia
-- Segundo Parcial - Programación Web II
-- ============================================================

CREATE DATABASE IF NOT EXISTS guardianes_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE guardianes_db;

DROP TABLE IF EXISTS actores;

CREATE TABLE actores (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL,
    personaje   VARCHAR(100) NOT NULL,
    descripcion TEXT         NOT NULL,
    imagen      VARCHAR(150) NOT NULL,
    tipo        ENUM('principal','secundario') NOT NULL DEFAULT 'principal',
    destacado   TINYINT(1)   NOT NULL DEFAULT 0
);

-- Registros de prueba (8)
INSERT INTO actores (nombre, personaje, descripcion, imagen, tipo, destacado) VALUES
('Chris Pratt',    'Peter Quill / Star-Lord', 'Conocido por su rol cómico en Parks and Recreation, transformó su físico para dar vida a Star-Lord, el terrícola criado en el espacio que lidera al grupo.', 'img/chris-pratt.jpg',   'principal',  1),
('Zoe Saldana',    'Gamora',                  'Veterana de la ciencia ficción (Avatar, Star Trek), interpreta a Gamora, hija adoptiva de Thanos y la mujer más peligrosa de la galaxia.',               'img/zoe-saldana.jpg',   'principal',  0),
('Dave Bautista',  'Drax el Destructor',      'Ex luchador de la WWE, sorprendió con una actuación llena de matices. Drax toma todo de forma literal, fuente de gran parte del humor del film.',        'img/dave-bautista.jpg', 'principal',  0),
('Vin Diesel',     'Groot',                   'Con solo tres palabras, "Soy Groot", creó uno de los personajes más queridos del UCM. Grabó el diálogo en más de 15 idiomas.',                           'img/vin-diesel.jpg',    'principal',  0),
('Bradley Cooper', 'Rocket Raccoon',          'Prestó su voz al sarcástico Rocket, un mapache modificado genéticamente que es el mejor tirador del grupo.',                                           'img/bradley-cooper.jpg','principal',  0),
('Lee Pace',       'Ronan el Acusador',       'Villano principal. Fanático Kree que busca destruir el planeta Xandar con el poder del Orbe.',                                                        'img/poster.jpg',        'secundario', 0),
('Michael Rooker', 'Yondu Udonta',            'Líder de los Ravagers y figura paterna de Peter Quill, con su icónica flecha controlada por silbidos.',                                               'img/poster.jpg',        'secundario', 0),
('Karen Gillan',   'Nebula',                  'Hermana adoptiva de Gamora e hija de Thanos. Antagonista secundaria con un profundo conflicto familiar.',                                             'img/poster.jpg',        'secundario', 0);

-- ============================================================
-- Tabla de usuarios del panel (login con password_hash / bcrypt)
-- Usuario: admin   /   Contraseña: admin123 (guardada hasheada)
-- ============================================================

DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    usuario  VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO usuarios (usuario, password) VALUES
('admin', '$2y$12$DxnF35Dnj4ezJF88u8d.wODgJh2rXmr7NhORVqWKReCtc74aYIO9S');
