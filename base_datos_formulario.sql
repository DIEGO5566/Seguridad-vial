-- ============================================
--  BASE DE DATOS: FORMULARIO DE REGISTRO
-- ============================================

CREATE DATABASE IF NOT EXISTS formulario_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_spanish_ci;

USE formulario_db;

-- --------------------------------------------
--  TABLA: alumnos
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS alumnos (
    id                INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    matricula         VARCHAR(20)      NOT NULL UNIQUE,
    apellido_paterno  VARCHAR(60)      NOT NULL,
    apellido_materno  VARCHAR(60)      NOT NULL,
    nombres           VARCHAR(100)     NOT NULL,
    fecha_nacimiento  DATE             NOT NULL,
    edad              TINYINT UNSIGNED NOT NULL,
    genero            ENUM('Masculino','Femenino','Otro') NOT NULL,
    telefono          VARCHAR(15)      NOT NULL,
    direccion         VARCHAR(255)     NOT NULL,
    nombre_tutor      VARCHAR(180)     NOT NULL,
    fecha_registro    TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_matricula      (matricula),
    INDEX idx_apellidos      (apellido_paterno, apellido_materno)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_spanish_ci
  COMMENT='Registro de alumnos capturado desde el formulario web';

-- --------------------------------------------
--  DATOS DE EJEMPLO
-- --------------------------------------------
INSERT INTO alumnos
    (matricula, apellido_paterno, apellido_materno, nombres,
     fecha_nacimiento, edad, genero, telefono, direccion, nombre_tutor)
VALUES
    ('2024-001', 'García',    'López',    'Carlos Eduardo',
     '2008-03-15', 16, 'Masculino', '5551234567',
     'Av. Reforma 100, CDMX', 'María López Hernández'),

    ('2024-002', 'Martínez',  'Ramírez',  'Ana Sofía',
     '2009-07-22', 15, 'Femenino',  '5559876543',
     'Calle Juárez 45, Guadalajara', 'Roberto Martínez Cruz'),

    ('2024-003', 'Hernández', 'Torres',   'Luis Ángel',
     '2007-11-08', 17, 'Masculino', '5554561230',
     'Blvd. Kukulcán 32, Mérida', 'Patricia Torres Vega');

-- --------------------------------------------
--  VISTA: nombre completo + datos clave
-- --------------------------------------------
CREATE OR REPLACE VIEW vista_alumnos AS
SELECT
    id,
    matricula,
    CONCAT(apellido_paterno, ' ', apellido_materno, ', ', nombres) AS nombre_completo,
    fecha_nacimiento,
    edad,
    genero,
    telefono,
    nombre_tutor,
    fecha_registro
FROM alumnos;

-- --------------------------------------------
--  PROCEDIMIENTO: buscar alumno por matrícula
-- --------------------------------------------
DELIMITER $$
CREATE PROCEDURE IF NOT EXISTS buscar_alumno(IN p_matricula VARCHAR(20))
BEGIN
    SELECT * FROM alumnos WHERE matricula = p_matricula;
END$$
DELIMITER ;

-- --------------------------------------------
--  PROCEDIMIENTO: listar todos los alumnos
-- --------------------------------------------
DELIMITER $$
CREATE PROCEDURE IF NOT EXISTS listar_alumnos()
BEGIN
    SELECT * FROM vista_alumnos ORDER BY apellido_paterno, apellido_materno;
END$$
DELIMITER ;
