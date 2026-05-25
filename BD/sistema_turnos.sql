-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 21-10-2021 a las 23:15:27
-- Versión del servidor: 5.7.31
-- Versión de PHP: 7.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `sistema_turnos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `auditorias`
--

DROP TABLE IF EXISTS `auditorias`;
CREATE TABLE IF NOT EXISTS `auditorias` (
  `id_auditoria` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `accion` varchar(100) NOT NULL,
  `modelo` varchar(100) NOT NULL,
  `id_dato` int(11) NOT NULL,
  `datos` json NOT NULL,
  `datos_nuevos` json NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_auditoria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `boxes`
--

DROP TABLE IF EXISTS `boxes`;
CREATE TABLE IF NOT EXISTS `boxes` (
  `id_box` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(250) NOT NULL,
  `id_organismo` int(11) NOT NULL,
  `dias_atencion` varchar(250) NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `intervalo` int(11) NOT NULL,
  `solicitar_hoy` tinyint(1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_box`),
  KEY `boxes-organismos_idx` (`id_organismo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `boxes-tramites`
--

DROP TABLE IF EXISTS `boxes-tramites`;
CREATE TABLE IF NOT EXISTS `boxes-tramites` (
  `id_tramite` int(11) NOT NULL,
  `id_box` int(11) NOT NULL,
  PRIMARY KEY (`id_tramite`,`id_box`),
  KEY `fk_tramites_has_boxes_boxes1_idx` (`id_box`),
  KEY `fk_tramites_has_boxes_tramites1_idx` (`id_tramite`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `boxes-usuarios`
--

DROP TABLE IF EXISTS `boxes-usuarios`;
CREATE TABLE IF NOT EXISTS `boxes-usuarios` (
  `id_usuario` int(11) NOT NULL,
  `id_box` int(11) NOT NULL,
  PRIMARY KEY (`id_usuario`,`id_box`),
  KEY `fk_usuarios_has_boxes_boxes1_idx` (`id_box`),
  KEY `fk_usuarios_has_boxes_usuarios1_idx` (`id_usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `fechas_deshabilitadas`
--

DROP TABLE IF EXISTS `fechas_deshabilitadas`;
CREATE TABLE IF NOT EXISTS `fechas_deshabilitadas` (
  `id_fecha_deshabilitada` int(11) NOT NULL AUTO_INCREMENT,
  `fechaHora` datetime NOT NULL,
  `descripcion` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `id_organismo` int(11) NOT NULL,
  PRIMARY KEY (`id_fecha_deshabilitada`),
  KEY `fk_fechas_deshabilitadas_organismos1_idx` (`id_organismo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `feriados`
--

DROP TABLE IF EXISTS `feriados`;
CREATE TABLE IF NOT EXISTS `feriados` (
  `id_feriado` int(11) NOT NULL AUTO_INCREMENT,
  `fecha` date NOT NULL,
  `descripcion` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `id_organismo` int(11) NOT NULL,
  PRIMARY KEY (`id_feriado`),
  KEY `fk_feriados_organismos1_idx` (`id_organismo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `organismos`
--

DROP TABLE IF EXISTS `organismos`;
CREATE TABLE IF NOT EXISTS `organismos` (
  `id_organismo` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(250) NOT NULL,
  `descripcion` varchar(500) DEFAULT NULL,
  `logo` varchar(250) DEFAULT NULL,
  `slug` varchar(250) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_organismo`),
  UNIQUE KEY `slug_UNIQUE` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `organismos`
--

INSERT INTO `organismos` (`id_organismo`, `nombre`, `descripcion`, `logo`, `slug`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Sin organismo', 'Organismo para los administradores generales del sistema', NULL, 'sin_organismo', '2021-10-07 20:25:27', NULL, '2021-10-07 20:27:04');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `parametros_generales`
--

DROP TABLE IF EXISTS `parametros_generales`;
CREATE TABLE IF NOT EXISTS `parametros_generales` (
  `id_parametro_general` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(100) NOT NULL,
  `valor` text NOT NULL,
  `descripcion` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_organismo` int(11) NOT NULL,
  PRIMARY KEY (`id_parametro_general`),
  UNIQUE KEY `slug_UNIQUE` (`slug`,`id_organismo`) USING BTREE,
  KEY `fk_parametros_generales_organismos1_idx` (`id_organismo`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `parametros_generales`
--

INSERT INTO `parametros_generales` (`id_parametro_general`, `slug`, `valor`, `descripcion`, `created_at`, `updated_at`, `id_organismo`) VALUES
(1, 'turnos_semanales_dni', '2', 'cantidad máxima de turnos que se le puede asignar a una persona por semana', '2021-09-28 22:15:31', NULL, 1),
(2, 'mensajes', '', 'Mensajes en el formulario de solicitud de turno', NULL, 1),
(3, 'mail_solicitar_turno', '', 'Enviar un email al momento de solicitar un turno', NULL, 1),
(4, 'campos_adicionales', '', 'Campos adicionales en el formulario de solicitur de turno', NULL, 1),
(5, 'cantidad_maxima_turnos', '', 'Cantidad máxima de turnos que puede solicitar una persona', NULL, 1),
(6, 'campos_adicionales_atendido', '', 'Campos adicionales cuando se marca un turno como atendido', NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permissions`
--

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_slug_unique` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'usuarios_roles', 'usuarios_roles', 'Permite acceder a las funcionalidades de Administrador - Roles y Usuarios', NULL, NULL),
(2, 'parametros', 'parametros', 'Permite acceder a las funcionalidades de Parametros', NULL, NULL),
(3, 'box', 'box', 'Permite listar los turnos de los boxes asignados al usuario y realizar acciones sobre los mismos', NULL, NULL),
(4, 'consultar_turnos', 'consultar_turnos', 'Permite listar los turnos en modo consulta', NULL, NULL),
(5, 'organismos', 'organismos', 'Permite acceder al menu de organismos, ademas permite que el usuario pueda cambiar entre diferentes organismos y mediante sus permisos poder realizar otro tipo de modificaciones', NULL, NULL),
(6, 'auditorias', 'auditorias', 'Permite acceder al menu de auditorias', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permission_role`
--

DROP TABLE IF EXISTS `permission_role`;
CREATE TABLE IF NOT EXISTS `permission_role` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `permission_id` int(10) UNSIGNED NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `permission_role_permission_id_index` (`permission_id`),
  KEY `permission_role_role_id_index` (`role_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permission_usuarios`
--

DROP TABLE IF EXISTS `permission_usuarios`;
CREATE TABLE IF NOT EXISTS `permission_usuarios` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `permission_id` int(10) UNSIGNED NOT NULL,
  `usuarios_id_usuario` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `permission_user_permission_id_index` (`permission_id`),
  KEY `permission_user_user_id_index` (`usuarios_id_usuario`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `special` enum('all-access','no-access') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`),
  UNIQUE KEY `roles_slug_unique` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`, `special`) VALUES
(1, 'admin', 'admin', 'Administradores, no necesitan permisos', NULL, NULL, 'all-access');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `role_usuarios`
--

DROP TABLE IF EXISTS `role_usuarios`;
CREATE TABLE IF NOT EXISTS `role_usuarios` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` int(10) UNSIGNED NOT NULL,
  `usuarios_id_usuario` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `role_user_role_id_index` (`role_id`),
  KEY `role_user_user_id_index` (`usuarios_id_usuario`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `role_usuarios`
--

INSERT INTO `role_usuarios` (`id`, `role_id`, `usuarios_id_usuario`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tramites`
--

DROP TABLE IF EXISTS `tramites`;
CREATE TABLE IF NOT EXISTS `tramites` (
  `id_tramite` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(250) NOT NULL,
  `descripcion` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `id_organismo` int(11) NOT NULL,
  PRIMARY KEY (`id_tramite`),
  KEY `fk_tramites_organismos1_idx` (`id_organismo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `turnos`
--

DROP TABLE IF EXISTS `turnos`;
CREATE TABLE IF NOT EXISTS `turnos` (
  `id_turno` int(11) NOT NULL AUTO_INCREMENT,
  `fechaHora` datetime NOT NULL,
  `dni` int(8) NOT NULL,
  `apellido` varchar(250) NOT NULL,
  `nombre` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `telefono` varchar(10) DEFAULT NULL,
  `id_tramite` int(11) NOT NULL,
  `id_box` int(11) NOT NULL,
  `atendido` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `id_organismo` int(11) NOT NULL,
  PRIMARY KEY (`id_turno`),
  KEY `turnos-tramites_idx` (`id_tramite`),
  KEY `turnos_boxes_idx` (`id_box`),
  KEY `fk_turnos_organismos1_idx` (`id_organismo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id_usuario` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(40) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `id_organismo` int(11) NOT NULL,
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `usuario_UNIQUE` (`usuario`),
  KEY `usuarios-organismos_idx` (`id_organismo`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `usuario`, `password`, `nombre`, `created_at`, `updated_at`, `deleted_at`, `remember_token`, `id_organismo`) VALUES
(1, 'admin', '$2y$10$Y/x0G9pHjNVm5UcNpcHSI..H/0Oz6FhoZToh.iFmfHsYlnzvG3RO.', 'Administrador', '2020-04-17 06:00:00', NULL, NULL, NULL, 1);

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `boxes`
--
ALTER TABLE `boxes`
  ADD CONSTRAINT `boxes-organismos` FOREIGN KEY (`id_organismo`) REFERENCES `organismos` (`id_organismo`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `boxes-tramites`
--
ALTER TABLE `boxes-tramites`
  ADD CONSTRAINT `fk_tramites_has_boxes_boxes1` FOREIGN KEY (`id_box`) REFERENCES `boxes` (`id_box`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_tramites_has_boxes_tramites1` FOREIGN KEY (`id_tramite`) REFERENCES `tramites` (`id_tramite`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `boxes-usuarios`
--
ALTER TABLE `boxes-usuarios`
  ADD CONSTRAINT `fk_usuarios_has_boxes_boxes1` FOREIGN KEY (`id_box`) REFERENCES `boxes` (`id_box`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_usuarios_has_boxes_usuarios1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `fechas_deshabilitadas`
--
ALTER TABLE `fechas_deshabilitadas`
  ADD CONSTRAINT `fk_fechas_deshabilitadas_organismos1` FOREIGN KEY (`id_organismo`) REFERENCES `organismos` (`id_organismo`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `feriados`
--
ALTER TABLE `feriados`
  ADD CONSTRAINT `fk_feriados_organismos1` FOREIGN KEY (`id_organismo`) REFERENCES `organismos` (`id_organismo`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `parametros_generales`
--
ALTER TABLE `parametros_generales`
  ADD CONSTRAINT `fk_parametros_generales_organismos1` FOREIGN KEY (`id_organismo`) REFERENCES `organismos` (`id_organismo`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `tramites`
--
ALTER TABLE `tramites`
  ADD CONSTRAINT `fk_tramites_organismos1` FOREIGN KEY (`id_organismo`) REFERENCES `organismos` (`id_organismo`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `turnos`
--
ALTER TABLE `turnos`
  ADD CONSTRAINT `fk_turnos_organismos1` FOREIGN KEY (`id_organismo`) REFERENCES `organismos` (`id_organismo`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `turnos-tramites` FOREIGN KEY (`id_tramite`) REFERENCES `tramites` (`id_tramite`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `turnos_boxes` FOREIGN KEY (`id_box`) REFERENCES `boxes` (`id_box`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios-organismos` FOREIGN KEY (`id_organismo`) REFERENCES `organismos` (`id_organismo`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
