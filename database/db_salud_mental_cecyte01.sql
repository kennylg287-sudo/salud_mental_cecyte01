-- ============================================================================
-- BASE DE DATOS: db_salud_mental_cecyte01
-- PROYECTO: Portal Web de Salud Mental - CECyTE Plantel 01 Oaxaca
-- MATERIA: MIVSI - Construye Aplicaciones Web
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `db_salud_mental_cecyte01` 
DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;

USE `db_salud_mental_cecyte01`;

-- ----------------------------------------------------------------------------
-- Tabla 1: alumnos (Estudiantes del Plantel 01)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `alumnos` (
  `id_alumno` INT NOT NULL AUTO_INCREMENT,
  `matricula` VARCHAR(20) NOT NULL,
  `nombre` VARCHAR(100) NOT NULL,
  `grupo` VARCHAR(20) NOT NULL,
  `especialidad` VARCHAR(60) NOT NULL,
  `fecha_registro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_alumno`),
  UNIQUE INDEX `uk_matricula` (`matricula` ASC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- ----------------------------------------------------------------------------
-- Tabla 2: citas_orientacion (Solicitudes y registro emocional en tiempo real)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `citas_orientacion` (
  `id_cita` INT NOT NULL AUTO_INCREMENT,
  `id_alumno` INT NOT NULL,
  `estado_animo` ENUM('Tranquilo', 'Motivado', 'Cansado', 'Estresado', 'Abrumado') NOT NULL,
  `motivo` VARCHAR(120) NOT NULL,
  `comentario` TEXT NULL,
  `estatus` ENUM('Pendiente', 'En seguimiento', 'Atendida') DEFAULT 'Pendiente',
  `fecha_solicitud` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_cita`),
  INDEX `fk_cita_alumno_idx` (`id_alumno` ASC),
  CONSTRAINT `fk_cita_alumno`
    FOREIGN KEY (`id_alumno`)
    REFERENCES `alumnos` (`id_alumno`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- ----------------------------------------------------------------------------
-- Registros iniciales de prueba
-- ----------------------------------------------------------------------------
INSERT IGNORE INTO `alumnos` (`matricula`, `nombre`, `grupo`, `especialidad`) VALUES
('24354560', 'Kenny Germán López García', '502', 'Programación'),
('24354561', 'Jonathan Rafael', '502', 'Programación'),
('24354562', 'Heydi Martínez Ruiz', '502', 'Programación');

INSERT INTO `citas_orientacion` (`id_alumno`, `estado_animo`, `motivo`, `comentario`, `estatus`) VALUES
(1, 'Motivado', 'Organización de tiempos en proyectos finales', 'Busco recomendaciones para equilibrar tareas y descanso.', 'Atendida'),
(2, 'Estresado', 'Ansiedad antes de evaluaciones prácticas', 'Me cuesta concentrarme cuando se juntan entregas.', 'En seguimiento'),
(3, 'Cansado', 'Higiene del sueño y fatiga por pantallas', 'Duermo tarde estudiando y me siento agotada en clase.', 'Pendiente');
