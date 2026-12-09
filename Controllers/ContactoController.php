<?php
/**
 * Fancy Italian Soda - ContactoController
 * Gestiona el envío público de mensajes de contacto (con CSRF)
 * y la consulta/lectura exclusiva para Administradores.
 */

require_once __DIR__ . '/../Config/bootstrap.php';
require_once __DIR__ . '/Controller.php';

class ContactoController extends Controller {

    private $mensajeModel;

    public function __construct($db = null) {
        parent::__construct($db);
        $this->mensajeModel = $this->model('MensajeContacto');
    }

    public function enviar() {
        $metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if ($metodo !== 'POST') {
            responderJsonSeguro([
                'ok' => false,
                'mensaje' => 'Método no permitido. Utiliza POST.'
            ], 405);
        }

        requerirCsrf();

        $nombre   = trim((string)($_POST['nombre'] ?? ''));
        $email    = trim((string)($_POST['email'] ?? ''));
        $telefono = trim((string)($_POST['telefono'] ?? ''));
        $mensaje  = trim((string)($_POST['mensaje'] ?? ''));

        $errores = [];

        if (mb_strlen($nombre) < 3 || mb_strlen($nombre) > 100) {
            $errores['nombre'] = 'El nombre debe tener entre 3 y 100 caracteres.';
        }

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores['email'] = 'Por favor proporciona un correo electrónico válido.';
        }

        if (!empty($telefono) && !preg_match('/^[0-9+\s\-()]{7,20}$/', $telefono)) {
            $errores['telefono'] = 'El teléfono contiene un formato no válido.';
        }

        if (mb_strlen($mensaje) < 10 || mb_strlen($mensaje) > 2000) {
            $errores['mensaje'] = 'El mensaje debe tener entre 10 y 2000 caracteres.';
        }

        if (!empty($errores)) {
            responderJsonSeguro([
                'ok' => false,
                'mensaje' => 'Hay errores en el formulario. Por favor revisa los datos ingresados.',
                'errores' => $errores
            ], 422);
        }

        $nuevoId = $this->mensajeModel->crear($nombre, $email, $telefono, $mensaje);

        if ($nuevoId) {
            responderJsonSeguro([
                'ok' => true,
                'success' => true,
                'mensaje' => '¡Gracias por comunicarte con Fancy Italian Soda! Hemos recibido tu mensaje y te responderemos lo antes posible.',
                'data' => [
                    'id' => (int)$nuevoId,
                    'nombre' => $nombre,
                    'email' => $email
                ]
            ], 200);
        }

        responderJsonSeguro([
            'ok' => false,
            'mensaje' => 'No se pudo guardar el mensaje. Inténtalo más tarde.'
        ], 500);
    }

    public function listar() {
        requerirAdmin();

        $limite = isset($_GET['limite']) ? max(1, min(100, (int)$_GET['limite'])) : 20;
        $mensajes = $this->mensajeModel->listarRecientes($limite);
        $sinLeer = $this->mensajeModel->contarNoLeidos();

        responderJsonSeguro([
            'ok' => true,
            'success' => true,
            'total' => count($mensajes),
            'sin_leer' => $sinLeer,
            'mensajes' => $mensajes,
            'data' => $mensajes
        ], 200);
    }

    public function marcar_leido() {
        requerirAdmin();
        requerirCsrf();

        $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
        if ($id <= 0) {
            responderJsonSeguro([
                'ok' => false,
                'mensaje' => 'ID de mensaje no válido.'
            ], 400);
        }

        $ok = $this->mensajeModel->marcarLeido($id);

        if ($ok) {
            responderJsonSeguro([
                'ok' => true,
                'success' => true,
                'mensaje' => 'Mensaje marcado como leído.',
                'id' => $id
            ], 200);
        }

        responderJsonSeguro(['ok' => false, 'mensaje' => 'No se pudo actualizar el estado del mensaje.'], 500);
    }
}

// Bloque de compatibilidad directa para llamadas fetch: Controllers/ContactoController.php?action=...
if (basename(str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '')) === 'ContactoController.php') {
    $ctrl = new ContactoController();
    $action = $_GET['action'] ?? $_POST['action'] ?? '';

    switch ($action) {
        case 'enviar':
            $ctrl->enviar();
            break;
        case 'listar':
            $ctrl->listar();
            break;
        case 'marcar_leido':
            $ctrl->marcar_leido();
            break;
        default:
            responderJsonSeguro([
                'ok' => false,
                'mensaje' => 'Acción no válida en Contacto.'
            ], 400);
            break;
    }
}
