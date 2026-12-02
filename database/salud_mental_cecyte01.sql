-- ============================================================================
-- BASE DE DATOS: salud_mental_cecyte01
-- PROYECTO: Portal Informativo y de Atención de Salud Mental - CECyTE Plantel 01 Oaxaca
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `salud_mental_cecyte01` 
DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;

USE `salud_mental_cecyte01`;

CREATE TABLE IF NOT EXISTS `alumnos` (
  `id_alumno` INT NOT NULL AUTO_INCREMENT,
  `matricula` VARCHAR(20) NOT NULL,
  `nombre_completo` VARCHAR(120) NOT NULL,
  `semestre_grupo` VARCHAR(20) NOT NULL,
  `especialidad` VARCHAR(60) NOT NULL,
  `correo_institucional` VARCHAR(100) NULL,
  `fecha_registro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_alumno`),
  UNIQUE INDEX `uk_matricula` (`matricula` ASC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

CREATE TABLE IF NOT EXISTS `solicitudes_atencion` (
  `id_solicitud` INT NOT NULL AUTO_INCREMENT,
  `id_alumno` INT NOT NULL,
  `nivel_estres` ENUM('Bajo', 'Moderado', 'Alto', 'Crítico') NOT NULL,
  `motivo_consulta` VARCHAR(100) NOT NULL,
  `descripcion_breve` TEXT NOT NULL,
  `modalidad` ENUM('Presencial (Orientación Educativa)', 'En línea') DEFAULT 'Presencial (Orientación Educativa)',
  `estatus` ENUM('Pendiente', 'En seguimiento', 'Atendida') DEFAULT 'Pendiente',
  `fecha_solicitud` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_solicitud`),
  INDEX `fk_solicitud_alumno_idx` (`id_alumno` ASC),
  CONSTRAINT `fk_solicitud_alumno`
    FOREIGN KEY (`id_alumno`)
    REFERENCES `alumnos` (`id_alumno`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

INSERT IGNORE INTO `alumnos` (`matricula`, `nombre_completo`, `semestre_grupo`, `especialidad`, `correo_institucional`) VALUES
('24354560', 'Heydi Martínez Ruiz', '502', 'Programación', 'heydi.mr@cecyteo.edu.mx'),
('24354561', 'Benjamín Sánchez López', '502', 'Programación', 'benjamin.sl@cecyteo.edu.mx'),
('24354562', 'Jolette Cruz Hernández', '301', 'Soporte y Mantenimiento', 'jolette.ch@cecyteo.edu.mx');

INSERT INTO `solicitudes_atencion` (`id_alumno`, `nivel_estres`, `motivo_consulta`, `descripcion_breve`, `modalidad`, `estatus`) VALUES
(1, 'Moderado', 'Ansiedad por exámenes parciales', 'Dificultad para concentrarse y dormir durante semana de evaluaciones.', 'Presencial (Orientación Educativa)', 'Atendida'),
(2, 'Alto', 'Sobrecarga académica y proyectos', 'Sensación constante de agotamiento al combinar prácticas y materias.', 'Presencial (Orientación Educativa)', 'En seguimiento'),
(3, 'Bajo', 'Orientación vocacional y manejo de emociones', 'Interés en técnicas de organización y control de estrés.', 'En línea', 'Pendiente');
