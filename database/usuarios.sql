-- ============================================================
-- Migración: tabla de usuarios para el login con password_hash.
-- Reemplaza las credenciales en texto plano por un hash bcrypt.
--
-- Correr este archivo en AMBAS bases (sin tocar la tabla actores):
--   * Local:        seleccionar guardianes_db en phpMyAdmin e importar.
--   * InfinityFree: seleccionar if0_XXXX_guardianes e importar.
--
-- Usuario: admin   /   Contraseña: admin123
-- (la contraseña viaja hasheada; el texto plano NO se guarda nunca)
-- ============================================================

DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    usuario  VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO usuarios (usuario, password) VALUES
('admin', '$2y$12$DxnF35Dnj4ezJF88u8d.wODgJh2rXmr7NhORVqWKReCtc74aYIO9S');
