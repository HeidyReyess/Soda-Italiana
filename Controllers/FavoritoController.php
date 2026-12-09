<?php
/**
 * Fancy Italian Soda - FavoritoController
 * Maneja la gestión de bebidas favoritas del cliente con control de acceso y CSRF
 */

require_once __DIR__ . '/../Config/bootstrap.php';
require_once __DIR__ . '/Controller.php';

class FavoritoController extends Controller {

    private $favoritoModel;

    public function __construct($db = null) {
        parent::__construct($db);
        $this->favoritoModel = $this->model('Favorito');
    }

    /**
     * Muestra la vista de favoritos
     */
    public function index() {
        $usuario_logueado = $this->requireLogin();
        $usuario_id = (int)($usuario_logueado['id'] ?? 0);
        $usuario_nombre = $usuario_logueado['nombre'] ?? 'Cliente';
        $usuario_rol = $usuario_logueado['rol'] ?? 'Cliente';

        $mis_favoritos = $this->favoritoModel->listarPorUsuario($usuario_id);

        $this->render('favoritos', [
            'usuario_logueado' => $usuario_logueado,
            'usuario_id'       => $usuario_id,
            'usuario_nombre'   => $usuario_nombre,
            'usuario_rol'      => $usuario_rol,
            'mis_favoritos'    => $mis_favoritos
        ]);
    }

    /**
     * 1. Listar favoritos del usuario autenticado
     */
    public function listar() {
        $usuario = requerirLogin();
        $favoritos = $this->favoritoModel->listarPorUsuario((int)$usuario['id']);

        responderJsonSeguro([
            'ok' => true,
            'data' => $favoritos,
            'total' => count($favoritos)
        ], 200);
    }

    /**
     * 2. Agregar a favoritos (Sesión + CSRF)
     */
    public function agregar() {
        $usuario = requerirLogin();
        requerirCsrf();

        $productoId = (int)($_POST['producto_id'] ?? $_POST['id'] ?? 0);
        if ($productoId <= 0) {
            responderJsonSeguro(['ok' => false, 'mensaje' => 'ID de producto inválido.'], 400);
        }

        if (!$this->favoritoModel->productoExisteYActivo($productoId)) {
            responderJsonSeguro([
                'ok' => false,
                'mensaje' => 'El producto especificado no existe o no se encuentra activo.'
            ], 404);
        }

        $usuarioId = (int)$usuario['id'];
        $resultado = $this->favoritoModel->agregar($usuarioId, $productoId);

        if ($resultado) {
            responderJsonSeguro([
                'ok' => true,
                'mensaje' => 'Soda agregada a tus favoritos.',
                'es_favorito' => true
            ], 200);
        } else {
            responderJsonSeguro([
                'ok' => false,
                'mensaje' => 'Esta soda ya se encuentra en tus favoritos o no se pudo agregar.'
            ], 400);
        }
    }

    /**
     * 3. Eliminar de favoritos (Sesión + CSRF)
     */
    public function eliminar() {
        $usuario = requerirLogin();
        requerirCsrf();

        $productoId = (int)($_POST['producto_id'] ?? $_POST['id'] ?? 0);
        if ($productoId <= 0) {
            responderJsonSeguro(['ok' => false, 'mensaje' => 'ID de producto inválido.'], 400);
        }

        $usuarioId = (int)$usuario['id'];
        $resultado = $this->favoritoModel->eliminar($usuarioId, $productoId);

        if ($resultado) {
            responderJsonSeguro([
                'ok' => true,
                'mensaje' => 'Soda eliminada de tus favoritos.',
                'es_favorito' => false
            ], 200);
        } else {
            responderJsonSeguro([
                'ok' => false,
                'mensaje' => 'No se pudo eliminar el producto de favoritos.'
            ], 400);
        }
    }

    /**
     * 4. Alternar favorito (Toggle) (Sesión + CSRF)
     */
    public function toggle() {
        $usuario = requerirLogin();
        requerirCsrf();

        $productoId = (int)($_POST['producto_id'] ?? $_POST['id'] ?? 0);
        if ($productoId <= 0) {
            responderJsonSeguro(['ok' => false, 'mensaje' => 'ID de producto inválido.'], 400);
        }

        if (!$this->favoritoModel->productoExisteYActivo($productoId)) {
            responderJsonSeguro([
                'ok' => false,
                'mensaje' => 'El producto especificado no existe o no se encuentra activo.'
            ], 404);
        }

        $usuarioId = (int)$usuario['id'];
        $esFavorito = $this->favoritoModel->esFavorito($usuarioId, $productoId);

        if ($esFavorito) {
            $this->favoritoModel->eliminar($usuarioId, $productoId);
            responderJsonSeguro([
                'ok' => true,
                'mensaje' => 'Soda eliminada de tus favoritos.',
                'es_favorito' => false,
                'accion' => 'eliminado'
            ], 200);
        } else {
            $this->favoritoModel->agregar($usuarioId, $productoId);
            responderJsonSeguro([
                'ok' => true,
                'mensaje' => 'Soda agregada a tus favoritos.',
                'es_favorito' => true,
                'accion' => 'agregado'
            ], 200);
        }
    }
}

// Bloque de compatibilidad directa para llamadas fetch: Controllers/FavoritoController.php?action=...
if (basename(str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '')) === 'FavoritoController.php') {
    $ctrl = new FavoritoController();
    $action = $_GET['action'] ?? $_POST['action'] ?? '';

    switch ($action) {
        case 'listar':
            $ctrl->listar();
            break;
        case 'agregar':
            $ctrl->agregar();
            break;
        case 'eliminar':
            $ctrl->eliminar();
            break;
        case 'toggle':
            $ctrl->toggle();
            break;
        default:
            responderJsonSeguro([
                'ok' => false,
                'mensaje' => 'Acción no válida en Favoritos.'
            ], 400);
            break;
    }
}
