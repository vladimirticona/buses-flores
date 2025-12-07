-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 07-12-2025 a las 00:00:00
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `buses_sistema`
--
-- Crear y usar la base de datos
CREATE DATABASE IF NOT EXISTS `buses_sistema`;
USE `buses_sistema`;

-- --------------------------------------------------------
-- Eliminar tablas existentes
DROP TABLE IF EXISTS `reservas`;
DROP TABLE IF EXISTS `asientos`;
DROP TABLE IF EXISTS `viajes`;
DROP TABLE IF EXISTS `rutas`;
DROP TABLE IF EXISTS `buses`;
DROP TABLE IF EXISTS `empresas`;
DROP TABLE IF EXISTS `pasajeros`;
DROP TABLE IF EXISTS `ciudades`;

--
-- Estructura de tabla para la tabla `ciudades`
--

CREATE TABLE `ciudades` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ciudades`
--

INSERT INTO `ciudades` (`id`, `nombre`) VALUES
(1, 'LIMA'),
(2, 'ICA'),
(3, 'NAZCA'),
(4, 'AREQUIPA');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empresas`
--

CREATE TABLE `empresas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `empresas`
--

INSERT INTO `empresas` (`id`, `nombre`, `telefono`, `email`) VALUES
(1, 'FLORES', '(01) 4800725', 'info@flores.com');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `buses`
--

CREATE TABLE `buses` (
  `id` int(11) NOT NULL,
  `empresa_id` int(11) NOT NULL,
  `numero_placa` varchar(20) NOT NULL,
  `modelo` varchar(100) DEFAULT NULL,
  `capacidad_primer_piso` int(11) DEFAULT 28,
  `capacidad_segundo_piso` int(11) DEFAULT 16
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `buses`
--

INSERT INTO `buses` (`id`, `empresa_id`, `numero_placa`, `modelo`, `capacidad_primer_piso`, `capacidad_segundo_piso`) VALUES
(1, 1, 'ABC-123', 'BUSSTAR 00', 28, 16);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rutas`
--

CREATE TABLE `rutas` (
  `id` int(11) NOT NULL,
  `ciudad_origen_id` int(11) NOT NULL,
  `ciudad_destino_id` int(11) NOT NULL,
  `precio_primer_piso` decimal(8,2) DEFAULT NULL,
  `precio_segundo_piso` decimal(8,2) DEFAULT NULL,
  `duracion_horas` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rutas`
--

INSERT INTO `rutas` (`id`, `ciudad_origen_id`, `ciudad_destino_id`, `precio_primer_piso`, `precio_segundo_piso`, `duracion_horas`) VALUES
(1, 1, 2, 50.00, 45.00, 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `viajes`
--

CREATE TABLE `viajes` (
  `id` int(11) NOT NULL,
  `ruta_id` int(11) NOT NULL,
  `bus_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora_salida` time NOT NULL,
  `hora_llegada_aprox` time DEFAULT NULL,
  `direccion_embarque` varchar(255) DEFAULT NULL,
  `estado` varchar(20) DEFAULT 'disponible'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `viajes`
--

INSERT INTO `viajes` (`id`, `ruta_id`, `bus_id`, `fecha`, `hora_salida`, `hora_llegada_aprox`, `direccion_embarque`, `estado`) VALUES
(1, 1, 1, '2025-12-06', '07:00:00', '11:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(2, 1, 1, '2025-12-07', '08:00:00', '12:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(3, 1, 1, '2025-12-07', '14:00:00', '18:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(4, 1, 1, '2025-12-08', '07:00:00', '11:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asientos`
--

CREATE TABLE `asientos` (
  `id` int(11) NOT NULL,
  `viaje_id` int(11) NOT NULL,
  `numero` int(11) NOT NULL,
  `piso` int(11) NOT NULL,
  `estado` varchar(20) DEFAULT 'disponible'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `asientos`
-- ASIENTOS PARA VIAJE 1 (06/12 07:00)
--

-- REEMPLAZA TODOS LOS INSERT de la tabla `asientos` con esto:

-- ASIENTOS PARA VIAJE 1 (06/12 07:00)
INSERT INTO `asientos` (`id`, `viaje_id`, `numero`, `piso`, `estado`) VALUES
-- Primer piso (31-42)
(1, 1, 31, 1, 'disponible'),
(2, 1, 32, 1, 'disponible'),
(3, 1, 33, 1, 'disponible'),
(4, 1, 34, 1, 'disponible'),
(5, 1, 35, 1, 'disponible'),
(6, 1, 36, 1, 'disponible'),
(7, 1, 37, 1, 'disponible'),
(8, 1, 38, 1, 'disponible'),
(9, 1, 39, 1, 'disponible'),
(10, 1, 40, 1, 'disponible'),
(11, 1, 41, 1, 'disponible'),
(12, 1, 42, 1, 'disponible'),
-- Segundo piso (1-30)
(13, 1, 1, 2, 'disponible'),
(14, 1, 2, 2, 'disponible'),
(15, 1, 3, 2, 'disponible'),
(16, 1, 4, 2, 'disponible'),
(17, 1, 5, 2, 'disponible'),
(18, 1, 6, 2, 'disponible'),
(19, 1, 7, 2, 'disponible'),
(20, 1, 8, 2, 'disponible'),
(21, 1, 9, 2, 'disponible'),
(22, 1, 10, 2, 'disponible'),
(23, 1, 11, 2, 'disponible'),
(24, 1, 12, 2, 'disponible'),
(25, 1, 13, 2, 'disponible'),
(26, 1, 14, 2, 'disponible'),
(27, 1, 15, 2, 'disponible'),
(28, 1, 16, 2, 'disponible'),
(29, 1, 17, 2, 'disponible'),
(30, 1, 18, 2, 'disponible'),
(31, 1, 19, 2, 'disponible'),
(32, 1, 20, 2, 'disponible'),
(33, 1, 21, 2, 'disponible'),
(34, 1, 22, 2, 'disponible'),
(35, 1, 23, 2, 'disponible'),
(36, 1, 24, 2, 'disponible'),
(37, 1, 25, 2, 'disponible'),
(38, 1, 26, 2, 'disponible'),
(39, 1, 27, 2, 'disponible'),
(40, 1, 28, 2, 'disponible'),
(41, 1, 29, 2, 'disponible'),
(42, 1, 30, 2, 'disponible'),

-- ASIENTOS PARA VIAJE 2 (07/12 08:00)
(43, 2, 31, 1, 'disponible'),
(44, 2, 32, 1, 'disponible'),
(45, 2, 33, 1, 'disponible'),
(46, 2, 34, 1, 'disponible'),
(47, 2, 35, 1, 'disponible'),
(48, 2, 36, 1, 'disponible'),
(49, 2, 37, 1, 'disponible'),
(50, 2, 38, 1, 'disponible'),
(51, 2, 39, 1, 'disponible'),
(52, 2, 40, 1, 'disponible'),
(53, 2, 41, 1, 'disponible'),
(54, 2, 42, 1, 'disponible'),
(55, 2, 1, 2, 'disponible'),
(56, 2, 2, 2, 'disponible'),
(57, 2, 3, 2, 'disponible'),
(58, 2, 4, 2, 'disponible'),
(59, 2, 5, 2, 'disponible'),
(60, 2, 6, 2, 'disponible'),
(61, 2, 7, 2, 'disponible'),
(62, 2, 8, 2, 'disponible'),
(63, 2, 9, 2, 'disponible'),
(64, 2, 10, 2, 'disponible'),
(65, 2, 11, 2, 'disponible'),
(66, 2, 12, 2, 'disponible'),
(67, 2, 13, 2, 'disponible'),
(68, 2, 14, 2, 'disponible'),
(69, 2, 15, 2, 'disponible'),
(70, 2, 16, 2, 'disponible'),
(71, 2, 17, 2, 'disponible'),
(72, 2, 18, 2, 'disponible'),
(73, 2, 19, 2, 'disponible'),
(74, 2, 20, 2, 'disponible'),
(75, 2, 21, 2, 'disponible'),
(76, 2, 22, 2, 'disponible'),
(77, 2, 23, 2, 'disponible'),
(78, 2, 24, 2, 'disponible'),
(79, 2, 25, 2, 'disponible'),
(80, 2, 26, 2, 'disponible'),
(81, 2, 27, 2, 'disponible'),
(82, 2, 28, 2, 'disponible'),
(83, 2, 29, 2, 'disponible'),
(84, 2, 30, 2, 'disponible'),

-- ASIENTOS PARA VIAJE 3 (07/12 14:00)
(85, 3, 31, 1, 'disponible'),
(86, 3, 32, 1, 'disponible'),
(87, 3, 33, 1, 'disponible'),
(88, 3, 34, 1, 'disponible'),
(89, 3, 35, 1, 'disponible'),
(90, 3, 36, 1, 'disponible'),
(91, 3, 37, 1, 'disponible'),
(92, 3, 38, 1, 'disponible'),
(93, 3, 39, 1, 'disponible'),
(94, 3, 40, 1, 'disponible'),
(95, 3, 41, 1, 'disponible'),
(96, 3, 42, 1, 'disponible'),
(97, 3, 1, 2, 'disponible'),
(98, 3, 2, 2, 'disponible'),
(99, 3, 3, 2, 'disponible'),
(100, 3, 4, 2, 'disponible'),
(101, 3, 5, 2, 'disponible'),
(102, 3, 6, 2, 'disponible'),
(103, 3, 7, 2, 'disponible'),
(104, 3, 8, 2, 'disponible'),
(105, 3, 9, 2, 'disponible'),
(106, 3, 10, 2, 'disponible'),
(107, 3, 11, 2, 'disponible'),
(108, 3, 12, 2, 'disponible'),
(109, 3, 13, 2, 'disponible'),
(110, 3, 14, 2, 'disponible'),
(111, 3, 15, 2, 'disponible'),
(112, 3, 16, 2, 'disponible'),
(113, 3, 17, 2, 'disponible'),
(114, 3, 18, 2, 'disponible'),
(115, 3, 19, 2, 'disponible'),
(116, 3, 20, 2, 'disponible'),
(117, 3, 21, 2, 'disponible'),
(118, 3, 22, 2, 'disponible'),
(119, 3, 23, 2, 'disponible'),
(120, 3, 24, 2, 'disponible'),
(121, 3, 25, 2, 'disponible'),
(122, 3, 26, 2, 'disponible'),
(123, 3, 27, 2, 'disponible'),
(124, 3, 28, 2, 'disponible'),
(125, 3, 29, 2, 'disponible'),
(126, 3, 30, 2, 'disponible'),

-- ASIENTOS PARA VIAJE 4 (08/12 07:00)
(127, 4, 31, 1, 'disponible'),
(128, 4, 32, 1, 'disponible'),
(129, 4, 33, 1, 'disponible'),
(130, 4, 34, 1, 'disponible'),
(131, 4, 35, 1, 'disponible'),
(132, 4, 36, 1, 'disponible'),
(133, 4, 37, 1, 'disponible'),
(134, 4, 38, 1, 'disponible'),
(135, 4, 39, 1, 'disponible'),
(136, 4, 40, 1, 'disponible'),
(137, 4, 41, 1, 'disponible'),
(138, 4, 42, 1, 'disponible'),
(139, 4, 1, 2, 'disponible'),
(140, 4, 2, 2, 'disponible'),
(141, 4, 3, 2, 'disponible'),
(142, 4, 4, 2, 'disponible'),
(143, 4, 5, 2, 'disponible'),
(144, 4, 6, 2, 'disponible'),
(145, 4, 7, 2, 'disponible'),
(146, 4, 8, 2, 'disponible'),
(147, 4, 9, 2, 'disponible'),
(148, 4, 10, 2, 'disponible'),
(149, 4, 11, 2, 'disponible'),
(150, 4, 12, 2, 'disponible'),
(151, 4, 13, 2, 'disponible'),
(152, 4, 14, 2, 'disponible'),
(153, 4, 15, 2, 'disponible'),
(154, 4, 16, 2, 'disponible'),
(155, 4, 17, 2, 'disponible'),
(156, 4, 18, 2, 'disponible'),
(157, 4, 19, 2, 'disponible'),
(158, 4, 20, 2, 'disponible'),
(159, 4, 21, 2, 'disponible'),
(160, 4, 22, 2, 'disponible'),
(161, 4, 23, 2, 'disponible'),
(162, 4, 24, 2, 'disponible'),
(163, 4, 25, 2, 'disponible'),
(164, 4, 26, 2, 'disponible'),
(165, 4, 27, 2, 'disponible'),
(166, 4, 28, 2, 'disponible'),
(167, 4, 29, 2, 'disponible'),
(168, 4, 30, 2, 'disponible');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pasajeros`
--

CREATE TABLE `pasajeros` (
  `id` int(11) NOT NULL,
  `tipo_documento` varchar(20) DEFAULT NULL,
  `numero_documento` varchar(20) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellido_paterno` varchar(100) DEFAULT NULL,
  `apellido_materno` varchar(100) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `genero` varchar(20) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservas`
--

CREATE TABLE `reservas` (
  `id` int(11) NOT NULL,
  `viaje_id` int(11) NOT NULL,
  `pasajero_id` int(11) NOT NULL,
  `asiento_id` int(11) NOT NULL,
  `fecha_reserva` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` varchar(20) DEFAULT 'pendiente',
  `precio` decimal(8,2) DEFAULT NULL,
  `metodo_pago` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `asientos`
--
ALTER TABLE `asientos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `viaje_id` (`viaje_id`,`numero`,`piso`);

--
-- Indices de la tabla `buses`
--
ALTER TABLE `buses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_placa` (`numero_placa`),
  ADD KEY `empresa_id` (`empresa_id`);

--
-- Indices de la tabla `ciudades`
--
ALTER TABLE `ciudades`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `empresas`
--
ALTER TABLE `empresas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pasajeros`
--
ALTER TABLE `pasajeros`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_documento` (`numero_documento`);

--
-- Indices de la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `viaje_id` (`viaje_id`),
  ADD KEY `pasajero_id` (`pasajero_id`),
  ADD KEY `asiento_id` (`asiento_id`);

--
-- Indices de la tabla `rutas`
--
ALTER TABLE `rutas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ciudad_origen_id` (`ciudad_origen_id`),
  ADD KEY `ciudad_destino_id` (`ciudad_destino_id`);

--
-- Indices de la tabla `viajes`
--
ALTER TABLE `viajes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ruta_id` (`ruta_id`),
  ADD KEY `bus_id` (`bus_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asientos`
--
ALTER TABLE `asientos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=225;

--
-- AUTO_INCREMENT de la tabla `buses`
--
ALTER TABLE `buses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `ciudades`
--
ALTER TABLE `ciudades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `empresas`
--
ALTER TABLE `empresas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `pasajeros`
--
ALTER TABLE `pasajeros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `reservas`
--
ALTER TABLE `reservas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `rutas`
--
ALTER TABLE `rutas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `viajes`
--
ALTER TABLE `viajes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `asientos`
--
ALTER TABLE `asientos`
  ADD CONSTRAINT `asientos_ibfk_1` FOREIGN KEY (`viaje_id`) REFERENCES `viajes` (`id`);

--
-- Filtros para la tabla `buses`
--
ALTER TABLE `buses`
  ADD CONSTRAINT `buses_ibfk_1` FOREIGN KEY (`empresa_id`) REFERENCES `empresas` (`id`);

--
-- Filtros para la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD CONSTRAINT `reservas_ibfk_1` FOREIGN KEY (`viaje_id`) REFERENCES `viajes` (`id`),
  ADD CONSTRAINT `reservas_ibfk_2` FOREIGN KEY (`pasajero_id`) REFERENCES `pasajeros` (`id`),
  ADD CONSTRAINT `reservas_ibfk_3` FOREIGN KEY (`asiento_id`) REFERENCES `asientos` (`id`);

--
-- Filtros para la tabla `rutas`
--
ALTER TABLE `rutas`
  ADD CONSTRAINT `rutas_ibfk_1` FOREIGN KEY (`ciudad_origen_id`) REFERENCES `ciudades` (`id`),
  ADD CONSTRAINT `rutas_ibfk_2` FOREIGN KEY (`ciudad_destino_id`) REFERENCES `ciudades` (`id`);

--
-- Filtros para la tabla `viajes`
--
ALTER TABLE `viajes`
  ADD CONSTRAINT `viajes_ibfk_1` FOREIGN KEY (`ruta_id`) REFERENCES `rutas` (`id`),
  ADD CONSTRAINT `viajes_ibfk_2` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;