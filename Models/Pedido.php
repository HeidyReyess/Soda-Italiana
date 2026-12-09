<?php
/**
 * Fancy Italian Soda - Modelo Pedido
 * Gestión transaccional de pedidos, detalles y estados con consultas preparadas
 */

require_once __DIR__ . '/../Config/Database.php';
require_once __DIR__ . '/Producto.php';
require_once __DIR__ . '/MovimientoInventario.php';

class Pedido {
    private $conn;

    /**
     * Catálogo de precios oficiales de personalizaciones/extras en el servidor
     */
    private static $catalogoExtras = [
        'perlas' => ['nombre' => 'Perlas explosivas', 'precio' => 2000.00],
        'chantilly' => ['nombre' => 'Crema chantilly', 'precio' => 2000.00],
        'fruta' => ['nombre' => 'Fruta natural', 'precio' => 1500.00]
    ];

    public function __construct($conn = null) {
        $this->conn = $conn ?: getDBConnection();
    }

    /**
     * Crea un pedido con sus detalles dentro de una transacción atómica
     * Descuenta stock de productos y rechaza si no hay existencias suficientes
     */
    public function crearPedido($usuarioId, $items, $metodoPago = 'Efectivo', $extras = null) {
        if (!$this->conn) {
            return ['ok' => false, 'codigo_http' => 500, 'mensaje' => 'No hay conexión a la base de datos.'];
        }

        if (empty($items) || !is_array($items)) {
            return ['ok' => false, 'codigo_http' => 400, 'mensaje' => 'El pedido debe contener al menos una soda.'];
        }

        $usuarioId = (int)$usuarioId;
        if ($usuarioId <= 0) {
            return ['ok' => false, 'codigo_http' => 401, 'mensaje' => 'Debes iniciar sesión para realizar un pedido.'];
        }

        // Obtener o crear de forma automática el cliente_id asociado al usuario en sesión
        $clienteId = $this->obtenerOCrearClienteIdPorUsuario($usuarioId);

        $metodosValidos = ['Efectivo', 'Tarjeta', 'Transferencia', 'Nequi', 'Daviplata'];
        if (!in_array($metodoPago, $metodosValidos)) {
            $metodoPago = 'Efectivo';
        }

        // El descuento SIEMPRE se calcula en el servidor (cero por defecto sin cupones válidos)
        $descuentoValido = 0.00;

        // Iniciar Transacción
        $this->conn->begin_transaction();

        try {
            $productoModel = new Producto($this->conn);
            $itemsValidados = [];
            $subtotal = 0.00;

            // 1. Validar existencias de cada producto en la base de datos
            // Si algún ítem trae cantidad <= 0 o producto_id inválido/inexistente, se rechaza TODO el pedido con 400
            foreach ($items as $item) {
                if (!is_array($item)) {
                    throw new InvalidArgumentException("Formato de artículo inválido en el pedido.");
                }

                $prodId = isset($item['producto_id']) ? (int)$item['producto_id'] : (isset($item['id']) ? (int)$item['id'] : 0);
                $cantidad = isset($item['cantidad']) ? (int)$item['cantidad'] : 0;

                if ($prodId <= 0 || $cantidad <= 0) {
                    throw new InvalidArgumentException("Cada producto del pedido debe tener un ID válido y una cantidad mayor a cero.");
                }

                $producto = $productoModel->buscarPorId($prodId);
                if (!$producto || ($producto['estado'] ?? 'activo') !== 'activo') {
                    throw new InvalidArgumentException("El producto seleccionado (ID: {$prodId}) no existe o no se encuentra disponible.");
                }

                if ($producto['stock'] < $cantidad) {
                    // Mensaje de stock insuficiente específico y amigable
                    throw new Exception("Stock insuficiente para '{$producto['nombre']}'. Disponibles: {$producto['stock']} unidades.");
                }

                $precioUnitario = (float)$producto['precio'];
                $itemSubtotal = $precioUnitario * $cantidad;
                $subtotal += $itemSubtotal;

                $itemsValidados[] = [
                    'producto_id' => $prodId,
                    'nombre' => $producto['nombre'],
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precioUnitario,
                    'subtotal' => $itemSubtotal,
                    'notas' => trim($item['notas'] ?? ($item['tamano'] ?? '16 oz'))
                ];
            }

            if (empty($itemsValidados)) {
                throw new InvalidArgumentException("No hay artículos válidos en el pedido.");
            }

            // 2. Calcular Extras de forma segura en el servidor
            $extrasCalculados = 0.00;
            if (is_array($extras)) {
                foreach ($extras as $clave => $activo) {
                    $k = is_numeric($clave) ? $activo : $clave;
                    $val = is_numeric($clave) ? true : (is_array($activo) ? ($activo['activo'] ?? false) : $activo);
                    if ($val && isset(self::$catalogoExtras[$k])) {
                        $extrasCalculados += self::$catalogoExtras[$k]['precio'];
                    }
                }
            } elseif (is_numeric($extras) && (float)$extras > 0) {
                // Si viene un monto numérico, validar que no exceda el máximo posible de extras
                $maximoExtras = array_sum(array_column(self::$catalogoExtras, 'precio'));
                $extrasCalculados = min((float)$extras, $maximoExtras);
            }

            $total = ($subtotal - $descuentoValido) + $extrasCalculados;

            if ($total <= 0) {
                throw new InvalidArgumentException("El total del pedido debe ser mayor a cero.");
            }

            // 3. Insertar encabezado del pedido con código temporal único
            $tempCodigo = 'TEMP-' . bin2hex(random_bytes(8));
            $estadoInicial = 'pendiente';
            $stmtPedido = $this->conn->prepare("INSERT INTO pedidos (codigo_pedido, cliente_id, usuario_id, subtotal, descuento, total, metodo_pago, estado, fecha_pedido) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
            if (!$stmtPedido) {
                error_log("Error al preparar encabezado de pedido: " . $this->conn->error);
                throw new Exception("Error al procesar el pedido. Por favor intenta de nuevo.");
            }

            $stmtPedido->bind_param("siiddsss", $tempCodigo, $clienteId, $usuarioId, $subtotal, $descuentoValido, $total, $metodoPago, $estadoInicial);
            if (!$stmtPedido->execute()) {
                error_log("Error al ejecutar encabezado de pedido: " . $stmtPedido->error);
                $stmtPedido->close();
                throw new Exception("Error al registrar el pedido.");
            }
            $pedidoId = (int)$this->conn->insert_id;
            $stmtPedido->close();

            // 4. Generar código definitivo a partir del ID insertado (PED-000123) garantizando unicidad y cero colisiones
            $codigoPedido = sprintf("PED-%06d", $pedidoId);
            $stmtCode = $this->conn->prepare("UPDATE pedidos SET codigo_pedido = ? WHERE id = ?");
            if ($stmtCode) {
                $stmtCode->bind_param("si", $codigoPedido, $pedidoId);
                $stmtCode->execute();
                $stmtCode->close();
            }

            // 5. Insertar detalles del pedido, descontar stock de productos y registrar movimientos
            $movimientoModel = new MovimientoInventario($this->conn);
            $stmtDetalle = $this->conn->prepare("INSERT INTO detalle_pedidos (pedido_id, producto_id, cantidad, precio_unitario, subtotal, notas) VALUES (?, ?, ?, ?, ?, ?)");
            if (!$stmtDetalle) {
                error_log("Error al preparar detalle de pedido: " . $this->conn->error);
                throw new Exception("Error al registrar el detalle del pedido.");
            }

            foreach ($itemsValidados as $iv) {
                $stmtDetalle->bind_param("iiidds", $pedidoId, $iv['producto_id'], $iv['cantidad'], $iv['precio_unitario'], $iv['subtotal'], $iv['notas']);
                if (!$stmtDetalle->execute()) {
                    error_log("Error al insertar detalle de producto {$iv['producto_id']}: " . $stmtDetalle->error);
                    throw new Exception("No fue posible guardar los artículos del pedido.");
                }

                // Consultar stock antes para auditoría
                $prodInfo = $productoModel->buscarPorId($iv['producto_id']);
                $stockAntes = $prodInfo ? (int)$prodInfo['stock'] : 0;

                // Descontar stock de la soda
                $descontado = $productoModel->descontarStock($iv['producto_id'], $iv['cantidad']);
                if (!$descontado) {
                    throw new Exception("Stock insuficiente para '{$iv['nombre']}'.");
                }

                $stockDespues = $stockAntes - (int)$iv['cantidad'];
                $movimientoModel->registrar('soda', $iv['producto_id'], $stockAntes, $stockDespues, "Venta - Pedido {$codigoPedido}", $usuarioId);
            }
            $stmtDetalle->close();

            // 6. Actualizar historial de compras del cliente
            if ($clienteId && $clienteId > 0) {
                $this->conn->query("UPDATE clientes SET total_compras = total_compras + $total, pedidos_count = pedidos_count + 1 WHERE id = $clienteId");
            }

            // Confirmar transacción atómica
            $this->conn->commit();

            return [
                'ok' => true,
                'codigo_http' => 201,
                'mensaje' => "¡Pedido {$codigoPedido} registrado exitosamente!",
                'data' => [
                    'pedido_id' => $pedidoId,
                    'codigo_pedido' => $codigoPedido,
                    'total' => $total,
                    'total_formateado' => '$ ' . number_format($total, 0, ',', '.')
                ]
            ];

        } catch (InvalidArgumentException $e) {
            $this->conn->rollback();
            return [
                'ok' => false,
                'codigo_http' => 400,
                'mensaje' => $e->getMessage()
            ];
        } catch (Exception $e) {
            $this->conn->rollback();
            $msg = $e->getMessage();
            // Mantener mensajes de stock visibles para el usuario; proteger errores de BD
            if (strpos($msg, 'Stock insuficiente') === false && 
                strpos($msg, 'Debes iniciar') === false && 
                strpos($msg, 'artículos') === false && 
                strpos($msg, 'soda') === false) {
                error_log("Excepción transaccional en Pedido: " . $msg);
                $msg = "Ocurrió un error al procesar el pedido. Por favor intenta de nuevo.";
            }
            return [
                'ok' => false,
                'codigo_http' => 400,
                'mensaje' => $msg
            ];
        }
    }

    /**
     * Obtiene el ID de la tabla clientes asociado a un usuario, o lo crea automáticamente
     */
    public function obtenerOCrearClienteIdPorUsuario($usuarioId) {
        if (!$this->conn) return null;
        $usuarioId = (int)$usuarioId;
        if ($usuarioId <= 0) return null;

        // 1. Buscar si ya existe en clientes con este usuario_id
        $stmt = $this->conn->prepare("SELECT id FROM clientes WHERE usuario_id = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("i", $usuarioId);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($row = $res->fetch_assoc()) {
                $cid = (int)$row['id'];
                $stmt->close();
                return $cid;
            }
            $stmt->close();
        }

        // 2. Si no existe por usuario_id, buscar datos en usuarios
        require_once __DIR__ . '/Usuario.php';
        $usuarioModel = new Usuario($this->conn);
        $usuario = $usuarioModel->buscarPorId($usuarioId);
        if (!$usuario) {
            return null;
        }

        $nombre = $usuario['nombre'] ?? 'Cliente';
        $telefono = $usuario['telefono'] ?? '';
        $email = $usuario['email'] ?? '';

        // 3. Buscar si existe en clientes por email para vincularlo
        if (!empty($email)) {
            $stmtEmail = $this->conn->prepare("SELECT id FROM clientes WHERE email = ? LIMIT 1");
            if ($stmtEmail) {
                $stmtEmail->bind_param("s", $email);
                $stmtEmail->execute();
                $resEmail = $stmtEmail->get_result();
                if ($rowEmail = $resEmail->fetch_assoc()) {
                    $cid = (int)$rowEmail['id'];
                    $stmtEmail->close();
                    $up = $this->conn->prepare("UPDATE clientes SET usuario_id = ?, nombre = ?, telefono = ? WHERE id = ?");
                    if ($up) {
                        $up->bind_param("issi", $usuarioId, $nombre, $telefono, $cid);
                        $up->execute();
                        $up->close();
                    }
                    return $cid;
                }
                $stmtEmail->close();
            }
        }

        // 4. Si no existe en clientes, crearlo
        $ins = $this->conn->prepare("INSERT INTO clientes (usuario_id, nombre, telefono, email, total_compras, pedidos_count, estado) VALUES (?, ?, ?, ?, 0.00, 0, 'activo')");
        if ($ins) {
            $ins->bind_param("isss", $usuarioId, $nombre, $telefono, $email);
            if ($ins->execute()) {
                $nuevoId = (int)$this->conn->insert_id;
                $ins->close();
                return $nuevoId;
            }
            $ins->close();
        }

        return null;
    }

    /**
     * Lista pedidos generales para el Administrador
     */
    public function listarTodos($limite = 50, $estado = null) {
        if (!$this->conn) return [];
        $limite = (int)$limite;

        if ($estado && $estado !== 'todos') {
            $stmt = $this->conn->prepare("SELECT p.*, COALESCE(c.nombre, u.nombre) AS cliente_nombre, COALESCE(c.telefono, u.telefono) AS cliente_telefono, u.email AS usuario_email 
                                          FROM pedidos p 
                                          LEFT JOIN clientes c ON p.cliente_id = c.id 
                                          LEFT JOIN usuarios u ON p.usuario_id = u.id 
                                          WHERE p.estado = ? 
                                          ORDER BY p.id DESC LIMIT ?");
            if (!$stmt) return [];
            $stmt->bind_param("si", $estado, $limite);
            $stmt->execute();
            $res = $stmt->get_result();
        } else {
            $stmt = $this->conn->prepare("SELECT p.*, COALESCE(c.nombre, u.nombre) AS cliente_nombre, COALESCE(c.telefono, u.telefono) AS cliente_telefono, u.email AS usuario_email 
                                          FROM pedidos p 
                                          LEFT JOIN clientes c ON p.cliente_id = c.id 
                                          LEFT JOIN usuarios u ON p.usuario_id = u.id 
                                          ORDER BY p.id DESC LIMIT ?");
            if (!$stmt) return [];
            $stmt->bind_param("i", $limite);
            $stmt->execute();
            $res = $stmt->get_result();
        }

        $pedidos = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $pedidos[] = $this->formatearPedido($row);
            }
        }
        $stmt->close();
        return $pedidos;
    }

    /**
     * Lista pedidos de un usuario específico (para el historial del Cliente)
     */
    public function listarPorUsuario($usuarioId, $limite = 20) {
        if (!$this->conn) return [];
        $usuarioId = (int)$usuarioId;
        $limite = (int)$limite;

        $stmt = $this->conn->prepare("SELECT p.*, u.nombre AS usuario_nombre 
                                      FROM pedidos p 
                                      INNER JOIN usuarios u ON p.usuario_id = u.id 
                                      WHERE p.usuario_id = ? 
                                      ORDER BY p.id DESC LIMIT ?");
        if (!$stmt) return [];

        $stmt->bind_param("ii", $usuarioId, $limite);
        $stmt->execute();
        $res = $stmt->get_result();
        $pedidos = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $pedido = $this->formatearPedido($row);
                $pedido['items'] = $this->obtenerDetallesPorPedidoId($pedido['id']);
                $pedidos[] = $pedido;
            }
        }
        $stmt->close();
        return $pedidos;
    }

    /**
     * Obtiene los productos y detalles de un pedido
     */
    public function obtenerDetallesPorPedidoId($pedidoId) {
        if (!$this->conn) return [];
        $pedidoId = (int)$pedidoId;

        $stmt = $this->conn->prepare("SELECT d.*, p.nombre AS producto_nombre, p.imagen AS producto_imagen 
                                      FROM detalle_pedidos d 
                                      LEFT JOIN productos p ON d.producto_id = p.id 
                                      WHERE d.pedido_id = ?");
        if (!$stmt) return [];

        $stmt->bind_param("i", $pedidoId);
        $stmt->execute();
        $res = $stmt->get_result();
        $detalles = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $row['precio_unitario'] = (float)$row['precio_unitario'];
                $row['subtotal'] = (float)$row['subtotal'];
                $detalles[] = $row;
            }
        }
        $stmt->close();
        return $detalles;
    }

    /**
     * Busca un pedido por ID
     */
    public function buscarPorId($pedidoId) {
        if (!$this->conn) return null;
        $pedidoId = (int)$pedidoId;
        $stmt = $this->conn->prepare("SELECT p.*, COALESCE(c.nombre, u.nombre) AS cliente_nombre, COALESCE(c.telefono, u.telefono) AS cliente_telefono, u.email AS usuario_email 
                                      FROM pedidos p 
                                      LEFT JOIN clientes c ON p.cliente_id = c.id 
                                      LEFT JOIN usuarios u ON p.usuario_id = u.id 
                                      WHERE p.id = ? LIMIT 1");
        if (!$stmt) return null;
        $stmt->bind_param("i", $pedidoId);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        if ($row) {
            $pedido = $this->formatearPedido($row);
            $pedido['items'] = $this->obtenerDetallesPorPedidoId($pedido['id']);
            return $pedido;
        }
        return null;
    }

    /**
     * Cambia el estado de un pedido con máquina de estados finita y control de inventario
     * - pendiente -> preparando -> entregado (o completado)
     * - pendiente/preparando -> cancelado (restaura el stock de los productos en transacción)
     * - cancelado / entregado -> terminales (no se permite cambio, responde 409)
     */
    public function cambiarEstado($pedidoId, $nuevoEstado, $usuarioResponsableId = null) {
        if (!$this->conn) {
            return [
                'ok' => false,
                'codigo_http' => 500,
                'mensaje' => 'Error de conexión con la base de datos.'
            ];
        }

        $pedidoId = (int)$pedidoId;
        $nuevoEstado = trim(strtolower($nuevoEstado));

        $estadosValidos = ['pendiente', 'preparando', 'entregado', 'completado', 'cancelado'];
        if (!in_array($nuevoEstado, $estadosValidos)) {
            return [
                'ok' => false,
                'codigo_http' => 400,
                'mensaje' => "El estado '{$nuevoEstado}' no es un estado válido."
            ];
        }

        // Consultar estado actual del pedido
        $stmt = $this->conn->prepare("SELECT id, codigo_pedido, estado FROM pedidos WHERE id = ? LIMIT 1");
        if (!$stmt) {
            error_log("Error al preparar consulta de pedido {$pedidoId}: " . $this->conn->error);
            return [
                'ok' => false,
                'codigo_http' => 500,
                'mensaje' => 'Error interno al consultar el pedido.'
            ];
        }
        $stmt->bind_param("i", $pedidoId);
        $stmt->execute();
        $res = $stmt->get_result();
        $pedido = $res ? $res->fetch_assoc() : null;
        $stmt->close();

        if (!$pedido) {
            return [
                'ok' => false,
                'codigo_http' => 404,
                'mensaje' => 'El pedido especificado no existe.'
            ];
        }

        $estadoActual = strtolower(trim($pedido['estado']));
        $codigo = $pedido['codigo_pedido'] ?? "PED-{$pedidoId}";

        // Si ya está en ese mismo estado
        if ($estadoActual === $nuevoEstado) {
            return [
                'ok' => true,
                'codigo_http' => 200,
                'mensaje' => "El pedido {$codigo} ya se encuentra en estado '{$nuevoEstado}'.",
                'codigo_pedido' => $codigo,
                'nuevo_estado' => $nuevoEstado
            ];
        }

        // Regla: Los pedidos 'cancelado', 'entregado' o 'completado' son terminales
        $estadosTerminales = ['cancelado', 'entregado', 'completado'];
        if (in_array($estadoActual, $estadosTerminales)) {
            return [
                'ok' => false,
                'codigo_http' => 409,
                'mensaje' => "El pedido {$codigo} se encuentra en estado '{$estadoActual}' (estado terminal) y no puede ser modificado a '{$nuevoEstado}'."
            ];
        }

        // Regla: Transiciones permitidas
        // pendiente -> preparando, cancelado
        // preparando -> entregado, completado, cancelado
        $transiciones = [
            'pendiente' => ['preparando', 'cancelado'],
            'preparando' => ['entregado', 'completado', 'cancelado']
        ];

        if (!isset($transiciones[$estadoActual]) || !in_array($nuevoEstado, $transiciones[$estadoActual])) {
            return [
                'ok' => false,
                'codigo_http' => 409,
                'mensaje' => "Transición no permitida: un pedido en estado '{$estadoActual}' no puede pasar a '{$nuevoEstado}'."
            ];
        }

        // Si se cancela el pedido: devolver stock a cada producto dentro de una transacción
        if ($nuevoEstado === 'cancelado') {
            $this->conn->begin_transaction();

            try {
                // 1. Cambiar estado a cancelado
                $upd = $this->conn->prepare("UPDATE pedidos SET estado = 'cancelado' WHERE id = ?");
                if (!$upd) {
                    throw new Exception("Error al preparar actualización: " . $this->conn->error);
                }
                $upd->bind_param("i", $pedidoId);
                if (!$upd->execute()) {
                    throw new Exception("Error al actualizar estado: " . $upd->error);
                }
                $upd->close();

                // 2. Obtener productos y cantidades del detalle
                $det = $this->conn->prepare("SELECT producto_id, cantidad FROM detalle_pedidos WHERE pedido_id = ?");
                if (!$det) {
                    throw new Exception("Error al consultar detalles: " . $this->conn->error);
                }
                $det->bind_param("i", $pedidoId);
                $det->execute();
                $itemsRes = $det->get_result();
                $items = $itemsRes ? $itemsRes->fetch_all(MYSQLI_ASSOC) : [];
                $det->close();

                // 3. Restaurar stock de cada producto y registrar auditoría
                $movimientoModel = new MovimientoInventario($this->conn);
                $stockStmt = $this->conn->prepare("UPDATE productos SET stock = stock + ? WHERE id = ?");
                if (!$stockStmt) {
                    throw new Exception("Error al preparar restitución de stock: " . $this->conn->error);
                }

                foreach ($items as $item) {
                    $cant = (int)$item['cantidad'];
                    $prodId = (int)$item['producto_id'];
                    if ($cant > 0 && $prodId > 0) {
                        $prodRow = $this->conn->query("SELECT stock FROM productos WHERE id = $prodId")->fetch_assoc();
                        $stockAntes = $prodRow ? (int)$prodRow['stock'] : 0;
                        $stockNuevo = $stockAntes + $cant;

                        $stockStmt->bind_param("ii", $cant, $prodId);
                        if (!$stockStmt->execute()) {
                            throw new Exception("Error al restaurar stock del producto {$prodId}: " . $stockStmt->error);
                        }

                        $movimientoModel->registrar('soda', $prodId, $stockAntes, $stockNuevo, "Devolución por cancelación de Pedido {$codigo}", $usuarioResponsableId);
                    }
                }
                $stockStmt->close();

                $this->conn->commit();

                return [
                    'ok' => true,
                    'codigo_http' => 200,
                    'mensaje' => "El pedido {$codigo} fue cancelado y el stock de sus productos fue restituido.",
                    'codigo_pedido' => $codigo,
                    'nuevo_estado' => 'cancelado'
                ];
            } catch (Exception $e) {
                $this->conn->rollback();
                error_log("Error al cancelar pedido {$pedidoId}: " . $e->getMessage());
                return [
                    'ok' => false,
                    'codigo_http' => 500,
                    'mensaje' => 'Error al cancelar el pedido y restituir el stock.'
                ];
            }
        }

        // Transiciones normales (pendiente -> preparando, preparando -> entregado/completado)
        $stmt = $this->conn->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
        if (!$stmt) {
            error_log("Error al preparar cambio de estado: " . $this->conn->error);
            return [
                'ok' => false,
                'codigo_http' => 500,
                'mensaje' => 'Error interno al actualizar estado del pedido.'
            ];
        }
        $stmt->bind_param("si", $nuevoEstado, $pedidoId);
        $exito = $stmt->execute();
        $stmt->close();

        if ($exito) {
            return [
                'ok' => true,
                'codigo_http' => 200,
                'mensaje' => "Estado del pedido {$codigo} actualizado a '{$nuevoEstado}'.",
                'codigo_pedido' => $codigo,
                'nuevo_estado' => $nuevoEstado
            ];
        } else {
            return [
                'ok' => false,
                'codigo_http' => 500,
                'mensaje' => 'No se pudo guardar el nuevo estado del pedido.'
            ];
        }
    }

    /**
     * Obtiene métricas reales de ventas y pedidos para el dashboard (sin inventar números)
     */
    public function obtenerMetricasHoy() {
        if (!$this->conn) return ['ventas_hoy' => 0.00, 'ventas_hoy_formateado' => '$ 0', 'pedidos_hoy' => 0];

        $res = $this->conn->query("SELECT 
            COALESCE(SUM(total), 0) AS ventas_hoy, 
            COUNT(id) AS pedidos_hoy 
            FROM pedidos 
            WHERE DATE(fecha_pedido) = CURDATE() AND estado != 'cancelado'");

        $data = $res ? $res->fetch_assoc() : null;
        $ventas = $data ? (float)$data['ventas_hoy'] : 0.00;
        $pedidos = $data ? (int)$data['pedidos_hoy'] : 0;

        return [
            'ventas_hoy' => $ventas,
            'ventas_hoy_formateado' => '$ ' . number_format($ventas, 0, ',', '.'),
            'pedidos_hoy' => $pedidos
        ];
    }

    /**
     * Obtiene el histórico semanal para el gráfico SVG, calculado desde la tabla pedidos
     * de los últimos 7 días (excluyendo cancelados), con respaldo opcional en ventas_semana
     */
    public function obtenerVentasSemana() {
        if (!$this->conn) return [];

        $diasConfig = [
            0 => ['dia' => 'Lun', 'dia_completo' => 'Lunes', 'x' => 95, 'orden' => 1],
            1 => ['dia' => 'Mar', 'dia_completo' => 'Martes', 'x' => 145, 'orden' => 2],
            2 => ['dia' => 'Mié', 'dia_completo' => 'Miércoles', 'x' => 195, 'orden' => 3],
            3 => ['dia' => 'Jue', 'dia_completo' => 'Jueves', 'x' => 245, 'orden' => 4],
            4 => ['dia' => 'Vie', 'dia_completo' => 'Viernes', 'x' => 295, 'orden' => 5],
            5 => ['dia' => 'Sáb', 'dia_completo' => 'Sábado', 'x' => 345, 'orden' => 6],
            6 => ['dia' => 'Dom', 'dia_completo' => 'Domingo', 'x' => 405, 'orden' => 7]
        ];

        // 1. Consultar ventas agrupadas por día desde la tabla pedidos
        $sql = "SELECT 
                    WEEKDAY(fecha_pedido) AS dia_idx,
                    COALESCE(SUM(total), 0) AS total_dia,
                    COUNT(id) AS pedidos_dia
                FROM pedidos
                WHERE fecha_pedido >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                  AND estado != 'cancelado'
                GROUP BY WEEKDAY(fecha_pedido)";

        $ventasPorDia = [];
        $totalVentasDetectadas = 0.00;
        $res = $this->conn->query($sql);
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $idx = (int)$row['dia_idx'];
                $monto = (float)$row['total_dia'];
                $ventasPorDia[$idx] = [
                    'monto' => $monto,
                    'pedidos' => (int)$row['pedidos_dia']
                ];
                $totalVentasDetectadas += $monto;
            }
        }

        // Si la tabla pedidos no tiene registros en la semana, consultar ventas_semana como respaldo
        $ventasSemanaRespaldo = [];
        if ($totalVentasDetectadas <= 0) {
            $resBase = $this->conn->query("SELECT * FROM ventas_semana ORDER BY orden_dia ASC");
            if ($resBase) {
                while ($rowB = $resBase->fetch_assoc()) {
                    $ventasSemanaRespaldo[(int)$rowB['orden_dia']] = (float)$rowB['monto'];
                }
            }
        }

        $lista = [];
        $maxMontoGrafico = 400000.00;

        foreach ($diasConfig as $diaIdx => $info) {
            $monto = 0.00;
            $pedidos = 0;

            if (isset($ventasPorDia[$diaIdx])) {
                $monto = $ventasPorDia[$diaIdx]['monto'];
                $pedidos = $ventasPorDia[$diaIdx]['pedidos'];
            } elseif ($totalVentasDetectadas <= 0 && isset($ventasSemanaRespaldo[$info['orden']])) {
                $monto = $ventasSemanaRespaldo[$info['orden']];
            }

            // Calcular Y dentro del viewBox SVG (Y=140 para $0; Y=20 para $400.000)
            $porc = min(1.0, max(0.0, $monto / $maxMontoGrafico));
            $y = round(140 - ($porc * 120), 1);

            $lista[] = [
                'orden_dia' => $info['orden'],
                'dia' => $info['dia'],
                'dia_completo' => $info['dia_completo'],
                'monto' => $monto,
                'monto_formateado' => '$ ' . number_format($monto, 0, ',', '.'),
                'pedidos' => $pedidos,
                'x' => $info['x'],
                'y' => $y
            ];
        }

        return $lista;
    }

    /**
     * Obtiene el sabor favorito (producto más pedido) de un usuario
     */
    public function obtenerSaborFavoritoUsuario(int $usuarioId): string
    {
        if ($usuarioId <= 0) return 'Soda Italiana';
        $stmt = $this->conn->prepare(
            "SELECT p.nombre, SUM(dp.cantidad) as cant 
             FROM detalle_pedidos dp 
             JOIN pedidos ped ON dp.pedido_id = ped.id 
             JOIN productos p ON dp.producto_id = p.id 
             WHERE ped.usuario_id = ? 
             GROUP BY dp.producto_id 
             ORDER BY cant DESC LIMIT 1"
        );
        if ($stmt) {
            $stmt->bind_param("i", $usuarioId);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res && ($row = $res->fetch_assoc())) {
                $stmt->close();
                return $row['nombre'];
            }
            $stmt->close();
        }
        return 'Soda Italiana';
    }

    /**
     * Obtiene ventas y pedidos de ayer
     */
    public function obtenerComparativaAyer(): array
    {
        $res = @$this->conn->query(
            "SELECT COALESCE(SUM(total), 0) AS ventas_ayer, COUNT(id) AS pedidos_ayer
             FROM pedidos
             WHERE DATE(fecha_pedido) = DATE_SUB(CURDATE(), INTERVAL 1 DAY)
               AND estado != 'cancelado'"
        );
        if ($res && ($row = $res->fetch_assoc())) {
            return [
                'ventas_ayer' => (float)$row['ventas_ayer'],
                'pedidos_ayer' => (int)$row['pedidos_ayer']
            ];
        }
        return ['ventas_ayer' => 0.0, 'pedidos_ayer' => 0];
    }

    /**
     * Obtiene comparativa de ventas entre la semana actual y la anterior
     */
    public function obtenerComparativaSemanas(): array
    {
        $res = @$this->conn->query(
            "SELECT
                COALESCE(SUM(CASE WHEN fecha_pedido >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) THEN total ELSE 0 END), 0) AS sem_actual,
                COALESCE(SUM(CASE WHEN fecha_pedido >= DATE_SUB(CURDATE(), INTERVAL 13 DAY) AND fecha_pedido < DATE_SUB(CURDATE(), INTERVAL 6 DAY) THEN total ELSE 0 END), 0) AS sem_anterior
             FROM pedidos
             WHERE estado != 'cancelado'"
        );
        if ($res && ($row = $res->fetch_assoc())) {
            return [
                'sem_actual' => (float)$row['sem_actual'],
                'sem_anterior' => (float)$row['sem_anterior']
            ];
        }
        return ['sem_actual' => 0.0, 'sem_anterior' => 0.0];
    }

    /**
     * Formatea un registro de pedido para presentación consistente
     */
    private function formatearPedido($p) {
        $p['id'] = (int)$p['id'];
        $p['total'] = (float)$p['total'];
        $p['subtotal'] = (float)($p['subtotal'] ?? $p['total']);
        $p['total_formateado'] = '$ ' . number_format($p['total'], 0, ',', '.');
        $p['fecha_formateada'] = date('d/m/Y H:i', strtotime($p['fecha_pedido']));

        $badgeMap = [
            'pendiente' => ['label' => 'Pendiente ⏳', 'class' => 'status-preparing'],
            'preparando' => ['label' => 'En preparación 🍓', 'class' => 'status-preparing'],
            'entregado' => ['label' => 'Entregado ✓', 'class' => 'status-completed'],
            'completado' => ['label' => 'Completado ✓', 'class' => 'status-completed'],
            'cancelado' => ['label' => 'Cancelado ✕', 'class' => 'status-cancelled']
        ];

        $info = $badgeMap[$p['estado']] ?? ['label' => ucfirst($p['estado']), 'class' => 'status-completed'];
        $p['estado_label'] = $info['label'];
        $p['estado_class'] = $info['class'];
        return $p;
    }
}

