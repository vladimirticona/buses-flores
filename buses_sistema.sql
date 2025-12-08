-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 08-12-2025 a las 00:00:00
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
-- Limpiar completamente la base de datos primero
-- LIMPIAR COMPLETAMENTE TODO
DROP DATABASE IF EXISTS `buses_sistema`;
CREATE DATABASE `buses_sistema`;
USE `buses_sistema`;

SET FOREIGN_KEY_CHECKS = 0;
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
(4, 'AREQUIPA'),
(5, 'CAJAMARCA'),
(6, 'CAMANA'),
(7, 'DESAGUADERO'),
(8, 'CHICLAYO'),
(9, 'MÁNCORA'),
(10, 'ILO'),
(11, 'JULIACA'),
(12, 'MOQUEGUA'),
(13, 'PIURA'),
(14, 'PUNO'),
(15, 'SULLANA'),
(16, 'TACNA'),
(17, 'TRUJILLO'),
(18, 'TUMBES');

-- Actualizar AUTO_INCREMENT de ciudades a 19
ALTER TABLE `ciudades` AUTO_INCREMENT = 19;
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
(1, 1, 'ABC-123', 'DORADO VIP', 28, 16),
(2, 1, 'ABC-124', 'DORADO VIP', 28, 16),
(3, 1, 'ABC-125', 'DORADO VIP', 28, 16),
(4, 1, 'ABC-126', 'DORADO VIP', 28, 16),
(5, 1, 'ABC-127', 'DORADO VIP', 28, 16),
(6, 1, 'ABC-128', 'ECONOMICO', 28, 16),
(7, 1, 'ABC-129', 'ECONOMICO', 28, 16),
(8, 1, 'ABC-130', 'ECONOMICO', 28, 16),
(9, 1, 'ABC-131', 'BUS CAMA', 28, 16),
(10, 1, 'ABC-132', 'BUS CAMA', 28, 16),
(11, 1, 'ABC-133', 'DOR VIP 160', 28, 16),
(12, 1, 'ABC-135', 'DOR VIP 160', 28, 16);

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
(1, 1, 2, 50.00, 45.00, 4),
(2, 1, 4, 120.00, 100.00, 15),
(3, 1, 3, 70.00, 60.00, 6),
(4, 1, 5, 150.00, 130.00, 14),
(5, 1, 8, 110.00, 95.00, 12),
(6, 1, 13, 140.00, 120.00, 16),
(7, 1, 17, 90.00, 75.00, 9),
(8, 1, 18, 160.00, 140.00, 18),
(9, 1, 3, 65.00, 55.00, 6),
(10, 1, 14, 130.00, 110.00, 20),
(11, 1, 11, 125.00, 105.00, 18),
(12, 1, 16, 140.00, 120.00, 20),
(13, 1, 10, 135.00, 115.00, 18),
(14, 1, 15, 145.00, 125.00, 16),
(15, 1, 9, 170.00, 150.00, 20),
(16, 1, 12, 130.00, 110.00, 16),
-- RUTAS DE REGRESO (destino a origen)
(17, 2, 1, 50.00, 45.00, 4),  -- ICA → LIMA
(18, 4, 1, 120.00, 100.00, 15), -- AREQUIPA → LIMA
(19, 3, 1, 70.00, 60.00, 6),  -- NAZCA → LIMA
(20, 16, 1, 140.00, 120.00, 20), -- TACNA → LIMA
(21, 12, 1, 130.00, 110.00, 16); -- MOQUEGUA → LIMA

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `viajes`
--

CREATE TABLE `viajes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ruta_id` int(11) NOT NULL,
  `bus_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora_salida` time NOT NULL,
  `hora_llegada_aprox` time DEFAULT NULL,
  `direccion_embarque` varchar(255) DEFAULT NULL,
  `estado` varchar(20) DEFAULT 'disponible',
  PRIMARY KEY (`id`),
  KEY `ruta_id` (`ruta_id`),
  KEY `bus_id` (`bus_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `viajes`
--
-- VIAJES DEL 8 AL 15 DE DICIEMBRE DE 2025
--

-- =====================================================
-- RUTA 12: LIMA → TACNA (20 horas - solo nocturnos)
-- =====================================================
INSERT INTO `viajes` (`ruta_id`, `bus_id`, `fecha`, `hora_salida`, `hora_llegada_aprox`, `direccion_embarque`, `estado`) VALUES
-- 8 diciembre
(12, 1, '2025-12-08', '20:00:00', '16:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(12, 2, '2025-12-08', '22:00:00', '18:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 9 diciembre
(12, 3, '2025-12-09', '20:00:00', '16:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(12, 4, '2025-12-09', '22:00:00', '18:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 10 diciembre
(12, 5, '2025-12-10', '20:00:00', '16:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(12, 6, '2025-12-10', '22:00:00', '18:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 11 diciembre
(12, 7, '2025-12-11', '20:00:00', '16:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(12, 8, '2025-12-11', '22:00:00', '18:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 12 diciembre
(12, 9, '2025-12-12', '20:00:00', '16:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(12, 10, '2025-12-12', '22:00:00', '18:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 13 diciembre
(12, 11, '2025-12-13', '20:00:00', '16:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(12, 12, '2025-12-13', '22:00:00', '18:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 14 diciembre
(12, 1, '2025-12-14', '20:00:00', '16:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(12, 2, '2025-12-14', '22:00:00', '18:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 15 diciembre
(12, 3, '2025-12-15', '20:00:00', '16:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(12, 4, '2025-12-15', '22:00:00', '18:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible');

-- =====================================================
-- RUTA 1: LIMA → ICA (4 horas - todo el día)
-- =====================================================
INSERT INTO `viajes` (`ruta_id`, `bus_id`, `fecha`, `hora_salida`, `hora_llegada_aprox`, `direccion_embarque`, `estado`) VALUES
-- 8 diciembre (2 mañana, 2 tarde)
(1, 5, '2025-12-08', '06:00:00', '10:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 6, '2025-12-08', '08:00:00', '12:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 7, '2025-12-08', '16:00:00', '20:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 8, '2025-12-08', '20:00:00', '00:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 9 diciembre
(1, 9, '2025-12-09', '06:00:00', '10:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 10, '2025-12-09', '08:00:00', '12:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 11, '2025-12-09', '16:00:00', '20:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 12, '2025-12-09', '20:00:00', '00:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 10 diciembre
(1, 1, '2025-12-10', '06:00:00', '10:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 2, '2025-12-10', '08:00:00', '12:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 3, '2025-12-10', '16:00:00', '20:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 4, '2025-12-10', '20:00:00', '00:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 11 diciembre
(1, 5, '2025-12-11', '06:00:00', '10:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 6, '2025-12-11', '08:00:00', '12:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 7, '2025-12-11', '16:00:00', '20:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 8, '2025-12-11', '20:00:00', '00:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 12 diciembre
(1, 9, '2025-12-12', '06:00:00', '10:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 10, '2025-12-12', '08:00:00', '12:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 11, '2025-12-12', '16:00:00', '20:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 12, '2025-12-12', '20:00:00', '00:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 13 diciembre
(1, 1, '2025-12-13', '06:00:00', '10:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 2, '2025-12-13', '08:00:00', '12:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 3, '2025-12-13', '16:00:00', '20:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 4, '2025-12-13', '20:00:00', '00:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 14 diciembre
(1, 5, '2025-12-14', '06:00:00', '10:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 6, '2025-12-14', '08:00:00', '12:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 7, '2025-12-14', '16:00:00', '20:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 8, '2025-12-14', '20:00:00', '00:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 15 diciembre
(1, 9, '2025-12-15', '06:00:00', '10:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 10, '2025-12-15', '08:00:00', '12:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 11, '2025-12-15', '16:00:00', '20:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(1, 12, '2025-12-15', '20:00:00', '00:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible');

-- =====================================================
-- RUTA 9: LIMA → NAZCA (6 horas - mañana y tarde)
-- =====================================================
INSERT INTO `viajes` (`ruta_id`, `bus_id`, `fecha`, `hora_salida`, `hora_llegada_aprox`, `direccion_embarque`, `estado`) VALUES
-- 8 diciembre
(9, 1, '2025-12-08', '07:00:00', '13:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(9, 2, '2025-12-08', '15:00:00', '21:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 9 diciembre
(9, 3, '2025-12-09', '07:00:00', '13:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(9, 4, '2025-12-09', '15:00:00', '21:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 10 diciembre
(9, 5, '2025-12-10', '07:00:00', '13:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(9, 6, '2025-12-10', '15:00:00', '21:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 11 diciembre
(9, 7, '2025-12-11', '07:00:00', '13:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(9, 8, '2025-12-11', '15:00:00', '21:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 12 diciembre
(9, 9, '2025-12-12', '07:00:00', '13:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(9, 10, '2025-12-12', '15:00:00', '21:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 13 diciembre
(9, 11, '2025-12-13', '07:00:00', '13:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(9, 12, '2025-12-13', '15:00:00', '21:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 14 diciembre
(9, 1, '2025-12-14', '07:00:00', '13:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(9, 2, '2025-12-14', '15:00:00', '21:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 15 diciembre
(9, 3, '2025-12-15', '07:00:00', '13:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(9, 4, '2025-12-15', '15:00:00', '21:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible');

-- =====================================================
-- RUTA 2: LIMA → AREQUIPA (15 horas - solo nocturnos)
-- =====================================================
INSERT INTO `viajes` (`ruta_id`, `bus_id`, `fecha`, `hora_salida`, `hora_llegada_aprox`, `direccion_embarque`, `estado`) VALUES
-- 8 diciembre
(2, 5, '2025-12-08', '20:00:00', '11:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(2, 6, '2025-12-08', '22:00:00', '13:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 9 diciembre
(2, 7, '2025-12-09', '20:00:00', '11:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(2, 8, '2025-12-09', '22:00:00', '13:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 10 diciembre
(2, 9, '2025-12-10', '20:00:00', '11:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(2, 10, '2025-12-10', '22:00:00', '13:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 11 diciembre
(2, 11, '2025-12-11', '20:00:00', '11:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(2, 12, '2025-12-11', '22:00:00', '13:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 12 diciembre
(2, 1, '2025-12-12', '20:00:00', '11:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(2, 2, '2025-12-12', '22:00:00', '13:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 13 diciembre
(2, 3, '2025-12-13', '20:00:00', '11:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(2, 4, '2025-12-13', '22:00:00', '13:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 14 diciembre
(2, 5, '2025-12-14', '20:00:00', '11:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(2, 6, '2025-12-14', '22:00:00', '13:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 15 diciembre
(2, 7, '2025-12-15', '20:00:00', '11:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
(2, 8, '2025-12-15', '22:00:00', '13:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible');

-- =====================================================
-- RUTA 16: LIMA → MOQUEGUA (16 horas - solo nocturnos)
-- =====================================================
INSERT INTO `viajes` (`ruta_id`, `bus_id`, `fecha`, `hora_salida`, `hora_llegada_aprox`, `direccion_embarque`, `estado`) VALUES
-- 8 diciembre
(16, 9, '2025-12-08', '20:00:00', '12:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 9 diciembre
(16, 10, '2025-12-09', '20:00:00', '12:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 10 diciembre
(16, 11, '2025-12-10', '20:00:00', '12:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 11 diciembre
(16, 12, '2025-12-11', '20:00:00', '12:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 12 diciembre
(16, 1, '2025-12-12', '20:00:00', '12:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 13 diciembre
(16, 2, '2025-12-13', '20:00:00', '12:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 14 diciembre
(16, 3, '2025-12-14', '20:00:00', '12:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible'),
-- 15 diciembre
(16, 4, '2025-12-15', '20:00:00', '12:00:00', 'PASEO LA REPÚBLICA N°627', 'disponible');

-- =====================================================
-- RUTA DE REGRESO: TACNA → LIMA (20 horas - solo nocturnos)
-- =====================================================
INSERT INTO `viajes` (`ruta_id`, `bus_id`, `fecha`, `hora_salida`, `hora_llegada_aprox`, `direccion_embarque`, `estado`) VALUES
-- 8 diciembre
(20, 5, '2025-12-08', '18:00:00', '14:00:00', 'TERMINAL TACNA', 'disponible'),
(20, 6, '2025-12-08', '20:00:00', '16:00:00', 'TERMINAL TACNA', 'disponible'),
-- 9 diciembre
(20, 7, '2025-12-09', '18:00:00', '14:00:00', 'TERMINAL TACNA', 'disponible'),
(20, 8, '2025-12-09', '20:00:00', '16:00:00', 'TERMINAL TACNA', 'disponible'),
-- 10 diciembre
(20, 9, '2025-12-10', '18:00:00', '14:00:00', 'TERMINAL TACNA', 'disponible'),
(20, 10, '2025-12-10', '20:00:00', '16:00:00', 'TERMINAL TACNA', 'disponible'),
-- 11 diciembre
(20, 11, '2025-12-11', '18:00:00', '14:00:00', 'TERMINAL TACNA', 'disponible'),
(20, 12, '2025-12-11', '20:00:00', '16:00:00', 'TERMINAL TACNA', 'disponible'),
-- 12 diciembre
(20, 1, '2025-12-12', '18:00:00', '14:00:00', 'TERMINAL TACNA', 'disponible'),
(20, 2, '2025-12-12', '20:00:00', '16:00:00', 'TERMINAL TACNA', 'disponible'),
-- 13 diciembre
(20, 3, '2025-12-13', '18:00:00', '14:00:00', 'TERMINAL TACNA', 'disponible'),
(20, 4, '2025-12-13', '20:00:00', '16:00:00', 'TERMINAL TACNA', 'disponible'),
-- 14 diciembre
(20, 5, '2025-12-14', '18:00:00', '14:00:00', 'TERMINAL TACNA', 'disponible'),
(20, 6, '2025-12-14', '20:00:00', '16:00:00', 'TERMINAL TACNA', 'disponible'),
-- 15 diciembre
(20, 7, '2025-12-15', '18:00:00', '14:00:00', 'TERMINAL TACNA', 'disponible'),
(20, 8, '2025-12-15', '20:00:00', '16:00:00', 'TERMINAL TACNA', 'disponible');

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
-- NOTA: La PRIMARY KEY ya fue definida en la creación de la tabla
-- Solo mantenemos las claves foráneas aquí

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asientos`
--
ALTER TABLE `asientos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `buses`
--
ALTER TABLE `buses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `ciudades`
--
ALTER TABLE `ciudades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `viajes`
--
ALTER TABLE `viajes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=500;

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

-- =====================================================
-- CREAR ASIENTOS PARA TODOS LOS VIAJES NUEVOS (8 al 15 dic)
-- =====================================================

-- Insertar asientos para TODOS los viajes recién creados (del 8 al 15 de diciembre)
INSERT INTO `asientos` (`viaje_id`, `numero`, `piso`, `estado`)
SELECT 
    v.id as viaje_id,
    a.numero,
    a.piso,
    'disponible' as estado
FROM 
    `viajes` v
    CROSS JOIN (
        -- Primer piso (31-42)
        SELECT 31 as numero, 1 as piso UNION ALL SELECT 32, 1 UNION ALL SELECT 33, 1 UNION ALL 
        SELECT 34, 1 UNION ALL SELECT 35, 1 UNION ALL SELECT 36, 1 UNION ALL 
        SELECT 37, 1 UNION ALL SELECT 38, 1 UNION ALL SELECT 39, 1 UNION ALL 
        SELECT 40, 1 UNION ALL SELECT 41, 1 UNION ALL SELECT 42, 1 UNION ALL
        -- Segundo piso (1-30)
        SELECT 1, 2 UNION ALL SELECT 2, 2 UNION ALL SELECT 3, 2 UNION ALL SELECT 4, 2 UNION ALL 
        SELECT 5, 2 UNION ALL SELECT 6, 2 UNION ALL SELECT 7, 2 UNION ALL SELECT 8, 2 UNION ALL 
        SELECT 9, 2 UNION ALL SELECT 10, 2 UNION ALL SELECT 11, 2 UNION ALL SELECT 12, 2 UNION ALL 
        SELECT 13, 2 UNION ALL SELECT 14, 2 UNION ALL SELECT 15, 2 UNION ALL SELECT 16, 2 UNION ALL 
        SELECT 17, 2 UNION ALL SELECT 18, 2 UNION ALL SELECT 19, 2 UNION ALL SELECT 20, 2 UNION ALL 
        SELECT 21, 2 UNION ALL SELECT 22, 2 UNION ALL SELECT 23, 2 UNION ALL SELECT 24, 2 UNION ALL 
        SELECT 25, 2 UNION ALL SELECT 26, 2 UNION ALL SELECT 27, 2 UNION ALL SELECT 28, 2 UNION ALL 
        SELECT 29, 2 UNION ALL SELECT 30, 2
    ) a
WHERE 
    v.fecha BETWEEN '2025-12-08' AND '2025-12-15';

-- Actualizar AUTO_INCREMENT para asientos
ALTER TABLE `asientos` AUTO_INCREMENT = 10000;

-- Habilitar las restricciones de clave foránea
SET FOREIGN_KEY_CHECKS = 1;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;