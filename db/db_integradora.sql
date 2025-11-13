-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 09, 2025 at 07:02 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_integradora`
--

-- --------------------------------------------------------

--
-- Table structure for table `clientes`
--

CREATE TABLE `clientes` (
  `id_cl` int(11) NOT NULL,
  `nombre_cl` varchar(50) DEFAULT NULL,
  `correo_cl` varchar(25) DEFAULT NULL,
  `contrasena_cl` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `clientes`
--

INSERT INTO `clientes` (`id_cl`, `nombre_cl`, `correo_cl`, `contrasena_cl`) VALUES
(1, 'Fernanda Moreno', 'fer.moon@gmail.com', '12345');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cl`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cl` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


-- Tabla para eventos
CREATE TABLE `eventos` (
  `id_evento` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_evento` varchar(100) NOT NULL,
  `tipo_evento` varchar(20) NOT NULL, -- '00A00A0A' o '11B11B1B'
  `fecha_evento` date NOT NULL,
  `num_asistentes` int(11) DEFAULT 0,
  `id_cliente` int(11) DEFAULT NULL,
  `fecha_creacion` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_evento`),
  FOREIGN KEY (`id_cliente`) REFERENCES `clientes`(`id_cl`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- Datos de ejemplo para probar
INSERT INTO `eventos` (`nombre_evento`, `tipo_evento`, `fecha_evento`, `num_asistentes`, `id_cliente`) VALUES
('Conferencia Tech 2025', '00A00A0A', '2025-10-15', 45, 1),
('Workshop Marketing', '11B11B1B', '2025-10-20', 32, 1),
('Seminario Negocios', '00A00A0A', '2025-10-25', 58, 1),
('Taller Innovación', '11B11B1B', '2025-11-01', 41, 1),
('Expo Tecnología', '00A00A0A', '2025-11-05', 36, 1);
