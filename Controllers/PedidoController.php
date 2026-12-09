<?php
/**
 * Fancy Italian Soda - PedidoController
 * Maneja la creación, consulta, gestión de estados de pedidos y renderizado de la vista de pedidos
 */

require_once __DIR__ . '/../Config/bootstrap.php';
require_once __DIR__ . '/Controller.php';

class PedidoController extends Controller {

    private $pedidoModel;
    private $productoModel;

    public function __construct($db = null) {
        parent::__construct($db);
        $this->pedidoModel = $this->model('Pedido');
        $this->productoModel = $this->model('Producto');
    }

    /**
     * Muestra la vista principal del módulo de pedidos
     */
    public function index() {
        $usuario_logueado = $this->requireLogin();
        $usuario_nombre = $usuario_logueado['nombre'] ?? 'Usuario';
        $usuario_rol = $usuario_logueado['rol'] ?? 'Cliente';
        $es_admin = (strtolower(trim($usuario_rol ?? '')) === 'administrador' || strtolower(trim($usuario_rol ?? '')) === 'admin');

        $sodas_db = $this->productoModel->listarTodos(true);
        $base_path = $this->basePath;

        $sodas_catalogo = [];
        if (!empty($sodas_db)) {
            foreach ($sodas_db as $p) {
                $imgInfo = $this->resolverImagenPedido($p, $base_path);
                $nombrePartes = $this->dividirNombreSoda($p['nombre'] ?? 'Soda Italiana');
                $sodas_catalogo[] = [
                    'id'               => (int)$p['id'],
                    'nombre'           => $p['nombre'],
                    'linea1'           => $nombrePartes['linea1'],
                    'linea2'           => $nombrePartes['linea2'],
                    'categoria'        => strtolower($p['categoria_slug'] ?? 'clasicas'),
                    'categoria_nombre' => $p['categoria_nombre'] ?? 'Clásicas',
                    'precio'           => (float)$p['precio'],
                    'stock'            => (int)$p['stock'],
                    'imagen'           => $imgInfo['src'],
                    'imagen_modo'      => $imgInfo['modo']
                ];
            }
        }

        $this->render('pedidos', [
            'usuario_logueado' => $usuario_logueado,
            'usuario_nombre' => $usuario_nombre,
            'usuario_rol' => $usuario_rol,
            'es_admin' => $es_admin,
            'sodas_catalogo' => $sodas_catalogo
        ]);
    }

    /**
     * Helper para resolver imagen nítida del producto
     */
    private function resolverImagenPedido($prod, $basePath) {
        $img = trim((string)($prod['imagen'] ?? ''));
        $mapaDisenoPorArchivo = [
            'soda-fresa.png'        => 'prod-fresa.png',
            'soda-mora.png'         => 'prod-mora.png',
            'soda-maracuya.png'     => 'prod-maracuya.png',
            'soda-manzana.png'      => 'prod-manzana.png',
            'soda-cereza.png'       => 'prod-cereza.png',
            'soda-durazno.png'      => 'prod-durazno.png',
            'soda-frutos-rojos.png' => 'prod-frutos-rojos.png',
            'soda-limon-menta.png'  => 'prod-limon-menta.png',
            'soda-mango-biche.png'  => 'prod-mango-biche.png',
            'soda-coco-pina.png'    => 'prod-coco-pina.png',
        ];

        if ($img !== '' && isset($mapaDisenoPorArchivo[$img])) {
            $archivoDiseno = $mapaDisenoPorArchivo[$img];
            if (file_exists(__DIR__ . '/../Public/img/diseno/' . $archivoDiseno)) {
                return ['src' => $basePath . 'img/diseno/' . $archivoDiseno, 'modo' => 'contain'];
            }
        }

        if ($img !== '') {
            if (file_exists(__DIR__ . '/../Public/img/productos/' . $img)) {
                return ['src' => $basePath . 'img/productos/' . $img, 'modo' => 'cover'];
            }
            if (file_exists(__DIR__ . '/../Public/img/' . $img)) {
                return ['src' => $basePath . 'img/' . $img, 'modo' => 'cover'];
            }
        }

        return ['src' => $basePath . 'img/diseno/prod-fresa.png', 'modo' => 'contain'];
    }

    /**
     * Helper para dividir el nombre en 2 líneas
     */
    private function dividirNombreSoda($nombre) {
        $nombre = trim((string)$nombre);
        if (preg_match('/^(Soda\s+Italiana)\s+(.+)$/iu', $nombre, $m)) {
            return ['linea1' => $m[1], 'linea2' => $m[2]];
        }
        return ['linea1' => $nombre, 'linea2' => ''];
    }

    /**
     * 1. Crear nuevo pedido (EXIGE SESIÓN DE USUARIO + CSRF)
     */
    public function crear() {
        $usuario = requerirLogin();
        requerirCsrf();

        $itemsRaw = $_POST['items'] ?? null;
        $items = [];

        if (is_string($itemsRaw)) {
            $items = json_decode($itemsRaw, true) ?: [];
        } elseif (is_array($itemsRaw)) {
            $items = $itemsRaw;
        }

        if (empty($items)) {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'El pedido debe contener al menos una soda.'
            ], 400);
        }

        $metodoPago = trim($_POST['metodo_pago'] ?? 'Efectivo');
        $extras = $_POST['extras'] ?? ($_POST['extras_total'] ?? null);

        $usuarioId = (int)$usuario['id'];
        $resultado = $this->pedidoModel->crearPedido($usuarioId, $items, $metodoPago, $extras);

        if ($resultado['ok']) {
            responderJsonSeguro([
                'ok' => true,
                'success' => true,
                'mensaje' => $resultado['mensaje'],
                'data' => $resultado['data'],
                'codigo_pedido' => $resultado['data']['codigo_pedido'],
                'total' => $resultado['data']['total'],
                'total_formateado' => $resultado['data']['total_formateado']
            ], $resultado['codigo_http'] ?? 201);
        } else {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => $resultado['mensaje']
            ], $resultado['codigo_http'] ?? 400);
        }
    }

    /**
     * 2. Listar pedidos (EXIGE SESIÓN: Admin ve todos, Cliente ve solo los suyos)
     */
    public function listar() {
        $usuario = requerirLogin();

        if (esAdmin()) {
            $estado = $_GET['estado'] ?? null;
            $limite = isset($_GET['limite']) ? (int)$_GET['limite'] : 50;
            $pedidos = $this->pedidoModel->listarTodos($limite, $estado);
        } else {
            $limite = isset($_GET['limite']) ? (int)$_GET['limite'] : 20;
            $pedidos = $this->pedidoModel->listarPorUsuario((int)$usuario['id'], $limite);
        }

        responderJsonSeguro([
            'ok' => true,
            'success' => true,
            'pedidos' => $pedidos,
            'data' => $pedidos
        ], 200);
    }

    /**
     * 3. Obtener métricas para el dashboard (SOLO ADMINISTRADOR)
     */
    public function metricas() {
        requerirAdmin();

        $metricasHoy = $this->pedidoModel->obtenerMetricasHoy();
        $ventasSemana = $this->pedidoModel->obtenerVentasSemana();

        responderJsonSeguro([
            'ok' => true,
            'success' => true,
            'data' => [
                'ventas_hoy' => (float)$metricasHoy['ventas_hoy'],
                'ventas_hoy_formateado' => '$ ' . number_format((float)$metricasHoy['ventas_hoy'], 0, ',', '.'),
                'pedidos_hoy' => (int)$metricasHoy['pedidos_hoy'],
                'ventas_semana' => $ventasSemana
            ],
            'ventas_hoy' => (float)$metricasHoy['ventas_hoy'],
            'ventas_hoy_formateado' => '$ ' . number_format((float)$metricasHoy['ventas_hoy'], 0, ',', '.'),
            'pedidos_hoy' => (int)$metricasHoy['pedidos_hoy'],
            'ventas_semana' => $ventasSemana
        ], 200);
    }

    /**
     * 4. Cambiar el estado de un pedido (SOLO ADMINISTRADOR + CSRF)
     */
    public function cambiar_estado() {
        $usuario = requerirAdmin();
        requerirCsrf();

        $pedidoId = (int)($_POST['pedido_id'] ?? $_POST['id'] ?? 0);
        $nuevoEstado = trim($_POST['estado'] ?? '');

        if ($pedidoId <= 0 || empty($nuevoEstado)) {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'Datos incompletos para actualizar estado del pedido.'
            ], 400);
        }

        $usuarioId = (int)($usuario['id'] ?? 0);
        $resultado = $this->pedidoModel->cambiarEstado($pedidoId, $nuevoEstado, $usuarioId);

        // Correo al cliente cuando su pedido queda entregado (si falla, el cambio de estado sigue normal)
        if (!empty($resultado['ok']) && strtolower($resultado['nuevo_estado'] ?? $nuevoEstado) === 'entregado') {
            $pedidoInfo = $this->pedidoModel->buscarPorId($pedidoId);
            if ($pedidoInfo) {
                $items = !empty($pedidoInfo['items']) ? $pedidoInfo['items'] : $this->pedidoModel->obtenerDetallesPorPedidoId($pedidoId);
                require_once __DIR__ . '/../Config/Mailer.php';
                enviarCorreoPedidoEntregado($pedidoInfo, $items ?: []);
            }
        }

        $httpCode = $resultado['codigo_http'] ?? ($resultado['ok'] ? 200 : 400);
        responderJsonSeguro([
            'ok' => $resultado['ok'],
            'success' => $resultado['ok'],
            'mensaje' => $resultado['mensaje'],
            'data' => [
                'pedido_id' => $pedidoId,
                'codigo_pedido' => $resultado['codigo_pedido'] ?? '',
                'nuevo_estado' => $resultado['nuevo_estado'] ?? $nuevoEstado
            ]
        ], $httpCode);
    }

    /**
     * 5. Obtener datos completos de ticket de compra (Fase 28)
     */
    public function ticket() {
        $usuario = requerirLogin();

        $pedidoId = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_GET['pedido_id']) ? (int)$_GET['pedido_id'] : 0);
        if ($pedidoId <= 0) {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'El pedido solicitado no existe.'
            ], 404);
        }

        $pedido = $this->pedidoModel->buscarPorId($pedidoId);
        if (!$pedido) {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'El pedido solicitado no existe.'
            ], 404);
        }

        $usuarioIdSesion = (int)($usuario['id'] ?? 0);
        $pedidoUsuarioId = (int)($pedido['usuario_id'] ?? 0);
        $esAdmin = esAdmin();

        if (!$esAdmin && $pedidoUsuarioId !== $usuarioIdSesion) {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'Acceso denegado: no tienes permiso para ver este ticket.'
            ], 403);
        }

        $contacto = [];
        $contactoPath = __DIR__ . '/../Config/contacto.php';
        if (file_exists($contactoPath)) {
            $contacto = require $contactoPath;
        }

        $subtotal = (float)($pedido['subtotal'] ?? 0.00);
        $descuento = (float)($pedido['descuento'] ?? 0.00);
        $total = (float)($pedido['total'] ?? 0.00);
        $extras = max(0.00, round($total - $subtotal + $descuento, 2));

        $detallesRaw = !empty($pedido['items']) ? $pedido['items'] : $this->pedidoModel->obtenerDetallesPorPedidoId($pedidoId);
        $bebidas = [];

        foreach ($detallesRaw as $det) {
            $cant = (int)($det['cantidad'] ?? 1);
            $precioUnit = (float)($det['precio_unitario'] ?? 0.00);
            $itemSubtotal = (float)($det['subtotal'] ?? ($cant * $precioUnit));
            $tamano = !empty($det['notas']) ? trim($det['notas']) : '16 oz';

            $bebidas[] = [
                'producto_id' => (int)($det['producto_id'] ?? 0),
                'nombre' => $det['producto_nombre'] ?? 'Soda Italiana',
                'cantidad' => $cant,
                'tamano' => $tamano,
                'notas' => $tamano,
                'precio_unitario' => $precioUnit,
                'subtotal' => $itemSubtotal,
                'precio_unitario_formateado' => '$ ' . number_format($precioUnit, 0, ',', '.'),
                'subtotal_formateado' => '$ ' . number_format($itemSubtotal, 0, ',', '.')
            ];
        }

        $clienteNombre = $pedido['cliente_nombre'] ?? ($pedido['usuario_nombre'] ?? 'Cliente');

        $ticketData = [
            'id' => (int)$pedido['id'],
            'codigo' => $pedido['codigo_pedido'] ?? sprintf('PED-%06d', $pedido['id']),
            'fecha_hora' => $pedido['fecha_pedido'],
            'fecha' => $pedido['fecha_pedido'],
            'fecha_formateada' => $pedido['fecha_formateada'] ?? date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])),
            'estado' => $pedido['estado'] ?? 'pendiente',
            'estado_label' => $pedido['estado_label'] ?? ucfirst($pedido['estado'] ?? 'Pendiente'),
            'estado_class' => $pedido['estado_class'] ?? 'status-preparing',
            'metodo_pago' => $pedido['metodo_pago'] ?? 'Efectivo',
            'cliente' => $clienteNombre,
            'cliente_nombre' => $clienteNombre,
            'cliente_telefono' => $pedido['cliente_telefono'] ?? '',
            'bebidas' => $bebidas,
            'items' => $bebidas,
            'subtotal' => $subtotal,
            'subtotal_formateado' => '$ ' . number_format($subtotal, 0, ',', '.'),
            'descuento' => $descuento,
            'descuento_formateado' => '$ ' . number_format($descuento, 0, ',', '.'),
            'extras' => $extras,
            'extras_formateado' => '$ ' . number_format($extras, 0, ',', '.'),
            'total' => $total,
            'total_formateado' => '$ ' . number_format($total, 0, ',', '.'),
            'tienda' => [
                'nombre' => 'Fancy Italian Soda',
                'eslogan' => 'Refrescantes y Únicas',
                'direccion' => $contacto['direccion'] ?? 'Carrera 15 # 82-40, Zona Rosa, Bogotá',
                'telefono' => $contacto['telefono'] ?? '+57 310 555 0199',
                'horario' => $contacto['horario'] ?? 'Lun - Dom: 10:00 a.m. - 9:00 p.m.'
            ]
        ];

        responderJsonSeguro([
            'ok' => true,
            'success' => true,
            'data' => $ticketData,
            'ticket' => $ticketData
        ], 200);
    }
}

// Bloque de compatibilidad directa para llamadas fetch: Controllers/PedidoController.php?action=...
if (basename(str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '')) === 'PedidoController.php') {
    $ctrl = new PedidoController();
    $action = $_GET['action'] ?? $_POST['action'] ?? '';

    switch ($action) {
        case 'crear':
            $ctrl->crear();
            break;
        case 'listar':
            $ctrl->listar();
            break;
        case 'metricas':
            $ctrl->metricas();
            break;
        case 'cambiar_estado':
            $ctrl->cambiar_estado();
            break;
        case 'ticket':
            $ctrl->ticket();
            break;
        default:
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'Acción no válida.'
            ], 400);
            break;
    }
}
