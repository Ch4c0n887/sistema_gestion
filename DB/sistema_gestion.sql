-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 07-12-2026 a las 05:52:46
-- Versión del servidor: 8.0.30
-- Versión de PHP: 8.4.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `sistema_gestion`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `area_conocimiento`
--

CREATE TABLE `area_conocimiento` (
  `id_area_conocimiento` int NOT NULL,
  `codigo_area_conocimiento` varchar(30) NOT NULL,
  `nombre_area_conocimiento` varchar(100) NOT NULL,
  `descripcion` varchar(200) NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ;

--
-- Volcado de datos para la tabla `area_conocimiento`
--

INSERT INTO `area_conocimiento` (`id_area_conocimiento`, `codigo_area_conocimiento`, `nombre_area_conocimiento`, `descripcion`, `estado`) VALUES
(1, 'AC-ING', 'Ingeniería y Tecnología', 'Sistemas, redes, electrónica y desarrollo tecnológico', 'Activo'),
(2, 'AC-EDU', 'Educación y Pedagogía', 'Formación docente y orientación académica', 'Activo'),
(3, 'AC-AGR', 'Ciencias Agrícolas', 'Producción agroalimentaria y agroecología', 'Activo'),
(4, 'AC-ADM', 'Ciencias Sociales y Administrativas', 'Contabilidad, gestión y emprendimiento', 'Activo');

--
-- Disparadores `area_conocimiento`
--
DELIMITER $$
CREATE TRIGGER `trg_bi_area_conocimiento_codigo` BEFORE INSERT ON `area_conocimiento` FOR EACH ROW BEGIN
  IF NEW.codigo_area_conocimiento IS NULL OR TRIM(NEW.codigo_area_conocimiento) = '' THEN
    SET NEW.codigo_area_conocimiento = CONCAT('AC-', UPPER(SUBSTRING(REPLACE(NEW.nombre_area_conocimiento, ' ', ''), 1, 3)), '-', FLOOR(100 + RAND() * 900));
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `area_de_formacion`
--

CREATE TABLE `area_de_formacion` (
  `codigo_area_formacion` int NOT NULL,
  `codigo` varchar(30) NOT NULL,
  `nombre_area` varchar(100) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `codigo_curso` int NOT NULL,
  `fecha_registro` date NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ;

--
-- Volcado de datos para la tabla `area_de_formacion`
--

INSERT INTO `area_de_formacion` (`codigo_area_formacion`, `codigo`, `nombre_area`, `descripcion`, `codigo_curso`, `fecha_registro`, `estado`) VALUES
(1, 'AR-AGRO', 'Producción Agrícola', 'Técnicas de cultivo sustentable y gestión del suelo.', 2, '2026-01-20', 'Activo'),
(2, 'AR-SFTW', 'Desarrollo de Software', 'Programación, arquitectura de sistemas y bases de datos.', 2, '2026-03-05', 'Activo'),
(3, '123434', 'PRODUCCION', 'TIENES FINALIDAD', 1, '2026-12-07', 'Activo');

--
-- Disparadores `area_de_formacion`
--
DELIMITER $$
CREATE TRIGGER `trg_bi_area_formacion_codigo` BEFORE INSERT ON `area_de_formacion` FOR EACH ROW BEGIN
  IF NEW.codigo IS NULL OR TRIM(NEW.codigo) = '' OR NEW.codigo = 'AR-GEN' THEN
    SET NEW.codigo = CONCAT('AR-', UPPER(SUBSTRING(REPLACE(NEW.nombre_area, ' ', ''), 1, 4)), '-', FLOOR(100 + RAND() * 900));
  END IF;
  IF NEW.fecha_registro IS NULL THEN
    SET NEW.fecha_registro = CURDATE();
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cursos`
--

CREATE TABLE `cursos` (
  `codigo_curso` int NOT NULL,
  `codigo` varchar(50) NOT NULL,
  `nombre_curso` varchar(150) NOT NULL,
  `codigo_programa` int NOT NULL,
  `duracion` varchar(50) NOT NULL,
  `modalidad` varchar(50) NOT NULL DEFAULT 'Presencial',
  `turno` varchar(50) NOT NULL DEFAULT 'Mañana',
  `cupo_maximo` int NOT NULL DEFAULT '25',
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ;

--
-- Volcado de datos para la tabla `cursos`
--

INSERT INTO `cursos` (`codigo_curso`, `codigo`, `nombre_curso`, `codigo_programa`, `duracion`, `modalidad`, `turno`, `cupo_maximo`, `estado`) VALUES
(1, 'CUR-001', 'cultivos organicos', 5, '40', 'Virtual', 'Mañana', 12, 'Activo'),
(2, 'CUR-002', 'desarrollo web', 6, '60', 'Virtual', 'Mañana', 25, 'Activo'),
(3, 'CUR-003', 'panaderia', 10, '20', 'Presencial', 'Tarde', 30, 'Activo'),
(4, 'CUR-004', 'artesanal', 11, '20', 'Presencial', 'Mañana', 30, 'Activo'),
(5, 'CURS12', 'Ceramica', 5, '42', 'Presencial', 'Mañana', 25, 'Activo');

--
-- Disparadores `cursos`
--
DELIMITER $$
CREATE TRIGGER `trg_bi_cursos_codigo` BEFORE INSERT ON `cursos` FOR EACH ROW BEGIN
  IF NEW.codigo IS NULL OR TRIM(NEW.codigo) = '' THEN
    SET NEW.codigo = CONCAT('CUR-', DATE_FORMAT(NOW(), '%y%m'), '-', FLOOR(100 + RAND() * 900));
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `documentacion`
--

CREATE TABLE `documentacion` (
  `codigo_documentacion` int NOT NULL,
  `descripcion` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `especialidad`
--

CREATE TABLE `especialidad` (
  `codigo_especialidad` int NOT NULL,
  `codigo` varchar(30) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `id_area_conocimiento` int NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ;

--
-- Volcado de datos para la tabla `especialidad`
--

INSERT INTO `especialidad` (`codigo_especialidad`, `codigo`, `descripcion`, `id_area_conocimiento`, `estado`) VALUES
(1, 'ESP-SIST', 'Ingeniero en Sistemas / Informática', 1, 'Activo'),
(2, 'ESP-EDUC', 'Licenciado en Educación', 2, 'Activo'),
(3, '12345', 'ingeniero en agronomia', 3, 'Activo');

--
-- Disparadores `especialidad`
--
DELIMITER $$
CREATE TRIGGER `trg_bi_especialidad_codigo` BEFORE INSERT ON `especialidad` FOR EACH ROW BEGIN
  IF NEW.codigo IS NULL OR TRIM(NEW.codigo) = '' THEN
    SET NEW.codigo = CONCAT('ESP-', UPPER(SUBSTRING(REPLACE(NEW.descripcion, ' ', ''), 1, 4)), '-', FLOOR(100 + RAND() * 900));
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado`
--

CREATE TABLE `estado` (
  `id_estado` int NOT NULL,
  `codigo_estado` varchar(30) NOT NULL,
  `nombre_estado` varchar(100) NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ;

--
-- Volcado de datos para la tabla `estado`
--

INSERT INTO `estado` (`id_estado`, `codigo_estado`, `nombre_estado`, `estado`) VALUES
(1, 'EST-PORT', 'Portuguesa', 'Activo'),
(2, 'EST-LARA', 'Lara', 'Activo'),
(3, 'EST-BARI', 'Barinas', 'Activo'),
(4, 'lara-j', 'Baruisi', 'Activo');

--
-- Disparadores `estado`
--
DELIMITER $$
CREATE TRIGGER `trg_bi_estado_codigo` BEFORE INSERT ON `estado` FOR EACH ROW BEGIN
  IF NEW.codigo_estado IS NULL OR TRIM(NEW.codigo_estado) = '' THEN
    SET NEW.codigo_estado = CONCAT('EST-', UPPER(SUBSTRING(REPLACE(NEW.nombre_estado, ' ', ''), 1, 4)), '-', FLOOR(100 + RAND() * 900));
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiante`
--

CREATE TABLE `estudiante` (
  `cedula` varchar(20) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `sexo` varchar(1) NOT NULL,
  `lugar_nacimiento` varchar(150) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `direccion_habitacion` text NOT NULL,
  `correo` varchar(100) NOT NULL,
  `profesion_oficio` varchar(100) NOT NULL,
  `trabaja` tinyint(1) NOT NULL DEFAULT '0',
  `lugar_trabajo` varchar(150) DEFAULT NULL,
  `carga_familiar` int NOT NULL DEFAULT '0',
  `religion` varchar(50) NOT NULL,
  `estudia` tinyint(1) NOT NULL DEFAULT '0',
  `institucion` varchar(150) DEFAULT NULL,
  `grado_instruccion` varchar(50) NOT NULL,
  `edad` int NOT NULL,
  `id_estado` int DEFAULT NULL,
  `id_municipio` int DEFAULT NULL,
  `id_parroquia` int DEFAULT NULL,
  `id_lugar_trabajo` int DEFAULT NULL,
  `id_institucion` int DEFAULT NULL,
  `id_grado` int DEFAULT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ;

--
-- Volcado de datos para la tabla `estudiante`
--

INSERT INTO `estudiante` (`cedula`, `nombres`, `apellidos`, `fecha_nacimiento`, `sexo`, `lugar_nacimiento`, `telefono`, `direccion_habitacion`, `correo`, `profesion_oficio`, `trabaja`, `lugar_trabajo`, `carga_familiar`, `religion`, `estudia`, `institucion`, `grado_instruccion`, `edad`, `id_estado`, `id_municipio`, `id_parroquia`, `id_lugar_trabajo`, `id_institucion`, `id_grado`, `estado`) VALUES
('32127445', 'rommer', 'chacon', '2007-07-24', 'M', 'esteller, Turén, Portuguesa', '04127421421', 'paez', 'chaconrommer12@gmail.com', 'tecnico', 1, 'Comercio / Empresa Privada', 6, 'catolico', 1, 'UNELLEZ', 'Técnico Superior Universitario', 19, 1, 3, 6, 3, 2, 6, 'Activo'),
('32127665', 'rommer', 'chacon', '2007-04-27', 'M', 'Araure, Araure, Portuguesa', '04127421421', 'paez', 'chaconrommer12@gmail.com', 'tecnico', 1, 'Trabajador Independiente / Cuenta Propia', 6, 'musulmal', 1, 'Escuela de Emprendimiento Amalia Morandi', 'Primaria incompleta', 19, 1, 2, 4, 1, 3, 2, 'Activo'),
('32127885', 'rommmer jesus', 'chacon ianniello', '2007-07-24', 'M', 'Acarigua, Páez, Portuguesa', '04127421421', 'paez', 'chaconrommer12@gmail.com', 'tecnico', 1, 'Alcaldía / Ente Público', 6, 'catolico', 1, 'Escuela de Emprendimiento Amalia Morandi', 'Primaria incompleta', 19, 1, 1, 1, 2, 3, 2, 'Activo'),
('32127995', 'tutoriales', 'juegos y diversion', '2007-07-24', 'F', 'Acarigua, Páez, Portuguesa', '04127421421', 'paez', 'chaconrommer12@gmail.com', 'administrador', 1, 'Comercio / Empresa Privada', 6, 'catolico', 1, 'UNELLEZ', 'Secundaria incompleta', 19, 1, 1, 1, 3, 2, 4, 'Activo'),
('32128445', 'rommer', 'chacon', '2002-07-27', 'M', 'esteller, Turén, Portuguesa', '04127421', 'el paez', 'chaconrommer12@gmail.com', 'tecnico', 0, 'No aplica', 6, 'catolico', 0, 'Ninguna', 'Postgrado', 24, 1, 3, 6, NULL, NULL, NULL, 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grado_instruccion`
--

CREATE TABLE `grado_instruccion` (
  `id_grado` int NOT NULL,
  `codigo_grado` varchar(30) NOT NULL,
  `nombre_grado` varchar(100) NOT NULL,
  `nivel_orden` int NOT NULL DEFAULT '1',
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ;

--
-- Volcado de datos para la tabla `grado_instruccion`
--

INSERT INTO `grado_instruccion` (`id_grado`, `codigo_grado`, `nombre_grado`, `nivel_orden`, `estado`) VALUES
(1, 'GRD-SIN', 'Sin instrucción', 1, 'Activo'),
(2, 'GRD-PRI-I', 'Primaria incompleta', 2, 'Activo'),
(3, 'GRD-PRI-C', 'Primaria completa', 3, 'Activo'),
(4, 'GRD-SEC-I', 'Secundaria incompleta', 4, 'Activo'),
(5, 'GRD-SEC-C', 'Secundaria completa (Bachiller)', 5, 'Activo'),
(6, 'GRD-TSU', 'Técnico Superior Universitario', 6, 'Activo'),
(7, 'GRD-UNI', 'Universitario', 7, 'Activo'),
(8, 'GRD-POST', 'Postgrado', 8, 'Activo'),
(9, 'grofa', 'Tecnico Medio', 1, 'Activo');

--
-- Disparadores `grado_instruccion`
--
DELIMITER $$
CREATE TRIGGER `trg_bi_grado_codigo` BEFORE INSERT ON `grado_instruccion` FOR EACH ROW BEGIN
  IF NEW.codigo_grado IS NULL OR TRIM(NEW.codigo_grado) = '' THEN
    SET NEW.codigo_grado = CONCAT('GRD-', UPPER(SUBSTRING(REPLACE(NEW.nombre_grado, ' ', ''), 1, 4)), '-', FLOOR(100 + RAND() * 900));
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `institucion_educativa`
--

CREATE TABLE `institucion_educativa` (
  `id_institucion` int NOT NULL,
  `codigo_institucion` varchar(30) NOT NULL,
  `nombre_institucion` varchar(150) NOT NULL,
  `tipo_institucion` varchar(50) NOT NULL DEFAULT 'Pública',
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ;

--
-- Volcado de datos para la tabla `institucion_educativa`
--

INSERT INTO `institucion_educativa` (`id_institucion`, `codigo_institucion`, `nombre_institucion`, `tipo_institucion`, `estado`) VALUES
(1, 'INST-UPTP', 'UPTP Juan de Jesús Montilla', 'Pública', 'Activo'),
(2, 'INST-UNELLEZ', 'UNELLEZ', 'Pública', 'Activo'),
(3, 'INST-AMALIA', 'Escuela de Emprendimiento Amalia Morandi', 'Pública', 'Activo'),
(4, 'INST-004', 'asa', 'Privada', 'Inactivo'),
(5, 'esfsgsd', 'San antonio', 'Privada', 'Activo');

--
-- Disparadores `institucion_educativa`
--
DELIMITER $$
CREATE TRIGGER `trg_bi_institucion_codigo` BEFORE INSERT ON `institucion_educativa` FOR EACH ROW BEGIN
  IF NEW.codigo_institucion IS NULL OR TRIM(NEW.codigo_institucion) = '' THEN
    SET NEW.codigo_institucion = CONCAT('INST-', UPPER(SUBSTRING(REPLACE(NEW.nombre_institucion, ' ', ''), 1, 4)), '-', FLOOR(100 + RAND() * 900));
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lapso`
--

CREATE TABLE `lapso` (
  `codigo_lapso` int NOT NULL,
  `codigo` varchar(30) NOT NULL,
  `descripcion_lapso` varchar(100) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `fecha_lapso` date NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `lapso`
--

INSERT INTO `lapso` (`codigo_lapso`, `codigo`, `descripcion_lapso`, `fecha_inicio`, `fecha_fin`, `fecha_lapso`, `estado`) VALUES
(1, 'LAP-2026-I', 'Primer Período Académico 2026', '2026-10-15', '2026-12-15', '2026-10-15', 'Inactivo'),
(2, 'LAP-2026-II', 'Segundo Período Académico 2026', '2026-08-01', '2026-12-15', '2026-08-01', 'Inactivo'),
(3, '123', 'lapso', '2026-12-08', '2027-01-01', '2026-12-08', 'Activo'),
(4, '2027-11', 'Lapso-2027', '2026-12-05', '2026-12-06', '2026-12-05', 'Inactivo');

--
-- Disparadores `lapso`
--
DELIMITER $$
CREATE TRIGGER `trg_bi_lapso_codigo` BEFORE INSERT ON `lapso` FOR EACH ROW BEGIN
  IF NEW.codigo IS NULL OR TRIM(NEW.codigo) = '' THEN
    SET NEW.codigo = CONCAT('LAP-', YEAR(CURDATE()), '-', FLOOR(100 + RAND() * 900));
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lugar_trabajo`
--

CREATE TABLE `lugar_trabajo` (
  `id_lugar_trabajo` int NOT NULL,
  `codigo_trabajo` varchar(30) NOT NULL,
  `nombre_lugar_trabajo` varchar(150) NOT NULL,
  `sector` varchar(50) NOT NULL DEFAULT 'Público',
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ;

--
-- Volcado de datos para la tabla `lugar_trabajo`
--

INSERT INTO `lugar_trabajo` (`id_lugar_trabajo`, `codigo_trabajo`, `nombre_lugar_trabajo`, `sector`, `estado`) VALUES
(1, 'TRB-INDEP', 'Trabajador Independiente / Cuenta Propia', 'Independiente', 'Activo'),
(2, 'TRB-ALCAL', 'Alcaldía / Ente Público', 'Público', 'Activo'),
(3, 'TRB-COMER', 'Comercio / Empresa Privada', 'Privado', 'Activo');

--
-- Disparadores `lugar_trabajo`
--
DELIMITER $$
CREATE TRIGGER `trg_bi_lugar_trabajo_codigo` BEFORE INSERT ON `lugar_trabajo` FOR EACH ROW BEGIN
  IF NEW.codigo_trabajo IS NULL OR TRIM(NEW.codigo_trabajo) = '' THEN
    SET NEW.codigo_trabajo = CONCAT('TRB-', UPPER(SUBSTRING(REPLACE(NEW.nombre_lugar_trabajo, ' ', ''), 1, 4)), '-', FLOOR(100 + RAND() * 900));
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `motor_asociado`
--

CREATE TABLE `motor_asociado` (
  `codigo_motor` int NOT NULL,
  `codigo` varchar(50) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text NOT NULL,
  `numero_motor` varchar(50) DEFAULT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ;

--
-- Volcado de datos para la tabla `motor_asociado`
--

INSERT INTO `motor_asociado` (`codigo_motor`, `codigo`, `nombre`, `descripcion`, `numero_motor`, `estado`) VALUES
(8, 'MOT-001', 'Agroalimentario', 'Producción y soberanía agroalimentaria', '1', 'Activo'),
(9, 'MOT-002', 'Telecomunicaciones e Informática', 'Desarrollo de software y redes', '2', 'Activo'),
(10, 'MOT-003', 'Economía Comunal y Social', 'Emprendimiento y producción artesanal', '3', 'Activo'),
(11, 'MOT-004', 'Socio Productivo', 'Proyectos socio productivos regionales', '4', 'Activo'),
(12, 'MOT-005', 'Industrial', 'Mantenimiento e industria nacional', '5', 'Activo'),
(13, 'rommer', 'hpla', 'tedtgd', NULL, 'Activo');

--
-- Disparadores `motor_asociado`
--
DELIMITER $$
CREATE TRIGGER `trg_bi_motor_codigo` BEFORE INSERT ON `motor_asociado` FOR EACH ROW BEGIN
  IF NEW.codigo IS NULL OR TRIM(NEW.codigo) = '' THEN
    SET NEW.codigo = CONCAT('MOT-', LPAD(FLOOR(1 + RAND() * 999), 3, '0'));
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `municipio`
--

CREATE TABLE `municipio` (
  `id_municipio` int NOT NULL,
  `codigo_municipio` varchar(30) NOT NULL,
  `nombre_municipio` varchar(100) NOT NULL,
  `id_estado` int NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ;

--
-- Volcado de datos para la tabla `municipio`
--

INSERT INTO `municipio` (`id_municipio`, `codigo_municipio`, `nombre_municipio`, `id_estado`, `estado`) VALUES
(1, 'MUN-PAEZ', 'Páez', 1, 'Activo'),
(2, 'MUN-ARAURE', 'Araure', 1, 'Activo'),
(3, 'MUN-TUREN', 'Turén', 1, 'Activo'),
(4, 'MUN-IRIB', 'Iribarren', 2, 'Activo'),
(5, 'MUN-ELBR-589', 'EL bruzual', 3, 'Activo'),
(6, 'MUN-ROMM-271', 'rommer', 3, 'Activo'),
(7, 'MUN-SANJ-932', 'San juan', 2, 'Activo');

--
-- Disparadores `municipio`
--
DELIMITER $$
CREATE TRIGGER `trg_bi_municipio_codigo` BEFORE INSERT ON `municipio` FOR EACH ROW BEGIN
  IF NEW.codigo_municipio IS NULL OR TRIM(NEW.codigo_municipio) = '' THEN
    SET NEW.codigo_municipio = CONCAT('MUN-', UPPER(SUBSTRING(REPLACE(NEW.nombre_municipio, ' ', ''), 1, 4)), '-', FLOOR(100 + RAND() * 900));
  END IF;
  IF NEW.estado IS NULL OR TRIM(NEW.estado) = '' THEN
    SET NEW.estado = 'Activo';
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `parroquia`
--

CREATE TABLE `parroquia` (
  `id_parroquia` int NOT NULL,
  `codigo_parroquia` varchar(30) NOT NULL,
  `nombre_parroquia` varchar(100) NOT NULL,
  `id_municipio` int NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ;

--
-- Volcado de datos para la tabla `parroquia`
--

INSERT INTO `parroquia` (`id_parroquia`, `codigo_parroquia`, `nombre_parroquia`, `id_municipio`, `estado`) VALUES
(1, 'PAR-ACAR', 'Acarigua', 1, 'Activo'),
(2, 'PAR-PAYA', 'Payara', 1, 'Activo'),
(3, 'PAR-PIMPI', 'Pimpinela', 1, 'Activo'),
(4, 'PAR-ARAU', 'Araure', 2, 'Activo'),
(5, 'PAR-VBRU', 'Villa Bruzual', 3, 'Inactivo'),
(6, 'PAR-ESTE', 'esteller', 3, 'Activo'),
(7, 'PAR-CANE', 'Canelones', 3, 'Activo');

--
-- Disparadores `parroquia`
--
DELIMITER $$
CREATE TRIGGER `trg_bi_parroquia_codigo` BEFORE INSERT ON `parroquia` FOR EACH ROW BEGIN
  IF NEW.codigo_parroquia IS NULL OR TRIM(NEW.codigo_parroquia) = '' THEN
    SET NEW.codigo_parroquia = CONCAT('PAR-', UPPER(SUBSTRING(REPLACE(NEW.nombre_parroquia, ' ', ''), 1, 4)), '-', FLOOR(100 + RAND() * 900));
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `usuario_id` int NOT NULL,
  `token_hash` char(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `planilla`
--

CREATE TABLE `planilla` (
  `cod_planilla` int NOT NULL,
  `codigo_planilla` varchar(30) NOT NULL,
  `fecha_inscripcion` date NOT NULL,
  `turno` varchar(50) NOT NULL,
  `turno_2` varchar(50) DEFAULT NULL,
  `cancelacion_ficha` tinyint(1) NOT NULL DEFAULT '1',
  `cod_curso` int NOT NULL,
  `cod_curso_2` int DEFAULT NULL,
  `cod_estudiante` varchar(20) NOT NULL,
  `codigo_lapso` int DEFAULT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `planilla`
--

INSERT INTO `planilla` (`cod_planilla`, `codigo_planilla`, `fecha_inscripcion`, `turno`, `turno_2`, `cancelacion_ficha`, `cod_curso`, `cod_curso_2`, `cod_estudiante`, `codigo_lapso`, `estado`) VALUES
(1, 'PLN-20261207-892', '2026-12-07', 'Mañana', 'Mañana', 0, 1, 2, '32127885', 3, 'Activo');

--
-- Disparadores `planilla`
--
DELIMITER $$
CREATE TRIGGER `trg_bi_planilla_codigo` BEFORE INSERT ON `planilla` FOR EACH ROW BEGIN
  IF NEW.codigo_planilla IS NULL OR TRIM(NEW.codigo_planilla) = '' THEN
    SET NEW.codigo_planilla = CONCAT('PLN-', DATE_FORMAT(NOW(), '%Y%m%d'), '-', FLOOR(100 + RAND() * 900));
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesor`
--

CREATE TABLE `profesor` (
  `cedula` varchar(20) NOT NULL,
  `nombre_profesor` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `edad` int NOT NULL,
  `sexo` varchar(1) NOT NULL,
  `lugar_nacimiento` varchar(150) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `direccion_habitacion` text NOT NULL,
  `correo_electronico` varchar(100) NOT NULL,
  `id_estado` int NOT NULL,
  `id_municipio` int NOT NULL,
  `id_parroquia` int NOT NULL,
  `codigo_especialidad` int NOT NULL,
  `codigo_area_formacion` int DEFAULT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ;

--
-- Volcado de datos para la tabla `profesor`
--

INSERT INTO `profesor` (`cedula`, `nombre_profesor`, `apellidos`, `fecha_nacimiento`, `edad`, `sexo`, `lugar_nacimiento`, `telefono`, `direccion_habitacion`, `correo_electronico`, `id_estado`, `id_municipio`, `id_parroquia`, `codigo_especialidad`, `codigo_area_formacion`, `estado`) VALUES
('27956856', 'rommer', 'jose', '2007-07-24', 19, 'M', 'Araure, Araure, Portuguesa', '04127421421', 'guanare', 'chaconrommer12@gmail.com', 1, 2, 4, 1, 2, 'Activo'),
('32127995', 'ROMMER', 'CHACON', '2007-07-24', 19, 'M', 'Portuguesa, Araure, Araure', '04127421421', 'MI CASA', 'chaconrommer12@gmail.com', 1, 2, 4, 3, NULL, 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesor_area_formacion`
--

CREATE TABLE `profesor_area_formacion` (
  `id_asignacion` int NOT NULL,
  `cedula_profesor` varchar(20) NOT NULL,
  `codigo_especialidad` int DEFAULT NULL,
  `codigo_area_formacion` int NOT NULL,
  `fecha_asignacion` date DEFAULT NULL,
  `observacion` varchar(150) DEFAULT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `programa`
--

CREATE TABLE `programa` (
  `codigo_programa` int NOT NULL,
  `nombre_programa` varchar(100) NOT NULL,
  `codigo_motor_asociado` int NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ;

--
-- Volcado de datos para la tabla `programa`
--

INSERT INTO `programa` (`codigo_programa`, `nombre_programa`, `codigo_motor_asociado`, `estado`) VALUES
(5, 'PRODUCCION ARTESANAL', 8, 'Activo'),
(6, 'Sistemas e Informática', 9, 'Activo'),
(7, 'Innovación Tecnológica', 9, 'Activo'),
(8, 'Desarrollo Socio Comunitario', 9, 'Activo'),
(10, 'Gastronomía y Panadería', 10, 'Activo'),
(11, 'Producción Artesanal', 10, 'Activo'),
(13, 'PRODUCCION ARTESANAL', 13, 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `requisitos`
--

CREATE TABLE `requisitos` (
  `id_requisito` int NOT NULL,
  `fecha` date NOT NULL,
  `codigo_planilla` int NOT NULL,
  `codigo_documentacion` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `rol_id` int NOT NULL,
  `rol_descripcion` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `rol_estatus` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`rol_id`, `rol_descripcion`, `rol_estatus`) VALUES
(1, 'Administrador', 1),
(5, 'Director', 1),
(6, 'Administrativo', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `usuario_id` int NOT NULL,
  `usuario_nombre` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `usuario_apellido` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `usuario_email` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `usuario_telefono` varchar(15) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `usuario_rol` int NOT NULL,
  `usuario_username` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `usuario_password` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_spanish2_ci NOT NULL,
  `usuario_estatus` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`usuario_id`, `usuario_nombre`, `usuario_apellido`, `usuario_email`, `usuario_telefono`, `usuario_rol`, `usuario_username`, `usuario_password`, `usuario_estatus`) VALUES
(1, 'Administrador', 'Principal', 'Administrador@gmail.com', '00000000000', 1, 'Administrador', 'OHJBc0x0VUdJN2VUWkIwSmJNbHdYQT09', 1),
(3, 'ROMMER', 'CHACON', 'chaconrommer12@gmail.com', '04127421421', 1, 'ROMMER13', 'ZTdYNkRKRFk1blpqNHdMTmxjSmN3dz09', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `area_conocimiento`
--
ALTER TABLE `area_conocimiento`
  ADD PRIMARY KEY (`id_area_conocimiento`),
  ADD UNIQUE KEY `uk_codigo_area_conocimiento` (`codigo_area_conocimiento`);

--
-- Indices de la tabla `area_de_formacion`
--
ALTER TABLE `area_de_formacion`
  ADD PRIMARY KEY (`codigo_area_formacion`),
  ADD UNIQUE KEY `uk_area_form_codigo` (`codigo`),
  ADD KEY `codigo_curso` (`codigo_curso`);

--
-- Indices de la tabla `cursos`
--
ALTER TABLE `cursos`
  ADD PRIMARY KEY (`codigo_curso`),
  ADD UNIQUE KEY `uk_curso_codigo` (`codigo`),
  ADD UNIQUE KEY `uk_curso_programa_nombre` (`codigo_programa`,`nombre_curso`),
  ADD KEY `codigo_programa` (`codigo_programa`);

--
-- Indices de la tabla `documentacion`
--
ALTER TABLE `documentacion`
  ADD PRIMARY KEY (`codigo_documentacion`);

--
-- Indices de la tabla `especialidad`
--
ALTER TABLE `especialidad`
  ADD PRIMARY KEY (`codigo_especialidad`),
  ADD UNIQUE KEY `uk_especialidad_codigo` (`codigo`),
  ADD KEY `id_area_conocimiento` (`id_area_conocimiento`);

--
-- Indices de la tabla `estado`
--
ALTER TABLE `estado`
  ADD PRIMARY KEY (`id_estado`),
  ADD UNIQUE KEY `uk_codigo_estado` (`codigo_estado`);

--
-- Indices de la tabla `estudiante`
--
ALTER TABLE `estudiante`
  ADD PRIMARY KEY (`cedula`);

--
-- Indices de la tabla `grado_instruccion`
--
ALTER TABLE `grado_instruccion`
  ADD PRIMARY KEY (`id_grado`),
  ADD UNIQUE KEY `uk_codigo_grado` (`codigo_grado`);

--
-- Indices de la tabla `institucion_educativa`
--
ALTER TABLE `institucion_educativa`
  ADD PRIMARY KEY (`id_institucion`),
  ADD UNIQUE KEY `uk_codigo_institucion` (`codigo_institucion`);

--
-- Indices de la tabla `lapso`
--
ALTER TABLE `lapso`
  ADD PRIMARY KEY (`codigo_lapso`),
  ADD UNIQUE KEY `uk_lapso_codigo` (`codigo`);

--
-- Indices de la tabla `lugar_trabajo`
--
ALTER TABLE `lugar_trabajo`
  ADD PRIMARY KEY (`id_lugar_trabajo`),
  ADD UNIQUE KEY `uk_codigo_trabajo` (`codigo_trabajo`);

--
-- Indices de la tabla `motor_asociado`
--
ALTER TABLE `motor_asociado`
  ADD PRIMARY KEY (`codigo_motor`),
  ADD UNIQUE KEY `uk_codigo_motor` (`codigo`),
  ADD UNIQUE KEY `uk_motor_nombre` (`nombre`);

--
-- Indices de la tabla `municipio`
--
ALTER TABLE `municipio`
  ADD PRIMARY KEY (`id_municipio`),
  ADD UNIQUE KEY `uk_codigo_municipio` (`codigo_municipio`),
  ADD KEY `id_estado` (`id_estado`);

--
-- Indices de la tabla `parroquia`
--
ALTER TABLE `parroquia`
  ADD PRIMARY KEY (`id_parroquia`),
  ADD UNIQUE KEY `uk_codigo_parroquia` (`codigo_parroquia`),
  ADD KEY `id_municipio` (`id_municipio`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`usuario_id`),
  ADD UNIQUE KEY `password_reset_token_hash` (`token_hash`);

--
-- Indices de la tabla `planilla`
--
ALTER TABLE `planilla`
  ADD PRIMARY KEY (`cod_planilla`),
  ADD UNIQUE KEY `uk_codigo_planilla` (`codigo_planilla`),
  ADD KEY `cod_curso` (`cod_curso`),
  ADD KEY `cod_estudiante` (`cod_estudiante`),
  ADD KEY `codigo_lapso` (`codigo_lapso`),
  ADD KEY `cod_curso_2` (`cod_curso_2`);

--
-- Indices de la tabla `profesor`
--
ALTER TABLE `profesor`
  ADD PRIMARY KEY (`cedula`),
  ADD KEY `codigo_area_formacion` (`codigo_area_formacion`);

--
-- Indices de la tabla `profesor_area_formacion`
--
ALTER TABLE `profesor_area_formacion`
  ADD PRIMARY KEY (`id_asignacion`);

--
-- Indices de la tabla `programa`
--
ALTER TABLE `programa`
  ADD PRIMARY KEY (`codigo_programa`),
  ADD UNIQUE KEY `uk_programa_motor_nombre` (`codigo_motor_asociado`,`nombre_programa`),
  ADD KEY `codigo_motor_asociado` (`codigo_motor_asociado`);

--
-- Indices de la tabla `requisitos`
--
ALTER TABLE `requisitos`
  ADD PRIMARY KEY (`id_requisito`),
  ADD KEY `codigo_planilla` (`codigo_planilla`),
  ADD KEY `codigo_documentacion` (`codigo_documentacion`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`rol_id`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`usuario_id`),
  ADD KEY `rol` (`usuario_rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `area_conocimiento`
--
ALTER TABLE `area_conocimiento`
  MODIFY `id_area_conocimiento` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `area_de_formacion`
--
ALTER TABLE `area_de_formacion`
  MODIFY `codigo_area_formacion` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cursos`
--
ALTER TABLE `cursos`
  MODIFY `codigo_curso` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `documentacion`
--
ALTER TABLE `documentacion`
  MODIFY `codigo_documentacion` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `especialidad`
--
ALTER TABLE `especialidad`
  MODIFY `codigo_especialidad` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `estado`
--
ALTER TABLE `estado`
  MODIFY `id_estado` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `grado_instruccion`
--
ALTER TABLE `grado_instruccion`
  MODIFY `id_grado` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `institucion_educativa`
--
ALTER TABLE `institucion_educativa`
  MODIFY `id_institucion` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `lapso`
--
ALTER TABLE `lapso`
  MODIFY `codigo_lapso` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `lugar_trabajo`
--
ALTER TABLE `lugar_trabajo`
  MODIFY `id_lugar_trabajo` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `motor_asociado`
--
ALTER TABLE `motor_asociado`
  MODIFY `codigo_motor` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `municipio`
--
ALTER TABLE `municipio`
  MODIFY `id_municipio` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `parroquia`
--
ALTER TABLE `parroquia`
  MODIFY `id_parroquia` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `planilla`
--
ALTER TABLE `planilla`
  MODIFY `cod_planilla` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `profesor_area_formacion`
--
ALTER TABLE `profesor_area_formacion`
  MODIFY `id_asignacion` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `programa`
--
ALTER TABLE `programa`
  MODIFY `codigo_programa` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `requisitos`
--
ALTER TABLE `requisitos`
  MODIFY `id_requisito` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `rol_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `usuario_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `area_de_formacion`
--
ALTER TABLE `area_de_formacion`
  ADD CONSTRAINT `area_de_formacion_ibfk_1` FOREIGN KEY (`codigo_curso`) REFERENCES `cursos` (`codigo_curso`);

--
-- Filtros para la tabla `cursos`
--
ALTER TABLE `cursos`
  ADD CONSTRAINT `cursos_ibfk_1` FOREIGN KEY (`codigo_programa`) REFERENCES `programa` (`codigo_programa`);

--
-- Filtros para la tabla `especialidad`
--
ALTER TABLE `especialidad`
  ADD CONSTRAINT `especialidad_ibfk_1` FOREIGN KEY (`id_area_conocimiento`) REFERENCES `area_conocimiento` (`id_area_conocimiento`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `municipio`
--
ALTER TABLE `municipio`
  ADD CONSTRAINT `municipio_ibfk_1` FOREIGN KEY (`id_estado`) REFERENCES `estado` (`id_estado`) ON DELETE CASCADE;

--
-- Filtros para la tabla `parroquia`
--
ALTER TABLE `parroquia`
  ADD CONSTRAINT `parroquia_ibfk_1` FOREIGN KEY (`id_municipio`) REFERENCES `municipio` (`id_municipio`) ON DELETE CASCADE;

--
-- Filtros para la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD CONSTRAINT `password_reset_user` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`usuario_id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `planilla`
--
ALTER TABLE `planilla`
  ADD CONSTRAINT `planilla_ibfk_1` FOREIGN KEY (`cod_curso`) REFERENCES `cursos` (`codigo_curso`),
  ADD CONSTRAINT `planilla_ibfk_2` FOREIGN KEY (`cod_estudiante`) REFERENCES `estudiante` (`cedula`),
  ADD CONSTRAINT `planilla_ibfk_3` FOREIGN KEY (`codigo_lapso`) REFERENCES `lapso` (`codigo_lapso`) ON DELETE SET NULL,
  ADD CONSTRAINT `planilla_ibfk_4` FOREIGN KEY (`cod_curso_2`) REFERENCES `cursos` (`codigo_curso`) ON DELETE SET NULL;

--
-- Filtros para la tabla `profesor`
--
ALTER TABLE `profesor`
  ADD CONSTRAINT `profesor_ibfk_1` FOREIGN KEY (`codigo_area_formacion`) REFERENCES `area_de_formacion` (`codigo_area_formacion`) ON DELETE SET NULL;

--
-- Filtros para la tabla `programa`
--
ALTER TABLE `programa`
  ADD CONSTRAINT `programa_ibfk_1` FOREIGN KEY (`codigo_motor_asociado`) REFERENCES `motor_asociado` (`codigo_motor`);

--
-- Filtros para la tabla `requisitos`
--
ALTER TABLE `requisitos`
  ADD CONSTRAINT `requisitos_ibfk_1` FOREIGN KEY (`codigo_planilla`) REFERENCES `planilla` (`cod_planilla`) ON DELETE CASCADE,
  ADD CONSTRAINT `requisitos_ibfk_2` FOREIGN KEY (`codigo_documentacion`) REFERENCES `documentacion` (`codigo_documentacion`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `rol` FOREIGN KEY (`usuario_rol`) REFERENCES `rol` (`rol_id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
