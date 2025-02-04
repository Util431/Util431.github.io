-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 04-02-2025 a las 03:48:14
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
-- Base de datos: `incidencias`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumnos`
--

CREATE TABLE `alumnos` (
  `matricula` bigint(20) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellidos` varchar(50) NOT NULL,
  `turno` enum('Matutino',' Vespertino') NOT NULL,
  `especialidad` enum('Laboratorio Clinico','Mecanica Industrial','Logistica','Programacion','Soporte y Mantenimiento','Ciberseguridad') NOT NULL,
  `grupo` enum('A','B') NOT NULL,
  `generacion` year(4) NOT NULL,
  `numero_incidencias` int(11) DEFAULT 0,
  `numero_tutor` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alumnos`
--

INSERT INTO `alumnos` (`matricula`, `nombre`, `apellidos`, `turno`, `especialidad`, `grupo`, `generacion`, `numero_incidencias`, `numero_tutor`) VALUES
(21321060170441, 'Jose Manuel', 'Morales Salinas', ' Vespertino', 'Programacion', 'A', '2022', 1, '2481983423'),
(22321060170324, 'Alma', 'Paramo Hernandez', 'Matutino', 'Laboratorio Clinico', 'B', '2023', 0, '1234567876'),
(22321060170349, 'Uriel Israel ', 'Jimenez Juarez', ' Vespertino', 'Programacion', 'A', '2022', 0, '2486876459'),
(22321060170356, 'Gustavo André', 'Parra Morales', ' Vespertino', 'Programacion', 'A', '2022', 0, '2481165467'),
(22321060170364, 'Ricardo', 'Torres Medel', ' Vespertino', 'Programacion', 'A', '2022', 0, '2483678210'),
(22321060170393, 'Sheridan Odette', 'Zamora Merlo', ' Vespertino', 'Programacion', 'A', '2022', 0, '2489456787'),
(22321060170460, 'Pedro', 'Hernandez Nuñez', 'Matutino', 'Programacion', 'B', '2021', 0, '1234452345'),
(22321060170463, 'Gabriel', 'Fierro Montes', ' Vespertino', 'Mecanica Industrial', 'A', '2022', 0, '2481258136'),
(22321060170489, 'Juan', 'Sanchez Perez', 'Matutino', 'Soporte y Mantenimiento', 'A', '2021', 0, '8765432234');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `incidencias`
--

CREATE TABLE `incidencias` (
  `id_incidencia` int(11) NOT NULL,
  `matricula` bigint(20) DEFAULT NULL,
  `fecha` date NOT NULL,
  `descripcion` text NOT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `incidencias`
--

INSERT INTO `incidencias` (`id_incidencia`, `matricula`, `fecha`, `descripcion`, `observaciones`) VALUES
(66, 21321060170441, '1111-12-12', '1111111111111111', '1111111111111111');

--
-- Disparadores `incidencias`
--
DELIMITER $$
CREATE TRIGGER `incrementar_incidencias` AFTER INSERT ON `incidencias` FOR EACH ROW BEGIN
    UPDATE Alumnos
    SET numero_incidencias = numero_incidencias + 1
    WHERE matricula = NEW.matricula;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nombre_usuario` varchar(100) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `email`, `password`, `nombre_usuario`, `fecha_registro`) VALUES
(1, 'sheridan.merlo@gmail.com', 'lop', 'Sheridan', '2024-11-24 03:44:12');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  ADD PRIMARY KEY (`matricula`);

--
-- Indices de la tabla `incidencias`
--
ALTER TABLE `incidencias`
  ADD PRIMARY KEY (`id_incidencia`),
  ADD KEY `matricula` (`matricula`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `incidencias`
--
ALTER TABLE `incidencias`
  MODIFY `id_incidencia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `incidencias`
--
ALTER TABLE `incidencias`
  ADD CONSTRAINT `incidencias_ibfk_1` FOREIGN KEY (`matricula`) REFERENCES `alumnos` (`matricula`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
