-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         8.4.6 - MySQL Community Server - GPL
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.11.0.7065
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Volcando datos para la tabla db.app-restaurante.empleado: ~15 rows (aproximadamente)
INSERT INTO `empleado` (`id_empleado`, `nombre_empleado`, `apellido_paterno_empleado`, `apellido_materno_empleado`, `dni_empleado`, `telefono_empleado`, `nombre_usuario`, `id_rol`, `clave`, `fecha_ingreso`) VALUES
	(1, 'Jose Manuel', 'Espinoza', 'Hernandez', '74413622', '980456321', 'jose-hernandez', 1, 'fijoserpobreytengo2motos', '2025-12-11'),
	(10, 'Dario  Li', 'Cumari', 'Zhao', '73524123', '984632123', 'dario-zhao', 1, '987654321', '2025-11-12'),
	(11, 'Mainor Luis', 'Ramirez', 'Zangama', '74216355', '934215324', 'mainor-luis', 1, 'odioaloszungareños', '2025-11-12'),
	(12, 'Natalan', 'El Zungareño', 'Hernandez', '65432712', '912039473', 'natalan-zungaro', 2, 'tenorio123', '2025-11-16'),
	(13, 'Sebastian Josias', 'Vargas', 'Perez', '76532121', '986437212', 'sebastian-vargas', 2, '123', '2025-11-16'),
	(14, 'Cristian Sebas', 'Tenorio', 'Cumari', '98765473', '665165497', 'criss_tecu', 2, '12345678', '2025-11-19'),
	(15, 'Pepe Di', 'Li', 'Espinoza', '65498231', '555555645', 'manueli', 2, '$2y$12$qrUQSGlte17BaJCkOVXyQOHwUl6m6O21FCiGTOjQaPbBjZlRbIuKe', '2025-11-19'),
	(16, 'Pepe Di', 'Li', 'Espinoza', '65498231', '555555645', 'manueli', 2, '$2y$12$ueFt/pKrTzeT7x6Pz7W43eForoaBgmZ.NRqQUseFIIbDTZVDqmsr2', '2025-11-19'),
	(17, 'Pepe Di', 'Li', 'Espinoza', '65498231', '555555645', 'manueli', 2, '$2y$12$T0j7WaUNHqRtTUsH0Du6xuj8sAS0NSQIC5DLsIy47WDcRqMGVWEnS', '2025-11-19'),
	(18, 'Pepe Di', 'Tenorio', 'Cumari', '96446565', '646546165', 'manue_li', 2, '$2y$12$qe8wqL9tqbqBS07KdP.2vuY3YP5T4ccqURkt8cxkiE9O1f5GalroS', '2025-11-19'),
	(19, 'Pepe Di', 'Tenorio', 'Cumari', '96446565', '646546165', 'manue_li', 2, '$2y$12$c1f1vfmqjMN33hATAGZicO8t.GEz2I3ZMOZCl2UFnz0G6mo7vPSDi', '2025-11-19'),
	(20, 'Dario Alejandro', 'Ramirez', 'Pilco', '98498485', '123456789', 'dario.a', 2, '$2y$12$VPsxA/0N6yB1a2y5lvVbq.JtNgGUQdsaITWeyXlOAz02ElmNhR8We', '2025-11-19'),
	(21, 'paco', 'paquito', 'pacote', '12345678', '999999879', 'paco1', 1, '1234', '2025-11-19'),
	(22, 'dili', 'chao', 'quispe', '65432198', '987654321', 'dili', 1, '$2y$12$WS4SCzGvXA/nmGC7xkYZoud3tRQwg/M1eDbIcA6taoFg3RnsnKfNS', '2025-11-19'),
	(23, 'admin', '', '', '12345678', '', 'admin', 1, '$2y$12$KI7mUdT46j5VKsNMrxk9XuPU7EdWANo3rHhj8Un7vqR6ZiSggivay', '2025-11-19');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
