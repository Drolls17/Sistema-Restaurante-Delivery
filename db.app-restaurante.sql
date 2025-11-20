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


-- Volcando estructura de base de datos para db.app-restaurante
CREATE DATABASE IF NOT EXISTS `db.app-restaurante` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db.app-restaurante`;

-- Volcando estructura para tabla db.app-restaurante.cliente
CREATE TABLE IF NOT EXISTS `cliente` (
  `id_cliente` int NOT NULL AUTO_INCREMENT,
  `nombre_cliente` varchar(20) DEFAULT NULL,
  `dni` char(8) NOT NULL,
  `telefono_cliente` char(9) DEFAULT NULL,
  PRIMARY KEY (`id_cliente`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla db.app-restaurante.cliente: ~0 rows (aproximadamente)
INSERT INTO `cliente` (`id_cliente`, `nombre_cliente`, `dni`, `telefono_cliente`) VALUES
	(1, 'Jose fonseca', '69496499', '984849849'),
	(2, 'Jose fonseca', '69496499', '984849849'),
	(3, 'Jose fonseca', '69496499', '984849849'),
	(4, 'Jose fonseca', '69496499', '984849849'),
	(5, 'Jose fonseca', '69496499', '984849849'),
	(6, 'Jose fonseca', '69496499', '984849849'),
	(7, 'Jose fonseca', '69496499', '984849849'),
	(8, 'Jose fonseca', '69496499', '984849849'),
	(9, 'Jose fonseca', '69496499', '984849849'),
	(10, 'Jose fonseca', '69496499', '984849849'),
	(11, 'Jose fonseca', '69496499', '984849849'),
	(12, 'Jose fonseca', '69496499', '984849849'),
	(13, 'Jose fonseca', '69496499', '984849849'),
	(14, 'Jose fonseca', '69496499', '984849849'),
	(15, 'Jose fonseca', '69496499', '984849849'),
	(16, 'Jose fonseca', '69496499', '984849849'),
	(17, 'Jose fonseca', '69496499', '984849849'),
	(18, 'Jose fonseca', '69496499', '984849849'),
	(19, 'Jose fonseca', '69496499', '984849849'),
	(20, 'Jose fonseca', '69496499', '984849849'),
	(21, 'Jose fonseca', '69496499', '984849849'),
	(22, 'paco', '64546544', '469464694'),
	(23, 'paco', '64546544', '469464694'),
	(24, 'paco', '64546544', '469464694'),
	(25, 'paco', '64546544', '469464694'),
	(26, 'teodor', '89498494', '694964949'),
	(27, 'paco', '', ''),
	(28, 'paco', '', ''),
	(29, 'paco', '', ''),
	(30, 'paco', '', ''),
	(31, 'paco', '51464964', '849649119'),
	(32, 'paco', '51464964', '849649119'),
	(33, 'criss', '21651616', '165116161');

-- Volcando estructura para tabla db.app-restaurante.combo
CREATE TABLE IF NOT EXISTS `combo` (
  `id_combo` int NOT NULL AUTO_INCREMENT,
  `nombre_combo` varchar(20) DEFAULT NULL,
  `descripcion_combo` varchar(20) DEFAULT NULL,
  `precio_combo` decimal(10,2) DEFAULT NULL,
  `estado` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`id_combo`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla db.app-restaurante.combo: ~0 rows (aproximadamente)
INSERT INTO `combo` (`id_combo`, `nombre_combo`, `descripcion_combo`, `precio_combo`, `estado`) VALUES
	(1, 'Combo amazónico', 'Que le vamos a hacer', 30.50, 1);

-- Volcando estructura para tabla db.app-restaurante.detalle_combo
CREATE TABLE IF NOT EXISTS `detalle_combo` (
  `cantidad` int DEFAULT NULL,
  `precio_unitario` decimal(10,2) DEFAULT NULL,
  `id_combo` int NOT NULL,
  `id_pedidos` int NOT NULL,
  PRIMARY KEY (`id_combo`,`id_pedidos`),
  KEY `id_pedidos` (`id_pedidos`),
  CONSTRAINT `detalle_combo_ibfk_1` FOREIGN KEY (`id_combo`) REFERENCES `combo` (`id_combo`),
  CONSTRAINT `detalle_combo_ibfk_2` FOREIGN KEY (`id_pedidos`) REFERENCES `pedido` (`id_pedidos`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla db.app-restaurante.detalle_combo: ~0 rows (aproximadamente)

-- Volcando estructura para tabla db.app-restaurante.detalle_pedido
CREATE TABLE IF NOT EXISTS `detalle_pedido` (
  `cantidad` int DEFAULT NULL,
  `precio_unitario` int DEFAULT NULL,
  `id_producto` int NOT NULL,
  `id_pedidos` int NOT NULL,
  PRIMARY KEY (`id_producto`,`id_pedidos`),
  KEY `id_pedidos` (`id_pedidos`),
  CONSTRAINT `detalle_pedido_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id_producto`),
  CONSTRAINT `detalle_pedido_ibfk_2` FOREIGN KEY (`id_pedidos`) REFERENCES `pedido` (`id_pedidos`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla db.app-restaurante.detalle_pedido: ~0 rows (aproximadamente)
INSERT INTO `detalle_pedido` (`cantidad`, `precio_unitario`, `id_producto`, `id_pedidos`) VALUES
	(1, 6, 2, 5),
	(1, 6, 2, 7),
	(2, 6, 2, 8);

-- Volcando estructura para tabla db.app-restaurante.empleado
CREATE TABLE IF NOT EXISTS `empleado` (
  `id_empleado` int NOT NULL AUTO_INCREMENT,
  `nombre_empleado` varchar(20) DEFAULT NULL,
  `apellido_paterno_empleado` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `apellido_materno_empleado` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `dni_empleado` char(8) NOT NULL,
  `telefono_empleado` char(9) DEFAULT NULL,
  `nombre_usuario` varchar(20) NOT NULL,
  `id_rol` int DEFAULT NULL,
  `clave` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `fecha_ingreso` date DEFAULT NULL,
  PRIMARY KEY (`id_empleado`),
  KEY `id_rol` (`id_rol`),
  CONSTRAINT `empleado_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `rol` (`id_rol`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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

-- Volcando estructura para tabla db.app-restaurante.mesa
CREATE TABLE IF NOT EXISTS `mesa` (
  `id_mesa` int NOT NULL AUTO_INCREMENT,
  `numero_mesa` int DEFAULT NULL,
  `estado` int DEFAULT '1',
  PRIMARY KEY (`id_mesa`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla db.app-restaurante.mesa: ~0 rows (aproximadamente)
INSERT INTO `mesa` (`id_mesa`, `numero_mesa`, `estado`) VALUES
	(1, 1, 1),
	(2, 2, 1),
	(3, 3, 1),
	(4, 4, 1),
	(5, 5, 1),
	(6, 6, 1);

-- Volcando estructura para tabla db.app-restaurante.metodo_pago
CREATE TABLE IF NOT EXISTS `metodo_pago` (
  `id_metodo_pago` int NOT NULL AUTO_INCREMENT,
  `descripcion_metodo_pago` varchar(20) DEFAULT NULL,
  `referencia` varchar(255) DEFAULT NULL,
  `estado` bit(1) DEFAULT NULL,
  PRIMARY KEY (`id_metodo_pago`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla db.app-restaurante.metodo_pago: ~4 rows (aproximadamente)
INSERT INTO `metodo_pago` (`id_metodo_pago`, `descripcion_metodo_pago`, `referencia`, `estado`) VALUES
	(1, 'Yape/Plin', 'bi bi-phone-fill text-primary', b'1'),
	(2, 'Efectivo', 'bi bi-cash-stack', b'1');

-- Volcando estructura para tabla db.app-restaurante.pedido
CREATE TABLE IF NOT EXISTS `pedido` (
  `id_pedidos` int NOT NULL AUTO_INCREMENT,
  `fecha_hora` datetime DEFAULT NULL,
  `direccion_envio` varchar(50) DEFAULT NULL,
  `id_metodo_pago` int DEFAULT NULL,
  `id_tipo_pedido` int DEFAULT NULL,
  `id_mesa` int DEFAULT NULL,
  `id_cliente` int DEFAULT NULL,
  `id_empleado` int DEFAULT NULL,
  PRIMARY KEY (`id_pedidos`),
  KEY `id_metodo_pago` (`id_metodo_pago`),
  KEY `id_tipo_pedido` (`id_tipo_pedido`),
  KEY `id_mesa` (`id_mesa`),
  KEY `id_cliente` (`id_cliente`),
  KEY `id_empleado` (`id_empleado`),
  CONSTRAINT `pedido_ibfk_1` FOREIGN KEY (`id_metodo_pago`) REFERENCES `metodo_pago` (`id_metodo_pago`),
  CONSTRAINT `pedido_ibfk_2` FOREIGN KEY (`id_tipo_pedido`) REFERENCES `tipo_pedido` (`id_tipo_pedido`),
  CONSTRAINT `pedido_ibfk_3` FOREIGN KEY (`id_mesa`) REFERENCES `mesa` (`id_mesa`),
  CONSTRAINT `pedido_ibfk_4` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`),
  CONSTRAINT `pedido_ibfk_5` FOREIGN KEY (`id_empleado`) REFERENCES `empleado` (`id_empleado`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla db.app-restaurante.pedido: ~0 rows (aproximadamente)
INSERT INTO `pedido` (`id_pedidos`, `fecha_hora`, `direccion_envio`, `id_metodo_pago`, `id_tipo_pedido`, `id_mesa`, `id_cliente`, `id_empleado`) VALUES
	(1, '2025-11-19 15:44:09', NULL, 2, 2, 1, 22, NULL),
	(2, '2025-11-19 15:46:18', NULL, 2, 2, 1, 23, NULL),
	(3, '2025-11-19 15:47:34', NULL, 2, 2, 1, 24, NULL),
	(4, '2025-11-19 15:54:55', NULL, 2, 2, 1, 25, NULL),
	(5, '2025-11-19 16:16:49', NULL, 1, 2, 2, 26, NULL),
	(6, '2025-11-19 21:56:00', 'psj. miami', 1, 1, NULL, 31, 10),
	(7, '2025-11-19 21:57:00', 'psj. miami', 1, 1, NULL, 32, 10),
	(8, '2025-11-19 22:03:00', 'av quiñones', 2, 1, NULL, 33, 10);

-- Volcando estructura para tabla db.app-restaurante.producto
CREATE TABLE IF NOT EXISTS `producto` (
  `id_producto` int NOT NULL AUTO_INCREMENT,
  `nombre_producto` varchar(20) DEFAULT NULL,
  `descripcion_producto` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `precio_producto` decimal(10,2) DEFAULT NULL,
  `estado` int DEFAULT NULL,
  `image_producto` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `id_tipo_producto` int DEFAULT NULL,
  PRIMARY KEY (`id_producto`),
  KEY `id_tipo_producto` (`id_tipo_producto`),
  CONSTRAINT `producto_ibfk_1` FOREIGN KEY (`id_tipo_producto`) REFERENCES `tipo_producto` (`id_tipo_producto`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla db.app-restaurante.producto: ~4 rows (aproximadamente)
INSERT INTO `producto` (`id_producto`, `nombre_producto`, `descripcion_producto`, `precio_producto`, `estado`, `image_producto`, `id_tipo_producto`) VALUES
	(1, 'Juane especial', 'Clásico juane loretano con aceituna y huevo', 10.50, 1, 'https://tse1.mm.bing.net/th/id/OIP.aXPuLP-ThEB9Vu-_XFob1AHaEE?cb=ucfimgc2&rs=1&pid=ImgDetMain&o=7&rm=3', 1),
	(2, 'Tacacho con cecina', 'Un clásico, puedes encontrar similares en la calle', 5.60, 1, 'https://guruexplorers.com/wp-content/uploads/2022/03/gdgdddd-min.png', 1),
	(3, 'Ceviche peruano', 'cebiche clásico peruano con trozos de pescado, cebolla y jugo de limón', 11.50, 0, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR4v9CrdGVBHbxzNczT7Tduy1fx0cyCgF2qiA&s', 1),
	(4, 'Gaseosa Coca Cola', 'Para tomar y acelerar la diabetes', 5.50, 0, 'https://cdn.pixabay.com/photo/2014/09/26/19/51/drink-462776_1280.jpg', 3);

-- Volcando estructura para tabla db.app-restaurante.producto_combo
CREATE TABLE IF NOT EXISTS `producto_combo` (
  `cantidad` int DEFAULT NULL,
  `id_producto` int NOT NULL,
  `id_combo` int NOT NULL,
  PRIMARY KEY (`id_producto`,`id_combo`),
  KEY `id_combo` (`id_combo`),
  CONSTRAINT `producto_combo_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id_producto`),
  CONSTRAINT `producto_combo_ibfk_2` FOREIGN KEY (`id_combo`) REFERENCES `combo` (`id_combo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla db.app-restaurante.producto_combo: ~2 rows (aproximadamente)
INSERT INTO `producto_combo` (`cantidad`, `id_producto`, `id_combo`) VALUES
	(3, 1, 1),
	(2, 2, 1);

-- Volcando estructura para tabla db.app-restaurante.rol
CREATE TABLE IF NOT EXISTS `rol` (
  `id_rol` int NOT NULL AUTO_INCREMENT,
  `nombre_rol` varchar(20) DEFAULT NULL,
  `descripcion_rol` varchar(20) DEFAULT NULL,
  `estado` int DEFAULT NULL,
  PRIMARY KEY (`id_rol`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla db.app-restaurante.rol: ~2 rows (aproximadamente)
INSERT INTO `rol` (`id_rol`, `nombre_rol`, `descripcion_rol`, `estado`) VALUES
	(1, 'Administrador', 'Control del sistema', 1),
	(2, 'Trabajador', 'Mesero', 1);

-- Volcando estructura para tabla db.app-restaurante.tipo_pedido
CREATE TABLE IF NOT EXISTS `tipo_pedido` (
  `id_tipo_pedido` int NOT NULL AUTO_INCREMENT,
  `descripcion_tipo_pedido` varchar(20) DEFAULT NULL,
  `estado` bit(1) DEFAULT NULL,
  `referencia` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_tipo_pedido`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla db.app-restaurante.tipo_pedido: ~2 rows (aproximadamente)
INSERT INTO `tipo_pedido` (`id_tipo_pedido`, `descripcion_tipo_pedido`, `estado`, `referencia`) VALUES
	(1, 'Delivery/Entrega', b'1', 'bi bi-truck fs-5'),
	(2, 'Consumo local', b'1', 'bi bi-table');

-- Volcando estructura para tabla db.app-restaurante.tipo_producto
CREATE TABLE IF NOT EXISTS `tipo_producto` (
  `id_tipo_producto` int NOT NULL AUTO_INCREMENT,
  `referencia` varchar(200) NOT NULL DEFAULT '0',
  `nombre_tipo_producto` varchar(20) DEFAULT NULL,
  `descripcion_tipo_producto` varchar(70) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `estado` int DEFAULT NULL,
  PRIMARY KEY (`id_tipo_producto`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla db.app-restaurante.tipo_producto: ~4 rows (aproximadamente)
INSERT INTO `tipo_producto` (`id_tipo_producto`, `referencia`, `nombre_tipo_producto`, `descripcion_tipo_producto`, `estado`) VALUES
	(1, 'https://cdn.pixabay.com/photo/2017/03/23/19/57/asparagus-2169305_1280.jpg', 'Platillos', 'Para comer', 0),
	(2, 'https://cdn.pixabay.com/photo/2016/11/29/09/00/doughnuts-1868573_1280.jpg', 'Postres', 'Rico, apetitoso y con muchas calorías', 1),
	(3, 'https://cdn.pixabay.com/photo/2016/03/27/21/57/art-1284427_1280.jpg', 'Bebidas', 'Saludable, natural y bajo en azucares', 1),
	(4, 'https://cdn.pixabay.com/photo/2016/11/16/18/56/accompaniment-1829678_1280.jpg', 'Acompañamientos', 'Que será esto', 1);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
