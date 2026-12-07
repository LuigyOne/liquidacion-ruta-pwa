-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 07-12-2026 a las 09:02:44
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.5.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `liquidacion_rutas`
--

CREATE DATABASE IF NOT EXISTS `liquidacion_rutas` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `liquidacion_rutas`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `liquidaciones`
--

CREATE TABLE `liquidaciones` (
  `id` int(11) NOT NULL,
  `numero_liquidacion` varchar(30) NOT NULL,
  `fecha` date NOT NULL,
  `linea_producto` varchar(100) NOT NULL,
  `ruta_camion` varchar(100) NOT NULL,
  `responsable` varchar(120) NOT NULL,
  `supervisor` varchar(120) NOT NULL,
  `estado_cuadre` varchar(40) NOT NULL DEFAULT 'PENDIENTE',
  `saldo_inicial` decimal(12,2) NOT NULL DEFAULT 0.00,
  `carga_dia` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_disponible` decimal(12,2) NOT NULL DEFAULT 0.00,
  `retorno_final` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_devoluciones` decimal(12,2) NOT NULL DEFAULT 0.00,
  `venta_neta` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_creditos` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_cobros` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_depositos` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_gastos` decimal(12,2) NOT NULL DEFAULT 0.00,
  `efectivo_teorico` decimal(12,2) NOT NULL DEFAULT 0.00,
  `efectivo_fisico` decimal(12,2) NOT NULL DEFAULT 0.00,
  `diferencia_caja` decimal(12,2) NOT NULL DEFAULT 0.00,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `liquidacion_items`
--

CREATE TABLE `liquidacion_items` (
  `id` int(11) NOT NULL,
  `liquidacion_id` int(11) NOT NULL,
  `grupo` enum('SALDO_INICIAL','CARGA_DIA','RETORNO_FINAL','DEVOLUCIONES','CREDITOS','COBROS','DEPOSITOS','GASTOS') NOT NULL,
  `columna_1` varchar(160) NOT NULL,
  `columna_2` varchar(120) DEFAULT '',
  `cantidad` decimal(12,3) DEFAULT NULL,
  `precio_unitario` decimal(12,4) DEFAULT NULL,
  `valor` decimal(12,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `liquidacion_sustentos`
--

CREATE TABLE `liquidacion_sustentos` (
  `id` int(11) NOT NULL,
  `liquidacion_id` int(11) NOT NULL,
  `num_factura_compra` varchar(80) DEFAULT '',
  `valor_compra` decimal(12,2) NOT NULL DEFAULT 0.00,
  `depositos_compra` decimal(12,2) NOT NULL DEFAULT 0.00,
  `gastos_admin` decimal(12,2) NOT NULL DEFAULT 0.00,
  `observacion` varchar(255) DEFAULT '',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `liquidaciones`
--
ALTER TABLE `liquidaciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_liquidacion` (`numero_liquidacion`);

--
-- Indices de la tabla `liquidacion_items`
--
ALTER TABLE `liquidacion_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_liq_items` (`liquidacion_id`);

--
-- Indices de la tabla `liquidacion_sustentos`
--
ALTER TABLE `liquidacion_sustentos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `liquidacion_id` (`liquidacion_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `liquidaciones`
--
ALTER TABLE `liquidaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `liquidacion_items`
--
ALTER TABLE `liquidacion_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `liquidacion_sustentos`
--
ALTER TABLE `liquidacion_sustentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `liquidacion_items`
--
ALTER TABLE `liquidacion_items`
  ADD CONSTRAINT `fk_liq_items` FOREIGN KEY (`liquidacion_id`) REFERENCES `liquidaciones` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `liquidacion_sustentos`
--
ALTER TABLE `liquidacion_sustentos`
  ADD CONSTRAINT `fk_sustento_liq` FOREIGN KEY (`liquidacion_id`) REFERENCES `liquidaciones` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
