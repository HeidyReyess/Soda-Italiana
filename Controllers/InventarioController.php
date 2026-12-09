<?php
/**
 * Fancy Italian Soda - InventarioController
 * Gestión y ajuste de inventario para Sodas e Insumos (Solo Administrador + CSRF)
 */

require_once __DIR__ . '/../Config/bootstrap.php';
require_once __DIR__ . '/Controller.php';

class InventarioController extends Controller {

    private $inventarioModel;
    private $productoModel;
    private $movimientoModel;

    public function __construct($db = null) {
        parent::__construct($db);
        $this->inventarioModel = $this->model('Inventario');
        $this->productoModel = $this->model('Producto');
        $this->movimientoModel = $this->model('MovimientoInventario');
    }

    /**
     * Muestra la vista de control de inventario
     */
    public function index() {
        $usuario_logueado = $this->requireAdmin();
        $usuario_nombre = $usuario_logueado['nombre'] ?? 'Administrador';
        $usuario_rol = $usuario_logueado['rol'] ?? 'Administrador';

        $sodas = $this->productoModel->listarTodos(true);
        $insumos = $this->inventarioModel->listarInsumos();
        $ultimos_movimientos = $this->movimientoModel->listarUltimos(50);

        $sodas_bajo_stock = $this->productoModel->contarBajoStock();
        $insumos_bajo_stock = $this->inventarioModel->contarBajoStock();
        $total_alertas = $sodas_bajo_stock + $insumos_bajo_stock;

        $this->render('inventario', [
            'usuario_logueado'    => $usuario_logueado,
            'usuario_nombre'      => $usuario_nombre,
            'usuario_rol'         => $usuario_rol,
            'sodas'               => $sodas,
            'insumos'             => $insumos,
            'ultimos_movimientos' => $ultimos_movimientos,
            'sodas_bajo_stock'    => $sodas_bajo_stock,
            'insumos_bajo_stock'  => $insumos_bajo_stock,
            'total_alertas'       => $total_alertas
        ]);
    }

    /**
     * 1. Obtiene el consolidado de sodas e insumos (Admin)
     */
    public function consolidado() {
        requerirAdmin();

        $insumos = $this->inventarioModel->listarInsumos();
        $sodas = $this->productoModel->listarTodos(true);

        $sodasBajo = $this->productoModel->contarBajoStock();
        $insumosBajo = $this->inventarioModel->contarBajoStock();

        responderJsonSeguro([
            'ok' => true,
            'success' => true,
            'data' => [
                'insumos' => $insumos,
                'sodas' => $sodas,
                'alertas' => [
                    'sodas_bajo_stock' => $sodasBajo,
                    'insumos_bajo_stock' => $insumosBajo,
                    'total_alertas' => ($sodasBajo + $insumosBajo)
                ]
            ]
        ], 200);
    }

    /**
     * 2. Consulta los últimos movimientos de inventario (Admin)
     */
    public function movimientos() {
        requerirAdmin();
        $limite = isset($_GET['limite']) && is_numeric($_GET['limite']) ? (int)$_GET['limite'] : 50;
        $movimientos = $this->movimientoModel->listarUltimos($limite);

        responderJsonSeguro([
            'ok' => true,
            'success' => true,
            'data' => $movimientos
        ], 200);
    }

    /**
     * 3. Ajuste manual de stock de Sodas o Insumos (Admin + CSRF)
     */
    public function ajustar_stock() {
        $usuario = requerirAdmin();
        requerirCsrf();

        $tipo = trim(strtolower($_POST['tipo'] ?? 'soda'));
        $id = (int)($_POST['id'] ?? 0);
        $operacion = trim(strtolower($_POST['operacion'] ?? 'fijar'));
        $cantidad = (isset($_POST['cantidad']) && is_numeric($_POST['cantidad'])) ? (int)$_POST['cantidad'] : null;
        $nuevoStockPost = (isset($_POST['nuevo_stock']) && is_numeric($_POST['nuevo_stock'])) ? (int)$_POST['nuevo_stock'] : null;
        $motivo = trim($_POST['motivo'] ?? 'Ajuste manual de inventario');

        if ($id <= 0) {
            responderJsonSeguro(['ok' => false, 'mensaje' => 'ID de elemento a ajustar no válido.'], 400);
        }

        if (empty($motivo)) {
            $motivo = 'Ajuste de inventario por administrador';
        }

        if (!in_array($operacion, ['fijar', 'sumar', 'restar'])) {
            responderJsonSeguro([
                'ok' => false,
                'mensaje' => "Operación no válida: '{$operacion}'. Debe ser 'fijar', 'sumar' o 'restar'."
            ], 400);
        }

        if (($operacion === 'sumar' || $operacion === 'restar') && ($cantidad === null || $cantidad <= 0)) {
            responderJsonSeguro([
                'ok' => false,
                'mensaje' => "La cantidad para {$operacion} debe ser un número entero mayor que 0."
            ], 400);
        }

        if ($operacion === 'fijar' && ($nuevoStockPost === null || $nuevoStockPost < 0)) {
            responderJsonSeguro([
                'ok' => false,
                'mensaje' => 'El nuevo valor de stock debe ser un número entero mayor o igual a 0.'
            ], 400);
        }

        if ($tipo === 'soda' || $tipo === 'producto') {
            $producto = $this->productoModel->buscarPorId($id);
            if (!$producto) {
                responderJsonSeguro(['ok' => false, 'mensaje' => 'La soda especificada no existe en el catálogo.'], 404);
            }

            $stockActual = (int)$producto['stock'];
            $stockMinimo = (int)$producto['stock_minimo'];
            $nombre = $producto['nombre'];

            if ($operacion === 'fijar') {
                $nuevoStock = $nuevoStockPost;
            } elseif ($operacion === 'sumar') {
                $nuevoStock = $stockActual + $cantidad;
            } elseif ($operacion === 'restar') {
                $nuevoStock = $stockActual - $cantidad;
            } else {
                responderJsonSeguro(['ok' => false, 'mensaje' => 'Operación no soportada.'], 400);
            }

            if ($nuevoStock < 0) {
                responderJsonSeguro([
                    'ok' => false,
                    'mensaje' => "El stock resultante no puede ser negativo ({$nuevoStock}). Mínimo permitido: 0."
                ], 400);
            }

            $exito = $this->productoModel->ajustarStock($id, $nuevoStock);
            if (!$exito) {
                responderJsonSeguro(['ok' => false, 'mensaje' => 'Error al actualizar el stock de la soda.'], 500);
            }

            $usuarioId = (int)($usuario['id'] ?? 0);
            $this->movimientoModel->registrar('soda', $id, $stockActual, $nuevoStock, $motivo, $usuarioId);

            $estadoCalculado = 'optimo';
            if ($nuevoStock <= 0) {
                $estadoCalculado = 'agotado';
            } elseif ($nuevoStock <= $stockMinimo) {
                $estadoCalculado = 'bajo';
            }

            error_log("Ajuste Inventario Sodas [Admin: {$usuario['nombre']}]: ID {$id} ({$nombre}) de {$stockActual} a {$nuevoStock}. Motivo: {$motivo}");

            responderJsonSeguro([
                'ok' => true,
                'success' => true,
                'mensaje' => "Stock de '{$nombre}' actualizado a {$nuevoStock} uds. (Motivo: {$motivo}).",
                'data' => [
                    'tipo' => 'soda',
                    'id' => $id,
                    'nombre' => $nombre,
                    'stock_anterior' => $stockActual,
                    'stock_actual' => $nuevoStock,
                    'stock_minimo' => $stockMinimo,
                    'estado' => $estadoCalculado,
                    'motivo' => $motivo
                ]
            ], 200);

        } elseif ($tipo === 'insumo') {
            $insumo = $this->inventarioModel->buscarPorId($id);
            if (!$insumo) {
                responderJsonSeguro(['ok' => false, 'mensaje' => 'El insumo especificado no existe en inventario.'], 404);
            }

            $stockActual = (int)$insumo['stock_actual'];
            $stockMinimo = (int)$insumo['stock_minimo'];
            $nombre = $insumo['item'];
            $unidad = $insumo['unidad'];

            if ($operacion === 'fijar') {
                $nuevoStock = $nuevoStockPost;
            } elseif ($operacion === 'sumar') {
                $nuevoStock = $stockActual + $cantidad;
            } elseif ($operacion === 'restar') {
                $nuevoStock = $stockActual - $cantidad;
            } else {
                responderJsonSeguro(['ok' => false, 'mensaje' => 'Operación no soportada.'], 400);
            }

            if ($nuevoStock < 0) {
                responderJsonSeguro([
                    'ok' => false,
                    'mensaje' => "El stock resultante no puede ser negativo ({$nuevoStock}). Mínimo permitido: 0."
                ], 400);
            }

            $exito = $this->inventarioModel->ajustarStock($id, $nuevoStock);
            if (!$exito) {
                responderJsonSeguro(['ok' => false, 'mensaje' => 'Error al actualizar el stock del insumo.'], 500);
            }

            $usuarioId = (int)($usuario['id'] ?? 0);
            $this->movimientoModel->registrar('insumo', $id, $stockActual, $nuevoStock, $motivo, $usuarioId);

            $insumoActualizado = $this->inventarioModel->buscarPorId($id);
            $estadoCalculado = $insumoActualizado['estado'] ?? 'optimo';

            error_log("Ajuste Inventario Insumos [Admin: {$usuario['nombre']}]: ID {$id} ({$nombre}) de {$stockActual} a {$nuevoStock} {$unidad}. Motivo: {$motivo}");

            responderJsonSeguro([
                'ok' => true,
                'success' => true,
                'mensaje' => "Stock de '{$nombre}' actualizado a {$nuevoStock} {$unidad}. (Motivo: {$motivo}).",
                'data' => [
                    'tipo' => 'insumo',
                    'id' => $id,
                    'nombre' => $nombre,
                    'stock_anterior' => $stockActual,
                    'stock_actual' => $nuevoStock,
                    'stock_minimo' => $stockMinimo,
                    'unidad' => $unidad,
                    'estado' => $estadoCalculado,
                    'motivo' => $motivo
                ]
            ], 200);

        } else {
            responderJsonSeguro(['ok' => false, 'mensaje' => "Tipo de elemento inválido: '{$tipo}'. Debe ser 'soda' o 'insumo'."], 400);
        }
    }
}

// Bloque de compatibilidad directa para llamadas fetch: Controllers/InventarioController.php?action=...
if (basename(str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '')) === 'InventarioController.php') {
    $ctrl = new InventarioController();
    $action = $_GET['action'] ?? $_POST['action'] ?? '';

    switch ($action) {
        case 'listar':
        case 'consolidado':
            $ctrl->consolidado();
            break;
        case 'ajustar_stock':
            $ctrl->ajustar_stock();
            break;
        case 'movimientos':
            $ctrl->movimientos();
            break;
        default:
            responderJsonSeguro([
                'ok' => false,
                'mensaje' => 'Acción no válida en Inventario.'
            ], 400);
            break;
    }
}
