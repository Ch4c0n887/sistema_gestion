-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 19-12-2026 a las 14:54:36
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `area_conocimiento`
--

INSERT INTO `area_conocimiento` (`id_area_conocimiento`, `codigo_area_conocimiento`, `nombre_area_conocimiento`, `descripcion`, `estado`) VALUES
(1, '1', 'Ingeniería y Tecnología', 'Sistemas, informática, redes, electrónica, mecánica, electricidad y desarrollo tecnológico', 'Activo'),
(2, '2', 'Educación y Pedagogía', 'Formación docente, didáctica, educación inicial, especial y orientación académica', 'Activo'),
(3, '3', 'Ciencias Agrícolas y del Mar', 'Producción agroalimentaria, agroecología, pecuaria, pesca, forestal y ambiente', 'Activo'),
(4, '4', 'Ciencias Sociales, Económicas y Administrativas', 'Contabilidad, administración, finanzas, economía comunal y emprendimiento', 'Activo'),
(5, '5', 'Ciencias de la Salud', 'Medicina, enfermería, farmacia, nutrición, terapias complementarias y primeros auxilios', 'Activo'),
(6, '6', 'Ciencias Básicas y Naturales', 'Matemática, física, química, biología, geología y ciencias ambientales', 'Activo'),
(7, '7', 'Humanidades, Letras y Artes', 'Artes plásticas, artes gráficas, artesanía, literatura, música, teatro e historia', 'Activo'),
(8, '8', 'Ciencias Jurídicas y Políticas', 'Derecho, legislación, ciencias políticas, gestión pública y seguridad ciudadana', 'Activo'),
(9, '9', 'Arquitectura, Urbanismo y Construcción', 'Edificaciones, obras civiles, albañilería, plomería, herrería y mantenimiento de viviendas', 'Activo'),
(10, '10', 'Comunicación, Información y Medios', 'Comunicación social, producción audiovisual, locución, periodismo y marketing digital', 'Activo'),
(11, '11', 'Turismo, Hotelería y Gastronomía', 'Artes culinarias, panadería, repostería, servicios turísticos, hotelería y protocolo', 'Activo'),
(12, '12', 'Oficios Técnicos, Industriales y Artesanales', 'Textil, confección, calzado, talabartería, carpintería, estética, refrigeración y automotriz', 'Activo');

--
-- Disparadores `area_conocimiento`
--
DELIMITER $$
CREATE TRIGGER `trg_bi_area_conocimiento_codigo` BEFORE INSERT ON `area_conocimiento` FOR EACH ROW BEGIN
    IF NEW.codigo_area_conocimiento IS NULL OR TRIM(NEW.codigo_area_conocimiento) = '' THEN
        SET NEW.codigo_area_conocimiento = CONCAT('T', SUBSTRING(REPLACE(UUID(), '-', ''), 1, 29));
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
  `seccion` varchar(50) NOT NULL DEFAULT 'Única',
  `codigo_programa` int NOT NULL,
  `duracion` varchar(50) NOT NULL,
  `modalidad` varchar(50) NOT NULL DEFAULT 'Presencial',
  `turno` enum('Mañana','Tarde') NOT NULL DEFAULT 'Mañana',
  `cupo_maximo` int NOT NULL DEFAULT '25',
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ;

--
-- Volcado de datos para la tabla `cursos`
--

INSERT INTO `cursos` (`codigo_curso`, `codigo`, `nombre_curso`, `seccion`, `codigo_programa`, `duracion`, `modalidad`, `turno`, `cupo_maximo`, `estado`) VALUES
(1, 'CUR-001', 'Cocina Básica', 'Única', 1, 'Anual', 'Presencial', 'Mañana', 25, 'Inactivo'),
(2, 'CUR-002', 'Cocina Nacional', 'Única', 1, 'Anual', 'Presencial', 'Tarde', 25, 'Inactivo'),
(3, 'CUR-003', 'Cocina Internacional', 'Única', 1, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(4, 'CUR-004', 'Cocina Alternativa', 'Única', 1, 'Anual', 'Presencial', 'Tarde', 25, 'Inactivo'),
(5, 'CUR-005', 'Cocina Vegetariana', 'Única', 1, 'Anual', 'Presencial', 'Tarde', 25, 'Inactivo'),
(6, 'CUR-006', 'Dulcería Criolla', 'Única', 1, 'Anual', 'Presencial', 'Mañana', 25, 'Inactivo'),
(7, 'CUR-007', 'Panadería y Pastelería', 'Única', 1, 'Anual', 'Presencial', 'Tarde', 25, 'Inactivo'),
(8, 'CUR-008', 'Repostería', 'Única', 1, 'Anual', 'Presencial', 'Tarde', 25, 'Inactivo'),
(9, 'CUR-009', 'Cocteles y Pasapalos', 'Única', 1, 'Anual', 'Presencial', 'Mañana', 25, 'Inactivo'),
(10, 'CUR-010', 'Cocina Avanzada', 'Única', 1, 'Anual', 'Presencial', 'Mañana', 25, 'Inactivo'),
(11, 'CUR-011', 'Cocina para Eventos', 'Única', 1, 'Anual', 'Presencial', 'Mañana', 25, 'Inactivo'),
(12, 'CUR-012', 'Conservación de Alimentos', 'Única', 1, 'Anual', 'Presencial', 'Mañana', 25, 'Inactivo'),
(13, 'CUR-013', 'Confitería', 'Única', 1, 'Anual', 'Presencial', 'Tarde', 25, 'Inactivo'),
(14, 'CUR-014', 'Elaboración de Productos Lácteos', 'Única', 1, 'Anual', 'Presencial', 'Mañana', 25, 'Inactivo'),
(15, 'CUR-015', 'Elaboración de Embutidos', 'Única', 1, 'Anual', 'Presencial', 'Tarde', 25, 'Inactivo'),
(16, 'CUR-016', 'Bartender', 'Única', 1, 'Anual', 'Presencial', 'Tarde', 25, 'Inactivo'),
(17, 'CUR-017', 'BIOFERTILIZANTES Y BIOCONTROLADORES', 'Única', 2, 'Anual', 'Presencial', 'Tarde', 25, 'Inactivo'),
(18, 'CUR-018', 'Siembra Urbana (cultivos protegidos y casa de cultivos)', 'Única', 2, 'Anual', 'Presencial', 'Tarde', 25, 'Inactivo'),
(19, 'CUR-019', 'Viveros', 'Única', 2, 'Anual', 'Presencial', 'Mañana', 25, 'Inactivo'),
(20, 'CUR-020', 'Cultivos Organopónicos', 'Única', 2, 'Anual', 'Presencial', 'Mañana', 25, 'Inactivo'),
(21, 'CUR-021', 'Patios Productivos', 'Única', 2, 'Anual', 'Presencial', 'Tarde', 25, 'Inactivo'),
(22, 'CUR-022', 'Producción de Semillas Orgánicas', 'Única', 2, 'Anual', 'Presencial', 'Tarde', 25, 'Inactivo'),
(23, 'CUR-023', 'Siembra de Ciclo Corto', 'Única', 2, 'Anual', 'Presencial', 'Mañana', 25, 'Inactivo'),
(24, 'CUR-024', 'Siembra de Ciclo Largo', 'Única', 2, 'Anual', 'Presencial', 'Mañana', 25, 'Inactivo'),
(25, 'CUR-025', 'Pesca Tradicional', 'Única', 3, 'Anual', 'Presencial', 'Mañana', 25, 'Inactivo'),
(26, 'CUR-026', 'Canículas', 'Única', 3, 'Anual', 'Presencial', 'Tarde', 25, 'Inactivo'),
(27, 'CUR-027', 'Piscicultura', 'Única', 3, 'Anual', 'Presencial', 'Mañana', 25, 'Inactivo'),
(28, 'CUR-028', 'Cosmetología', 'Única', 4, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(29, 'CUR-029', 'Perfumería Artesanal', 'Única', 4, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(30, 'CUR-030', 'Elaboración de Aceites Artesanales', 'Única', 4, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(31, 'CUR-031', 'Elaboración de Productos de Limpieza', 'Única', 4, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(32, 'CUR-032', 'Elaboración de Productos de Higiene Personal', 'Única', 4, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(33, 'CUR-033', 'Herbolaria', 'Única', 5, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(34, 'CUR-034', 'Fitoterapia', 'Única', 5, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(35, 'CUR-035', 'REPARACIÓN Y MANTENIMIENTO DE ARTEFACTOS ELÉCTRICOS', 'Única', 6, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(36, 'CUR-036', 'Mecánica de Máquinas de Coser', 'Única', 6, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(37, 'CUR-037', 'Mantenimiento de Equipos de Uso Personal y Doméstico', 'Única', 6, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(38, 'CUR-038', 'Instalación, Mantenimiento y Reparación de Equipos de Refrigeración Doméstica e Industrial', 'Única', 7, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(39, 'CUR-039', 'Electrónica Básica', 'Única', 8, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(40, 'CUR-040', 'Electrónica Avanzada', 'Única', 8, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(41, 'CUR-041', 'Reparación de Bombillos', 'Única', 8, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(42, 'CUR-042', 'Reparación de Celulares', 'Única', 8, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(43, 'CUR-043', 'Electricidad Básica', 'Única', 9, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(44, 'CUR-044', 'Corte y Costura Básica', 'Única', 10, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(45, 'CUR-045', 'Patronaje', 'Única', 10, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(46, 'CUR-046', 'Ropa Íntima', 'Única', 10, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(47, 'CUR-047', 'Ropa Infantil', 'Única', 10, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(48, 'CUR-048', 'Lencería', 'Única', 10, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(49, 'CUR-049', 'Confección de Trajes de Baño', 'Única', 10, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(50, 'CUR-050', 'Sastrería', 'Única', 10, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(51, 'CUR-051', 'Uniforme', 'Única', 10, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(52, 'CUR-052', 'Transformaciones', 'Única', 10, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(53, 'CUR-053', 'Alta Costura', 'Única', 10, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(54, 'CUR-054', 'Customización', 'Única', 10, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(55, 'CUR-055', 'Bordados en Tela', 'Única', 11, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(56, 'CUR-056', 'Gorras', 'Única', 11, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(57, 'CUR-057', 'Morrales', 'Única', 11, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(58, 'CUR-058', 'Elaboración de Bolsos y Carteras', 'Única', 11, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(59, 'CUR-059', 'Elaboración de Tejidos Artesanales', 'Única', 12, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(60, 'CUR-060', 'Chinchorros', 'Única', 12, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(61, 'CUR-061', 'Hamacas', 'Única', 12, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(62, 'CUR-062', 'Tejido Crochet', 'Única', 12, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(63, 'CUR-063', 'Elaboración y Reparación de Calzado y Carteras', 'Única', 13, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(64, 'CUR-064', 'Talabartería', 'Única', 13, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(65, 'CUR-065', 'Tenería (Tratamiento de las Pieles, Curtido y Preservación)', 'Única', 13, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(66, 'CUR-066', 'Diseño de Accesorios en Cuero y Pieles', 'Única', 13, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(67, 'CUR-067', 'Maquillaje', 'Única', 14, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(68, 'CUR-068', 'Cuidado de Manos y Pies (Manicure y Pedicure)', 'Única', 14, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(69, 'CUR-069', 'Sistema de Uñas', 'Única', 14, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(70, 'CUR-070', 'Peluquería', 'Única', 14, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(71, 'CUR-071', 'Barbería', 'Única', 14, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(72, 'CUR-072', 'Estética Facial y Corporal', 'Única', 14, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(73, 'CUR-073', 'Colorimetría', 'Única', 14, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(74, 'CUR-074', 'Técnicas de Visajismo', 'Única', 14, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(75, 'CUR-075', 'Masajes Descontracturante', 'Única', 15, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(76, 'CUR-076', 'Masajes Relajantes', 'Única', 15, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(77, 'CUR-077', 'Masajes Reductivo', 'Única', 15, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(78, 'CUR-078', 'Reflexología', 'Única', 15, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(79, 'CUR-079', 'Maderoterapia', 'Única', 15, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(80, 'CUR-080', 'Bambuterapia', 'Única', 15, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(81, 'CUR-081', 'Drenaje Linfático', 'Única', 15, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(82, 'CUR-082', 'Vaciado Venoso', 'Única', 15, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(83, 'CUR-083', 'Terapia de Par Biomagnético (Biomagnetismo)', 'Única', 15, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(84, 'CUR-084', 'Masaje con Piedras Calientes', 'Única', 15, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(85, 'CUR-085', 'ACUPUNTURA', 'A', 15, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(86, 'CUR-086', 'Primeros Auxilios', 'Única', 16, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(87, 'CUR-087', 'Repujado', 'Única', 17, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(88, 'CUR-088', 'Bisutería', 'Única', 17, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(89, 'CUR-089', 'Orfebrería', 'Única', 17, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(90, 'CUR-090', 'Alambrismo', 'Única', 17, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(91, 'CUR-091', 'Arreglos y Decoraciones de Fiesta', 'Única', 17, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(92, 'CUR-092', 'Piñatería', 'Única', 17, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(93, 'CUR-093', 'Pintura Sobre Tela y en Madera', 'Única', 17, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(94, 'CUR-094', 'Pirograbado', 'Única', 17, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(95, 'CUR-095', 'Masa Flexible', 'Única', 17, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(96, 'CUR-096', 'Arcilla', 'Única', 17, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(97, 'CUR-097', 'Confección y Elaboración de Juguetes Artesanales', 'Única', 17, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(98, 'CUR-098', 'Muñequería', 'Única', 17, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(99, 'CUR-099', 'Diseño y Decoración con Reciclaje', 'Única', 17, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(100, 'CUR-100', 'Creaciones con Madera', 'Única', 17, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(101, 'CUR-101', 'Dibujo y Pintura Artística', 'Única', 17, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(102, 'CUR-102', 'Vitrales', 'Única', 17, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(103, 'CUR-103', 'Puntillismo', 'Única', 17, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(104, 'CUR-104', 'Cerámica', 'Única', 17, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(105, 'CUR-105', 'Encuadernación', 'Única', 18, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(106, 'CUR-106', 'Restauración de Libros', 'Única', 18, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(107, 'CUR-107', 'Diseño Gráfico', 'Única', 18, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(108, 'CUR-108', 'Estampado', 'Única', 18, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(109, 'CUR-109', 'Serigrafía', 'Única', 18, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(110, 'CUR-110', 'Dibujo Computarizado (Autocad)', 'Única', 18, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(111, 'CUR-111', 'Reparaciones Eléctricas', 'Única', 19, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(112, 'CUR-112', 'Albañilería', 'Única', 19, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(113, 'CUR-113', 'Plomería', 'Única', 19, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(114, 'CUR-114', 'Instalaciones Sanitarias', 'Única', 19, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(115, 'CUR-115', 'Cerrajería', 'Única', 19, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(116, 'CUR-116', 'Tornería', 'Única', 19, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(117, 'CUR-117', 'Soldadura General', 'Única', 20, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(118, 'CUR-118', 'Elaboración de Puertas', 'Única', 20, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(119, 'CUR-119', 'Elaboración de Ventanas', 'Única', 20, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(120, 'CUR-120', 'Elaboración de Rejas', 'Única', 20, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(121, 'CUR-121', 'Ornamento de Jardines y Áreas Verdes', 'Única', 21, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(122, 'CUR-122', 'Jardinería', 'Única', 21, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(123, 'CUR-123', 'Floristería', 'Única', 21, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(124, 'CUR-124', 'Paisajes Ornamentales', 'Única', 21, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(125, 'CUR-125', 'Plantas Ornamentales', 'Única', 21, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(126, 'CUR-126', 'Diseño y Fabricación de Muebles', 'Única', 22, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(127, 'CUR-127', 'Ebanistería', 'Única', 22, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(128, 'CUR-128', 'Restauración de Muebles (Tapizado, Laqueado)', 'Única', 22, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(129, 'CUR-129', 'Creaciones con Madera', 'Única', 22, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(130, 'CUR-130', 'Tallado en Madera', 'Única', 22, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(131, 'CUR-131', 'Radio Web', 'Única', 23, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(132, 'CUR-132', 'Cine', 'Única', 23, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(133, 'CUR-133', 'Teatro', 'Única', 23, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(134, 'CUR-134', 'Fotografía', 'Única', 23, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(135, 'CUR-135', 'Televisora Comunal', 'Única', 23, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(136, 'CUR-136', 'Operadores de Audio', 'Única', 23, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(137, 'CUR-137', 'Locución', 'Única', 23, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(138, 'CUR-138', 'Producción Radial', 'Única', 23, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(139, 'CUR-139', 'Uso de Redes Sociales', 'Única', 23, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(140, 'CUR-140', 'Oratoria', 'Única', 23, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(141, 'CUR-141', 'Marketing Digital', 'Única', 23, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(142, 'CUR-142', 'Diseño de Página Web', 'Única', 24, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(143, 'CUR-143', 'Software', 'Única', 24, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(144, 'CUR-144', 'Reparación de Hardware', 'Única', 24, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(145, 'CUR-145', 'Mantenimiento de Software', 'Única', 24, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(146, 'CUR-146', 'Informática y Ofimática', 'Única', 24, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(147, 'CUR-147', 'Soporte Técnico', 'Única', 24, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(148, 'CUR-148', 'Hotelería y Turismo Regional', 'Única', 25, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(149, 'CUR-149', 'Camarero', 'Única', 25, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(150, 'CUR-150', 'Recreadores', 'Única', 25, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(151, 'CUR-151', 'Animadores', 'Única', 25, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(152, 'CUR-152', 'Promotor de Eventos', 'Única', 25, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(153, 'CUR-153', 'Guía Turístico', 'Única', 25, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(154, 'CUR-154', 'Promotor de Viajes', 'Única', 25, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(155, 'CUR-155', 'Protocolo', 'Única', 25, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(156, 'CUR-156', 'Organización de Eventos', 'Única', 25, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(157, 'CUR-157', 'Asistente Administrativo', 'Única', 26, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(158, 'CUR-158', 'Asistente Contable', 'Única', 26, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(159, 'CUR-159', 'Asistente de Oficina', 'Única', 26, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(160, 'CUR-160', 'Contabilidad', 'Única', 26, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(161, 'CUR-161', 'Electricidad Automotriz', 'Única', 27, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(162, 'CUR-162', 'Frenos', 'Única', 27, 'Anual', 'Presencial', 'Tarde', 25, 'Activo'),
(163, 'CUR-163', 'Mecánica Básica', 'Única', 27, 'Anual', 'Presencial', 'Mañana', 25, 'Activo'),
(164, 'CUR-164', 'Mantenimiento y Reparación de Moto', 'Única', 28, 'Anual', 'Presencial', 'Mañana', 25, 'Activo');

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
(1, 'ESP-001', 'Ingeniería en Informática y Sistemas', 1, 'Activo'),
(2, 'ESP-002', 'Desarrollo de Software y Aplicaciones Web', 1, 'Activo'),
(3, 'ESP-003', 'Redes y Telecomunicaciones', 1, 'Activo'),
(4, 'ESP-004', 'Electrónica y Microcontroladores', 1, 'Activo'),
(5, 'ESP-005', 'Electricidad Industrial y Residencial', 1, 'Activo'),
(6, 'ESP-006', 'Mecánica Industrial y Mantenimiento', 1, 'Activo'),
(7, 'ESP-007', 'Soporte Técnico y Reparación de Hardware', 1, 'Activo'),
(8, 'ESP-008', 'Educación Integral', 2, 'Activo'),
(9, 'ESP-009', 'Educación Inicial y Preescolar', 2, 'Activo'),
(10, 'ESP-010', 'Educación Especial', 2, 'Activo'),
(11, 'ESP-011', 'Educación Física, Deporte y Recreación', 2, 'Activo'),
(12, 'ESP-012', 'Andragogía y Formación Técnica Profesional', 2, 'Activo'),
(13, 'ESP-013', 'Orientación Educativa y Psicopedagogía', 2, 'Activo'),
(14, 'ESP-014', 'Ingeniería Agronómica', 3, 'Activo'),
(15, 'ESP-015', 'Agroecología y Agricultura Urbana', 3, 'Activo'),
(16, 'ESP-016', 'Producción Animal y Pecuaria', 3, 'Activo'),
(17, 'ESP-017', 'Piscicultura y Acuicultura', 3, 'Activo'),
(18, 'ESP-018', 'Ingeniería Forestal y Paisajismo', 3, 'Activo'),
(19, 'ESP-019', 'Tecnología de Alimentos y Agroindustria', 3, 'Activo'),
(20, 'ESP-020', 'Administración de Empresas', 4, 'Activo'),
(21, 'ESP-021', 'Contaduría Pública y Finanzas', 4, 'Activo'),
(22, 'ESP-022', 'Economía Social y Comunal', 4, 'Activo'),
(23, 'ESP-023', 'Gestión del Talento Humano', 4, 'Activo'),
(24, 'ESP-024', 'Mercadeo y Emprendimiento', 4, 'Activo'),
(25, 'ESP-025', 'Asistencia Administrativa y Contable', 4, 'Activo'),
(26, 'ESP-026', 'Medicina General y Comunitaria', 5, 'Activo'),
(27, 'ESP-027', 'Enfermería y Primeros Auxilios', 5, 'Activo'),
(28, 'ESP-028', 'Farmacia y Fórmulas Magistrales', 5, 'Activo'),
(29, 'ESP-029', 'Fisioterapia y Rehabilitación', 5, 'Activo'),
(30, 'ESP-030', 'Terapias Alternativas, Herbolaria y Fitoterapia', 5, 'Activo'),
(31, 'ESP-031', 'Nutrición y Dietética', 5, 'Activo'),
(32, 'ESP-032', 'Matemática Aplicada y Estadística', 6, 'Activo'),
(33, 'ESP-033', 'Física Aplicada', 6, 'Activo'),
(34, 'ESP-034', 'Química Industrial y Cosmética', 6, 'Activo'),
(35, 'ESP-035', 'Biología y Microbiología', 6, 'Activo'),
(36, 'ESP-036', 'Ecología y Gestión Ambiental', 6, 'Activo'),
(37, 'ESP-037', 'Artes Plásticas, Dibujo y Pintura', 7, 'Activo'),
(38, 'ESP-038', 'Diseño Gráfico y Artes Gráficas', 7, 'Activo'),
(39, 'ESP-039', 'Artesanía, Manualidades y Orfebrería', 7, 'Activo'),
(40, 'ESP-040', 'Artes Escénicas y Teatro', 7, 'Activo'),
(41, 'ESP-041', 'Idiomas Modernos y Literatura', 7, 'Activo'),
(42, 'ESP-042', 'Historia y Patrimonio Cultural', 7, 'Activo'),
(43, 'ESP-043', 'Derecho Civil y Mercantil', 8, 'Activo'),
(44, 'ESP-044', 'Derecho Laboral y Seguridad Social', 8, 'Activo'),
(45, 'ESP-045', 'Gestión Pública y Poder Popular', 8, 'Activo'),
(46, 'ESP-046', 'Seguridad y Salud Laboral', 8, 'Activo'),
(47, 'ESP-047', 'Arquitectura y Diseño de Espacios', 9, 'Activo'),
(48, 'ESP-048', 'Ingeniería Civil y Obras Públicas', 9, 'Activo'),
(49, 'ESP-049', 'Dibujo Técnico y AutoCAD', 9, 'Activo'),
(50, 'ESP-050', 'Albañilería y Construcción General', 9, 'Activo'),
(51, 'ESP-051', 'Plomería e Instalaciones Sanitarias', 9, 'Activo'),
(52, 'ESP-052', 'Herrería, Cerrajería y Soldadura', 9, 'Activo'),
(53, 'ESP-053', 'Comunicación Social y Comunitaria', 10, 'Activo'),
(54, 'ESP-054', 'Producción Radial, Locución y Audio', 10, 'Activo'),
(55, 'ESP-055', 'Fotografía y Producción Audiovisual', 10, 'Activo'),
(56, 'ESP-056', 'Marketing Digital y Redes Sociales', 10, 'Activo'),
(57, 'ESP-057', 'Oratoria y Relaciones Públicas', 10, 'Activo'),
(58, 'ESP-058', 'Gastronomía y Artes Culinarias', 11, 'Activo'),
(59, 'ESP-059', 'Panadería, Pastelería y Repostería', 11, 'Activo'),
(60, 'ESP-060', 'Servicios de Hotelería y Turismo Regional', 11, 'Activo'),
(61, 'ESP-061', 'Organización de Eventos y Protocolo', 11, 'Activo'),
(62, 'ESP-062', 'Recreación, Animación y Guiatura Turística', 11, 'Activo'),
(63, 'ESP-063', 'Corte, Confección, Patronaje y Alta Costura', 12, 'Activo'),
(64, 'ESP-064', 'Tejidos Artesanales y Diseño de Accesorios', 12, 'Activo'),
(65, 'ESP-065', 'Zapatería, Talabartería y Marroquinería', 12, 'Activo'),
(66, 'ESP-066', 'Estética Integral, Peluquería y Barbería', 12, 'Activo'),
(67, 'ESP-067', 'Carpintería, Ebanistería y Restauración de Muebles', 12, 'Activo'),
(68, 'ESP-068', 'Refrigeración Doméstica e Industrial', 12, 'Activo'),
(69, 'ESP-069', 'Reparación de Electrodomésticos y Máquinas de Coser', 12, 'Activo'),
(70, 'ESP-070', 'Mecánica Automotriz y Electricidad Vehicular', 12, 'Activo'),
(71, 'ESP-071', 'Mecánica y Reparación de Motocicletas', 12, 'Activo'),
(72, 'ESP-072', 'Jardinería, Floristería y Viverismo', 12, 'Activo'),
(73, '73', 'INGENIERO EN AGROECOLOGIA', 6, 'Activo'),
(74, '74', 'INGENIERO', 1, 'Activo'),
(75, '75', 'AGRONOMO', 9, 'Activo'),
(76, '76', 'INGENIERO CIVIL', 9, 'Activo');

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
(1, 'EST-01', 'AMAZONAS', 'Activo'),
(2, 'EST-02', 'ANZOÁTEGUI', 'Activo'),
(3, 'EST-03', 'APURE', 'Activo'),
(4, 'EST-04', 'ARAGUA', 'Activo'),
(5, 'EST-05', 'BARINAS', 'Activo'),
(6, 'EST-06', 'BOLÍVAR', 'Activo'),
(7, 'EST-07', 'CARABOBO', 'Activo'),
(8, 'EST-08', 'COJEDES', 'Activo'),
(9, 'EST-09', 'DELTA AMACURO', 'Activo'),
(10, 'EST-10', 'DISTRITO CAPITAL', 'Activo'),
(11, 'EST-11', 'FALCÓN', 'Activo'),
(12, 'EST-12', 'GUÁRICO', 'Activo'),
(13, 'EST-13', 'LA GUAIRA', 'Activo'),
(14, 'EST-14', 'LARA', 'Activo'),
(15, 'EST-15', 'MÉRIDA', 'Activo'),
(16, 'EST-16', 'MIRANDA', 'Activo'),
(17, 'EST-17', 'MONAGAS', 'Activo'),
(18, 'EST-18', 'NUEVA ESPARTA', 'Activo'),
(19, 'EST-19', 'PORTUGUESA', 'Activo'),
(20, 'EST-20', 'SUCRE', 'Activo'),
(21, 'EST-21', 'TÁCHIRA', 'Activo'),
(22, 'EST-22', 'TRUJILLO', 'Activo'),
(23, 'EST-23', 'YARACUY', 'Activo'),
(24, 'EST-24', 'ZULIA', 'Activo'),
(25, 'EST-25', 'DEPENDENCIAS FEDERALES', 'Activo');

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
  `lateralidad` varchar(20) DEFAULT NULL,
  `peso` decimal(6,2) DEFAULT NULL,
  `talla` decimal(4,2) DEFAULT NULL,
  `talla_camisa` varchar(15) DEFAULT NULL,
  `talla_pantalon` varchar(15) DEFAULT NULL,
  `talla_zapatos` varchar(15) DEFAULT NULL,
  `id_estado` int DEFAULT NULL,
  `id_municipio` int DEFAULT NULL,
  `id_parroquia` int DEFAULT NULL,
  `id_lugar_trabajo` int DEFAULT NULL,
  `id_institucion` int DEFAULT NULL,
  `id_grado` int DEFAULT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo',
  `archivado` tinyint(1) NOT NULL DEFAULT '0',
  `fecha_archivado` datetime DEFAULT NULL,
  `lapso_archivado` int DEFAULT NULL
) ;

--
-- Volcado de datos para la tabla `estudiante`
--

INSERT INTO `estudiante` (`cedula`, `nombres`, `apellidos`, `fecha_nacimiento`, `sexo`, `lugar_nacimiento`, `telefono`, `direccion_habitacion`, `correo`, `profesion_oficio`, `trabaja`, `lugar_trabajo`, `carga_familiar`, `religion`, `estudia`, `institucion`, `grado_instruccion`, `edad`, `lateralidad`, `peso`, `talla`, `talla_camisa`, `talla_pantalon`, `talla_zapatos`, `id_estado`, `id_municipio`, `id_parroquia`, `id_lugar_trabajo`, `id_institucion`, `id_grado`, `estado`, `archivado`, `fecha_archivado`, `lapso_archivado`) VALUES
('32818208', 'MARIANGEL ANDREA', 'RAMIREZ CHACON', '2007-09-14', 'F', 'LA CRUZ ROJA, SAN CRISTÓBAL, TÁCHIRA', '04125242782', 'EL 2', 'mariangelandrear@gmail.com', 'NADA', 0, 'No aplica', 1, 'CATOLICA', 0, 'Ninguna', 'SECUNDARIA COMPLETA BACHILLER', 19, 'D', 66.00, 1.00, 'M', '32', '38', 21, 274, 223, NULL, NULL, NULL, 'Inactivo', 1, '2026-12-19 09:39:37', 2);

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
(5, '5', 'PRIMARIA', 1, 'Activo'),
(6, '6', 'SECUNDARIA COMPLETA BACHILLER', 1, 'Activo');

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
-- Estructura de tabla para la tabla `historial_movimientos`
--

CREATE TABLE `historial_movimientos` (
  `id_movimiento` int NOT NULL,
  `usuario_id` int DEFAULT NULL,
  `usuario_username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Sistema',
  `usuario_nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Sistema',
  `modulo` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `accion` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `registro_id` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `detalle` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_origen` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_hora` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `historial_movimientos`
--

INSERT INTO `historial_movimientos` (`id_movimiento`, `usuario_id`, `usuario_username`, `usuario_nombre`, `modulo`, `accion`, `registro_id`, `detalle`, `ip_origen`, `fecha_hora`) VALUES
(1, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Profesores', 'Registrar', '32127995', 'Se registró a TUTORIALES JUEGOS Y DIVERSION (C.I: 32127995) con el cargo Administrativo.', '::1', '2026-12-16 23:41:40'),
(2, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Profesor-Curso', 'Asignar curso', '32127995-3', 'Se enlazó a TUTORIALES JUEGOS Y DIVERSION (C.I: 32127995) con el curso #3.', '::1', '2026-12-16 23:42:07'),
(3, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Instituciones', 'Registrar', NULL, 'Se registró la institución \'IUTEP\' (Pública).', '::1', '2026-12-16 23:43:23'),
(4, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Cierre de sesión', '1', 'El usuario \'ADMIN\' cerró sesión.', '::1', '2026-12-17 00:22:14'),
(5, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '::1', '2026-12-17 14:04:57'),
(6, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Cierre de sesión', '1', 'El usuario \'ADMIN\' cerró sesión.', '::1', '2026-12-17 14:05:00'),
(7, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '::1', '2026-12-17 14:05:02'),
(8, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Motores', 'Registrar', 'RAMON', 'Se registró el motor productivo \'RAMON\' (estado: Activo).', '::1', '2026-12-17 14:05:24'),
(9, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Lapsos', 'Registrar', '2', 'Se creó el lapso \'SEGUNDO MOMENTO ACADEMICO\' (#2, del 2027-11-11 al 2027-12-11, estado: Activo).', '::1', '2026-12-17 14:06:54'),
(10, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Planillas', 'Deshabilitar', '1', 'Se cambió el estado de la planilla #1 de Activo a Inactivo.', '::1', '2026-12-17 14:23:19'),
(11, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Lapsos', 'Migrar estudiantes', '1->2', 'Migración de \'PRIMER MOMENTO ACADEMICO\' (#1) hacia \'SEGUNDO MOMENTO ACADEMICO\' (#2): 0 planilla(s) activa(s) transferidas y 1 estudiante(s) inactivo(s) (1 planilla(s)) enviados a Archivados.', '::1', '2026-12-17 14:23:47'),
(12, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Archivados', 'Reactivar estudiante', '32818208', 'Se habilitó desde Archivados al estudiante C.I: 32818208 (planilla #1, reactivadas: 1) asignándolo al lapso actual \'SEGUNDO MOMENTO ACADEMICO\' (#2).', '::1', '2026-12-17 14:24:18'),
(13, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Cierre de sesión', '1', 'El usuario \'ADMIN\' cerró sesión.', '::1', '2026-12-17 14:25:01'),
(14, 3, 'ROSI2', 'ROSI MARTINEZ', 'Sesión', 'Inicio de sesión', '3', 'El usuario \'ROSI2\' inició sesión en el sistema.', '::1', '2026-12-17 14:25:09'),
(15, 3, 'ROSI2', 'ROSI MARTINEZ', 'Sesión', 'Cierre de sesión', '3', 'El usuario \'ROSI2\' cerró sesión.', '::1', '2026-12-17 14:25:12'),
(16, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '::1', '2026-12-17 14:25:13'),
(17, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Profesores', 'Modificar', '32127995', 'Se actualizaron los datos de TUTORIALES JUEGOS Y DIVERSION (C.I: 32127995), cargo: Director, estado: Activo.', '::1', '2026-12-17 14:27:58'),
(18, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Cierre de sesión', '1', 'El usuario \'ADMIN\' cerró sesión.', '::1', '2026-12-17 14:33:43'),
(19, 3, 'ROSI2', 'ROSI MARTINEZ', 'Sesión', 'Inicio de sesión', '3', 'El usuario \'ROSI2\' inició sesión en el sistema.', '::1', '2026-12-17 14:33:49'),
(20, 3, 'ROSI2', 'ROSI MARTINEZ', 'Perfil', 'Cambiar foto', '3', 'El usuario \'ROSI2\' actualizó su foto de perfil.', '::1', '2026-12-17 14:39:01'),
(21, 3, 'ROSI2', 'ROSI MARTINEZ', 'Perfil', 'Restaurar foto', '3', 'El usuario \'ROSI2\' restauró su foto de perfil por defecto.', '::1', '2026-12-17 14:39:06'),
(22, 3, 'ROSI2', 'ROSI MARTINEZ', 'Perfil', 'Cambiar foto', '3', 'El usuario \'ROSI2\' actualizó su foto de perfil.', '::1', '2026-12-17 14:39:20'),
(23, 3, 'ROSI2', 'ROSI MARTINEZ', 'Sesión', 'Cierre de sesión', '3', 'El usuario \'ROSI2\' cerró sesión.', '::1', '2026-12-17 14:39:35'),
(24, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '::1', '2026-12-17 14:39:37'),
(25, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Cierre de sesión', '1', 'El usuario \'ADMIN\' cerró sesión.', '::1', '2026-12-17 14:47:34'),
(26, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '::1', '2026-12-17 14:47:35'),
(27, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Cierre de sesión', '1', 'El usuario \'ADMIN\' cerró sesión.', '::1', '2026-12-17 14:48:08'),
(28, 3, 'ROSI2', 'ROSI MARTINEZ', 'Sesión', 'Inicio de sesión', '3', 'El usuario \'ROSI2\' inició sesión en el sistema.', '::1', '2026-12-17 14:48:12'),
(29, 3, 'ROSI2', 'ROSI MARTINEZ', 'Sesión', 'Cierre de sesión', '3', 'El usuario \'ROSI2\' cerró sesión.', '::1', '2026-12-17 14:58:07'),
(30, 3, 'Usuario #3', 'Recuperación por preguntas', 'Recuperación', 'Restablecer contraseña', '3', 'Se restableció la contraseña mediante 2 preguntas de seguridad aleatorias (usuario #3).', '::1', '2026-12-17 14:58:33'),
(31, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '::1', '2026-12-17 14:58:41'),
(32, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Perfil', 'Cambiar foto', '1', 'El usuario \'ADMIN\' actualizó su foto de perfil.', '::1', '2026-12-17 15:00:43'),
(33, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Lapsos', 'Modificar', '1', 'Se modificó el lapso #1 (antes: \'PRIMER MOMENTO ACADEMICO\' / Inactivo; ahora: \'PRIMER MOMENTO ACADEMICO\', del 2027-10-20 al 2027-11-20, estado: Inactivo).', '::1', '2026-12-17 15:11:49'),
(34, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Lapsos', 'Registrar', '3', 'Se creó el lapso \'TERCER MOMENTO ACADEMICO\' (#3, del 2026-12-17 al 2027-02-17, estado inicial: Activo).', '::1', '2026-12-17 15:15:10'),
(35, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Cierre de sesión', '1', 'El usuario \'ADMIN\' cerró sesión.', '::1', '2026-12-17 15:18:21'),
(36, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '::1', '2026-12-17 15:24:41'),
(37, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Motores', 'Deshabilitar', '1', 'Se cambió el estado del motor \'Agroalimentario\' (#1) de Activo a Inactivo.', '::1', '2026-12-17 15:31:02'),
(38, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Motores', 'Habilitar', '1', 'Se cambió el estado del motor \'Agroalimentario\' (#1) de Inactivo a Activo.', '::1', '2026-12-17 15:31:07'),
(39, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Cierre de sesión', '1', 'El usuario \'ADMIN\' cerró sesión.', '::1', '2026-12-17 15:39:04'),
(40, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '::1', '2026-12-17 15:39:06'),
(41, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '::1', '2026-12-17 20:58:43'),
(42, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Cierre de sesión', '1', 'El usuario \'ADMIN\' cerró sesión.', '::1', '2026-12-17 21:16:31'),
(43, 3, 'ROSI2', 'ROSI MARTINEZ', 'Sesión', 'Inicio de sesión', '3', 'El usuario \'ROSI2\' inició sesión en el sistema.', '::1', '2026-12-17 21:16:43'),
(44, 3, 'ROSI2', 'ROSI MARTINEZ', 'Lapsos', 'Deshabilitar', '3', 'Se cambió el estado del lapso \'TERCER MOMENTO ACADEMICO\' (#3) de Activo a Inactivo.', '::1', '2026-12-17 21:18:05'),
(45, 3, 'ROSI2', 'ROSI MARTINEZ', 'Lapsos', 'Habilitar', '3', 'Se cambió el estado del lapso \'TERCER MOMENTO ACADEMICO\' (#3) de Inactivo a Activo.', '::1', '2026-12-17 21:18:22'),
(46, 3, 'ROSI2', 'ROSI MARTINEZ', 'Lapsos', 'Deshabilitar', '3', 'Se cambió el estado del lapso \'TERCER MOMENTO ACADEMICO\' (#3) de Activo a Inactivo.', '::1', '2026-12-17 21:19:07'),
(47, 3, 'ROSI2', 'ROSI MARTINEZ', 'Lapsos', 'Habilitar', '3', 'Se cambió el estado del lapso \'TERCER MOMENTO ACADEMICO\' (#3) de Inactivo a Activo.', '::1', '2026-12-17 21:19:18'),
(48, 3, 'ROSI2', 'ROSI MARTINEZ', 'Municipios', 'Deshabilitar', '335', 'Estado actualizado: El municipio ahora está Inactivo. [Id municipio status: 335 | Estado actual: Activo]', '::1', '2026-12-17 21:41:49'),
(49, 3, 'ROSI2', 'ROSI MARTINEZ', 'Municipios', 'Habilitar', '335', 'Estado actualizado: El municipio ahora está Activo. [Id municipio status: 335 | Estado actual: Inactivo]', '::1', '2026-12-17 21:42:04'),
(50, 3, 'ROSI2', 'ROSI MARTINEZ', 'Estudiantes', 'Deshabilitar', '32818208', 'Estado actualizado: El expediente del estudiante ahora está Inactivo. [Cedula status: 32818208 | Estado actual: Activo]', '::1', '2026-12-17 21:42:21'),
(51, 3, 'ROSI2', 'ROSI MARTINEZ', 'Estudiantes', 'Habilitar', '32818208', 'Estado actualizado: El expediente del estudiante ahora está Activo. [Cedula status: 32818208 | Estado actual: Inactivo]', '::1', '2026-12-17 21:42:53'),
(52, 3, 'ROSI2', 'ROSI MARTINEZ', 'Estudiantes', 'Deshabilitar', '32818208', 'Estado actualizado: El expediente del estudiante ahora está Inactivo. [Cedula status: 32818208 | Estado actual: Activo]', '::1', '2026-12-17 21:47:23'),
(53, 3, 'ROSI2', 'ROSI MARTINEZ', 'Estudiantes', 'Habilitar', '32818208', 'Estado actualizado: El expediente del estudiante ahora está Activo. [Cedula status: 32818208 | Estado actual: Inactivo]', '::1', '2026-12-17 21:47:40'),
(54, 3, 'ROSI2', 'ROSI MARTINEZ', 'Planillas', 'Habilitar', '1', 'Se cambió el estado de la planilla #1 de Inactivo a Activo.', '::1', '2026-12-17 21:47:58'),
(55, 3, 'ROSI2', 'ROSI MARTINEZ', 'Lapsos', 'Migrar estudiantes', '2->3', 'Migración de \'SEGUNDO MOMENTO ACADEMICO\' (#2) hacia \'TERCER MOMENTO ACADEMICO\' (#3): 1 planilla(s) activa(s) transferidas y 0 estudiante(s) inactivo(s) (0 planilla(s)) enviados a Archivados.', '::1', '2026-12-17 21:48:27'),
(56, 3, 'ROSI2', 'ROSI MARTINEZ', 'Lapsos', 'Habilitar', '2', 'Se cambió el estado del lapso \'SEGUNDO MOMENTO ACADEMICO\' (#2) de Inactivo a Activo.', '::1', '2026-12-17 21:48:56'),
(57, 3, 'ROSI2', 'ROSI MARTINEZ', 'Planillas', 'Deshabilitar', '1', 'Se cambió el estado de la planilla #1 de Activo a Inactivo.', '::1', '2026-12-17 21:49:11'),
(58, 3, 'ROSI2', 'ROSI MARTINEZ', 'Lapsos', 'Migrar estudiantes', '3->2', 'Migración de \'TERCER MOMENTO ACADEMICO\' (#3) hacia \'SEGUNDO MOMENTO ACADEMICO\' (#2): 0 planilla(s) activa(s) transferidas y 1 estudiante(s) inactivo(s) (1 planilla(s)) enviados a Archivados.', '::1', '2026-12-17 21:49:36'),
(59, 3, 'ROSI2', 'ROSI MARTINEZ', 'Archivados', 'Reactivar estudiante', '32818208', 'Se habilitó desde Archivados al estudiante C.I: 32818208 (planilla #1, reactivadas: 1) asignándolo al lapso actual \'SEGUNDO MOMENTO ACADEMICO\' (#2).', '::1', '2026-12-17 21:50:42'),
(60, 3, 'ROSI2', 'ROSI MARTINEZ', 'Archivados', 'Reactivar estudiante', '32818208', 'Se habilitó desde Archivados al estudiante C.I: 32818208 (planilla #1, reactivadas: 0) asignándolo al lapso actual \'SEGUNDO MOMENTO ACADEMICO\' (#2).', '::1', '2026-12-17 22:24:05'),
(61, 3, 'ROSI2', 'ROSI MARTINEZ', 'Archivados', 'Reactivar estudiante', '32818208', 'Se habilitó desde Archivados al estudiante C.I: 32818208 (planilla #1, reactivadas: 0) asignándolo al lapso actual \'SEGUNDO MOMENTO ACADEMICO\' (#2).', '::1', '2026-12-17 22:24:16'),
(62, 3, 'ROSI2', 'ROSI MARTINEZ', 'Archivados', 'Archivar estudiante', '32818208', 'Se archivó desde Inscritos por Lapso a MARIANGEL ANDREA RAMIREZ CHACON (C.I: 32818208, planillas archivadas: 1).', '::1', '2026-12-17 22:27:53'),
(63, 3, 'ROSI2', 'ROSI MARTINEZ', 'Archivados', 'Reactivar estudiante', '32818208', 'Se habilitó desde Archivados al estudiante C.I: 32818208 (planilla #1, reactivadas: 1) asignándolo al lapso actual \'SEGUNDO MOMENTO ACADEMICO\' (#2).', '::1', '2026-12-17 22:29:24'),
(64, 3, 'ROSI2', 'ROSI MARTINEZ', 'Archivados', 'Archivar estudiante', '32818208', 'Se archivó desde Inscritos por Lapso a MARIANGEL ANDREA RAMIREZ CHACON (C.I: 32818208, planillas archivadas: 1).', '::1', '2026-12-17 22:31:04'),
(65, 3, 'ROSI2', 'ROSI MARTINEZ', 'Archivados', 'Reactivar estudiante', '32818208', 'Se habilitó desde Archivados al estudiante C.I: 32818208 (planilla #1, reactivadas: 1) asignándolo al lapso actual \'SEGUNDO MOMENTO ACADEMICO\' (#2).', '::1', '2026-12-17 22:32:52'),
(66, 3, 'ROSI2', 'ROSI MARTINEZ', 'Sesión', 'Cierre de sesión', '3', 'El usuario \'ROSI2\' cerró sesión.', '::1', '2026-12-17 22:46:15'),
(67, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '::1', '2026-12-17 22:46:43'),
(68, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Archivados', 'Archivar estudiante', '32818208', 'Se archivó desde Inscritos por Lapso a MARIANGEL ANDREA RAMIREZ CHACON (C.I: 32818208, planillas archivadas: 1).', '::1', '2026-12-17 22:47:08'),
(69, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Archivados', 'Reactivar estudiante', '32818208', 'Se habilitó desde Archivados al estudiante C.I: 32818208 (planilla #1, reactivadas: 1) asignándolo al lapso actual \'SEGUNDO MOMENTO ACADEMICO\' (#2).', '::1', '2026-12-17 22:47:34'),
(70, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '::1', '2026-12-17 23:55:42'),
(71, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Cierre de sesión', '1', 'El usuario \'ADMIN\' cerró sesión.', '::1', '2026-12-17 23:55:53'),
(72, NULL, 'ROSI2', 'ROSI2', 'Seguridad', 'Cuenta bloqueada', 'ROSI2', 'La cuenta \'ROSI2\' fue bloqueada tras alcanzar el límite de intentos fallidos.', '::1', '2026-12-17 23:56:10'),
(73, 3, 'Usuario #3', 'Recuperación por preguntas', 'Recuperación', 'Restablecer contraseña', '3', 'Se restableció la contraseña mediante 2 preguntas de seguridad aleatorias (usuario #3).', '::1', '2026-12-17 23:56:44'),
(74, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '::1', '2026-12-17 23:56:56'),
(75, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Cierre de sesión', '1', 'El usuario \'ADMIN\' cerró sesión.', '::1', '2026-12-17 23:57:07'),
(76, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '::1', '2026-12-17 23:57:21'),
(77, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Cierre de sesión', '1', 'El usuario \'ADMIN\' cerró sesión.', '::1', '2026-12-17 23:57:34'),
(78, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '::1', '2026-12-17 23:57:49'),
(79, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Cierre de sesión', '1', 'El usuario \'ADMIN\' cerró sesión.', '::1', '2026-12-18 00:12:39'),
(80, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '::1', '2026-12-18 00:13:27'),
(81, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Cursos', 'Habilitar', '3', 'Se cambió el estado del curso \'Cocina Internacional\' (Sección Única, #3) de Inactivo a Activo.', '::1', '2026-12-18 00:22:03'),
(82, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '26.248.6.230', '2026-12-18 19:39:46'),
(83, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Archivados', 'Archivar estudiante', '32818208', 'Se archivó desde Inscritos por Lapso a MARIANGEL ANDREA RAMIREZ CHACON (C.I: 32818208, planillas archivadas: 1).', '26.248.6.230', '2026-12-18 21:20:58'),
(84, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Archivados', 'Reactivar estudiante', '32818208', 'Se habilitó desde Archivados al estudiante C.I: 32818208 (planilla #1, reactivadas: 1) asignándolo al lapso actual \'SEGUNDO MOMENTO ACADEMICO\' (#2).', '26.248.6.230', '2026-12-18 21:21:19'),
(85, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '::1', '2026-12-18 21:55:26'),
(86, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Lapsos', 'Deshabilitar', '2', 'Se cambió el estado del lapso \'SEGUNDO MOMENTO ACADEMICO\' (#2) de Activo a Inactivo.', '::1', '2026-12-18 22:05:06'),
(87, 1, 'Sistema', 'Control automático de lapsos', 'Lapsos', 'Activación automática', '3', 'Se activó automáticamente el lapso \'TERCER MOMENTO ACADEMICO\' (#3, vigente del 2026-12-17 al 2027-02-17).', '::1', '2026-12-18 22:05:11'),
(88, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Lapsos', 'Habilitar', '2', 'Se cambió el estado del lapso \'SEGUNDO MOMENTO ACADEMICO\' (#2) de Inactivo a Activo.', '::1', '2026-12-18 22:05:18'),
(89, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Archivados', 'Archivar estudiante', '32818208', 'Se archivó desde Inscritos por Lapso a MARIANGEL ANDREA RAMIREZ CHACON (C.I: 32818208, planillas archivadas: 1).', '::1', '2026-12-18 22:08:22'),
(90, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Archivados', 'Reactivar estudiante', '32818208', 'Se habilitó desde Archivados al estudiante C.I: 32818208 (planilla #1, reactivadas: 1) asignándolo al lapso actual \'SEGUNDO MOMENTO ACADEMICO\' (#2).', '::1', '2026-12-18 22:14:54'),
(91, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Especialidades', 'Registrar', '9', 'Especialidad registrada: La especialidad se guardó en la base de datos. [Descripcion: INGENIERO CIVIL | Id area conocimiento: 9 | Estado: Activo]', '::1', '2026-12-18 22:26:26'),
(92, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Cierre de sesión', '1', 'El usuario \'ADMIN\' cerró sesión.', '::1', '2026-12-18 22:28:35'),
(93, 3, 'ROSI2', 'ROSI MARTINEZ', 'Sesión', 'Inicio de sesión', '3', 'El usuario \'ROSI2\' inició sesión en el sistema.', '::1', '2026-12-18 22:28:44'),
(94, 3, 'ROSI2', 'ROSI MARTINEZ', 'Sesión', 'Cierre de sesión', '3', 'El usuario \'ROSI2\' cerró sesión.', '::1', '2026-12-18 22:29:09'),
(95, 3, 'ROSI2', 'ROSI MARTINEZ', 'Sesión', 'Inicio de sesión', '3', 'El usuario \'ROSI2\' inició sesión en el sistema.', '::1', '2026-12-18 22:32:17'),
(96, 3, 'ROSI2', 'ROSI MARTINEZ', 'Sesión', 'Cierre de sesión', '3', 'El usuario \'ROSI2\' cerró sesión.', '::1', '2026-12-18 22:32:47'),
(97, 3, 'ROSI2', 'ROSI MARTINEZ', 'Sesión', 'Inicio de sesión', '3', 'El usuario \'ROSI2\' inició sesión en el sistema.', '26.248.6.230', '2026-12-19 09:28:43'),
(98, 3, 'ROSI2', 'ROSI MARTINEZ', 'Sesión', 'Cierre de sesión', '3', 'El usuario \'ROSI2\' cerró sesión.', '26.248.6.230', '2026-12-19 09:33:09'),
(99, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '26.248.6.230', '2026-12-19 09:33:16'),
(100, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Usuarios', 'Modificar', '2', 'Se actualizaron los datos del usuario \'ROMMER1\' (ROMMER JESUS CHACON, estado: Activo).', '26.248.6.230', '2026-12-19 09:33:44'),
(101, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Cierre de sesión', '1', 'El usuario \'ADMIN\' cerró sesión.', '26.248.6.230', '2026-12-19 09:33:48'),
(102, 2, 'ROMMER1', 'ROMMER JESUS CHACON', 'Sesión', 'Inicio de sesión', '2', 'El usuario \'ROMMER1\' inició sesión en el sistema.', '26.248.6.230', '2026-12-19 09:33:56'),
(103, 2, 'ROMMER1', 'ROMMER JESUS CHACON', 'Planillas', 'Registrar', '32818208', 'Se registró planilla para MARIANGEL ANDREA RAMIREZ CHACON (C.I: 32818208) en: Elaboración de Rejas (Tarde).', '26.248.6.230', '2026-12-19 09:39:23'),
(104, 2, 'ROMMER1', 'ROMMER JESUS CHACON', 'Archivados', 'Archivar estudiante', '32818208', 'Se archivó desde Inscritos por Lapso a MARIANGEL ANDREA RAMIREZ CHACON (C.I: 32818208, planillas archivadas: 2).', '26.248.6.230', '2026-12-19 09:39:37'),
(105, 2, 'ROMMER1', 'ROMMER JESUS CHACON', 'Sesión', 'Cierre de sesión', '2', 'El usuario \'ROMMER1\' cerró sesión.', '26.248.6.230', '2026-12-19 09:53:24'),
(106, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '26.248.6.230', '2026-12-19 09:55:15'),
(107, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Cierre de sesión', '1', 'El usuario \'ADMIN\' cerró sesión.', '26.248.6.230', '2026-12-19 10:02:19'),
(108, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '26.248.6.230', '2026-12-19 10:04:07'),
(109, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Usuarios', 'Registrar', '4', 'Se creó el usuario \'BJ1\' (BRAIBER PEREIRA) con rol Administrativo.', '26.248.6.230', '2026-12-19 10:05:53'),
(110, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Configuración', 'Descargar manual', 'Manual_de_Usuario_Sistema_Gestion.pdf', 'Se descargó el Manual de Usuario en formato PDF.', '26.248.6.230', '2026-12-19 10:06:40'),
(111, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Configuración', 'Descargar manual', 'Manual_Tecnico_Sistema_Gestion.pdf', 'Se descargó el Manual Técnico en formato PDF.', '26.248.6.230', '2026-12-19 10:07:00'),
(112, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Cierre de sesión', '1', 'El usuario \'ADMIN\' cerró sesión.', '26.248.6.230', '2026-12-19 10:19:12'),
(113, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '26.248.6.230', '2026-12-19 10:48:22'),
(114, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Usuarios', 'Modificar', '4', 'Se actualizaron los datos del usuario \'BRAIBER1\' (BRAIBER PEREIRA, estado: Activo).', '26.248.6.230', '2026-12-19 10:49:42'),
(115, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Cierre de sesión', '1', 'El usuario \'ADMIN\' cerró sesión.', '26.248.6.230', '2026-12-19 10:50:04'),
(116, 4, 'BRAIBER1', 'BRAIBER PEREIRA', 'Sesión', 'Inicio de sesión', '4', 'El usuario \'BRAIBER1\' inició sesión en el sistema.', '26.248.6.230', '2026-12-19 10:50:15'),
(117, 4, 'BRAIBER1', 'BRAIBER PEREIRA', 'Sesión', 'Cierre de sesión', '4', 'El usuario \'BRAIBER1\' cerró sesión.', '26.248.6.230', '2026-12-19 10:50:19'),
(118, 1, 'ADMIN', 'ADMINISTRADOR SISTEMA', 'Sesión', 'Inicio de sesión', '1', 'El usuario \'ADMIN\' inició sesión en el sistema.', '26.248.6.230', '2026-12-19 10:50:51');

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
(1, '1', 'LICEO NACIONAL BOLIVARIANO NEGRO PRIMERO', 'Pública', 'Activo');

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
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `fecha_lapso` date DEFAULT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo',
  `desactivado_manual` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `lapso`
--

INSERT INTO `lapso` (`codigo_lapso`, `codigo`, `descripcion_lapso`, `fecha_inicio`, `fecha_fin`, `fecha_lapso`, `estado`, `desactivado_manual`) VALUES
(1, '1', 'PRIMER MOMENTO ACADEMICO', '2027-10-20', '2027-11-20', '2027-10-20', 'Inactivo', 0),
(2, '2', 'SEGUNDO MOMENTO ACADEMICO', '2027-11-11', '2027-12-11', '2027-11-11', 'Activo', 0),
(3, '3', 'TERCER MOMENTO ACADEMICO', '2026-12-17', '2027-02-17', '2026-12-17', 'Inactivo', 0);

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
(1, 'MOT-001', 'Agroalimentario', 'Fortalecer los procesos agro productivos para acelerar el tránsito hacia la seguridad alimentaria y dinamizar la producción nacional, desde la producción de los campos y el desarrollo de la agricultura urbana y la industria agropecuaria.', '1', 'Activo'),
(2, 'MOT-002', 'Motor Farmacéutico', 'Fortalecer la producción de medicamentos a fin de satisfacer la demanda nacional con productividad interna.', '2', 'Activo'),
(3, 'MOT-003', 'Motor Industrial', 'Dirigido a dinamizar las actividades industriales de las pequeñas y medianas industrias derivadas del petróleo, acero, plástico, aluminio, hierro, cemento, alimentación, bebidas, textil, calzado, fabricación de bienes a escala industrial, para satisfacer las necesidades reales que pueda tener el pueblo venezolano.', '3', 'Activo'),
(4, 'MOT-004', 'Economía Comunal, Social y Socialista', 'Dirigido al desarrollo productivo de las comunidades, en lo local y regional, a fin de reimpulsar el aparato productivo del país, promoviendo y fortaleciendo la producción comunitaria o comuna.', '4', 'Activo'),
(5, 'MOT-005', 'Construcción', 'Tiene como alcance desarrollar las capacidades nacionales venezolanas para construir nuestras viviendas y construir todas las obras públicas que necesita el país. Rehabilitación, mantenimiento preventivo y correctivo de las viviendas para el pueblo venezolano.', '5', 'Activo'),
(6, 'MOT-006', 'Forestal', 'Desarrolla la actividad de los aserraderos y del sector carpintería, papel y carbón. Mecanismo capaz de sustituir las importaciones de muebles y piezas de madera con producción nacional.', '6', 'Activo'),
(7, 'MOT-007', 'Telecomunicaciones e Informática', 'Su propósito es desarrollar y democratizar los servicios de telecomunicación e informática para ponerlas al servicio del pueblo, con el cual se promoverá el desarrollo de programas, aplicaciones, software, producción de equipos informáticos.', '7', 'Activo'),
(8, 'MOT-008', 'Turismo', 'Para diversificar la economía nacional, con diversos planes que buscan fortalecer el desarrollo turístico local, además de seguir proyectando el país como una excelente opción para los venezolanos y turistas extranjeros.', '8', 'Activo'),
(9, 'MOT-009', 'Motor Banca y Finanza Pública y Privada', 'Pretende conformar un engranaje financiero que dinamice la economía promoviendo estrategias financieras que apalanquen la economía al sector productivo del país el cual está integrado por cuatro sectores: Bancario, Afianzadoras, Seguros y Valores.', '9', 'Activo'),
(10, 'MOT-010', 'Motor Automotriz', 'Responsable de impulsar el desarrollo del parque vehicular, además, de estudiar y analizar los componentes del vehículo y que tienen como principal fin la transmisión y generación de movimiento.', '10', 'Activo');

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
(1, 'MUN-001', 'ALTO ORINOCO', 1, 'Activo'),
(2, 'MUN-002', 'ATABAPO', 1, 'Activo'),
(3, 'MUN-003', 'ATURES', 1, 'Activo'),
(4, 'MUN-004', 'AUTANA', 1, 'Activo'),
(5, 'MUN-005', 'MANAPIARE', 1, 'Activo'),
(6, 'MUN-006', 'MAROA', 1, 'Activo'),
(7, 'MUN-007', 'RÍO NEGRO', 1, 'Activo'),
(8, 'MUN-008', 'ANACO', 2, 'Activo'),
(9, 'MUN-009', 'ARAGUA', 2, 'Activo'),
(10, 'MUN-010', 'DIEGO BAUTISTA URBANEJA', 2, 'Activo'),
(11, 'MUN-011', 'FERNANDO DE PEÑALVER', 2, 'Activo'),
(12, 'MUN-012', 'FRANCISCO DEL CARMEN CARVAJAL', 2, 'Activo'),
(13, 'MUN-013', 'FRANCISCO DE MIRANDA', 2, 'Activo'),
(14, 'MUN-014', 'GUANTA', 2, 'Activo'),
(15, 'MUN-015', 'INDEPENDENCIA', 2, 'Activo'),
(16, 'MUN-016', 'JOSÉ GREGORIO MONAGAS', 2, 'Activo'),
(17, 'MUN-017', 'JUAN ANTONIO SOTILLO', 2, 'Activo'),
(18, 'MUN-018', 'JUAN MANUEL CAJIGAL', 2, 'Activo'),
(19, 'MUN-019', 'LIBERTAD', 2, 'Activo'),
(20, 'MUN-020', 'MANUEL EZEQUIEL BRUZUAL', 2, 'Activo'),
(21, 'MUN-021', 'PEDRO MARÍA FREITES', 2, 'Activo'),
(22, 'MUN-022', 'PÍRITU', 2, 'Activo'),
(23, 'MUN-023', 'SAN JOSÉ DE GUANIPA', 2, 'Activo'),
(24, 'MUN-024', 'SAN JUAN DE CAPISTRANO', 2, 'Activo'),
(25, 'MUN-025', 'SANTA ANA', 2, 'Activo'),
(26, 'MUN-026', 'SIMÓN BOLÍVAR', 2, 'Activo'),
(27, 'MUN-027', 'SIMÓN RODRÍGUEZ', 2, 'Activo'),
(28, 'MUN-028', 'SIR ARTHUR MCGREGOR', 2, 'Activo'),
(29, 'MUN-029', 'ACHAGUAS', 3, 'Activo'),
(30, 'MUN-030', 'BIRUACA', 3, 'Activo'),
(31, 'MUN-031', 'MUÑOZ', 3, 'Activo'),
(32, 'MUN-032', 'PÁEZ', 3, 'Activo'),
(33, 'MUN-033', 'PEDRO CAMEJO', 3, 'Activo'),
(34, 'MUN-034', 'RÓMULO GALLEGOS', 3, 'Activo'),
(35, 'MUN-035', 'SAN FERNANDO', 3, 'Activo'),
(36, 'MUN-036', 'BOLÍVAR', 4, 'Activo'),
(37, 'MUN-037', 'CAMATAGUA', 4, 'Activo'),
(38, 'MUN-038', 'FRANCISCO LINARES ALCÁNTARA', 4, 'Activo'),
(39, 'MUN-039', 'GIRARDOT', 4, 'Activo'),
(40, 'MUN-040', 'JOSÉ ÁNGEL LAMAS', 4, 'Activo'),
(41, 'MUN-041', 'JOSÉ FÉLIX RIBAS', 4, 'Activo'),
(42, 'MUN-042', 'JOSÉ RAFAEL REVENGA', 4, 'Activo'),
(43, 'MUN-043', 'LIBERTADOR', 4, 'Activo'),
(44, 'MUN-044', 'MARIO BRICEÑO IRAGORRY', 4, 'Activo'),
(45, 'MUN-045', 'OCUMARE DE LA COSTA DE ORO', 4, 'Activo'),
(46, 'MUN-046', 'SAN CASIMIRO', 4, 'Activo'),
(47, 'MUN-047', 'SAN SEBASTIÁN', 4, 'Activo'),
(48, 'MUN-048', 'SANTIAGO MARIÑO', 4, 'Activo'),
(49, 'MUN-049', 'SANTOS MICHELENA', 4, 'Activo'),
(50, 'MUN-050', 'SUCRE', 4, 'Activo'),
(51, 'MUN-051', 'TOVAR', 4, 'Activo'),
(52, 'MUN-052', 'URDANETA', 4, 'Activo'),
(53, 'MUN-053', 'ZAMORA', 4, 'Activo'),
(54, 'MUN-054', 'ALBERTO ARVELO TORREALBA', 5, 'Activo'),
(55, 'MUN-055', 'ANDRÉS ELOY BLANCO', 5, 'Activo'),
(56, 'MUN-056', 'ANTONIO JOSÉ DE SUCRE', 5, 'Activo'),
(57, 'MUN-057', 'ARISMENDI', 5, 'Activo'),
(58, 'MUN-058', 'BARINAS', 5, 'Activo'),
(59, 'MUN-059', 'BOLÍVAR', 5, 'Activo'),
(60, 'MUN-060', 'CRUZ PAREDES', 5, 'Activo'),
(61, 'MUN-061', 'EZEQUIEL ZAMORA', 5, 'Activo'),
(62, 'MUN-062', 'OBISPOS', 5, 'Activo'),
(63, 'MUN-063', 'PEDRAZA', 5, 'Activo'),
(64, 'MUN-064', 'ROJAS', 5, 'Activo'),
(65, 'MUN-065', 'SOSA', 5, 'Activo'),
(66, 'MUN-066', 'ANGOSTURA DEL ORINOCO', 6, 'Activo'),
(67, 'MUN-067', 'BOLIVARIANO ANGOSTURA', 6, 'Activo'),
(68, 'MUN-068', 'CARONÍ', 6, 'Activo'),
(69, 'MUN-069', 'CEDEÑO', 6, 'Activo'),
(70, 'MUN-070', 'EL CALLAO', 6, 'Activo'),
(71, 'MUN-071', 'GRAN SABANA', 6, 'Activo'),
(72, 'MUN-072', 'PADRE PEDRO CHIEN', 6, 'Activo'),
(73, 'MUN-073', 'PIAR', 6, 'Activo'),
(74, 'MUN-074', 'ROSCIO', 6, 'Activo'),
(75, 'MUN-075', 'SIFONTES', 6, 'Activo'),
(76, 'MUN-076', 'SUCRE', 6, 'Activo'),
(77, 'MUN-077', 'BEJUMA', 7, 'Activo'),
(78, 'MUN-078', 'CARLOS ARVELO', 7, 'Activo'),
(79, 'MUN-079', 'DIEGO IBARRA', 7, 'Activo'),
(80, 'MUN-080', 'GUACARA', 7, 'Activo'),
(81, 'MUN-081', 'JUAN JOSÉ MORA', 7, 'Activo'),
(82, 'MUN-082', 'LIBERTADOR', 7, 'Activo'),
(83, 'MUN-083', 'LOS GUAYOS', 7, 'Activo'),
(84, 'MUN-084', 'MIRANDA', 7, 'Activo'),
(85, 'MUN-085', 'MONTALBÁN', 7, 'Activo'),
(86, 'MUN-086', 'NAGUANAGUA', 7, 'Activo'),
(87, 'MUN-087', 'PUERTO CABELLO', 7, 'Activo'),
(88, 'MUN-088', 'SAN DIEGO', 7, 'Activo'),
(89, 'MUN-089', 'SAN JOAQUÍN', 7, 'Activo'),
(90, 'MUN-090', 'VALENCIA', 7, 'Activo'),
(91, 'MUN-091', 'ANZOÁTEGUI', 8, 'Activo'),
(92, 'MUN-092', 'EZEQUIEL ZAMORA', 8, 'Activo'),
(93, 'MUN-093', 'GIRARDOT', 8, 'Activo'),
(94, 'MUN-094', 'LIMA BLANCO', 8, 'Activo'),
(95, 'MUN-095', 'PAO DE SAN JUAN BAUTISTA', 8, 'Activo'),
(96, 'MUN-096', 'RICAURTE', 8, 'Activo'),
(97, 'MUN-097', 'RÓMULO GALLEGOS', 8, 'Activo'),
(98, 'MUN-098', 'TINACO', 8, 'Activo'),
(99, 'MUN-099', 'TINAQUILLO', 8, 'Activo'),
(100, 'MUN-100', 'ANTONIO DÍAZ', 9, 'Activo'),
(101, 'MUN-101', 'CASACOIMA', 9, 'Activo'),
(102, 'MUN-102', 'PEDERNALES', 9, 'Activo'),
(103, 'MUN-103', 'TUCUPITA', 9, 'Activo'),
(104, 'MUN-104', 'LIBERTADOR', 10, 'Activo'),
(105, 'MUN-105', 'ACOSTA', 11, 'Activo'),
(106, 'MUN-106', 'BOLÍVAR', 11, 'Activo'),
(107, 'MUN-107', 'BUCHIVACOA', 11, 'Activo'),
(108, 'MUN-108', 'CACIQUE MANAURE', 11, 'Activo'),
(109, 'MUN-109', 'CARIRUBANA', 11, 'Activo'),
(110, 'MUN-110', 'COLINA', 11, 'Activo'),
(111, 'MUN-111', 'DABAJURO', 11, 'Activo'),
(112, 'MUN-112', 'DEMOCRACIA', 11, 'Activo'),
(113, 'MUN-113', 'FALCÓN', 11, 'Activo'),
(114, 'MUN-114', 'FEDERACIÓN', 11, 'Activo'),
(115, 'MUN-115', 'JACURA', 11, 'Activo'),
(116, 'MUN-116', 'LOS TAQUES', 11, 'Activo'),
(117, 'MUN-117', 'MAUROA', 11, 'Activo'),
(118, 'MUN-118', 'MIRANDA', 11, 'Activo'),
(119, 'MUN-119', 'MONSEÑOR ITURRIZA', 11, 'Activo'),
(120, 'MUN-120', 'PALMASOLA', 11, 'Activo'),
(121, 'MUN-121', 'PETIT', 11, 'Activo'),
(122, 'MUN-122', 'PÍRITU', 11, 'Activo'),
(123, 'MUN-123', 'SAN FRANCISCO', 11, 'Activo'),
(124, 'MUN-124', 'SILVA', 11, 'Activo'),
(125, 'MUN-125', 'SUCRE', 11, 'Activo'),
(126, 'MUN-126', 'TOCÓPERO', 11, 'Activo'),
(127, 'MUN-127', 'UNIÓN', 11, 'Activo'),
(128, 'MUN-128', 'URUMACO', 11, 'Activo'),
(129, 'MUN-129', 'ZAMORA', 11, 'Activo'),
(130, 'MUN-130', 'CAMAGUÁN', 12, 'Activo'),
(131, 'MUN-131', 'CHAGUARAMAS', 12, 'Activo'),
(132, 'MUN-132', 'EL SOCORRO', 12, 'Activo'),
(133, 'MUN-133', 'FRANCISCO DE MIRANDA', 12, 'Activo'),
(134, 'MUN-134', 'JOSÉ FÉLIX RIBAS', 12, 'Activo'),
(135, 'MUN-135', 'JOSÉ TADEO MONAGAS', 12, 'Activo'),
(136, 'MUN-136', 'JUAN GERMÁN ROSCIO', 12, 'Activo'),
(137, 'MUN-137', 'JUAN JOSÉ RONDÓN', 12, 'Activo'),
(138, 'MUN-138', 'JULIÁN MELLADO', 12, 'Activo'),
(139, 'MUN-139', 'LEONARDO INFANTE', 12, 'Activo'),
(140, 'MUN-140', 'ORTIZ', 12, 'Activo'),
(141, 'MUN-141', 'PEDRO ZARAZA', 12, 'Activo'),
(142, 'MUN-142', 'SAN GERÓNIMO DE GUAYABAL', 12, 'Activo'),
(143, 'MUN-143', 'SAN JOSÉ DE GUARIBE', 12, 'Activo'),
(144, 'MUN-144', 'SANTA MARÍA DE IPIRE', 12, 'Activo'),
(145, 'MUN-145', 'VARGAS', 13, 'Activo'),
(146, 'MUN-146', 'ANDRÉS ELOY BLANCO', 14, 'Activo'),
(147, 'MUN-147', 'CRESPO', 14, 'Activo'),
(148, 'MUN-148', 'IRIBARREN', 14, 'Activo'),
(149, 'MUN-149', 'JIMÉNEZ', 14, 'Activo'),
(150, 'MUN-150', 'MORÁN', 14, 'Activo'),
(151, 'MUN-151', 'PALAVECINO', 14, 'Activo'),
(152, 'MUN-152', 'SIMÓN PLANAS', 14, 'Activo'),
(153, 'MUN-153', 'TORRES', 14, 'Activo'),
(154, 'MUN-154', 'URDANETA', 14, 'Activo'),
(155, 'MUN-155', 'ALBERTO ADRIANI', 15, 'Activo'),
(156, 'MUN-156', 'ANDRÉS BELLO', 15, 'Activo'),
(157, 'MUN-157', 'ANTONIO PINTO SALINAS', 15, 'Activo'),
(158, 'MUN-158', 'ARICAGUA', 15, 'Activo'),
(159, 'MUN-159', 'ARZOBISPO CHACÓN', 15, 'Activo'),
(160, 'MUN-160', 'CAMPO ELÍAS', 15, 'Activo'),
(161, 'MUN-161', 'CARACCIOLO PARRA OLMEDO', 15, 'Activo'),
(162, 'MUN-162', 'CARDENAL QUINTERO', 15, 'Activo'),
(163, 'MUN-163', 'GUARAQUE', 15, 'Activo'),
(164, 'MUN-164', 'JULIO CÉSAR SALAS', 15, 'Activo'),
(165, 'MUN-165', 'JUSTO BRICEÑO', 15, 'Activo'),
(166, 'MUN-166', 'LIBERTADOR', 15, 'Activo'),
(167, 'MUN-167', 'MIRANDA', 15, 'Activo'),
(168, 'MUN-168', 'OBISPO RAMOS DE LORA', 15, 'Activo'),
(169, 'MUN-169', 'PADRE NOGUERA', 15, 'Activo'),
(170, 'MUN-170', 'PUEBLO LLANO', 15, 'Activo'),
(171, 'MUN-171', 'RANGEL', 15, 'Activo'),
(172, 'MUN-172', 'RIVAS DÁVILA', 15, 'Activo'),
(173, 'MUN-173', 'SANTOS MARQUINA', 15, 'Activo'),
(174, 'MUN-174', 'SUCRE', 15, 'Activo'),
(175, 'MUN-175', 'TOVAR', 15, 'Activo'),
(176, 'MUN-176', 'TULIO FEBRES CORDERO', 15, 'Activo'),
(177, 'MUN-177', 'ZEA', 15, 'Activo'),
(178, 'MUN-178', 'ACEVEDO', 16, 'Activo'),
(179, 'MUN-179', 'ANDRÉS BELLO', 16, 'Activo'),
(180, 'MUN-180', 'BARUTA', 16, 'Activo'),
(181, 'MUN-181', 'BRIÓN', 16, 'Activo'),
(182, 'MUN-182', 'BUROZ', 16, 'Activo'),
(183, 'MUN-183', 'CARRIZAL', 16, 'Activo'),
(184, 'MUN-184', 'CHACAO', 16, 'Activo'),
(185, 'MUN-185', 'CRISTÓBAL ROJAS', 16, 'Activo'),
(186, 'MUN-186', 'EL HATILLO', 16, 'Activo'),
(187, 'MUN-187', 'GUAICAIPURO', 16, 'Activo'),
(188, 'MUN-188', 'INDEPENDENCIA', 16, 'Activo'),
(189, 'MUN-189', 'LANDER', 16, 'Activo'),
(190, 'MUN-190', 'LOS SALIAS', 16, 'Activo'),
(191, 'MUN-191', 'PÁEZ', 16, 'Activo'),
(192, 'MUN-192', 'PAZ CASTILLO', 16, 'Activo'),
(193, 'MUN-193', 'PEDRO GUAL', 16, 'Activo'),
(194, 'MUN-194', 'PLAZA', 16, 'Activo'),
(195, 'MUN-195', 'SIMÓN BOLÍVAR', 16, 'Activo'),
(196, 'MUN-196', 'SUCRE', 16, 'Activo'),
(197, 'MUN-197', 'URDANETA', 16, 'Activo'),
(198, 'MUN-198', 'ZAMORA', 16, 'Activo'),
(199, 'MUN-199', 'ACOSTA', 17, 'Activo'),
(200, 'MUN-200', 'AGUASAY', 17, 'Activo'),
(201, 'MUN-201', 'BOLÍVAR', 17, 'Activo'),
(202, 'MUN-202', 'CARIPE', 17, 'Activo'),
(203, 'MUN-203', 'CEDEÑO', 17, 'Activo'),
(204, 'MUN-204', 'EZEQUIEL ZAMORA', 17, 'Activo'),
(205, 'MUN-205', 'LIBERTADOR', 17, 'Activo'),
(206, 'MUN-206', 'MATURÍN', 17, 'Activo'),
(207, 'MUN-207', 'PIAR', 17, 'Activo'),
(208, 'MUN-208', 'PUNCERES', 17, 'Activo'),
(209, 'MUN-209', 'SANTA BÁRBARA', 17, 'Activo'),
(210, 'MUN-210', 'SOTILLO', 17, 'Activo'),
(211, 'MUN-211', 'URACOA', 17, 'Activo'),
(212, 'MUN-212', 'ANTOLÍN DEL CAMPO', 18, 'Activo'),
(213, 'MUN-213', 'ARISMENDI', 18, 'Activo'),
(214, 'MUN-214', 'DÍAZ', 18, 'Activo'),
(215, 'MUN-215', 'GARCÍA', 18, 'Activo'),
(216, 'MUN-216', 'GÓMEZ', 18, 'Activo'),
(217, 'MUN-217', 'MANEIRO', 18, 'Activo'),
(218, 'MUN-218', 'MARCANO', 18, 'Activo'),
(219, 'MUN-219', 'MARIÑO', 18, 'Activo'),
(220, 'MUN-220', 'PENÍNSULA DE MACANAO', 18, 'Activo'),
(221, 'MUN-221', 'TUBORES', 18, 'Activo'),
(222, 'MUN-222', 'VILLALBA', 18, 'Activo'),
(223, 'MUN-223', 'AGUA BLANCA', 19, 'Activo'),
(224, 'MUN-224', 'ARAURE', 19, 'Activo'),
(225, 'MUN-225', 'ESTELLER', 19, 'Activo'),
(226, 'MUN-226', 'GUANARE', 19, 'Activo'),
(227, 'MUN-227', 'GUANARITO', 19, 'Activo'),
(228, 'MUN-228', 'MONSEÑOR JOSÉ VICENTE DE UNDA', 19, 'Activo'),
(229, 'MUN-229', 'OSPINO', 19, 'Activo'),
(230, 'MUN-230', 'PÁEZ', 19, 'Activo'),
(231, 'MUN-231', 'PAPELÓN', 19, 'Activo'),
(232, 'MUN-232', 'SAN GENARO DE BOCONOÍTO', 19, 'Activo'),
(233, 'MUN-233', 'SAN RAFAEL DE ONOTO', 19, 'Activo'),
(234, 'MUN-234', 'SANTA ROSALÍA', 19, 'Activo'),
(235, 'MUN-235', 'SUCRE', 19, 'Activo'),
(236, 'MUN-236', 'TURÉN', 19, 'Activo'),
(237, 'MUN-237', 'ANDRÉS ELOY BLANCO', 20, 'Activo'),
(238, 'MUN-238', 'ANDRÉS MATA', 20, 'Activo'),
(239, 'MUN-239', 'ARISMENDI', 20, 'Activo'),
(240, 'MUN-240', 'BENÍTEZ', 20, 'Activo'),
(241, 'MUN-241', 'BERMÚDEZ', 20, 'Activo'),
(242, 'MUN-242', 'BOLÍVAR', 20, 'Activo'),
(243, 'MUN-243', 'CAJIGAL', 20, 'Activo'),
(244, 'MUN-244', 'CRUZ SALMERÓN ACOSTA', 20, 'Activo'),
(245, 'MUN-245', 'LIBERTADOR', 20, 'Activo'),
(246, 'MUN-246', 'MARIÑO', 20, 'Activo'),
(247, 'MUN-247', 'MEJÍA', 20, 'Activo'),
(248, 'MUN-248', 'MONTES', 20, 'Activo'),
(249, 'MUN-249', 'RIBERO', 20, 'Activo'),
(250, 'MUN-250', 'SUCRE', 20, 'Activo'),
(251, 'MUN-251', 'VALDEZ', 20, 'Activo'),
(252, 'MUN-252', 'ANDRÉS BELLO', 21, 'Activo'),
(253, 'MUN-253', 'ANTONIO RÓMULO COSTA', 21, 'Activo'),
(254, 'MUN-254', 'AYACUCHO', 21, 'Activo'),
(255, 'MUN-255', 'BOLÍVAR', 21, 'Activo'),
(256, 'MUN-256', 'CÁRDENAS', 21, 'Activo'),
(257, 'MUN-257', 'CÓRDOBA', 21, 'Activo'),
(258, 'MUN-258', 'FERNÁNDEZ FEO', 21, 'Activo'),
(259, 'MUN-259', 'FRANCISCO DE MIRANDA', 21, 'Activo'),
(260, 'MUN-260', 'GARCÍA DE HEVIA', 21, 'Activo'),
(261, 'MUN-261', 'GUÁSIMOS', 21, 'Activo'),
(262, 'MUN-262', 'INDEPENDENCIA', 21, 'Activo'),
(263, 'MUN-263', 'JÁUREGUI', 21, 'Activo'),
(264, 'MUN-264', 'JOSÉ MARÍA VARGAS', 21, 'Activo'),
(265, 'MUN-265', 'JUNÍN', 21, 'Activo'),
(266, 'MUN-266', 'LIBERTAD', 21, 'Activo'),
(267, 'MUN-267', 'LIBERTADOR', 21, 'Activo'),
(268, 'MUN-268', 'LOBATERA', 21, 'Activo'),
(269, 'MUN-269', 'MICHELENA', 21, 'Activo'),
(270, 'MUN-270', 'PANAMERICANO', 21, 'Activo'),
(271, 'MUN-271', 'PEDRO MARÍA UREÑA', 21, 'Activo'),
(272, 'MUN-272', 'RAFAEL URDANETA', 21, 'Activo'),
(273, 'MUN-273', 'SAMUEL DARÍO MALDONADO', 21, 'Activo'),
(274, 'MUN-274', 'SAN CRISTÓBAL', 21, 'Activo'),
(275, 'MUN-275', 'SAN JUDAS TADEO', 21, 'Activo'),
(276, 'MUN-276', 'SEBORUCO', 21, 'Activo'),
(277, 'MUN-277', 'SIMÓN RODRÍGUEZ', 21, 'Activo'),
(278, 'MUN-278', 'SUCRE', 21, 'Activo'),
(279, 'MUN-279', 'TORBES', 21, 'Activo'),
(280, 'MUN-280', 'URIBANTE', 21, 'Activo'),
(281, 'MUN-281', 'ANDRÉS BELLO', 22, 'Activo'),
(282, 'MUN-282', 'BOCONÓ', 22, 'Activo'),
(283, 'MUN-283', 'BOLÍVAR', 22, 'Activo'),
(284, 'MUN-284', 'CANDELARIA', 22, 'Activo'),
(285, 'MUN-285', 'CARACHE', 22, 'Activo'),
(286, 'MUN-286', 'ESCUQUE', 22, 'Activo'),
(287, 'MUN-287', 'JOSÉ FELIPE MÁRQUEZ CAÑIZALES', 22, 'Activo'),
(288, 'MUN-288', 'JUAN VICENTE CAMPOS ELÍAS', 22, 'Activo'),
(289, 'MUN-289', 'LA CEIBA', 22, 'Activo'),
(290, 'MUN-290', 'MIRANDA', 22, 'Activo'),
(291, 'MUN-291', 'MONTE CARMELO', 22, 'Activo'),
(292, 'MUN-292', 'MOTATÁN', 22, 'Activo'),
(293, 'MUN-293', 'PAMPÁN', 22, 'Activo'),
(294, 'MUN-294', 'PAMPANITO', 22, 'Activo'),
(295, 'MUN-295', 'RAFAEL RANGEL', 22, 'Activo'),
(296, 'MUN-296', 'SAN RAFAEL DE CARVAJAL', 22, 'Activo'),
(297, 'MUN-297', 'SUCRE', 22, 'Activo'),
(298, 'MUN-298', 'TRUJILLO', 22, 'Activo'),
(299, 'MUN-299', 'URDANETA', 22, 'Activo'),
(300, 'MUN-300', 'VALERA', 22, 'Activo'),
(301, 'MUN-301', 'ARÍSTIDES BASTIDAS', 23, 'Activo'),
(302, 'MUN-302', 'BOLÍVAR', 23, 'Activo'),
(303, 'MUN-303', 'BRUZUAL', 23, 'Activo'),
(304, 'MUN-304', 'COCOROTE', 23, 'Activo'),
(305, 'MUN-305', 'INDEPENDENCIA', 23, 'Activo'),
(306, 'MUN-306', 'JOSÉ ANTONIO PÁEZ', 23, 'Activo'),
(307, 'MUN-307', 'LA TRINIDAD', 23, 'Activo'),
(308, 'MUN-308', 'MANUEL MONGE', 23, 'Activo'),
(309, 'MUN-309', 'NIRGUA', 23, 'Activo'),
(310, 'MUN-310', 'PEÑA', 23, 'Activo'),
(311, 'MUN-311', 'SAN FELIPE', 23, 'Activo'),
(312, 'MUN-312', 'SUCRE', 23, 'Activo'),
(313, 'MUN-313', 'URACHICHE', 23, 'Activo'),
(314, 'MUN-314', 'VEROES', 23, 'Activo'),
(315, 'MUN-315', 'ALMIRANTE PADILLA', 24, 'Activo'),
(316, 'MUN-316', 'BARALT', 24, 'Activo'),
(317, 'MUN-317', 'CABIMAS', 24, 'Activo'),
(318, 'MUN-318', 'CATATUMBO', 24, 'Activo'),
(319, 'MUN-319', 'COLÓN', 24, 'Activo'),
(320, 'MUN-320', 'FRANCISCO JAVIER PULGAR', 24, 'Activo'),
(321, 'MUN-321', 'GUAJIRA', 24, 'Activo'),
(322, 'MUN-322', 'JESÚS ENRIQUE LOSSADA', 24, 'Activo'),
(323, 'MUN-323', 'JESÚS MARÍA SEMPRÚN', 24, 'Activo'),
(324, 'MUN-324', 'LA CAÑADA DE URDANETA', 24, 'Activo'),
(325, 'MUN-325', 'LAGUNILLAS', 24, 'Activo'),
(326, 'MUN-326', 'MACHIQUES DE PERIJÁ', 24, 'Activo'),
(327, 'MUN-327', 'MARA', 24, 'Activo'),
(328, 'MUN-328', 'MARACAIBO', 24, 'Activo'),
(329, 'MUN-329', 'MIRANDA', 24, 'Activo'),
(330, 'MUN-330', 'ROSARIO DE PERIJÁ', 24, 'Activo'),
(331, 'MUN-331', 'SAN FRANCISCO', 24, 'Activo'),
(332, 'MUN-332', 'SANTA RITA', 24, 'Activo'),
(333, 'MUN-333', 'SIMÓN BOLÍVAR', 24, 'Activo'),
(334, 'MUN-334', 'SUCRE', 24, 'Activo'),
(335, 'MUN-335', 'VALMORE RODRÍGUEZ', 24, 'Activo');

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
(149, 'PAR-1901', 'AGUA BLANCA', 223, 'Activo'),
(150, 'PAR-1902', 'ARAURE', 224, 'Activo'),
(151, 'PAR-1903', 'RÍO ACARIGUA', 224, 'Activo'),
(152, 'PAR-1904', 'PÍRITU', 225, 'Activo'),
(153, 'PAR-1905', 'UVERAL', 225, 'Activo'),
(154, 'PAR-1906', 'GUANARE', 226, 'Activo'),
(155, 'PAR-1907', 'CÓRDOBA', 226, 'Activo'),
(156, 'PAR-1908', 'SAN JOSÉ DE LA MONTAÑA', 226, 'Activo'),
(157, 'PAR-1909', 'SAN JUAN DE GUANAGUANARE', 226, 'Activo'),
(158, 'PAR-1910', 'VIRGEN DE LA COROMOTO', 226, 'Activo'),
(159, 'PAR-1911', 'GUANARITO', 227, 'Activo'),
(160, 'PAR-1912', 'TRINIDAD DE LA CAPILLA', 227, 'Activo'),
(161, 'PAR-1913', 'DIVINA PASTORA', 227, 'Activo'),
(162, 'PAR-1914', 'CHABASQUÉN', 228, 'Activo'),
(163, 'PAR-1915', 'PEÑA BLANCA', 228, 'Activo'),
(164, 'PAR-1916', 'OSPINO', 229, 'Activo'),
(165, 'PAR-1917', 'APARICIÓN', 229, 'Activo'),
(166, 'PAR-1918', 'LA ESTACIÓN', 229, 'Activo'),
(167, 'PAR-1919', 'ACARIGUA', 230, 'Activo'),
(168, 'PAR-1920', 'PAYARA', 230, 'Activo'),
(169, 'PAR-1921', 'PIMPINELA', 230, 'Activo'),
(170, 'PAR-1922', 'RAMÓN PERAZA', 230, 'Activo'),
(171, 'PAR-1923', 'PAPELÓN', 231, 'Activo'),
(172, 'PAR-1924', 'CAÑO DELGADITO', 231, 'Activo'),
(173, 'PAR-1925', 'BOCONOÍTO', 232, 'Activo'),
(174, 'PAR-1926', 'ANTOLÍN TOVAR', 232, 'Activo'),
(175, 'PAR-1927', 'SAN RAFAEL DE ONOTO', 233, 'Activo'),
(176, 'PAR-1928', 'SANTA FE', 233, 'Activo'),
(177, 'PAR-1929', 'THERMO MORLES', 233, 'Activo'),
(178, 'PAR-1930', 'EL PLAYÓN', 234, 'Activo'),
(179, 'PAR-1931', 'FLORIDA', 234, 'Activo'),
(180, 'PAR-1932', 'BISCUCUY', 235, 'Activo'),
(181, 'PAR-1933', 'CONCEPCIÓN', 235, 'Activo'),
(182, 'PAR-1934', 'SAN RAFAEL DE PALO ALZADO', 235, 'Activo'),
(183, 'PAR-1935', 'UVENCIO ANTONIO VELÁSQUEZ', 235, 'Activo'),
(184, 'PAR-1936', 'SAN JOSÉ DE SAGUAZ', 235, 'Activo'),
(185, 'PAR-1937', 'VILLA ROSA', 235, 'Activo'),
(186, 'PAR-1938', 'VILLA BRUZUAL', 236, 'Activo'),
(187, 'PAR-1939', 'CANELONES', 236, 'Activo'),
(188, 'PAR-1940', 'SANTA CRUZ', 236, 'Activo'),
(189, 'PAR-1941', 'SAN ISIDRO LABRADOR', 236, 'Activo'),
(190, 'PAR-1001', '23 DE ENERO', 104, 'Activo'),
(191, 'PAR-1002', 'ALTAGRACIA', 104, 'Activo'),
(192, 'PAR-1003', 'ANTÍMANO', 104, 'Activo'),
(193, 'PAR-1004', 'CANDELARIA', 104, 'Activo'),
(194, 'PAR-1005', 'CARICUAO', 104, 'Activo'),
(195, 'PAR-1006', 'CATEDRAL', 104, 'Activo'),
(196, 'PAR-1007', 'COCHE', 104, 'Activo'),
(197, 'PAR-1008', 'EL JUNQUITO', 104, 'Activo'),
(198, 'PAR-1009', 'EL PARAÍSO', 104, 'Activo'),
(199, 'PAR-1010', 'EL RECREO', 104, 'Activo'),
(200, 'PAR-1011', 'EL VALLE', 104, 'Activo'),
(201, 'PAR-1012', 'LA PASTORA', 104, 'Activo'),
(202, 'PAR-1013', 'LA VEGA', 104, 'Activo'),
(203, 'PAR-1014', 'MACARAO', 104, 'Activo'),
(204, 'PAR-1015', 'SAN AGUSTÍN', 104, 'Activo'),
(205, 'PAR-1016', 'SAN BERNARDINO', 104, 'Activo'),
(206, 'PAR-1017', 'SAN JOSÉ', 104, 'Activo'),
(207, 'PAR-1018', 'SAN JUAN', 104, 'Activo'),
(208, 'PAR-1019', 'SAN PEDRO', 104, 'Activo'),
(209, 'PAR-1020', 'SANTA ROSALÍA', 104, 'Activo'),
(210, 'PAR-1021', 'SANTA TERESA', 104, 'Activo'),
(211, 'PAR-1022', 'SUCRE', 104, 'Activo'),
(212, 'PAR-1301', 'CARABALLEDA', 145, 'Activo'),
(213, 'PAR-1302', 'CARAYACA', 145, 'Activo'),
(214, 'PAR-1303', 'CARLOS SOUBLETTE', 145, 'Activo'),
(215, 'PAR-1304', 'CARUAO', 145, 'Activo'),
(216, 'PAR-1305', 'CATIA LA MAR', 145, 'Activo'),
(217, 'PAR-1306', 'EL JUNKO', 145, 'Activo'),
(218, 'PAR-1307', 'LA GUAIRA', 145, 'Activo'),
(219, 'PAR-1308', 'MACUTO', 145, 'Activo'),
(220, 'PAR-1309', 'MAIQUETÍA', 145, 'Activo'),
(221, 'PAR-1310', 'NAIGUATÁ', 145, 'Activo'),
(222, 'PAR-1311', 'URIMARE', 145, 'Activo'),
(223, '223', 'LA CRUZ ROJA', 274, 'Activo');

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
  `estado` varchar(20) NOT NULL DEFAULT 'Activo',
  `archivado` tinyint(1) NOT NULL DEFAULT '0',
  `fecha_archivado` datetime DEFAULT NULL,
  `lapso_origen_archivo` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `planilla`
--

INSERT INTO `planilla` (`cod_planilla`, `codigo_planilla`, `fecha_inscripcion`, `turno`, `turno_2`, `cancelacion_ficha`, `cod_curso`, `cod_curso_2`, `cod_estudiante`, `codigo_lapso`, `estado`, `archivado`, `fecha_archivado`, `lapso_origen_archivo`) VALUES
(1, '1', '2026-12-11', 'Mañana', NULL, 0, 3, NULL, '32818208', 2, 'Inactivo', 1, '2026-12-19 09:39:37', 2),
(2, '2', '2026-12-19', 'Tarde', NULL, 0, 120, NULL, '32818208', 2, 'Inactivo', 1, '2026-12-19 09:39:37', 2);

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
  `cargo` enum('Docente','Administrativo','Director') NOT NULL DEFAULT 'Docente',
  `director_activo_unico` tinyint GENERATED ALWAYS AS (if(((`cargo` = _utf8mb4'Director') and (`estado` = _utf8mb4'Activo')),1,NULL)) STORED,
  `codigo_area_formacion` int DEFAULT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ;

--
-- Volcado de datos para la tabla `profesor`
--

INSERT INTO `profesor` (`cedula`, `nombre_profesor`, `apellidos`, `fecha_nacimiento`, `edad`, `sexo`, `lugar_nacimiento`, `telefono`, `direccion_habitacion`, `correo_electronico`, `id_estado`, `id_municipio`, `id_parroquia`, `codigo_especialidad`, `cargo`, `codigo_area_formacion`, `estado`) VALUES
('32127995', 'TUTORIALES', 'JUEGOS Y DIVERSION', '2000-12-24', 25, 'M', 'PORTUGUESA, TURÉN, VILLA BRUZUAL', '04127421421', 'PERU', 'chaconrommer12@gmail.com', 19, 236, 186, 20, 'Director', NULL, 'Activo');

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

--
-- Volcado de datos para la tabla `profesor_curso`
--

INSERT INTO `profesor_curso` (`id_asignacion`, `cedula_profesor`, `codigo_curso`, `fecha_registro`, `observacion`, `estado`) VALUES
(1, '32127995', 3, '2026-12-16', 'NADA', 'Activo');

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
(1, 'Artes Culinarias', 1, 'Activo'),
(2, 'Agroecología', 1, 'Activo'),
(3, 'Pecuaria', 1, 'Activo'),
(4, 'Fórmulas Artesanales', 2, 'Activo'),
(5, 'Plantas Medicinales', 2, 'Activo'),
(6, 'Mantenimiento y Reparación de Equipos Electrodomésticos', 3, 'Activo'),
(7, 'Mecánica de Refrigeración', 3, 'Activo'),
(8, 'Electrónica', 3, 'Activo'),
(9, 'Electricidad', 3, 'Activo'),
(10, 'Corte y Confección Textil', 4, 'Activo'),
(11, 'Diseño de Accesorios', 4, 'Activo'),
(12, 'Confecciones Artesanales', 4, 'Activo'),
(13, 'Zapatería y Talabartería', 4, 'Activo'),
(14, 'Salud y Belleza Integral', 4, 'Activo'),
(15, 'Terapias Alternativas y Complementarias', 4, 'Activo'),
(16, 'Primeros Auxilios', 4, 'Activo'),
(17, 'Arte Creativo (Artesanía y Manualidades)', 4, 'Activo'),
(18, 'Artes Gráficas', 4, 'Activo'),
(19, 'Mantenimiento General de Viviendas', 5, 'Activo'),
(20, 'Herrería', 5, 'Activo'),
(21, 'Diseño de Jardines y Paisajes', 6, 'Activo'),
(22, 'Carpintería', 6, 'Activo'),
(23, 'Comunicación Alternativa y Comunitaria', 7, 'Activo'),
(24, 'Informática', 7, 'Activo'),
(25, 'Turismo', 8, 'Activo'),
(26, 'Servicios Administrativos', 9, 'Activo'),
(27, 'Mecánica Automotriz', 10, 'Activo'),
(28, 'Mecánica de Moto', 10, 'Activo'),
(29, 'PROMOTOR', 1, 'Activo');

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
  `usuario_estatus` tinyint(1) NOT NULL,
  `usuario_intentos_fallidos` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `usuario_bloqueado` tinyint(1) NOT NULL DEFAULT '0',
  `usuario_foto` varchar(255) COLLATE utf8mb3_spanish2_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish2_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`usuario_id`, `usuario_nombre`, `usuario_apellido`, `usuario_email`, `usuario_telefono`, `usuario_rol`, `usuario_username`, `usuario_password`, `usuario_estatus`, `usuario_intentos_fallidos`, `usuario_bloqueado`, `usuario_foto`) VALUES
(1, 'ADMINISTRADOR', 'SISTEMA', 'admin@sistema.local', '0000000000', 1, 'ADMIN', 'NTNaQWQreGV6eHBDOEVJZHZ2ZEh1dz09', 1, 0, 0, 'views/assets/images/profiles/user_1_9c6dfa280c189578.jpg'),
(2, 'ROMMER JESUS', 'CHACON', 'chaconrommer12@gmail.com', '04127421421', 1, 'ROMMER1', 'NTNaQWQreGV6eHBDOEVJZHZ2ZEh1dz09', 1, 0, 0, NULL),
(3, 'ROSI', 'MARTINEZ', 'chaconrommer@gmail.com', '04127421585', 5, 'ROSI2', 'NTNaQWQreGV6eHBDOEVJZHZ2ZEh1dz09', 1, 0, 0, 'views/assets/images/profiles/user_3_14b5f87d1dca82bc.jpg'),
(4, 'BRAIBER', 'PEREIRA', 'braiberuptp@gmail.com', '04128574963', 6, 'BRAIBER1', 'ZTdYNkRKRFk1blpqNHdMTmxjSmN3dz09', 1, 1, 0, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_preguntas_seguridad`
--

CREATE TABLE `usuario_preguntas_seguridad` (
  `usuario_id` int NOT NULL,
  `pregunta_1` tinyint UNSIGNED NOT NULL,
  `respuesta_1_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pregunta_2` tinyint UNSIGNED NOT NULL,
  `respuesta_2_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pregunta_3` tinyint UNSIGNED NOT NULL,
  `respuesta_3_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuario_preguntas_seguridad`
--

INSERT INTO `usuario_preguntas_seguridad` (`usuario_id`, `pregunta_1`, `respuesta_1_hash`, `pregunta_2`, `respuesta_2_hash`, `pregunta_3`, `respuesta_3_hash`, `updated_at`) VALUES
(1, 1, '$2y$12$SxCcRJaXGumxpZtdqqL9wukxmHvyqLqDcG7M4tzpJetC1KSuEd6sm', 2, '$2y$12$V8S8haTnC7E6fOQjvno.BuBruN6QINUiS.hHQX9u33qw4/18kNT.K', 3, '$2y$12$6kRLLGQNCEnR14UwT3lbr.d9xiG09G0Sj673apSGkf8en744KdC16', '2026-12-10 02:54:38'),
(2, 3, '$2y$12$mW/WgKOsYPXitEZ47xF6peSJEE.d3/p9MdIsZhXsa4sgI5kiuINwy', 4, '$2y$12$Z7o9ypNoAEKGkkTMb2Zpc.jxzCK02m3iQbXG/gu3fRsR8nvGbGfH2', 5, '$2y$12$qsrAFcjmG/e8Uf1u5j263ebzKfe82/jlTtTXJl/aHYGwEesB8Pjd6', '2026-12-14 03:13:28'),
(3, 1, '$2y$12$HDlesXv0cK5It1Whs32khuv7Cv3QFzk4eDScVC/mCHwKLFEM4useG', 2, '$2y$12$Tjq0XtXJzJ.AUfIxBGK4n..b8ZRJc6Iqk2nbzzJGGfAbnHmthVNWa', 3, '$2y$12$bpTGYTKgKdv1pzZIrs1p6eJ32CyZTlOoaTn4SiBq6hiGkjh6KGo4C', '2026-12-14 14:33:58'),
(4, 1, '$2y$12$FFNL28EMxsmT8yAkQcAJuOqoPKcKkypZQLgotaDd8a6h6w8SWRUW6', 2, '$2y$12$tdnZyiUP7gmBnUcUhWhdNe1F.QjgzqhbPNUbiFnz5ulkT9fo3l4yG', 3, '$2y$12$Bz0wb3H3YTcR9SOLhCvvpOcbiTNiIWrzcl2F5xHIoxQKtOwfXZrXO', '2026-12-19 14:05:53');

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
-- Indices de la tabla `cursos`
--
ALTER TABLE `cursos`
  ADD PRIMARY KEY (`codigo_curso`),
  ADD UNIQUE KEY `uk_curso_codigo` (`codigo`),
  ADD UNIQUE KEY `uk_curso_programa_nombre_seccion` (`codigo_programa`,`nombre_curso`,`seccion`),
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
-- Indices de la tabla `historial_movimientos`
--
ALTER TABLE `historial_movimientos`
  ADD PRIMARY KEY (`id_movimiento`),
  ADD KEY `idx_historial_usuario` (`usuario_id`),
  ADD KEY `idx_historial_modulo` (`modulo`),
  ADD KEY `idx_historial_fecha` (`fecha_hora`);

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
  ADD UNIQUE KEY `uk_profesor_director_unico` (`director_activo_unico`),
  ADD KEY `codigo_area_formacion` (`codigo_area_formacion`);

--
-- Indices de la tabla `profesor_curso`
--
ALTER TABLE `profesor_curso`
  ADD PRIMARY KEY (`id_asignacion`),
  ADD KEY `idx_profesor_curso_profesor` (`cedula_profesor`),
  ADD KEY `idx_profesor_curso_curso` (`codigo_curso`);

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
-- Indices de la tabla `usuario_preguntas_seguridad`
--
ALTER TABLE `usuario_preguntas_seguridad`
  ADD PRIMARY KEY (`usuario_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `area_conocimiento`
--
ALTER TABLE `area_conocimiento`
  MODIFY `id_area_conocimiento` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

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
-- AUTO_INCREMENT de la tabla `historial_movimientos`
--
ALTER TABLE `historial_movimientos`
  MODIFY `id_movimiento` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=119;

--
-- AUTO_INCREMENT de la tabla `institucion_educativa`
--
ALTER TABLE `institucion_educativa`
  MODIFY `id_institucion` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `lapso`
--
ALTER TABLE `lapso`
  MODIFY `codigo_lapso` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
  MODIFY `cod_planilla` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `profesor_curso`
--
ALTER TABLE `profesor_curso`
  MODIFY `id_asignacion` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
  MODIFY `usuario_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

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
-- Filtros para la tabla `profesor_curso`
--
ALTER TABLE `profesor_curso`
  ADD CONSTRAINT `fk_profesor_curso_curso` FOREIGN KEY (`codigo_curso`) REFERENCES `cursos` (`codigo_curso`) ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_profesor_curso_profesor` FOREIGN KEY (`cedula_profesor`) REFERENCES `profesor` (`cedula`) ON DELETE CASCADE;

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

--
-- Filtros para la tabla `usuario_preguntas_seguridad`
--
ALTER TABLE `usuario_preguntas_seguridad`
  ADD CONSTRAINT `fk_usuario_preguntas_seguridad_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`usuario_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
