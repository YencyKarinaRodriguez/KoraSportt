-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 13-12-2026 a las 23:31:40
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
-- Base de datos: `kora_sport`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`) VALUES
(1, 'Casual'),
(2, 'Running');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `telefono` char(10) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `correo` varchar(150) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `nombre`, `telefono`, `direccion`, `fecha_registro`, `correo`, `password_hash`) VALUES
(1, 'Karina', '1111222222', '67A', '2026-11-06 03:38:46', NULL, NULL),
(2, 'yency RODRIGUEZ', '1234456787', 'cr 2 #6-20', '2026-11-06 03:39:22', NULL, NULL),
(4, 'Yency Quiñonez', '3134692681', 'CR 6 # 39 - 64', '2026-11-07 04:55:33', 'quinonezyency860@gmail.com', '$2y$10$dwNEbKPZJf7EsiJwZ4FK8Ox4V/wyDTBqX1GqdkS7nbBW01XqQ5sJC'),
(6, 'ANA MENDEZ', '9098765434', 'CR 6 # 39 - 64', '2026-11-07 06:39:38', 'sincorreo@gmail.com', '$2y$10$Cjtjz.3/kc2Cz2iPVUy.meNJM.38bGNDpkGn92W9rhaeV9S6lApve'),
(8, 'KARINA QUIÑONEZ', '3234556789', 'CR 6 # 39 - 64', '2026-11-07 07:19:37', 'sincorreo1@gmail.com', '$2y$10$Cy9OUvna3jPCNw0YR9D38.PxFvGwMd2K.wsNf5bFIt1CS7FeVD.DO'),
(10, 'camila', '4563245676', 'cr 2 #6-20', '2026-12-13 03:02:39', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_pedidos`
--

CREATE TABLE `detalle_pedidos` (
  `id` int(11) NOT NULL,
  `pedido_id` int(11) NOT NULL,
  `inventario_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_pedidos`
--

INSERT INTO `detalle_pedidos` (`id`, `pedido_id`, `inventario_id`, `cantidad`, `precio_unitario`, `subtotal`) VALUES
(1, 1, 29, 1, 120000.00, 120000.00),
(2, 2, 27, 2, 130000.00, 260000.00),
(3, 3, 2, 1, 120000.00, 120000.00),
(4, 3, 1, 2, 120000.00, 240000.00),
(5, 4, 33, 1, 120000.00, 120000.00),
(6, 4, 29, 1, 120000.00, 120000.00),
(7, 5, 33, 1, 120000.00, 120000.00),
(8, 6, 33, 1, 120000.00, 120000.00),
(9, 7, 33, 1, 120000.00, 120000.00),
(10, 8, 1, 1, 120000.00, 120000.00),
(11, 9, 40, 1, 130000.00, 130000.00),
(12, 10, 40, 1, 130000.00, 130000.00),
(13, 10, 48, 1, 130000.00, 130000.00),
(14, 11, 44, 1, 120000.00, 120000.00),
(15, 12, 45, 1, 120000.00, 120000.00),
(16, 13, 49, 1, 140000.00, 140000.00),
(17, 13, 33, 1, 130000.00, 130000.00),
(18, 14, 48, 1, 130000.00, 130000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_ventas`
--

CREATE TABLE `detalle_ventas` (
  `id` int(11) NOT NULL,
  `venta_id` int(11) NOT NULL,
  `inventario_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_ventas`
--

INSERT INTO `detalle_ventas` (`id`, `venta_id`, `inventario_id`, `cantidad`, `precio_unitario`, `subtotal`) VALUES
(1, 1, 27, 2, 130000.00, 260000.00),
(2, 2, 2, 1, 120000.00, 120000.00),
(3, 2, 1, 2, 120000.00, 240000.00),
(5, 3, 33, 1, 120000.00, 120000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventario`
--

CREATE TABLE `inventario` (
  `id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `talla_id` int(11) NOT NULL,
  `cantidad_disponible` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `inventario`
--

INSERT INTO `inventario` (`id`, `producto_id`, `talla_id`, `cantidad_disponible`) VALUES
(1, 1, 1, 1),
(2, 1, 2, 1),
(3, 4, 3, 3),
(4, 6, 3, 1),
(5, 6, 5, 0),
(27, 11, 2, 0),
(29, 12, 5, 2),
(30, 12, 30, 1),
(33, 13, 33, 2),
(37, 14, 37, 2),
(38, 15, 38, 1),
(39, 15, 39, 1),
(40, 16, 37, 4),
(42, 17, 42, 4),
(44, 18, 42, 2),
(45, 20, 37, 3),
(46, 20, 46, 2),
(48, 13, 46, 2),
(49, 21, 37, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `cliente_id` int(11) NOT NULL,
  `direccion_entrega` varchar(200) DEFAULT NULL,
  `ciudad_entrega` varchar(100) DEFAULT NULL,
  `metodo_pago` varchar(50) DEFAULT NULL,
  `fecha_pedido` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('pendiente','en_preparacion','enviado','entregado','cancelado') NOT NULL DEFAULT 'pendiente',
  `total` decimal(12,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `cliente_id`, `direccion_entrega`, `ciudad_entrega`, `metodo_pago`, `fecha_pedido`, `estado`, `total`) VALUES
(1, 1, NULL, NULL, NULL, '2026-11-06 03:47:15', 'pendiente', 120000.00),
(2, 2, NULL, NULL, NULL, '2026-11-06 03:47:40', 'entregado', 260000.00),
(3, 1, NULL, NULL, NULL, '2026-11-06 03:48:37', 'entregado', 360000.00),
(4, 4, NULL, NULL, NULL, '2026-11-07 10:55:57', 'cancelado', 240000.00),
(5, 4, NULL, NULL, NULL, '2026-11-07 10:56:29', 'cancelado', 120000.00),
(6, 4, 'CR 6 # 39 - 64 BR RESTREPO', NULL, NULL, '2026-11-07 11:10:41', 'entregado', 120000.00),
(7, 4, 'CR 6 # 39 - 64 BR RESTREPO', 'bogota', 'Bancolombia', '2026-11-07 11:19:11', 'cancelado', 120000.00),
(8, 4, 'CR 6 # 39 - 64', 'Ibague', 'Contraentrega', '2026-11-07 11:21:18', 'cancelado', 120000.00),
(9, 4, NULL, NULL, NULL, '2026-11-07 06:35:14', 'cancelado', 130000.00),
(10, 1, NULL, NULL, NULL, '2026-11-07 07:11:36', 'pendiente', 260000.00),
(11, 8, 'CR 6 # 39 - 64 BR RESTREPO', 'cucuta', 'Nequi', '2026-11-07 13:23:26', 'pendiente', 120000.00),
(12, 8, 'CR 6 # 39 - 64', 'ibague', 'Contraentrega', '2026-11-07 13:25:45', 'enviado', 120000.00),
(13, 6, NULL, NULL, NULL, '2026-12-13 03:06:21', 'en_preparacion', 270000.00),
(14, 8, 'CR 6 # 39 - 64', 'Ibagué, Tolima', 'Contraentrega', '2026-12-13 21:03:57', 'pendiente', 130000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `referencia` varchar(50) NOT NULL,
  `categoria_id` int(11) NOT NULL,
  `genero` enum('dama','caballero') NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio_compra` decimal(12,2) NOT NULL,
  `precio_venta` decimal(12,2) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `referencia`, `categoria_id`, `genero`, `descripcion`, `precio_compra`, `precio_venta`, `activo`, `fecha_creacion`) VALUES
(1, 'prueba', '01', 1, 'dama', 'zapato blanco prueba', 100000.00, 120000.00, 0, '2026-11-06 02:57:30'),
(4, 'Zapatos', '02', 2, 'caballero', 'preba', 120000.00, 130000.00, 0, '2026-11-06 03:00:56'),
(6, 'Zapatos', '33', 1, 'caballero', 'nghndgt', 10000000.00, 12000000.00, 0, '2026-11-06 03:12:25'),
(11, 'Zapatos', '44', 2, 'caballero', '', 120000.00, 130000.00, 0, '2026-11-06 03:34:14'),
(12, 'puma', '432', 1, 'dama', '', 100000.00, 120000.00, 0, '2026-11-06 03:36:14'),
(13, 'Puma rosa', 'LEGO', 1, 'dama', 'PUMA ROSA EDICION LEGO', 100000.00, 130000.00, 1, '2026-11-07 00:43:50'),
(14, 'ADIDAS', 'TRICOLOR', 2, 'caballero', 'Adidas tricolor', 100000.00, 120000.00, 0, '2026-11-07 06:11:57'),
(15, 'AIR MAX', 'GR', 1, 'caballero', '', 100000.00, 120000.00, 0, '2026-11-07 06:17:41'),
(16, 'AIR MAX', 'GRIS', 1, 'caballero', '', 100.00, 130.00, 1, '2026-11-07 06:26:11'),
(17, 'ADIDAS', 'BAB BUNNY', 1, 'dama', '', 100000.00, 120000.00, 0, '2026-11-07 06:37:04'),
(18, 'NIKE', 'PLATEADA', 1, 'dama', '', 100000.00, 120000.00, 1, '2026-11-07 06:43:03'),
(20, 'ADIDAS', 'COLOMBIA', 2, 'caballero', '', 100000.00, 120000.00, 0, '2026-11-07 07:07:58'),
(21, 'AIR MAX', '11', 1, 'caballero', '', 100000.00, 140000.00, 1, '2026-12-13 02:53:22');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto_imagenes`
--

CREATE TABLE `producto_imagenes` (
  `id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `nombre_archivo` varchar(255) NOT NULL,
  `ruta` varchar(500) NOT NULL,
  `orden` tinyint(4) NOT NULL DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `producto_imagenes`
--

INSERT INTO `producto_imagenes` (`id`, `producto_id`, `nombre_archivo`, `ruta`, `orden`, `fecha_creacion`) VALUES
(3, 14, '5b041e8d174a6d1938195a17247068c0.jpg', '../uploads/productos/5b041e8d174a6d1938195a17247068c0.jpg', 1, '2026-11-07 06:11:58'),
(4, 14, '9c30a2e9f8426fc1262dad00a7207581.jpg', '../uploads/productos/9c30a2e9f8426fc1262dad00a7207581.jpg', 2, '2026-11-07 06:11:58'),
(5, 14, 'c893846dc25c1ee0a449194778e41928.jpg', '../uploads/productos/c893846dc25c1ee0a449194778e41928.jpg', 3, '2026-11-07 06:11:58'),
(6, 15, '022173d5cd7f6ef27a8316bcdb10ad06.jpg', '../uploads/productos/022173d5cd7f6ef27a8316bcdb10ad06.jpg', 1, '2026-11-07 06:17:42'),
(7, 15, 'a1c58c3d789c57c3bc4b5cd15dd22aa2.jpg', '../uploads/productos/a1c58c3d789c57c3bc4b5cd15dd22aa2.jpg', 2, '2026-11-07 06:17:42'),
(8, 15, '1fd83f939287455f55ea76f4c7510e8b.jpg', '../uploads/productos/1fd83f939287455f55ea76f4c7510e8b.jpg', 3, '2026-11-07 06:17:42'),
(12, 17, '9f72f533caaf1ad406a593434fa7b14e.jpg', '../uploads/productos/9f72f533caaf1ad406a593434fa7b14e.jpg', 1, '2026-11-07 06:37:04'),
(13, 17, '508000248cdf698e7441bc4d2eaa6354.jpg', '../uploads/productos/508000248cdf698e7441bc4d2eaa6354.jpg', 2, '2026-11-07 06:37:04'),
(14, 17, '285496a7d08fbe5f32399b91c11dc5f9.jpg', '../uploads/productos/285496a7d08fbe5f32399b91c11dc5f9.jpg', 3, '2026-11-07 06:37:04'),
(18, 20, '8a4e3a7b7796fbe2420cc74d3f07a432.jpg', '../uploads/productos/8a4e3a7b7796fbe2420cc74d3f07a432.jpg', 1, '2026-11-07 07:07:58'),
(19, 20, 'cadc989e6272565753b60b410ca8549b.jpg', '../uploads/productos/cadc989e6272565753b60b410ca8549b.jpg', 2, '2026-11-07 07:07:58'),
(20, 20, 'aa8652aa06bfe6f27492db583fb78dc3.jpg', '../uploads/productos/aa8652aa06bfe6f27492db583fb78dc3.jpg', 3, '2026-11-07 07:07:58'),
(32, 21, 'e980a8730b1534a3b41e0ee152e36b2e.jpg', '../uploads/productos/e980a8730b1534a3b41e0ee152e36b2e.jpg', 1, '2026-12-13 20:29:17'),
(33, 21, '2f22f2329bf7e7a857c9d1eab62ac2ac.jpg', '../uploads/productos/2f22f2329bf7e7a857c9d1eab62ac2ac.jpg', 2, '2026-12-13 20:29:17'),
(34, 21, '3d19e892e279d15d8dc84cc74de4efcb.jpg', '../uploads/productos/3d19e892e279d15d8dc84cc74de4efcb.jpg', 3, '2026-12-13 20:29:17'),
(35, 18, 'e1e38c8f70b3451b82f285c13ee12570.jpg', '../uploads/productos/e1e38c8f70b3451b82f285c13ee12570.jpg', 1, '2026-12-13 20:29:48'),
(36, 18, '8c384280dd9992120dc35e98b454adfb.jpg', '../uploads/productos/8c384280dd9992120dc35e98b454adfb.jpg', 2, '2026-12-13 20:29:48'),
(37, 18, 'c4880dd1749ae2fd1247f3bcc829e99d.jpg', '../uploads/productos/c4880dd1749ae2fd1247f3bcc829e99d.jpg', 3, '2026-12-13 20:29:48'),
(38, 16, '182d015db4ad48b0d2f236d911cd5da8.jpg', '../uploads/productos/182d015db4ad48b0d2f236d911cd5da8.jpg', 1, '2026-12-13 20:30:08'),
(39, 16, 'ce55e65f7f22420b735df6d0b7b54b42.jpg', '../uploads/productos/ce55e65f7f22420b735df6d0b7b54b42.jpg', 2, '2026-12-13 20:30:08'),
(40, 16, '0e09fc21ef3f33f1a10d4f12131dc48d.jpg', '../uploads/productos/0e09fc21ef3f33f1a10d4f12131dc48d.jpg', 3, '2026-12-13 20:30:08'),
(41, 13, '670053e55f218bc8d144a24acb48b48a.jpg', '../uploads/productos/670053e55f218bc8d144a24acb48b48a.jpg', 1, '2026-12-13 20:30:23'),
(42, 13, '001b37d2fd96fa80376d6aa5713b0734.jpg', '../uploads/productos/001b37d2fd96fa80376d6aa5713b0734.jpg', 2, '2026-12-13 20:30:23');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tallas`
--

CREATE TABLE `tallas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tallas`
--

INSERT INTO `tallas` (`id`, `nombre`) VALUES
(1, '35'),
(3, '35EUR'),
(5, '36'),
(2, '38'),
(42, '38EUR'),
(30, '39'),
(33, '39EUR'),
(46, '40EUR'),
(37, '41EUR'),
(38, '42EUR'),
(39, '43EUR');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` int(11) NOT NULL,
  `pedido_id` int(11) DEFAULT NULL,
  `cliente_id` int(11) NOT NULL,
  `fecha_venta` timestamp NOT NULL DEFAULT current_timestamp(),
  `total` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id`, `pedido_id`, `cliente_id`, `fecha_venta`, `total`) VALUES
(1, 2, 2, '2026-11-06 03:59:21', 260000.00),
(2, 3, 1, '2026-11-07 01:38:22', 360000.00),
(3, 6, 4, '2026-11-07 07:13:33', 120000.00);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- Indices de la tabla `detalle_pedidos`
--
ALTER TABLE `detalle_pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pedido_id` (`pedido_id`),
  ADD KEY `inventario_id` (`inventario_id`);

--
-- Indices de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `venta_id` (`venta_id`),
  ADD KEY `inventario_id` (`inventario_id`);

--
-- Indices de la tabla `inventario`
--
ALTER TABLE `inventario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `producto_id` (`producto_id`,`talla_id`),
  ADD KEY `talla_id` (`talla_id`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cliente_id` (`cliente_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `referencia` (`referencia`),
  ADD KEY `categoria_id` (`categoria_id`);

--
-- Indices de la tabla `producto_imagenes`
--
ALTER TABLE `producto_imagenes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_producto_imagen` (`producto_id`);

--
-- Indices de la tabla `tallas`
--
ALTER TABLE `tallas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pedido_id` (`pedido_id`),
  ADD KEY `cliente_id` (`cliente_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `detalle_pedidos`
--
ALTER TABLE `detalle_pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `inventario`
--
ALTER TABLE `inventario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `producto_imagenes`
--
ALTER TABLE `producto_imagenes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT de la tabla `tallas`
--
ALTER TABLE `tallas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle_pedidos`
--
ALTER TABLE `detalle_pedidos`
  ADD CONSTRAINT `detalle_pedidos_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`),
  ADD CONSTRAINT `detalle_pedidos_ibfk_2` FOREIGN KEY (`inventario_id`) REFERENCES `inventario` (`id`);

--
-- Filtros para la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD CONSTRAINT `detalle_ventas_ibfk_1` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`),
  ADD CONSTRAINT `detalle_ventas_ibfk_2` FOREIGN KEY (`inventario_id`) REFERENCES `inventario` (`id`);

--
-- Filtros para la tabla `inventario`
--
ALTER TABLE `inventario`
  ADD CONSTRAINT `inventario_ibfk_1` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`),
  ADD CONSTRAINT `inventario_ibfk_2` FOREIGN KEY (`talla_id`) REFERENCES `tallas` (`id`);

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`);

--
-- Filtros para la tabla `producto_imagenes`
--
ALTER TABLE `producto_imagenes`
  ADD CONSTRAINT `fk_producto_imagen` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`),
  ADD CONSTRAINT `ventas_ibfk_2` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
