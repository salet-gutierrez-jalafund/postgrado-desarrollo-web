DROP DATABASE IF EXISTS dbunivalle;
CREATE DATABASE dbunivalle CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dbunivalle;

CREATE TABLE `productos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(30) NOT NULL,
  `descripcion` text NOT NULL,
  `precio` float NOT NULL,
  `cantidad` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_spanish_ci;

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `precio`, `cantidad`) VALUES
(1, 'Papel', 'Papel Bon Tamanio Oficio', 35, 100),
(2, 'cuadernos', 'Cuadernos de 100 Hojas tamanio Carta', 15, 200);