-- ======================================================
-- Fancy Italian Soda - Estructura para InfinityFree
-- Importar desde phpMyAdmin DENTRO de la base ya creada en el panel.
-- Sin CREATE DATABASE / USE. Sin pedidos, clientes ni usuarios de prueba.
-- Admin inicial: admin@soda.com / admin123  (cámbiala al entrar)
-- ======================================================

SET FOREIGN_KEY_CHECKS = 0;
SET NAMES utf8mb4;

-- ------------------------------------------------------
-- 1. Tabla de Usuarios
-- ------------------------------------------------------
DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nombre` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `telefono` VARCHAR(30) NULL,
    `password` VARCHAR(255) NOT NULL,
    `rol` ENUM('Administrador', 'Vendedor', 'Cajero', 'Cliente') NOT NULL DEFAULT 'Cliente',
    `avatar` VARCHAR(255) NULL,
    `notif_pedidos` TINYINT(1) NOT NULL DEFAULT 1,
    `notif_promos` TINYINT(1) NOT NULL DEFAULT 1,
    `estado` ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------
-- 2. Tabla de Categorías
-- ------------------------------------------------------
DROP TABLE IF EXISTS `categorias`;
CREATE TABLE `categorias` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nombre` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `descripcion` VARCHAR(255) NULL,
    `icono` VARCHAR(50) DEFAULT 'cup',
    `color_gradiente` VARCHAR(100) DEFAULT 'clasicas',
    `estado` ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------
-- 3. Tabla de Productos (Catálogo de Sodas)
-- ------------------------------------------------------
DROP TABLE IF EXISTS `productos`;
CREATE TABLE `productos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `categoria_id` INT NOT NULL,
    `nombre` VARCHAR(150) NOT NULL,
    `descripcion` TEXT NULL,
    `precio` DECIMAL(10,2) NOT NULL DEFAULT 12000.00,
    `imagen` VARCHAR(255) NULL,
    `stock` INT NOT NULL DEFAULT 50,
    `stock_minimo` INT NOT NULL DEFAULT 10,
    `destacado` TINYINT(1) NOT NULL DEFAULT 1,
    `estado` ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_productos_categoria` FOREIGN KEY (`categoria_id`) 
        REFERENCES `categorias` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------
-- 4. Tabla de Clientes
-- ------------------------------------------------------
DROP TABLE IF EXISTS `clientes`;
CREATE TABLE `clientes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT NULL,
    `nombre` VARCHAR(120) NOT NULL,
    `telefono` VARCHAR(30) NULL,
    `email` VARCHAR(150) NULL,
    `direccion` VARCHAR(200) NULL,
    `total_compras` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `pedidos_count` INT NOT NULL DEFAULT 0,
    `estado` ENUM('activo', 'inactivo') NOT NULL DEFAULT 'activo',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_clientes_usuario` FOREIGN KEY (`usuario_id`) 
        REFERENCES `usuarios` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------
-- 5. Tabla de Pedidos
-- ------------------------------------------------------
DROP TABLE IF EXISTS `pedidos`;
CREATE TABLE `pedidos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `codigo_pedido` VARCHAR(30) NOT NULL UNIQUE,
    `cliente_id` INT NULL,
    `usuario_id` INT NOT NULL,
    `subtotal` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `descuento` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `total` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `metodo_pago` ENUM('Efectivo', 'Tarjeta', 'Transferencia', 'Nequi', 'Daviplata') NOT NULL DEFAULT 'Efectivo',
    `estado` ENUM('pendiente', 'preparando', 'entregado', 'cancelado', 'completado') NOT NULL DEFAULT 'pendiente',
    `fecha_pedido` DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_pedidos_cliente` FOREIGN KEY (`cliente_id`) 
        REFERENCES `clientes` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_pedidos_usuario` FOREIGN KEY (`usuario_id`) 
        REFERENCES `usuarios` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------
-- 6. Detalle de Pedidos
-- ------------------------------------------------------
DROP TABLE IF EXISTS `detalle_pedidos`;
CREATE TABLE `detalle_pedidos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `pedido_id` INT NOT NULL,
    `producto_id` INT NOT NULL,
    `cantidad` INT NOT NULL DEFAULT 1,
    `precio_unitario` DECIMAL(10,2) NOT NULL,
    `subtotal` DECIMAL(10,2) NOT NULL,
    `notas` VARCHAR(255) NULL,
    CONSTRAINT `fk_detalle_pedido` FOREIGN KEY (`pedido_id`) 
        REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_detalle_producto` FOREIGN KEY (`producto_id`) 
        REFERENCES `productos` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------
-- 7. Tabla de Inventario de Insumos (Vasos, Jarabes, Pitillos)
-- ------------------------------------------------------
DROP TABLE IF EXISTS `inventario`;
CREATE TABLE `inventario` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `item` VARCHAR(120) NOT NULL,
    `categoria` VARCHAR(60) NOT NULL DEFAULT 'Insumos',
    `stock_actual` INT NOT NULL,
    `stock_minimo` INT NOT NULL,
    `unidad` VARCHAR(30) NOT NULL DEFAULT 'unidades',
    `estado` ENUM('optimo', 'bajo', 'critico') NOT NULL DEFAULT 'optimo',
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------
-- 8. Tabla de Reporte de Ventas Semanales (para Gráfica)
-- ------------------------------------------------------
DROP TABLE IF EXISTS `ventas_semana`;
CREATE TABLE `ventas_semana` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `dia` VARCHAR(10) NOT NULL,
    `orden_dia` INT NOT NULL,
    `monto` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `pedidos` INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------
-- 9. Tabla de Favoritos
-- ------------------------------------------------------
DROP TABLE IF EXISTS `favoritos`;
CREATE TABLE `favoritos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT NOT NULL,
    `producto_id` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uk_usuario_producto` (`usuario_id`, `producto_id`),
    CONSTRAINT `fk_favoritos_usuario` FOREIGN KEY (`usuario_id`) 
        REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_favoritos_producto` FOREIGN KEY (`producto_id`) 
        REFERENCES `productos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------
-- 10. Tabla de Movimientos de Inventario (Auditoría)
-- ------------------------------------------------------
DROP TABLE IF EXISTS `movimientos_inventario`;
CREATE TABLE `movimientos_inventario` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `tipo` ENUM('soda', 'insumo') NOT NULL,
    `item_id` INT NOT NULL,
    `stock_anterior` INT NOT NULL,
    `stock_nuevo` INT NOT NULL,
    `motivo` VARCHAR(255) NOT NULL,
    `usuario_id` INT NULL,
    `fecha` DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_movimientos_usuario` FOREIGN KEY (`usuario_id`) 
        REFERENCES `usuarios` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------
-- 11. Tabla de Mensajes de Contacto
-- ------------------------------------------------------
DROP TABLE IF EXISTS `mensajes_contacto`;
CREATE TABLE `mensajes_contacto` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nombre` VARCHAR(120) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `telefono` VARCHAR(30) NULL,
    `mensaje` TEXT NOT NULL,
    `leido` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- (Sin vistas: InfinityFree no permite CREATE VIEW y el sistema no las usa)


-- ======================================================
-- DATOS BASE (necesarios para que la tienda funcione)
-- ======================================================

-- Usuario administrador
INSERT INTO `usuarios` (`id`, `nombre`, `email`, `telefono`, `password`, `rol`, `avatar`, `estado`) VALUES
(1, 'Administrador General', 'admin@soda.com', '3000000001', '$2y$10$mrZzcqUeyOolWB1kMjuLPusnsnNLiXiIRZpIo10pQyp.fKZJRS4Bu', 'Administrador', 'avatar-admin.png', 'activo');

-- 2. Categorías
INSERT INTO `categorias` (`id`, `nombre`, `slug`, `descripcion`, `icono`, `color_gradiente`, `estado`) VALUES
(1, 'Sodas Italianas Clásicas', 'clasicas', 'Sabor tradicional e italiano con agua carbonatada', 'cup', 'clasicas', 'activo'),
(2, 'Sodas Frutales', 'frutales', 'Elaboradas con frutas frescas maceradas', 'strawberry', 'frutales', 'activo'),
(3, 'Sodas Tropicales', 'tropicales', 'Exóticas combinaciones del trópico', 'leaf', 'tropicales', 'activo'),
(4, 'Sodas Especiales', 'especiales', 'Ediciones de la casa y sabores premium', 'star', 'especiales', 'activo'),
(5, 'Personaliza tu Soda', 'personaliza', 'Crea tu propia mezcla a tu gusto', 'pencil', 'personaliza', 'activo');

-- 3. Catálogo de 10 Productos con Stock
INSERT INTO `productos` (`id`, `categoria_id`, `nombre`, `descripcion`, `precio`, `imagen`, `stock`, `stock_minimo`, `destacado`, `estado`) VALUES
(1, 2, 'Soda Italiana Fresa', 'Refrescante soda artesanal con jarabe natural de fresas frescas, rodajas de fresa y hielo picado.', 12000.00, 'soda-fresa.png', 45, 10, 1, 'activo'),
(2, 1, 'Soda Italiana Mora Azul', 'Espectacular soda con extracto de mora azul, toques cítricos, hielo cristalino y menta.', 12000.00, 'soda-mora.png', 38, 10, 1, 'activo'),
(3, 3, 'Soda Italiana Maracuyá', 'Deliciosa soda con pulpa fresca de maracuyá, semillas crujientes y un dulzor equilibrado.', 12000.00, 'soda-maracuya.png', 25, 10, 1, 'activo'),
(4, 1, 'Soda Italiana Manzana Verde', 'Vibrante combinación de manzana verde ácida, soda burbujeante y hojas de hierbabuena fresca.', 12000.00, 'soda-manzana.png', 30, 10, 1, 'activo'),
(5, 2, 'Soda Italiana Cereza', 'Deliciosa soda con cerezas maduras y toque fresco.', 12000.00, 'soda-cereza.png', 40, 10, 1, 'activo'),
(6, 3, 'Soda Italiana Durazno', 'Suave néctar de durazno con soda burbujeante y rodajas.', 12000.00, 'soda-durazno.png', 35, 10, 1, 'activo'),
(7, 4, 'Soda Italiana Frutos Rojos', 'Exclusiva mezcla de moras, arándanos y frambuesas.', 14000.00, 'soda-frutos-rojos.png', 28, 10, 1, 'activo'),
(8, 1, 'Soda Italiana Limón Menta', 'Cítrica y refrescante con limón macerado y hojas de menta.', 12000.00, 'soda-limon-menta.png', 50, 10, 1, 'activo'),
(9, 3, 'Soda Italiana Mango Biche', 'Explosión tropical de mango biche con escarchado cítrico.', 13000.00, 'soda-mango-biche.png', 20, 8, 1, 'activo'),
(10, 4, 'Soda Italiana Coco Piña', 'Inspiración caribeña de coco cremoso y piña colada burbujeante.', 14000.00, 'soda-coco-pina.png', 18, 8, 1, 'activo');

-- 5. Inventario de Insumos (3 en estado bajo para métricas)
INSERT INTO `inventario` (`id`, `item`, `categoria`, `stock_actual`, `stock_minimo`, `unidad`, `estado`) VALUES
(1, 'Jarabe Natural de Fresa (1L)', 'Jarabes', 8, 5, 'botellas', 'optimo'),
(2, 'Jarabe de Mora Azul (1L)', 'Jarabes', 2, 5, 'botellas', 'bajo'),
(3, 'Pulpa Congelada de Maracuyá (Kg)', 'Frutas', 3, 6, 'kilos', 'bajo'),
(4, 'Vasos Domo 16oz (Caja 500)', 'Empaque', 1, 2, 'cajas', 'bajo'),
(5, 'Pitillos Biodegradables (Paq 100)', 'Empaque', 15, 5, 'paquetes', 'optimo'),
(6, 'Agua Carbonatada / Soda (2L)', 'Bebidas', 24, 10, 'botellas', 'optimo'),
(7, 'Hierbabuena Fresca (Manojo)', 'Insumos', 12, 4, 'manojos', 'optimo');

SET FOREIGN_KEY_CHECKS = 1;
