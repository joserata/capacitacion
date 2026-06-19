-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-06-2026 a las 23:54:59
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `encuesta_app`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_respuestas`
--

CREATE TABLE `detalle_respuestas` (
  `id` int(11) NOT NULL,
  `respuesta_id` int(11) NOT NULL,
  `pregunta_id` int(11) NOT NULL,
  `opcion_id` int(11) DEFAULT NULL,
  `respuesta_texto` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_respuestas`
--

INSERT INTO `detalle_respuestas` (`id`, `respuesta_id`, `pregunta_id`, `opcion_id`, `respuesta_texto`) VALUES
(1, 1, 40, 53, NULL),
(2, 1, 45, 69, NULL),
(3, 1, 50, 85, NULL),
(4, 1, 41, 57, NULL),
(5, 1, 41, 58, NULL),
(6, 1, 41, 59, NULL),
(7, 1, 41, 60, NULL),
(8, 1, 46, 73, NULL),
(9, 1, 46, 74, NULL),
(10, 1, 51, 89, NULL),
(11, 1, 51, 90, NULL),
(12, 1, 51, 91, NULL),
(13, 1, 42, 61, NULL),
(14, 1, 47, 77, NULL),
(15, 1, 52, 94, NULL),
(16, 1, 43, 65, NULL),
(17, 1, 43, 67, NULL),
(18, 1, 43, 68, NULL),
(19, 1, 48, 81, NULL),
(20, 1, 48, 82, NULL),
(21, 1, 48, 83, NULL),
(22, 1, 48, 84, NULL),
(23, 1, 53, 97, NULL),
(24, 1, 53, 98, NULL),
(25, 1, 53, 99, NULL),
(26, 1, 53, 100, NULL),
(27, 1, 44, NULL, 'a'),
(28, 1, 49, NULL, 'dormir'),
(29, 1, 54, NULL, 'ya'),
(30, 2, 40, 53, NULL),
(31, 2, 45, 69, NULL),
(32, 2, 50, 85, NULL),
(33, 2, 41, 57, NULL),
(34, 2, 41, 58, NULL),
(35, 2, 41, 59, NULL),
(36, 2, 46, 73, NULL),
(37, 2, 46, 74, NULL),
(38, 2, 46, 75, NULL),
(39, 2, 46, 76, NULL),
(40, 2, 51, 89, NULL),
(41, 2, 51, 90, NULL),
(42, 2, 51, 91, NULL),
(43, 2, 51, 92, NULL),
(44, 2, 42, 61, NULL),
(45, 2, 44, NULL, ''),
(46, 2, 49, NULL, ''),
(47, 2, 54, NULL, ''),
(48, 3, 40, 53, NULL),
(49, 3, 45, 69, NULL),
(50, 3, 50, 86, NULL),
(51, 3, 41, 57, NULL),
(52, 3, 41, 58, NULL),
(53, 3, 41, 59, NULL),
(54, 3, 41, 60, NULL),
(55, 3, 46, 73, NULL),
(56, 3, 46, 75, NULL),
(57, 3, 51, 91, NULL),
(58, 3, 51, 92, NULL),
(59, 3, 42, 61, NULL),
(60, 3, 47, 77, NULL),
(61, 3, 52, 93, NULL),
(62, 3, 43, 67, NULL),
(63, 3, 43, 68, NULL),
(64, 3, 48, 81, NULL),
(65, 3, 48, 82, NULL),
(66, 3, 48, 83, NULL),
(67, 3, 48, 84, NULL),
(68, 3, 53, 97, NULL),
(69, 3, 53, 98, NULL),
(70, 3, 53, 99, NULL),
(71, 3, 53, 100, NULL),
(72, 3, 44, NULL, 'divide las tareas entre  el proveedor y el cliente, para definir responsabilidades'),
(73, 3, 49, NULL, 'el monitoreo y la gestion se aumentan'),
(74, 3, 54, NULL, 'Segun la demanda se ajustan los recursos como memoria, procesador y almacenamiento'),
(75, 4, 40, 53, NULL),
(76, 4, 45, 69, NULL),
(77, 4, 50, 85, NULL),
(78, 4, 41, 57, NULL),
(79, 4, 41, 58, NULL),
(80, 4, 41, 59, NULL),
(81, 4, 41, 60, NULL),
(82, 4, 46, 73, NULL),
(83, 4, 46, 74, NULL),
(84, 4, 46, 75, NULL),
(85, 4, 46, 76, NULL),
(86, 4, 51, 89, NULL),
(87, 4, 51, 91, NULL),
(88, 4, 51, 92, NULL),
(89, 4, 42, 61, NULL),
(90, 4, 47, 77, NULL),
(91, 4, 52, 93, NULL),
(92, 4, 43, 65, NULL),
(93, 4, 43, 66, NULL),
(94, 4, 43, 67, NULL),
(95, 4, 43, 68, NULL),
(96, 4, 48, 81, NULL),
(97, 4, 48, 82, NULL),
(98, 4, 48, 83, NULL),
(99, 4, 48, 84, NULL),
(100, 4, 53, 97, NULL),
(101, 4, 53, 98, NULL),
(102, 4, 53, 99, NULL),
(103, 4, 53, 100, NULL),
(104, 4, 44, NULL, ''),
(105, 4, 49, NULL, ''),
(106, 4, 54, NULL, ''),
(107, 5, 40, 53, NULL),
(108, 5, 45, 69, NULL),
(109, 5, 50, 86, NULL),
(110, 5, 41, 57, NULL),
(111, 5, 41, 58, NULL),
(112, 5, 41, 59, NULL),
(113, 5, 41, 60, NULL),
(114, 5, 46, 73, NULL),
(115, 5, 46, 74, NULL),
(116, 5, 46, 75, NULL),
(117, 5, 46, 76, NULL),
(118, 5, 51, 89, NULL),
(119, 5, 51, 90, NULL),
(120, 5, 51, 91, NULL),
(121, 5, 51, 92, NULL),
(122, 5, 42, 61, NULL),
(123, 5, 47, 77, NULL),
(124, 5, 52, 93, NULL),
(125, 5, 43, 65, NULL),
(126, 5, 43, 66, NULL),
(127, 5, 43, 67, NULL),
(128, 5, 43, 68, NULL),
(129, 5, 48, 81, NULL),
(130, 5, 48, 82, NULL),
(131, 5, 48, 83, NULL),
(132, 5, 48, 84, NULL),
(133, 5, 53, 97, NULL),
(134, 5, 53, 98, NULL),
(135, 5, 53, 99, NULL),
(136, 5, 53, 100, NULL),
(137, 5, 44, NULL, 'Divide tareas entre proveedor y cliente.'),
(138, 5, 49, NULL, 'descomponer una única aplicación unificada en servicios independientes, pequeños y funcionales'),
(139, 5, 54, NULL, 'mejorar la eficiencia de costos, garantizar una alta disponibilidad, mantener un rendimiento estable y automatizar la gestión de infraestructura sin intervención humana'),
(140, 6, 40, 53, NULL),
(141, 6, 45, 69, NULL),
(142, 6, 50, 85, NULL),
(143, 6, 41, 57, NULL),
(144, 6, 41, 58, NULL),
(145, 6, 41, 59, NULL),
(146, 6, 41, 60, NULL),
(147, 6, 46, 73, NULL),
(148, 6, 46, 74, NULL),
(149, 6, 46, 75, NULL),
(150, 6, 46, 76, NULL),
(151, 6, 51, 89, NULL),
(152, 6, 51, 92, NULL),
(153, 6, 42, 61, NULL),
(154, 6, 47, 77, NULL),
(155, 6, 52, 93, NULL),
(156, 6, 43, 65, NULL),
(157, 6, 43, 66, NULL),
(158, 6, 43, 67, NULL),
(159, 6, 43, 68, NULL),
(160, 6, 48, 81, NULL),
(161, 6, 48, 82, NULL),
(162, 6, 48, 84, NULL),
(163, 6, 53, 97, NULL),
(164, 6, 53, 98, NULL),
(165, 6, 53, 99, NULL),
(166, 6, 53, 100, NULL),
(167, 6, 44, NULL, 'divide las responsabilidades entre el cliente y el proveedpr '),
(168, 6, 49, NULL, 'gestiona multiples componentes interconectados '),
(169, 6, 54, NULL, 'garantiza la disponibilidad sin necesidad de personal humano'),
(170, 7, 40, 53, NULL),
(171, 7, 45, 69, NULL),
(172, 7, 50, 88, NULL),
(173, 7, 41, 57, NULL),
(174, 7, 41, 58, NULL),
(175, 7, 41, 59, NULL),
(176, 7, 41, 60, NULL),
(177, 7, 46, 73, NULL),
(178, 7, 46, 74, NULL),
(179, 7, 46, 75, NULL),
(180, 7, 51, 89, NULL),
(181, 7, 51, 90, NULL),
(182, 7, 42, 61, NULL),
(183, 7, 47, 78, NULL),
(184, 7, 52, 94, NULL),
(185, 7, 43, 65, NULL),
(186, 7, 43, 67, NULL),
(187, 7, 43, 68, NULL),
(188, 7, 48, 81, NULL),
(189, 7, 48, 82, NULL),
(190, 7, 53, 97, NULL),
(191, 7, 53, 98, NULL),
(192, 7, 53, 99, NULL),
(193, 7, 44, NULL, 'El proveedor y el cliente son responsables de la seguridad y disponibilidad de los recursos en la nube.\r\n\r\nEl cliente es responsable de la seguridad en la nube'),
(194, 7, 49, NULL, 'Bases de Datos distribuidas,'),
(195, 7, 54, NULL, ''),
(196, 8, 40, 53, NULL),
(197, 8, 45, 69, NULL),
(198, 8, 50, 85, NULL),
(199, 8, 41, 57, NULL),
(200, 8, 41, 58, NULL),
(201, 8, 41, 59, NULL),
(202, 8, 46, 74, NULL),
(203, 8, 46, 75, NULL),
(204, 8, 46, 76, NULL),
(205, 8, 51, 89, NULL),
(206, 8, 51, 90, NULL),
(207, 8, 51, 91, NULL),
(208, 8, 51, 92, NULL),
(209, 8, 42, 61, NULL),
(210, 8, 47, 77, NULL),
(211, 8, 52, 93, NULL),
(212, 8, 43, 65, NULL),
(213, 8, 43, 66, NULL),
(214, 8, 43, 67, NULL),
(215, 8, 43, 68, NULL),
(216, 8, 48, 81, NULL),
(217, 8, 48, 82, NULL),
(218, 8, 48, 83, NULL),
(219, 8, 48, 84, NULL),
(220, 8, 53, 97, NULL),
(221, 8, 53, 98, NULL),
(222, 8, 53, 99, NULL),
(223, 8, 53, 100, NULL),
(224, 8, 44, NULL, 'Los datos son responsabilidad del cliente, la infraestructura y seguridad dependen del proveedor.'),
(225, 8, 49, NULL, 'implica mayor gestión para administrar los recursos, así como mayor cantidad de recursos.'),
(226, 8, 54, NULL, 'El auto- Scalin es un crecimiento '),
(227, 9, 40, 53, NULL),
(228, 9, 45, 69, NULL),
(229, 9, 50, 85, NULL),
(230, 9, 41, 57, NULL),
(231, 9, 41, 58, NULL),
(232, 9, 41, 59, NULL),
(233, 9, 46, 73, NULL),
(234, 9, 46, 74, NULL),
(235, 9, 46, 75, NULL),
(236, 9, 51, 91, NULL),
(237, 9, 42, 61, NULL),
(238, 9, 47, 77, NULL),
(239, 9, 52, 93, NULL),
(240, 9, 43, 66, NULL),
(241, 9, 43, 67, NULL),
(242, 9, 48, 81, NULL),
(243, 9, 48, 82, NULL),
(244, 9, 48, 83, NULL),
(245, 9, 53, 98, NULL),
(246, 9, 53, 99, NULL),
(247, 9, 44, NULL, 'una parte comola segurida fisicas, la integridad y seguridad de los datos la cubre el provedor, y  el dueño de la informacion con la calida de la informacion y su calidad y seguridad con el acceso'),
(248, 9, 49, NULL, 'el control de acceso cambio en la infraestructura y la operatividad y con acceso a multiples opciones  de soporte y acceso'),
(249, 9, 54, NULL, 'multiples accesos, y versatilidad en acceso a datos y su respuesta ala ejecucion'),
(250, 10, 40, 54, NULL),
(251, 10, 45, 69, NULL),
(252, 10, 50, 85, NULL),
(253, 10, 41, 57, NULL),
(254, 10, 41, 58, NULL),
(255, 10, 41, 59, NULL),
(256, 10, 41, 60, NULL),
(257, 10, 46, 73, NULL),
(258, 10, 46, 75, NULL),
(259, 10, 51, 89, NULL),
(260, 10, 51, 90, NULL),
(261, 10, 42, 61, NULL),
(262, 10, 47, 79, NULL),
(263, 10, 52, 93, NULL),
(264, 10, 43, 67, NULL),
(265, 10, 43, 68, NULL),
(266, 10, 48, 81, NULL),
(267, 10, 48, 82, NULL),
(268, 10, 53, 97, NULL),
(269, 10, 44, NULL, 'Se divide entre el proveedor de nube y cliente'),
(270, 10, 49, NULL, ''),
(271, 10, 54, NULL, ''),
(272, 11, 40, 53, NULL),
(273, 11, 45, 69, NULL),
(274, 11, 50, 88, NULL),
(275, 11, 41, 57, NULL),
(276, 11, 41, 58, NULL),
(277, 11, 41, 59, NULL),
(278, 11, 41, 60, NULL),
(279, 11, 46, 73, NULL),
(280, 11, 46, 74, NULL),
(281, 11, 46, 75, NULL),
(282, 11, 46, 76, NULL),
(283, 11, 51, 90, NULL),
(284, 11, 42, 61, NULL),
(285, 11, 47, 77, NULL),
(286, 11, 52, 93, NULL),
(287, 11, 43, 66, NULL),
(288, 11, 43, 67, NULL),
(289, 11, 48, 81, NULL),
(290, 11, 48, 82, NULL),
(291, 11, 48, 83, NULL),
(292, 11, 48, 84, NULL),
(293, 11, 53, 97, NULL),
(294, 11, 53, 98, NULL),
(295, 11, 53, 99, NULL),
(296, 11, 53, 100, NULL),
(297, 11, 44, NULL, 'Las responsabilidades siempre las asume el dueño de la información, el Datacenter solo se encarga de garantizar Energía y disponibilidad de sus servicios'),
(298, 11, 49, NULL, 'Mayores costos, minimizar que todo falle al tiempo, y repartir las cargas.'),
(299, 11, 54, NULL, 'Porque ajusta la cantidad de recursos según la demanda'),
(300, 12, 40, 53, NULL),
(301, 12, 45, 70, NULL),
(302, 12, 50, 85, NULL),
(303, 12, 41, 57, NULL),
(304, 12, 41, 58, NULL),
(305, 12, 41, 59, NULL),
(306, 12, 41, 60, NULL),
(307, 12, 46, 73, NULL),
(308, 12, 46, 74, NULL),
(309, 12, 46, 75, NULL),
(310, 12, 46, 76, NULL),
(311, 12, 51, 89, NULL),
(312, 12, 51, 90, NULL),
(313, 12, 51, 91, NULL),
(314, 12, 51, 92, NULL),
(315, 12, 42, 61, NULL),
(316, 12, 47, 77, NULL),
(317, 12, 52, 93, NULL),
(318, 12, 43, 65, NULL),
(319, 12, 43, 66, NULL),
(320, 12, 43, 67, NULL),
(321, 12, 43, 68, NULL),
(322, 12, 48, 81, NULL),
(323, 12, 48, 82, NULL),
(324, 12, 48, 83, NULL),
(325, 12, 48, 84, NULL),
(326, 12, 53, 97, NULL),
(327, 12, 53, 98, NULL),
(328, 12, 53, 99, NULL),
(329, 12, 53, 100, NULL),
(330, 12, 44, NULL, 'Este modelo es una forma de minimizar fallas al mismo tiempo, dividir tareas de administración y separar responsabilidades.'),
(331, 12, 49, NULL, ''),
(332, 12, 54, NULL, ''),
(333, 13, 55, 102, NULL),
(334, 13, 56, 107, NULL),
(335, 13, 57, 111, NULL),
(336, 13, 58, 115, NULL),
(337, 13, 59, 120, NULL),
(338, 13, 60, 123, NULL),
(339, 13, 61, 129, NULL),
(340, 13, 62, 132, NULL),
(341, 13, 63, 135, NULL),
(342, 13, 64, 139, NULL),
(343, 13, 65, 144, NULL),
(344, 13, 66, 147, NULL),
(345, 13, 67, 152, NULL),
(346, 13, 68, 155, NULL),
(347, 13, 69, 160, NULL),
(348, 14, 55, 102, NULL),
(349, 14, 56, 107, NULL),
(350, 14, 57, 111, NULL),
(351, 14, 58, 115, NULL),
(352, 14, 59, 120, NULL),
(353, 14, 60, 123, NULL),
(354, 14, 61, 129, NULL),
(355, 14, 62, 132, NULL),
(356, 14, 63, 135, NULL),
(357, 14, 64, 139, NULL),
(358, 14, 65, 144, NULL),
(359, 14, 66, 147, NULL),
(360, 14, 67, 152, NULL),
(361, 14, 68, 155, NULL),
(362, 14, 69, 160, NULL),
(363, 15, 55, 103, NULL),
(364, 15, 56, 107, NULL),
(365, 15, 57, 111, NULL),
(366, 15, 58, 115, NULL),
(367, 15, 59, 119, NULL),
(368, 15, 60, 123, NULL),
(369, 15, 61, 129, NULL),
(370, 15, 62, 132, NULL),
(371, 15, 63, 135, NULL),
(372, 15, 64, 139, NULL),
(373, 15, 65, 144, NULL),
(374, 15, 66, 147, NULL),
(375, 15, 67, 152, NULL),
(376, 15, 68, 155, NULL),
(377, 15, 69, 160, NULL),
(378, 16, 55, 102, NULL),
(379, 16, 56, 107, NULL),
(380, 16, 57, 111, NULL),
(381, 16, 58, 115, NULL),
(382, 16, 59, 120, NULL),
(383, 16, 60, 123, NULL),
(384, 16, 61, 129, NULL),
(385, 16, 62, 132, NULL),
(386, 16, 63, 135, NULL),
(387, 16, 64, 139, NULL),
(388, 16, 65, 144, NULL),
(389, 16, 66, 147, NULL),
(390, 16, 67, 153, NULL),
(391, 16, 68, 155, NULL),
(392, 16, 69, 159, NULL),
(393, 17, 55, 103, NULL),
(394, 17, 56, 107, NULL),
(395, 17, 57, 111, NULL),
(396, 17, 58, 115, NULL),
(397, 17, 59, 120, NULL),
(398, 17, 60, 123, NULL),
(399, 17, 61, 129, NULL),
(400, 17, 62, 132, NULL),
(401, 17, 63, 135, NULL),
(402, 17, 64, 139, NULL),
(403, 17, 65, 144, NULL),
(404, 17, 66, 147, NULL),
(405, 17, 67, 153, NULL),
(406, 17, 68, 155, NULL),
(407, 17, 69, 160, NULL),
(408, 18, 55, 103, NULL),
(409, 18, 56, 107, NULL),
(410, 18, 57, 111, NULL),
(411, 18, 58, 115, NULL),
(412, 18, 59, 120, NULL),
(413, 18, 60, 123, NULL),
(414, 18, 61, 128, NULL),
(415, 18, 62, 132, NULL),
(416, 18, 63, 135, NULL),
(417, 18, 64, 139, NULL),
(418, 18, 65, 144, NULL),
(419, 18, 66, 147, NULL),
(420, 18, 67, 152, NULL),
(421, 18, 68, 155, NULL),
(422, 18, 69, 160, NULL),
(423, 19, 55, 103, NULL),
(424, 19, 56, 107, NULL),
(425, 19, 57, 111, NULL),
(426, 19, 58, 115, NULL),
(427, 19, 59, 120, NULL),
(428, 19, 60, 123, NULL),
(429, 19, 61, 127, NULL),
(430, 19, 62, 131, NULL),
(431, 19, 63, 135, NULL),
(432, 19, 64, 139, NULL),
(433, 19, 65, 144, NULL),
(434, 19, 66, 148, NULL),
(435, 19, 67, 151, NULL),
(436, 19, 68, 156, NULL),
(437, 19, 69, 159, NULL),
(438, 20, 44, NULL, ''),
(439, 20, 49, NULL, ''),
(440, 20, 54, NULL, '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `encuestas`
--

CREATE TABLE `encuestas` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `creada_por` int(11) NOT NULL,
  `estado` enum('activa','inactiva') DEFAULT 'activa',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `encuestas`
--

INSERT INTO `encuestas` (`id`, `titulo`, `descripcion`, `creada_por`, `estado`, `fecha_creacion`) VALUES
(1, 'INFRAESTRUCTURA TECNOLÓGICA', 'capacitacion sobre temas relacionados con la infraestrutura tecnologica, de basico hasta avanzado pasado por conceptos basicos y conociendo funcionalidades', 1, 'inactiva', '2026-05-12 22:57:09'),
(2, 'INFRAESTRUCTURA TECNOLÓGICA- sesion 1', 'INFRAESTRUCTURA TECNOLÓGICA, se hace la evaluacion de conocimientos de la primera sesion', 1, 'inactiva', '2026-05-12 23:04:05'),
(3, 'INFRAESTRUCTURA TECNOLÓGICA- sesion 2', 'INFRAESTRUCTURA TECNOLÓGICA- sesion 2', 1, 'inactiva', '2026-05-13 13:26:49'),
(4, 'INFRAESTRUCTURA TECNOLÓGICA- sesion 3', 'INFRAESTRUCTURA TECNOLÓGICA- sesion 3', 1, 'inactiva', '2026-05-14 00:27:52');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materiales_curso`
--

CREATE TABLE `materiales_curso` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre_original` varchar(255) NOT NULL,
  `nombre_guardado` varchar(255) DEFAULT NULL,
  `mime` varchar(100) DEFAULT NULL,
  `tamano` int(11) DEFAULT NULL,
  `file_path` varchar(512) DEFAULT NULL,
  `file_data` longblob DEFAULT NULL,
  `curso_id` int(11) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `materiales_curso`
--

INSERT INTO `materiales_curso` (`id`, `nombre_original`, `nombre_guardado`, `mime`, `tamano`, `file_path`, `file_data`, `curso_id`, `descripcion`, `uploaded_at`) VALUES
(1, 'DDK210-1005884772-2.pdf', 'mat_6a079d8e0581a.pdf', 'application/pdf', 91796, 'assets/materiales/mat_6a079d8e0581a.pdf', NULL, 0, NULL, '2026-05-15 22:26:22'),
(2, 'HVJEAC-1-1.pdf', 'mat_6a079f612c83f.pdf', 'application/pdf', 426862, 'assets/materiales/mat_6a079f612c83f.pdf', NULL, 0, NULL, '2026-05-15 22:34:09'),
(3, 'U.FT.08.007.106 - 03-JoseArias.pdf', 'mat_6a07a0a472748.pdf', 'application/pdf', 587217, 'assets/materiales/mat_6a07a0a472748.pdf', NULL, 0, NULL, '2026-05-15 22:39:32');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materiales_descargas`
--

CREATE TABLE `materiales_descargas` (
  `id` int(10) UNSIGNED NOT NULL,
  `material_id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `downloaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `materiales_descargas`
--

INSERT INTO `materiales_descargas` (`id`, `material_id`, `usuario_id`, `downloaded_at`) VALUES
(1, 2, 1, '2026-05-15 22:38:20'),
(2, 1, 1, '2026-05-15 22:38:24'),
(3, 3, 1, '2026-05-15 22:39:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `opciones_respuesta`
--

CREATE TABLE `opciones_respuesta` (
  `id` int(11) NOT NULL,
  `pregunta_id` int(11) NOT NULL,
  `opcion` varchar(255) NOT NULL,
  `es_correcta` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `opciones_respuesta`
--

INSERT INTO `opciones_respuesta` (`id`, `pregunta_id`, `opcion`, `es_correcta`) VALUES
(53, 40, 'Compute', 1),
(54, 40, 'Storage', 0),
(55, 40, 'Networking', 0),
(56, 40, 'Backup', 0),
(57, 41, 'Compute', 1),
(58, 41, 'Storage', 1),
(59, 41, 'Networking', 1),
(60, 41, 'Seguridad', 0),
(61, 42, 'La infraestructura se administra localmente en la organización', 0),
(62, 42, 'Todos los servicios son administrados por un proveedor cloud', 1),
(63, 42, 'No requiere personal técnico', 0),
(64, 42, 'La infraestructura se comparte con múltiples empresas', 0),
(65, 43, 'Escalabilidad', 1),
(66, 43, 'Flexibilidad', 1),
(67, 43, 'Alta disponibilidad', 1),
(68, 43, 'Optimización de costos', 1),
(69, 45, 'Toda la aplicación se ejecuta como una única unidad', 1),
(70, 45, 'Cada componente funciona de manera independiente', 0),
(71, 45, 'Los servicios se despliegan por separado', 0),
(72, 45, 'Cada módulo utiliza una base de datos independiente', 0),
(73, 46, 'Mayor disponibilidad', 1),
(74, 46, 'Escalabilidad independiente', 1),
(75, 46, 'Tolerancia a fallos', 1),
(76, 46, 'Despliegue modular', 1),
(77, 47, 'Escalabilidad vertical', 1),
(78, 47, 'Escalabilidad horizontal', 0),
(79, 47, 'Balanceo de carga', 0),
(80, 47, 'Replicación', 0),
(81, 48, 'Distribución de carga', 1),
(82, 48, 'Alta disponibilidad', 1),
(83, 48, 'Reducción de puntos únicos de falla', 1),
(84, 48, 'Mayor tolerancia al crecimiento', 1),
(85, 50, 'Uptime', 1),
(86, 50, 'RTO', 0),
(87, 50, 'RPO', 0),
(88, 50, 'SLA', 0),
(89, 51, 'RTO', 1),
(90, 51, 'RPO', 1),
(91, 51, 'Failover', 1),
(92, 51, 'Redundancia', 1),
(93, 52, 'Failover', 1),
(94, 52, 'Balanceo de carga', 0),
(95, 52, 'Monitoreo', 0),
(96, 52, 'Escalabilidad vertical', 0),
(97, 53, 'Alta disponibilidad', 1),
(98, 53, 'Continuidad del servicio', 1),
(99, 53, 'Tolerancia a fallos', 1),
(100, 53, 'Mayor confiabilidad', 1),
(101, 47, 'Escalabilidad vertical', 1),
(102, 55, 'Alta redundancia entre todos los dispositivos', 0),
(103, 55, 'Fácil administración y escalabilidad', 1),
(104, 55, 'Menor uso de switches', 0),
(105, 55, 'No requiere cableado', 0),
(106, 56, 'Aumentar velocidad del procesador', 0),
(107, 56, 'Dividir una red en subredes más pequeñas', 1),
(108, 56, 'Eliminar firewalls', 0),
(109, 56, 'Conectar múltiples datacenters', 0),
(110, 57, 'Switch', 0),
(111, 57, 'Firewall', 1),
(112, 57, 'Access Point', 0),
(113, 57, 'DNS Resolver', 0),
(114, 58, 'Almacenar backups automáticamente', 0),
(115, 58, 'Distribuir tráfico entre múltiples servidores', 1),
(116, 58, 'Resolver dominios DNS', 0),
(117, 58, 'Crear máquinas virtuales', 0),
(118, 59, 'FTP', 0),
(119, 59, 'HTTP', 0),
(120, 59, 'BGP', 1),
(121, 59, 'SMTP', 0),
(122, 60, 'Encriptar tráfico web', 0),
(123, 60, 'Traducir dominios a direcciones IP', 1),
(124, 60, 'Balancear carga automáticamente', 0),
(125, 60, 'Almacenar archivos distribuidos', 0),
(126, 61, 'MX', 0),
(127, 61, 'TXT', 0),
(128, 61, 'A Record', 1),
(129, 61, 'CNAME', 0),
(130, 62, 'Reducir capacidad de almacenamiento', 0),
(131, 62, 'Incrementar uso de CPU', 0),
(132, 62, 'Reducir latencia y mejorar rendimiento', 1),
(133, 62, 'Eliminar DNS', 0),
(134, 63, 'Weighted Routing', 0),
(135, 63, 'Geo Routing', 1),
(136, 63, 'Round Robin', 0),
(137, 63, 'Static Routing', 0),
(138, 64, 'Uso de múltiples discos SSD', 0),
(139, 64, 'Distribución de infraestructura en varias regiones', 1),
(140, 64, 'Uso exclusivo de CDN', 0),
(141, 64, 'Eliminación de backups', 0),
(142, 65, 'Object Storage', 0),
(143, 65, 'Tape Storage', 0),
(144, 65, 'Block Storage', 1),
(145, 65, 'Cold Storage', 0),
(146, 66, 'Baja escalabilidad', 0),
(147, 66, 'Escalabilidad masiva y bajo costo', 1),
(148, 66, 'Uso exclusivo para sistemas operativos', 0),
(149, 66, 'No permite metadata', 0),
(150, 67, 'Block Storage', 0),
(151, 67, 'Object Storage', 0),
(152, 67, 'File Storage', 1),
(153, 67, 'Archive Storage', 0),
(154, 68, 'Eliminar servidores físicos', 0),
(155, 68, 'Mover datos entre niveles de almacenamiento según uso', 1),
(156, 68, 'Crear más máquinas virtuales', 0),
(157, 68, 'Desactivar backups automáticos', 0),
(158, 69, 'Replication', 0),
(159, 69, 'Caching', 0),
(160, 69, 'Deduplicación', 1),
(161, 69, 'Routing', 0),
(162, 70, 'Diseñar únicamente interfaces gráficas', 0),
(163, 70, 'Definir cómo se almacenan, relacionan y consultan los datos', 1),
(164, 70, 'Aumentar el consumo de memoria RAM', 0),
(165, 70, 'Eliminar la necesidad de bases de datos', 0),
(166, 71, 'No requiere estructura de datos', 0),
(167, 71, 'Permite organizar datos mediante tablas y relaciones consistentes', 1),
(168, 71, 'Elimina la necesidad de consultas SQL', 0),
(169, 71, 'Funciona únicamente en servidores físicos', 0),
(170, 72, 'Duplicar datos entre múltiples nodos para alta disponibilidad', 1),
(171, 72, 'Eliminar automáticamente los datos antiguos', 0),
(172, 72, 'Reducir la seguridad de la información', 0),
(173, 72, 'Convertir bases de datos SQL en NoSQL', 0),
(174, 73, 'Todos los nodos muestran información coherente después de una actualización', 1),
(175, 73, 'Los servidores nunca se reinician', 0),
(176, 73, 'Las bases de datos funcionan sin red', 0),
(177, 73, 'La información se elimina automáticamente', 0),
(178, 74, 'Realizar copias periódicas y validar la recuperación', 1),
(179, 74, 'Guardar backups únicamente cuando ocurre un fallo', 0),
(180, 74, 'Almacenar backups en el mismo servidor productivo', 0),
(181, 74, 'Eliminar backups antiguos sin validación', 0),
(182, 75, 'Mayor consumo de recursos', 0),
(183, 75, 'Arranque más lento', 0),
(184, 75, 'Menor consumo de recursos y mayor rapidez', 1),
(185, 75, 'Necesitan un sistema operativo completo por aplicación', 0),
(186, 78, 'Docker Hub', 1),
(187, 78, 'Firewall', 0),
(188, 78, 'Switch', 0),
(189, 78, 'Hypervisor', 0),
(190, 79, 'Gestionar únicamente redes físicas', 0),
(191, 79, 'Controlar las etapas desde construcción hasta eliminación del contenedor', 1),
(192, 79, 'Reemplazar sistemas operativos', 0),
(193, 79, 'Administrar únicamente bases de datos', 0),
(194, 80, 'Kubernetes', 1),
(195, 80, 'Photoshop', 0),
(196, 80, 'Excel', 0),
(197, 80, 'Notepad', 0),
(198, 81, 'Ejecutar contenedores como usuario root permanentemente', 0),
(199, 81, 'Desactivar monitoreo de logs', 0),
(200, 81, 'Escanear imágenes y controlar accesos', 1),
(201, 81, 'Utilizar imágenes sin verificar su origen', 0),
(202, 82, 'Automatizar la administración y operación de contenedores', 1),
(203, 82, 'Desinstalar sistemas operativos automáticamente', 0),
(204, 82, 'Eliminar redes institucionales', 0),
(205, 82, 'Reemplazar bases de datos físicas', 0),
(206, 83, 'Determinar dónde ejecutar los contenedores', 1),
(207, 83, 'Eliminar automáticamente usuarios del sistema', 0),
(208, 83, 'Crear manualmente servidores físicos', 0),
(209, 83, 'Administrar únicamente impresoras de red', 0),
(210, 84, 'Auto-Scaling', 1),
(211, 84, 'Firewall', 0),
(212, 84, 'VPN', 0),
(213, 84, 'Backup Manual', 0),
(214, 85, 'Recupera automáticamente servicios o contenedores fallidos', 1),
(215, 85, 'Desactiva permanentemente los servidores', 0),
(216, 85, 'Elimina bases de datos dañadas sin respaldo', 0),
(217, 85, 'Bloquea el acceso de todos los usuarios', 0),
(218, 86, 'Kubernetes', 1),
(219, 86, 'Microsoft Word', 0),
(220, 86, 'Photoshop', 0),
(221, 86, 'WinRAR', 0),
(222, 87, 'Automatizar y administrar infraestructura mediante código', 1),
(223, 87, 'Desinstalar automáticamente sistemas operativos', 0),
(224, 87, 'Eliminar redes físicas institucionales', 0),
(225, 87, 'Administrar únicamente impresoras de red', 0),
(226, 88, 'Define el estado final deseado de la infraestructura', 1),
(227, 88, 'Requiere ejecutar manualmente cada comando', 0),
(228, 88, 'Deshabilita automatización cloud', 0),
(229, 88, 'Solo funciona en servidores físicos', 0),
(230, 89, 'Terraform', 1),
(231, 89, 'Microsoft Paint', 0),
(232, 89, 'Excel', 0),
(233, 89, 'WinZip', 0),
(234, 90, 'Permite registrar y recuperar cambios de infraestructura', 1),
(235, 90, 'Eliminar automáticamente servidores dañados', 0),
(236, 90, 'Incrementar consumo de recursos', 0),
(237, 90, 'Desactivar monitoreo de infraestructura', 0),
(238, 91, 'Consistencia', 1),
(239, 91, 'Virtualización', 0),
(240, 91, 'Fragmentación', 0),
(241, 91, 'Compresión', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `preguntas`
--

CREATE TABLE `preguntas` (
  `id` int(11) NOT NULL,
  `encuesta_id` int(11) NOT NULL,
  `pregunta` text NOT NULL,
  `tipo` enum('opcion_unica','opcion_multiple','texto') DEFAULT 'opcion_unica',
  `orden` int(11) DEFAULT 1,
  `tema` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `preguntas`
--

INSERT INTO `preguntas` (`id`, `encuesta_id`, `pregunta`, `tipo`, `orden`, `tema`) VALUES
(4, 1, '¿Cuál es el principal objetivo de la administración tecnológica en una organización?', 'opcion_unica', 1, ''),
(5, 1, '¿Qué beneficios aporta la transformación digital en las empresas?', 'opcion_multiple', 2, ''),
(6, 1, 'Explique brevemente cómo la tecnología impacta en la productividad empresarial.', 'texto', 3, ''),
(10, 1, '¿Qué componente es fundamental en una infraestructura tecnológica moderna?', 'opcion_unica', 1, ''),
(11, 1, '¿Cuáles de los siguientes servicios son considerados servicios TI?', 'opcion_multiple', 2, ''),
(12, 1, 'Describa la importancia de contar con monitoreo en infraestructura tecnológica.', 'texto', 3, ''),
(13, 1, '¿Qué indicador mide el tiempo máximo tolerable de recuperación ante fallos?', 'opcion_unica', 1, ''),
(14, 1, '¿Cuáles elementos ayudan a mejorar la alta disponibilidad?', 'opcion_multiple', 2, ''),
(15, 1, 'Explique la diferencia entre RTO y RPO.', 'texto', 3, ''),
(16, 1, '¿Cuál es el objetivo principal de la ciberseguridad?', 'opcion_unica', 1, ''),
(17, 1, '¿Qué prácticas ayudan a fortalecer la seguridad de la información?', 'opcion_multiple', 2, ''),
(18, 1, 'Describa la importancia de las copias de seguridad en una organización.', 'texto', 3, ''),
(19, 1, '¿Qué proceso busca restaurar un servicio afectado en el menor tiempo posible?', 'opcion_unica', 1, ''),
(20, 1, '¿Qué actividades hacen parte de una mesa de ayuda?', 'opcion_multiple', 2, ''),
(21, 1, 'Explique cómo un buen soporte técnico mejora la experiencia del usuario.', 'texto', 3, ''),
(22, 1, '¿Qué característica define principalmente el Cloud Computing?', 'opcion_unica', 1, ''),
(23, 1, '¿Qué ventajas ofrece el Auto-Scaling en la nube?', 'opcion_multiple', 2, ''),
(24, 1, 'Describa un escenario donde sería útil implementar servicios en la nube.', 'texto', 3, ''),
(25, 1, '¿Cuál es la función principal de una base de datos?', 'opcion_unica', 1, ''),
(26, 1, '¿Qué acciones ayudan a garantizar la integridad de los datos?', 'opcion_multiple', 2, ''),
(27, 1, 'Explique la importancia de realizar respaldos periódicos de bases de datos.', 'texto', 3, ''),
(28, 1, '¿Qué plan permite recuperar operaciones después de un desastre?', 'opcion_unica', 1, ''),
(29, 1, '¿Qué elementos forman parte de un plan de continuidad del negocio?', 'opcion_multiple', 2, ''),
(30, 1, 'Describa por qué la redundancia es importante en sistemas críticos.', 'texto', 3, ''),
(31, 1, '¿Qué busca principalmente la metodología DevOps?', 'opcion_unica', 1, ''),
(32, 1, '¿Qué herramientas son utilizadas comúnmente en automatización?', 'opcion_multiple', 2, ''),
(33, 1, 'Explique cómo la automatización mejora los procesos tecnológicos.', 'texto', 3, ''),
(34, 1, '¿Qué indicador mide el nivel de cumplimiento de un servicio?', 'opcion_unica', 1, ''),
(35, 1, '¿Qué métricas son importantes en la gestión de servicios TI?', 'opcion_multiple', 2, ''),
(36, 1, 'Describa cómo los KPI ayudan en la toma de decisiones tecnológicas.', 'texto', 3, ''),
(37, 1, '¿Cuál es el propósito principal del Gobierno TI?', 'opcion_unica', 1, ''),
(38, 1, '¿Qué marcos de referencia son utilizados en Gobierno TI?', 'opcion_multiple', 2, ''),
(39, 1, 'Explique la importancia de alinear TI con los objetivos del negocio.', 'texto', 3, ''),
(40, 2, '¿Qué componente de infraestructura se encarga principalmente del procesamiento de datos?', 'opcion_unica', 1, ''),
(41, 2, '¿Cuáles elementos hacen parte de las capas fundamentales de infraestructura tecnológica?', 'opcion_multiple', 2, ''),
(42, 2, '¿Qué característica define un modelo de infraestructura On-Premise?', 'opcion_unica', 3, ''),
(43, 2, '¿Cuáles son ventajas comunes de utilizar infraestructura Cloud o híbrida?', 'opcion_multiple', 4, ''),
(44, 2, 'Explique brevemente cómo funciona el modelo de responsabilidades compartidas en la nube.', 'texto', 5, ''),
(45, 2, '¿Qué característica identifica principalmente una arquitectura monolítica?', 'opcion_unica', 1, ''),
(46, 2, '¿Cuáles ventajas ofrece una arquitectura distribuida?', 'opcion_multiple', 2, ''),
(47, 2, '¿Qué tipo de escalabilidad consiste en aumentar recursos a un mismo servidor?', 'opcion_unica', 3, ''),
(48, 2, '¿Qué beneficios puede aportar la escalabilidad horizontal en una infraestructura?', 'opcion_multiple', 4, ''),
(49, 2, 'Explique las implicaciones de infraestructura al migrar de una arquitectura monolítica a una distribuida.', 'texto', 5, ''),
(50, 2, '¿Qué indicador representa el porcentaje de tiempo que un servicio permanece disponible?', 'opcion_unica', 1, ''),
(51, 2, '¿Cuáles conceptos están relacionados con continuidad y recuperación de servicios TI?', 'opcion_multiple', 2, ''),
(52, 2, '¿Qué mecanismo permite que un sistema secundario asuma automáticamente la operación ante una falla?', 'opcion_unica', 3, ''),
(53, 2, '¿Qué beneficios proporciona la redundancia en infraestructura tecnológica?', 'opcion_multiple', 4, ''),
(54, 2, 'Explique cómo el Auto-Scaling ayuda a mejorar la disponibilidad y el rendimiento de una plataforma.', 'texto', 5, ''),
(55, 3, '¿Cuál es la principal ventaja de una topología estrella en redes empresariales?', 'opcion_unica', 1, ''),
(56, 3, '¿Qué objetivo principal tiene el subnetting?', 'opcion_unica', 2, ''),
(57, 3, '¿Qué dispositivo o sistema se encarga de controlar el tráfico entrante y saliente de una red?', 'opcion_unica', 3, ''),
(58, 3, '¿Cuál es la función principal de un Load Balancer?', 'opcion_unica', 4, ''),
(59, 3, '¿Qué protocolo es ampliamente utilizado para routing dinámico en Internet?', 'opcion_unica', 5, ''),
(60, 3, '¿Cuál es la función principal del sistema DNS?', 'opcion_unica', 6, ''),
(61, 3, '¿Qué tipo de registro DNS se utiliza para asociar un dominio a una dirección IPv4?', 'opcion_unica', 7, ''),
(62, 3, '¿Cuál es el principal beneficio de utilizar un CDN?', 'opcion_unica', 8, ''),
(63, 3, '¿Qué estrategia de routing envía usuarios a la región geográfica más cercana?', 'opcion_unica', 9, ''),
(64, 3, '¿Qué significa geo-redundancia en infraestructura cloud?', 'opcion_unica', 10, ''),
(65, 3, '¿Qué tipo de almacenamiento es más adecuado para bases de datos transaccionales?', 'opcion_unica', 11, ''),
(66, 3, '¿Cuál es la principal ventaja del Object Storage?', 'opcion_unica', 12, ''),
(67, 3, '¿Qué tipo de almacenamiento utiliza carpetas y directorios tradicionales?', 'opcion_unica', 13, ''),
(68, 3, '¿Qué objetivo tiene el tiering de almacenamiento?', 'opcion_unica', 14, ''),
(69, 3, '¿Qué técnica de optimización elimina datos duplicados para ahorrar espacio?', 'opcion_unica', 15, ''),
(70, 4, '¿Cuál es el principal objetivo de un modelo de datos en una arquitectura de persistencia?', 'opcion_unica', 1, 'Modelos de datos'),
(71, 4, '¿Qué ventaja ofrece un modelo relacional frente a otros modelos de persistencia?', 'opcion_unica', 2, 'Modelos de datos'),
(72, 4, '¿Qué característica describe mejor la replicación de datos en sistemas distribuidos?', 'opcion_unica', 3, 'Replicación y consistency'),
(73, 4, '¿Qué significa consistency dentro de una arquitectura distribuida?', 'opcion_unica', 4, 'Replicación y consistency'),
(74, 4, '¿Cuál es la mejor práctica para un proceso de backup empresarial?', 'opcion_unica', 5, 'Backup y recovery'),
(75, 4, '¿Cuál es una de las principales ventajas de los contenedores frente a las máquinas virtuales?', 'opcion_unica', 1, 'Containerización'),
(78, 4, '¿Qué componente permite almacenar imágenes de contenedores?', 'opcion_unica', 2, 'Registros de Contenedores'),
(79, 4, '¿Cuál es la función principal del ciclo de vida de un contenedor?', 'opcion_unica', 3, 'Ciclo de Vida'),
(80, 4, '¿Cuál herramienta es ampliamente utilizada para orquestación de contenedores?', 'opcion_unica', 4, 'Orquestación'),
(81, 4, '¿Qué buena práctica mejora la seguridad en contenedores?', 'opcion_unica', 5, 'Seguridad en Contenedores'),
(82, 4, '¿Cuál es el principal objetivo de la orquestación de contenedores?', 'opcion_unica', 1, 'Orquestación'),
(83, 4, '¿Qué función cumple el scheduling dentro de un orquestador?', 'opcion_unica', 2, 'Scheduling'),
(84, 4, '¿Qué característica permite crear automáticamente más contenedores según la demanda?', 'opcion_unica', 3, 'Auto-Scaling'),
(85, 4, '¿Qué hace la funcionalidad self-healing en un entorno orquestado?', 'opcion_unica', 4, 'Self-Healing'),
(86, 4, '¿Cuál es uno de los orquestadores de contenedores más utilizados actualmente?', 'opcion_unica', 5, 'Orquestadores'),
(87, 4, '¿Qué permite Infrastructure as Code (IaC) en la administración de infraestructura?', 'opcion_unica', 1, 'Infrastructure as Code'),
(88, 4, '¿Cuál es una característica principal del enfoque declarativo en IaC?', 'opcion_unica', 2, 'Enfoque Declarativo'),
(89, 4, '¿Qué herramienta es ampliamente utilizada para infraestructura declarativa multi-cloud?', 'opcion_unica', 3, 'Herramientas IaC'),
(90, 4, '¿Cuál es uno de los beneficios principales del versionamiento en IaC?', 'opcion_unica', 4, 'Versionamiento'),
(91, 4, '¿Qué principio de IaC busca que todos los ambientes tengan configuraciones idénticas?', 'opcion_unica', 5, 'Principios IaC');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `respuestas`
--

CREATE TABLE `respuestas` (
  `id` int(11) NOT NULL,
  `encuesta_id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `calificacion` decimal(5,2) DEFAULT NULL,
  `fecha_respuesta` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `respuestas`
--

INSERT INTO `respuestas` (`id`, `encuesta_id`, `usuario_id`, `calificacion`, `fecha_respuesta`) VALUES
(1, 2, NULL, 2.50, '2026-05-13 05:10:55'),
(2, 2, 11, 4.29, '2026-05-13 16:11:20'),
(3, 2, 18, 2.50, '2026-05-13 16:13:07'),
(4, 2, 12, 3.75, '2026-05-13 16:13:43'),
(5, 2, 9, 3.75, '2026-05-13 16:14:18'),
(6, 2, 6, 3.33, '2026-05-13 16:16:39'),
(7, 2, 13, 0.83, '2026-05-13 16:16:44'),
(8, 2, 10, 4.17, '2026-05-13 16:17:01'),
(9, 2, 7, 2.50, '2026-05-13 16:17:29'),
(10, 2, 14, 1.25, '2026-05-13 16:17:46'),
(11, 2, 15, 2.92, '2026-05-13 16:17:50'),
(12, 2, 17, 3.75, '2026-05-13 16:18:18'),
(13, 3, 10, 4.33, '2026-05-14 16:39:42'),
(14, 3, 12, 4.33, '2026-05-14 16:41:33'),
(15, 3, 7, 4.33, '2026-05-14 16:41:49'),
(16, 3, 6, 3.67, '2026-05-14 16:43:22'),
(17, 3, 19, 4.33, '2026-05-14 16:46:03'),
(18, 3, 9, 5.00, '2026-05-14 16:46:41'),
(19, 3, 11, 3.00, '2026-05-14 16:52:44'),
(20, 2, 1, 0.00, '2026-05-14 23:42:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin','usuario') DEFAULT 'usuario',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `rol`, `fecha_creacion`) VALUES
(1, 'Administrador', 'admin@encuestas.com', '$2y$10$eUFPtzpMPRd1xfUt9MvEierjDCxgD2RSaRfKmN3uX7OmQSr0yCAM2', 'usuario', '2026-05-12 22:04:51'),
(6, 'ORLANDO REYES', 'orlando.reyes@migracioncolombia.gov.co', '$2y$12$KM9esoayYCo9H3xMVyIRGuZ2nMzxxvs9HiIUG4FxBar3mZj7CItce', 'usuario', '2026-05-13 15:53:04'),
(7, 'LUIS OMAR CARRASQUILLA RIVEROS', 'luis.carrasquilla@migracioncolombia.gov.co', '$2y$12$4.68EKuSBqS4pSYxAY1RwOlWdcjeWuVxQ90B1JHCtUj7D6hjjKO7.', 'usuario', '2026-05-13 15:53:15'),
(8, 'Keyner', 'prueba@holamundo.com', '$2y$12$UCTwDb9bLsc/YybIS7WKVORnxTBCCIWMxL5PSh/znbw6mO9pgIqA6', 'usuario', '2026-05-13 15:53:35'),
(9, 'Francisco Torres', 'francisco.torres@migracioncolombi.gov.co', '$2y$12$fuJLXSzn8o4nw2x5LZedOetxF0MFnmuV63S8oJ5L85g7WuRF.zSE6', 'usuario', '2026-05-13 15:53:35'),
(10, 'Juan Carlos Velez Gomez', 'juancarlosvelezgomez@gmail.com', '$2y$12$NooguNWBJhARbIQ15ojnnO39OGP.elypRo1C/YP9QwtlQ29O6QEfm', 'usuario', '2026-05-13 15:53:56'),
(11, 'OSCAR SNEIDER CORREA ARIZA ', 'oscar.correa@migracioncolombia.gov.co', '$2y$12$BRlP6jpx58CkTypP0MCGR.LmrWiam9AlyjuVlEF9nCoQwGhxFYsmS', 'usuario', '2026-05-13 15:55:18'),
(12, 'Alirio Orlando  Tejedor', 'alirio.tejedor@migracioncolombia.gov.co', '$2y$12$FefxJeWfHQYdMFg0rxLGzut7JNL4FEHIKoCgV3qcBf81/eOOY6v.G', 'usuario', '2026-05-13 15:56:00'),
(13, 'Leonardo Sierra JimÃ©nez', 'leonardo.sierra@migracioncolombia.gov.co', '$2y$12$.M2BxosM1fSMVsFVU8jeNOQdVRKXBB6XAWwyOGUeewy6da4pwgIHm', 'usuario', '2026-05-13 15:57:48'),
(14, 'Carlos Eduardo BarragÃ¡n Plaas', 'carlos.barragan@migracioncolombia.gov.co', '$2y$12$guzxbbOIeqQLZ9Vl/4TT0OpNZSTyZnrnoSc2HTVG3B1HlJ1C3Euzm', 'usuario', '2026-05-13 15:58:06'),
(15, 'Melquisedec JimÃ©nez Maffiold', 'melquisedec.jimenez@migracioncolombia.gov.co', '$2y$12$nx95g98gSPBTh62tcX2pau35DeGbwpoXUwGz1yVCt2b.Ib.RZrfcS', 'usuario', '2026-05-13 15:58:12'),
(16, 'Kevin AndrÃ©s RamÃ­rez LÃ³pez', 'kramirezlo@unal.edu.co', '$2y$12$fJCebWQ68s5lsqBXj4A.v.02u4yd07nyPavK.Y37m0b0C3i/16C4.', 'usuario', '2026-05-13 15:58:59'),
(17, 'Maria Cecilia NuÃ±ez Grijalba', 'maria.nunez@migracioncolombia.gov.co', '$2y$12$h00r/YJvbOzR.9F7lVLd2u4O039D7c4A2UY0Met5oqHX1DCV07zdW', 'usuario', '2026-05-13 16:01:38'),
(18, 'german rubiano beltran', 'german.rubiano@migracioncolombia.gov.co', '$2y$12$Was5cVeCZGmJSalbnRLhD.jVU0SsVHxhU/da7.4GfB.kzjcHW1Xl6', 'usuario', '2026-05-13 16:05:19'),
(19, '1germ', '1german.rubiano@migracioncolombia.gov.co', '$2y$12$H32puNit2x2958oQsFeWvupq3L3iUIYDEgHgF.k9HCWJATP/BNPs2', 'usuario', '2026-05-14 16:39:34');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `detalle_respuestas`
--
ALTER TABLE `detalle_respuestas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_detalle_respuesta` (`respuesta_id`),
  ADD KEY `fk_detalle_pregunta` (`pregunta_id`),
  ADD KEY `fk_detalle_opcion` (`opcion_id`);

--
-- Indices de la tabla `encuestas`
--
ALTER TABLE `encuestas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_encuesta_usuario` (`creada_por`);

--
-- Indices de la tabla `materiales_curso`
--
ALTER TABLE `materiales_curso`
  ADD PRIMARY KEY (`id`),
  ADD KEY `curso_id` (`curso_id`);

--
-- Indices de la tabla `materiales_descargas`
--
ALTER TABLE `materiales_descargas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_material` (`material_id`,`usuario_id`),
  ADD KEY `material_id` (`material_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `opciones_respuesta`
--
ALTER TABLE `opciones_respuesta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_opcion_pregunta` (`pregunta_id`);

--
-- Indices de la tabla `preguntas`
--
ALTER TABLE `preguntas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pregunta_encuesta` (`encuesta_id`);

--
-- Indices de la tabla `respuestas`
--
ALTER TABLE `respuestas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_respuesta_encuesta` (`encuesta_id`),
  ADD KEY `fk_respuesta_usuario` (`usuario_id`);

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
-- AUTO_INCREMENT de la tabla `detalle_respuestas`
--
ALTER TABLE `detalle_respuestas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=441;

--
-- AUTO_INCREMENT de la tabla `encuestas`
--
ALTER TABLE `encuestas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `materiales_curso`
--
ALTER TABLE `materiales_curso`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `materiales_descargas`
--
ALTER TABLE `materiales_descargas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `opciones_respuesta`
--
ALTER TABLE `opciones_respuesta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=242;

--
-- AUTO_INCREMENT de la tabla `preguntas`
--
ALTER TABLE `preguntas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT de la tabla `respuestas`
--
ALTER TABLE `respuestas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle_respuestas`
--
ALTER TABLE `detalle_respuestas`
  ADD CONSTRAINT `fk_detalle_opcion` FOREIGN KEY (`opcion_id`) REFERENCES `opciones_respuesta` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_detalle_pregunta` FOREIGN KEY (`pregunta_id`) REFERENCES `preguntas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_detalle_respuesta` FOREIGN KEY (`respuesta_id`) REFERENCES `respuestas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `encuestas`
--
ALTER TABLE `encuestas`
  ADD CONSTRAINT `fk_encuesta_usuario` FOREIGN KEY (`creada_por`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `opciones_respuesta`
--
ALTER TABLE `opciones_respuesta`
  ADD CONSTRAINT `fk_opcion_pregunta` FOREIGN KEY (`pregunta_id`) REFERENCES `preguntas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `preguntas`
--
ALTER TABLE `preguntas`
  ADD CONSTRAINT `fk_pregunta_encuesta` FOREIGN KEY (`encuesta_id`) REFERENCES `encuestas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `respuestas`
--
ALTER TABLE `respuestas`
  ADD CONSTRAINT `fk_respuesta_encuesta` FOREIGN KEY (`encuesta_id`) REFERENCES `encuestas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_respuesta_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
