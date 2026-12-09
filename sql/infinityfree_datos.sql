-- ======================================================
-- Fancy Italian Soda - DATOS INICIALES para InfinityFree
-- Importar DESPUES de infinityfree.sql (las tablas ya deben existir).
-- Admin inicial: admin@soda.com / admin123  (cámbiala al entrar)
-- ======================================================

SET FOREIGN_KEY_CHECKS = 0;
SET NAMES utf8mb4;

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
