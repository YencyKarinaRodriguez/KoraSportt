-- =====================================================================
--  KORA SPORT - Script de base de datos (MySQL 5.7+ / MariaDB 10.4+)
-- ---------------------------------------------------------------------
--  Crea la base de datos completa, sus relaciones y datos de demostración.
--  Uso en phpMyAdmin: pestaña "Importar" -> seleccionar este archivo.
--  Uso por consola:   mysql -u root -p < database/kora_sport.sql
--
--  ATENCIÓN: elimina y vuelve a crear la base de datos "kora_sport".
-- =====================================================================

DROP DATABASE IF EXISTS kora_sport;
CREATE DATABASE kora_sport CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kora_sport;

-- ---------------------------------------------------------------------
-- Catálogo
-- ---------------------------------------------------------------------
CREATE TABLE categorias (
    id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre  VARCHAR(80) NOT NULL,
    CONSTRAINT uq_categorias_nombre UNIQUE (nombre)
) ENGINE=InnoDB;

CREATE TABLE productos (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre         VARCHAR(120) NOT NULL,
    referencia     VARCHAR(60)  NOT NULL,
    categoria_id   INT UNSIGNED NOT NULL,
    genero         ENUM('dama', 'caballero') NOT NULL,
    descripcion    TEXT NULL,
    precio_compra  DECIMAL(12, 2) NOT NULL DEFAULT 0,
    precio_venta   DECIMAL(12, 2) NOT NULL DEFAULT 0,
    activo         TINYINT(1) NOT NULL DEFAULT 1,
    fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_productos_referencia UNIQUE (referencia),
    CONSTRAINT fk_productos_categoria FOREIGN KEY (categoria_id) REFERENCES categorias (id)
) ENGINE=InnoDB;

CREATE TABLE producto_imagenes (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    producto_id    INT UNSIGNED NOT NULL,
    nombre_archivo VARCHAR(100) NOT NULL,
    ruta           VARCHAR(255) NOT NULL,
    orden          INT UNSIGNED NOT NULL DEFAULT 1,
    CONSTRAINT fk_imagenes_producto FOREIGN KEY (producto_id) REFERENCES productos (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tallas (
    id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre  VARCHAR(10) NOT NULL,
    CONSTRAINT uq_tallas_nombre UNIQUE (nombre)
) ENGINE=InnoDB;

-- Existencias por producto y talla (HU02)
CREATE TABLE inventario (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    producto_id         INT UNSIGNED NOT NULL,
    talla_id            INT UNSIGNED NOT NULL,
    cantidad_disponible INT UNSIGNED NOT NULL DEFAULT 0,
    CONSTRAINT uq_inventario_producto_talla UNIQUE (producto_id, talla_id),
    CONSTRAINT fk_inventario_producto FOREIGN KEY (producto_id) REFERENCES productos (id),
    CONSTRAINT fk_inventario_talla    FOREIGN KEY (talla_id)    REFERENCES tallas (id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Clientes (HU06). Los creados desde el panel no tienen correo/contraseña.
-- ---------------------------------------------------------------------
CREATE TABLE clientes (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre         VARCHAR(120) NOT NULL,
    telefono       CHAR(10)     NOT NULL,
    direccion      VARCHAR(200) NOT NULL,
    correo         VARCHAR(150) NULL,
    password_hash  VARCHAR(255) NULL,
    fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_clientes_correo UNIQUE (correo)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Pedidos (HU03, HU04, HU09)
-- ---------------------------------------------------------------------
CREATE TABLE pedidos (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cliente_id        INT UNSIGNED NOT NULL,
    direccion_entrega VARCHAR(200) NULL,
    ciudad_entrega    VARCHAR(100) NULL,
    metodo_pago       ENUM('Nequi', 'Bancolombia', 'Llave Bre-B', 'Contraentrega') NULL,
    fecha_pedido      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado            ENUM('pendiente', 'en_preparacion', 'enviado', 'entregado', 'cancelado')
                      NOT NULL DEFAULT 'pendiente',
    total             DECIMAL(12, 2) NOT NULL DEFAULT 0,
    -- RESTRICT: un cliente con pedidos no se puede eliminar
    CONSTRAINT fk_pedidos_cliente FOREIGN KEY (cliente_id) REFERENCES clientes (id)
) ENGINE=InnoDB;

CREATE TABLE detalle_pedidos (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pedido_id       INT UNSIGNED NOT NULL,
    inventario_id   INT UNSIGNED NOT NULL,
    cantidad        INT UNSIGNED NOT NULL,
    precio_unitario DECIMAL(12, 2) NOT NULL,
    subtotal        DECIMAL(12, 2) NOT NULL,
    CONSTRAINT fk_detalle_pedidos_pedido     FOREIGN KEY (pedido_id)     REFERENCES pedidos (id) ON DELETE CASCADE,
    CONSTRAINT fk_detalle_pedidos_inventario FOREIGN KEY (inventario_id) REFERENCES inventario (id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Ventas (HU05). pedido_id UNIQUE evita ventas duplicadas para un pedido.
-- ---------------------------------------------------------------------
CREATE TABLE ventas (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pedido_id   INT UNSIGNED NOT NULL,
    cliente_id  INT UNSIGNED NOT NULL,
    fecha_venta DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total       DECIMAL(12, 2) NOT NULL,
    CONSTRAINT uq_ventas_pedido UNIQUE (pedido_id),
    CONSTRAINT fk_ventas_pedido  FOREIGN KEY (pedido_id)  REFERENCES pedidos (id),
    CONSTRAINT fk_ventas_cliente FOREIGN KEY (cliente_id) REFERENCES clientes (id)
) ENGINE=InnoDB;

CREATE TABLE detalle_ventas (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    venta_id        INT UNSIGNED NOT NULL,
    inventario_id   INT UNSIGNED NOT NULL,
    cantidad        INT UNSIGNED NOT NULL,
    precio_unitario DECIMAL(12, 2) NOT NULL,
    subtotal        DECIMAL(12, 2) NOT NULL,
    CONSTRAINT fk_detalle_ventas_venta      FOREIGN KEY (venta_id)      REFERENCES ventas (id) ON DELETE CASCADE,
    CONSTRAINT fk_detalle_ventas_inventario FOREIGN KEY (inventario_id) REFERENCES inventario (id)
) ENGINE=InnoDB;

-- =====================================================================
--  DATOS DE DEMOSTRACIÓN
--  Las fotografías ya existen en uploads/productos/.
--  Cliente de prueba para la tienda:  demo@korasport.com  /  Demo123*
-- =====================================================================

INSERT INTO categorias (id, nombre) VALUES
    (1, 'Tenis deportivos'),
    (2, 'Tenis casuales'),
    (3, 'Running');

INSERT INTO tallas (id, nombre) VALUES
    (1, '35'), (2, '36'), (3, '37'), (4, '38'), (5, '39'), (6, '40'), (7, '41'), (8, '42');

INSERT INTO productos (id, nombre, referencia, categoria_id, genero, descripcion, precio_compra, precio_venta) VALUES
    (1, 'Tenis Air Max blanco y gris', 'KS-AM-001', 1, 'caballero',
        'Tenis con cámara de aire, capellada blanca con detalles grises y azules.', 120000, 189900),
    (2, 'Tenis plataforma beige', 'KS-PL-002', 2, 'dama',
        'Tenis casual de suela alta tipo plataforma en tono beige.', 95000, 159900),
    (3, 'Tenis urbano blanco y rosa', 'KS-UR-003', 2, 'dama',
        'Tenis urbano blanco con detalles en rosa.', 90000, 149900),
    (4, 'Tenis retro multicolor', 'KS-RT-004', 1, 'caballero',
        'Diseño retro con bloques de color naranja, azul y amarillo.', 110000, 179900),
    (5, 'Tenis running plateado', 'KS-RN-005', 3, 'caballero',
        'Tenis para correr con malla transpirable y detalles plateados.', 130000, 209900);

INSERT INTO producto_imagenes (producto_id, nombre_archivo, ruta, orden) VALUES
    (1, '022173d5cd7f6ef27a8316bcdb10ad06.jpg', '../uploads/productos/022173d5cd7f6ef27a8316bcdb10ad06.jpg', 1),
    (1, '1fd83f939287455f55ea76f4c7510e8b.jpg', '../uploads/productos/1fd83f939287455f55ea76f4c7510e8b.jpg', 2),
    (1, 'a1c58c3d789c57c3bc4b5cd15dd22aa2.jpg', '../uploads/productos/a1c58c3d789c57c3bc4b5cd15dd22aa2.jpg', 3),
    (2, '285496a7d08fbe5f32399b91c11dc5f9.jpg', '../uploads/productos/285496a7d08fbe5f32399b91c11dc5f9.jpg', 1),
    (2, '508000248cdf698e7441bc4d2eaa6354.jpg', '../uploads/productos/508000248cdf698e7441bc4d2eaa6354.jpg', 2),
    (2, '9f72f533caaf1ad406a593434fa7b14e.jpg', '../uploads/productos/9f72f533caaf1ad406a593434fa7b14e.jpg', 3),
    (3, '5b029ad7341e82306f6b16aa5cefdd3b.jpg', '../uploads/productos/5b029ad7341e82306f6b16aa5cefdd3b.jpg', 1),
    (3, '5e5240a912551f8ef951cd1ee112263c.jpg', '../uploads/productos/5e5240a912551f8ef951cd1ee112263c.jpg', 2),
    (4, '5b041e8d174a6d1938195a17247068c0.jpg', '../uploads/productos/5b041e8d174a6d1938195a17247068c0.jpg', 1),
    (4, '9c30a2e9f8426fc1262dad00a7207581.jpg', '../uploads/productos/9c30a2e9f8426fc1262dad00a7207581.jpg', 2),
    (4, 'aa8652aa06bfe6f27492db583fb78dc3.jpg', '../uploads/productos/aa8652aa06bfe6f27492db583fb78dc3.jpg', 3),
    (5, 'b379507ad96f5b9ff3171943617b82d9.jpg', '../uploads/productos/b379507ad96f5b9ff3171943617b82d9.jpg', 1),
    (5, 'd61fcd0f8132748d3458e8797fa8e382.jpg', '../uploads/productos/d61fcd0f8132748d3458e8797fa8e382.jpg', 2),
    (5, 'eeff441103cc1914d845b1f0d3ccf725.jpg', '../uploads/productos/eeff441103cc1914d845b1f0d3ccf725.jpg', 3);

INSERT INTO inventario (producto_id, talla_id, cantidad_disponible) VALUES
    (1, 6, 4), (1, 7, 3), (1, 8, 2),
    (2, 1, 2), (2, 2, 5), (2, 3, 4), (2, 4, 1),
    (3, 2, 3), (3, 3, 3), (3, 4, 0),
    (4, 6, 2), (4, 7, 2), (4, 8, 1),
    (5, 5, 3), (5, 6, 3), (5, 7, 0);

-- Contraseña: Demo123*
INSERT INTO clientes (id, nombre, telefono, direccion, correo, password_hash) VALUES
    (1, 'Cliente Demo', '3001234567', 'Calle 10 # 5-20, Ibagué', 'demo@korasport.com',
        '$2y$10$Su8r2mavE.tXmKU4RIEl3.XCUL1dtuEh451twwD1iAukLrmT7aI6C'),
    (2, 'Laura Gómez', '3109876543', 'Carrera 5 # 30-12, Ibagué', NULL, NULL);
