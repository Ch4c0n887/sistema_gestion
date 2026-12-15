-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 23-06-2026 a las 02:02:51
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
-- Estructura de tabla para la tabla `area_de_formacion`
--

CREATE TABLE `area_de_formacion` (
  `codigo_area_formacion` int NOT NULL,
  `codigo_curso` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cursos`
--

CREATE TABLE `cursos` (
  `codigo_curso` int NOT NULL,
  `nombre_curso` varchar(150) DEFAULT NULL,
  `codigo_programa` int DEFAULT NULL,
  `codigo_lapso` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `documentacion`
--

CREATE TABLE `documentacion` (
  `codigo_documentacion` int NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `especialidad`
--

CREATE TABLE `especialidad` (
  `codigo_especialidad` int NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiante`
--

CREATE TABLE `estudiante` (
  `cedula` varchar(20) NOT NULL,
  `nombres` varchar(100) DEFAULT NULL,
  `apellidos` varchar(100) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `sexo` varchar(1) DEFAULT NULL,
  `lugar_nacimiento` varchar(150) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccion_habitacion` text,
  `correo` varchar(100) DEFAULT NULL,
  `profesion_oficio` varchar(100) DEFAULT NULL,
  `trabaja` tinyint(1) DEFAULT NULL,
  `lugar_trabajo` varchar(150) DEFAULT NULL,
  `carga_familiar` int DEFAULT NULL,
  `religion` varchar(50) DEFAULT NULL,
  `estudia` tinyint(1) DEFAULT NULL,
  `institucion` varchar(150) DEFAULT NULL,
  `grado_instruccion` varchar(50) DEFAULT NULL,
  `edad` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lapso`
--

CREATE TABLE `lapso` (
  `codigo_lapso` int NOT NULL,
  `descripcion_lapso` varchar(100) DEFAULT NULL,
  `fecha_lapso` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `motor_asociado`
--

CREATE TABLE `motor_asociado` (
  `codigo_motor` int NOT NULL,
  `numero_motor` varchar(50) DEFAULT NULL,
  `descripcion_motor` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `planilla`
--

CREATE TABLE `planilla` (
  `cod_planilla` int NOT NULL,
  `fecha_inscripcion` date DEFAULT NULL,
  `turno` varchar(50) DEFAULT NULL,
  `cancelacion_ficha` tinyint(1) DEFAULT NULL,
  `cod_curso` int DEFAULT NULL,
  `cod_estudiante` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesor`
--

CREATE TABLE `profesor` (
  `cedula` varchar(20) NOT NULL,
  `nombre_profesor` varchar(100) DEFAULT NULL,
  `apellidos` varchar(100) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `sexo` varchar(1) DEFAULT NULL,
  `lugar_nacimiento` varchar(150) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccion_habitacion` text,
  `correo_electronico` varchar(100) DEFAULT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesor_curso`
--

CREATE TABLE `profesor_curso` (
  `id_asignacion` int NOT NULL,
  `cedula_profesor` varchar(20) NOT NULL,
  `codigo_curso` int NOT NULL,
  `fecha_registro` date NOT NULL,
  `observacion` varchar(255) DEFAULT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesor_especialidad`
--

CREATE TABLE `profesor_especialidad` (
  `id` int NOT NULL,
  `codigo_especialidad` int DEFAULT NULL,
  `cod_profesor` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `programa`
--

CREATE TABLE `programa` (
  `codigo_programa` int NOT NULL,
  `nombre_programa` varchar(150) DEFAULT NULL,
  `codigo_motor_asociado` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `requisitos`
--

CREATE TABLE `requisitos` (
  `id_requisito` int NOT NULL,
  `fecha` date DEFAULT NULL,
  `codigo_planilla` int DEFAULT NULL,
  `codigo_documentacion` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `area_de_formacion`
--
ALTER TABLE `area_de_formacion`
  ADD PRIMARY KEY (`codigo_area_formacion`),
  ADD KEY `codigo_curso` (`codigo_curso`);

--
-- Indices de la tabla `cursos`
--
ALTER TABLE `cursos`
  ADD PRIMARY KEY (`codigo_curso`),
  ADD KEY `codigo_programa` (`codigo_programa`),
  ADD KEY `codigo_lapso` (`codigo_lapso`);

--
-- Indices de la tabla `documentacion`
--
ALTER TABLE `documentacion`
  ADD PRIMARY KEY (`codigo_documentacion`);

--
-- Indices de la tabla `especialidad`
--
ALTER TABLE `especialidad`
  ADD PRIMARY KEY (`codigo_especialidad`);

--
-- Indices de la tabla `estudiante`
--
ALTER TABLE `estudiante`
  ADD PRIMARY KEY (`cedula`);

--
-- Indices de la tabla `lapso`
--
ALTER TABLE `lapso`
  ADD PRIMARY KEY (`codigo_lapso`);

--
-- Indices de la tabla `motor_asociado`
--
ALTER TABLE `motor_asociado`
  ADD PRIMARY KEY (`codigo_motor`);

--
-- Indices de la tabla `planilla`
--
ALTER TABLE `planilla`
  ADD PRIMARY KEY (`cod_planilla`),
  ADD KEY `cod_curso` (`cod_curso`),
  ADD KEY `cod_estudiante` (`cod_estudiante`);

--
-- Indices de la tabla `profesor`
--
ALTER TABLE `profesor`
  ADD PRIMARY KEY (`cedula`);

--
-- Indices de la tabla `profesor_curso`
--
ALTER TABLE `profesor_curso`
  ADD PRIMARY KEY (`id_asignacion`),
  ADD KEY `idx_profesor_curso_profesor` (`cedula_profesor`),
  ADD KEY `idx_profesor_curso_curso` (`codigo_curso`);

--
-- Indices de la tabla `profesor_especialidad`
--
ALTER TABLE `profesor_especialidad`
  ADD PRIMARY KEY (`id`),
  ADD KEY `codigo_especialidad` (`codigo_especialidad`),
  ADD KEY `cod_profesor` (`cod_profesor`);

--
-- Indices de la tabla `programa`
--
ALTER TABLE `programa`
  ADD PRIMARY KEY (`codigo_programa`),
  ADD KEY `codigo_motor_asociado` (`codigo_motor_asociado`);

--
-- Indices de la tabla `requisitos`
--
ALTER TABLE `requisitos`
  ADD PRIMARY KEY (`id_requisito`),
  ADD KEY `codigo_planilla` (`codigo_planilla`),
  ADD KEY `codigo_documentacion` (`codigo_documentacion`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `profesor_especialidad`
--
ALTER TABLE `profesor_especialidad`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `profesor_curso`
--
ALTER TABLE `profesor_curso`
  MODIFY `id_asignacion` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `requisitos`
--
ALTER TABLE `requisitos`
  MODIFY `id_requisito` int NOT NULL AUTO_INCREMENT;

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
  ADD CONSTRAINT `cursos_ibfk_1` FOREIGN KEY (`codigo_programa`) REFERENCES `programa` (`codigo_programa`),
  ADD CONSTRAINT `cursos_ibfk_2` FOREIGN KEY (`codigo_lapso`) REFERENCES `lapso` (`codigo_lapso`);

--
-- Filtros para la tabla `planilla`
--
ALTER TABLE `planilla`
  ADD CONSTRAINT `planilla_ibfk_1` FOREIGN KEY (`cod_curso`) REFERENCES `cursos` (`codigo_curso`),
  ADD CONSTRAINT `planilla_ibfk_2` FOREIGN KEY (`cod_estudiante`) REFERENCES `estudiante` (`cedula`);

--
-- Filtros para la tabla `profesor_curso`
--
ALTER TABLE `profesor_curso`
  ADD CONSTRAINT `fk_profesor_curso_profesor` FOREIGN KEY (`cedula_profesor`) REFERENCES `profesor` (`cedula`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_profesor_curso_curso` FOREIGN KEY (`codigo_curso`) REFERENCES `cursos` (`codigo_curso`) ON DELETE RESTRICT;

--
-- Filtros para la tabla `profesor_especialidad`
--
ALTER TABLE `profesor_especialidad`
  ADD CONSTRAINT `profesor_especialidad_ibfk_1` FOREIGN KEY (`codigo_especialidad`) REFERENCES `especialidad` (`codigo_especialidad`),
  ADD CONSTRAINT `profesor_especialidad_ibfk_2` FOREIGN KEY (`cod_profesor`) REFERENCES `profesor` (`cedula`);

--
-- Filtros para la tabla `programa`
--
ALTER TABLE `programa`
  ADD CONSTRAINT `programa_ibfk_1` FOREIGN KEY (`codigo_motor_asociado`) REFERENCES `motor_asociado` (`codigo_motor`);

--
-- Filtros para la tabla `requisitos`
--
ALTER TABLE `requisitos`
  ADD CONSTRAINT `requisitos_ibfk_1` FOREIGN KEY (`codigo_planilla`) REFERENCES `planilla` (`cod_planilla`),
  ADD CONSTRAINT `requisitos_ibfk_2` FOREIGN KEY (`codigo_documentacion`) REFERENCES `documentacion` (`codigo_documentacion`);

CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `usuario_id` int NOT NULL,
  `token_hash` char(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`usuario_id`),
  UNIQUE KEY `password_reset_tokens_token_hash_unique` (`token_hash`),
  KEY `password_reset_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
