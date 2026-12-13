-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-12-2025 a las 07:50:16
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
-- Base de datos: `destiny_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `datos`
--

CREATE TABLE `datos` (
  `id_reporte` int(11) NOT NULL,
  `fecha_reporte` datetime NOT NULL DEFAULT current_timestamp(),
  `nombre` varchar(50) NOT NULL,
  `apellido_P` varchar(50) NOT NULL,
  `apellido_M` varchar(50) NOT NULL,
  `matricula` int(10) NOT NULL,
  `motivo` varchar(100) NOT NULL,
  `descripcion` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `decisiones_realizadas`
--

CREATE TABLE `decisiones_realizadas` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `seccion` varchar(30) NOT NULL,
  `elegido` varchar(50) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `decisiones_realizadas`
--

INSERT INTO `decisiones_realizadas` (`id`, `id_usuario`, `seccion`, `elegido`, `fecha`) VALUES
(3, 3, 'ethics', 'decir', '2025-12-01 03:47:22'),
(4, 3, 'economy', 'verde', '2025-12-01 03:49:22'),
(5, 3, 'history', 'paz', '2025-12-01 03:49:33');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `progreso`
--

CREATE TABLE `progreso` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `etica` int(11) NOT NULL DEFAULT 0,
  `economia` int(11) NOT NULL DEFAULT 0,
  `historia` int(11) NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `progreso`
--

INSERT INTO `progreso` (`id`, `id_usuario`, `etica`, `economia`, `historia`, `updated_at`) VALUES
(3, 3, 33, 33, 33, '2025-12-01 03:49:33');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido_p` varchar(100) NOT NULL,
  `apellido_m` varchar(100) DEFAULT NULL,
  `turno` varchar(20) DEFAULT NULL,
  `matricula` varchar(50) NOT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `correo` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellido_p`, `apellido_m`, `turno`, `matricula`, `telefono`, `correo`, `password_hash`, `created_at`) VALUES
(3, 'Jesus', 'Verdin', 'Rios', 'Matutino', '12345', '8134129760', 'jesus@cetis101.org', '$2y$10$.eTzeo8UWkgKk5ZHn8Dh/u/QLEXu78WNfhK/mdhr54GiqQ9eRLySe', '2025-12-01 03:45:49');

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vista_estado_decisiones`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vista_estado_decisiones` (
`id_usuario` int(11)
,`etica` int(11)
,`economia` int(11)
,`historia` int(11)
,`respondio_etica` varchar(50)
,`respondio_economia` varchar(50)
,`respondio_historia` varchar(50)
);

-- --------------------------------------------------------

--
-- Estructura para la vista `vista_estado_decisiones`
--
DROP TABLE IF EXISTS `vista_estado_decisiones`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vista_estado_decisiones`  AS SELECT `p`.`id_usuario` AS `id_usuario`, `p`.`etica` AS `etica`, `p`.`economia` AS `economia`, `p`.`historia` AS `historia`, (select `d`.`elegido` from `decisiones_realizadas` `d` where `d`.`id_usuario` = `p`.`id_usuario` and `d`.`seccion` = 'ethics' limit 1) AS `respondio_etica`, (select `d`.`elegido` from `decisiones_realizadas` `d` where `d`.`id_usuario` = `p`.`id_usuario` and `d`.`seccion` = 'economy' limit 1) AS `respondio_economia`, (select `d`.`elegido` from `decisiones_realizadas` `d` where `d`.`id_usuario` = `p`.`id_usuario` and `d`.`seccion` = 'history' limit 1) AS `respondio_historia` FROM `progreso` AS `p` ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `datos`
--
ALTER TABLE `datos`
  ADD PRIMARY KEY (`id_reporte`);

--
-- Indices de la tabla `decisiones_realizadas`
--
ALTER TABLE `decisiones_realizadas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_section` (`id_usuario`,`seccion`);

--
-- Indices de la tabla `progreso`
--
ALTER TABLE `progreso`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `matricula` (`matricula`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `datos`
--
ALTER TABLE `datos`
  MODIFY `id_reporte` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `decisiones_realizadas`
--
ALTER TABLE `decisiones_realizadas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `progreso`
--
ALTER TABLE `progreso`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `decisiones_realizadas`
--
ALTER TABLE `decisiones_realizadas`
  ADD CONSTRAINT `decisiones_realizadas_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `progreso`
--
ALTER TABLE `progreso`
  ADD CONSTRAINT `progreso_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
