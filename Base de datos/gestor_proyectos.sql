-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-04-2025 a las 03:44:43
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
-- Base de datos: `gestor_proyectos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proyectos`
--

CREATE TABLE `proyectos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `estado` varchar(50) NOT NULL,
  `usuario_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `proyectos`
--

INSERT INTO `proyectos` (`id`, `nombre`, `descripcion`, `fecha_inicio`, `fecha_fin`, `estado`, `usuario_id`) VALUES
(19, 'Pedir Material de fontanería', 'Revisar piezas faltantes de fontanería y pedir en consecuencia:', '2025-04-21', '2025-04-30', 'Pendiente', 2),
(20, 'Pedir tornilleria', 'Revisar material faltante de tornilleria', '2025-04-21', '2025-04-30', 'Pendiente', 6),
(21, 'Pedir herramientas', 'Revisar material de herramientas generales y pedir en consecuencia', '2025-04-21', '2025-04-30', 'Pendiente', 4),
(22, 'Realizar facturación ayuntamiento', 'Revisar facturación en FACE', '2025-04-21', '2025-04-30', 'Pendiente', 5),
(23, 'Realizar facturación general', 'Revisar y mandar facturas por email', '2025-04-21', '2025-04-30', 'Pendiente', 5),
(24, 'Revisar maquinaria de alquiler', 'Revisar maquinas de alquiler que estén operativas y funcionales', '2025-04-21', '2025-04-30', 'Pendiente', 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tareas`
--

CREATE TABLE `tareas` (
  `id` int(11) NOT NULL,
  `proyecto_id` int(11) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `descripcion` text NOT NULL,
  `estado` varchar(50) NOT NULL,
  `fecha_limite` date NOT NULL,
  `usuario_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `tareas`
--

INSERT INTO `tareas` (`id`, `proyecto_id`, `titulo`, `descripcion`, `estado`, `fecha_limite`, `usuario_id`) VALUES
(10, 19, 'PVC', 'Revisar PVC', 'Pendiente', '2025-04-30', 2),
(11, 19, 'Latón', 'Revisar piezas de latón', 'Pendiente', '2025-04-30', 2),
(12, 19, 'Polietileno', 'Revisar piezas de polietileno', 'Pendiente', '2025-04-30', 2),
(13, 20, 'Tornillos roscamadera', 'Revisar tornillos faltantes de roscamadera', 'Pendiente', '2025-04-21', 6),
(14, 24, 'Revisar vibrador de hormigón', 'Revisar vibradores de hormigón que estén disponibles', 'Pendiente', '2025-04-30', 3),
(15, 24, 'Revisar sulfatadora', 'Comprobar cantidad y que funciona', 'Pendiente', '2025-04-30', 3),
(16, 24, 'Revisar plancha vibrante', 'Comprobar que la plancha vibrante esté operativa', 'Pendiente', '2025-04-30', 3),
(17, 24, 'Revisar Martillos perforadores de hormigon', '\"Importante\" Revisar martillos de hormigón que estén operativos o mandarlos a arreglar', 'Pendiente', '2025-04-30', 3),
(18, 21, 'Jardineria', 'Revisar herramientas de jardineria', 'Pendiente', '2025-04-30', 4),
(19, 21, 'Escayola', 'Revisar herramientas de escayola', 'Pendiente', '2025-04-30', 4),
(20, 20, 'Revisar tornillos tirafondos', 'Revisar los tirafondos que falten', 'Pendiente', '2025-04-30', 6);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fecha_registro` datetime NOT NULL,
  `rol` enum('admin','user') NOT NULL COMMENT 'rol del usuario'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `fecha_registro`, `rol`) VALUES
(1, 'admin', 'admin@hotmail.es', '$2y$10$jmNrFAY8lJVHIOoJWTR1jexCkRfKqx/nWW4UP9GjGuMz8RH8qpc9u', '2025-04-21 13:31:37', 'admin'),
(2, 'Capi', 'capi@hotmail.es', '$2y$10$SYwG0et2DcFO71YSwX2SgOokbDcZIy4tXkBADKnwxUB1UEX.25Y3q', '2025-04-21 13:31:59', 'user'),
(3, 'Dani', 'dani@hotmail.es', '$2y$10$Ye5k2tKfRbMHHPKyHEozTuaj9CVmxL0RMy2FwgOCacPPnZwb5NLky', '2025-04-21 13:32:12', 'user'),
(4, 'Jesus', 'jesus@hotmail.es', '$2y$10$aZri5aEQ8KBvj2PZjHC4ZOxZ.9mFCk.HMnrojRtCkTCTO/iAEWSUm', '2025-04-21 13:32:20', 'user'),
(5, 'Belen', 'belen@hotmail.es', '$2y$10$XAbuUolTIlk/wuMNA2QEruwUnao4gngiBjVLV0wS4yEC6UIGViFBy', '2025-04-21 13:32:27', 'user'),
(6, 'Ismael', 'ismael@hotmail.es', '$2y$10$2.ICaUaJg1RI8HtZGWQ0buAq1QoyA6/hfQVgYaPs7Q4R1oFzYecDG', '2025-04-21 13:32:35', 'user');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `proyectos`
--
ALTER TABLE `proyectos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tareas`
--
ALTER TABLE `tareas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `proyecto_id` (`proyecto_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `proyectos`
--
ALTER TABLE `proyectos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `tareas`
--
ALTER TABLE `tareas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
