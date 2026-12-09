-- Fancy Italian Soda - Usuario cliente de prueba para InfinityFree
-- Entrar con: cliente@soda.com / cliente123
INSERT INTO `usuarios` (`id`, `nombre`, `email`, `telefono`, `password`, `rol`, `avatar`, `estado`) VALUES
(3, 'Cliente de Prueba', 'cliente@soda.com', '3104567890', '$2y$10$XRat3KYs74vNJbr6TD7ituEyR23HK5.cV13T3HRh3dAFd/dOx0XSa', 'Cliente', 'avatar-cliente.png', 'activo');

INSERT INTO `clientes` (`id`, `usuario_id`, `nombre`, `telefono`, `email`, `direccion`, `total_compras`, `pedidos_count`, `estado`) VALUES
(1, 3, 'Cliente de Prueba', '3104567890', 'cliente@soda.com', 'Calle 45 # 23-10', 0.00, 0, 'activo');
