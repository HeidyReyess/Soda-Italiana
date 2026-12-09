<?php
/**
 * Fancy Italian Soda - PerfilController
 * Maneja la visualización y actualización del perfil del usuario mediante el modelo Usuario
 */

require_once __DIR__ . '/../Config/bootstrap.php';
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../Config/nivel_cliente.php';

class PerfilController extends Controller {

    private $usuarioModel;

    public function __construct($db = null) {
        parent::__construct($db);
        $this->usuarioModel = $this->model('Usuario');
    }

    /**
     * Muestra la vista de perfil del usuario
     */
    public function index() {
        $usuario_logueado = $this->requireLogin();
        $usuario_id = (int)($usuario_logueado['id'] ?? 0);
        $es_admin = esAdmin();
        $base_path = $this->basePath;

        $perfil = [
            'nombre' => $usuario_logueado['nombre'] ?? 'Usuario',
            'email' => $usuario_logueado['email'] ?? '',
            'telefono' => '',
            'avatar' => '',
            'rol' => $usuario_logueado['rol'] ?? 'Cliente',
            'notif_pedidos' => 1,
            'notif_promos' => 1,
            'created_at' => null,
        ];

        $fila = $this->usuarioModel->obtenerPerfilCompleto($usuario_id);
        if ($fila) {
            $perfil = array_merge($perfil, $fila);
            if (empty($perfil['telefono']) && !empty($fila['telefono_cliente'])) {
                $perfil['telefono'] = $fila['telefono_cliente'];
            }
        }

        $usuario_nombre = $perfil['nombre'];
        $usuario_rol = $perfil['rol'];

        $partes = preg_split('/\s+/', trim($perfil['nombre'])) ?: [];
        $iniciales = '';
        if (!empty($partes)) {
            $iniciales .= mb_strtoupper(mb_substr($partes[0], 0, 1));
            if (count($partes) > 1) {
                $iniciales .= mb_strtoupper(mb_substr(end($partes), 0, 1));
            }
        }
        $iniciales = $iniciales !== '' ? $iniciales : 'SI';

        $avatar_url = '';
        if (!empty($perfil['avatar']) && strpos($perfil['avatar'], 'avatars/') === 0
            && is_file(__DIR__ . '/../Public/img/' . $perfil['avatar'])) {
            $avatar_url = asset($base_path . 'img/' . $perfil['avatar']);
        }

        $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
        $fecha_registro = '—';
        if (!empty($perfil['created_at']) && ($ts = strtotime($perfil['created_at']))) {
            $fecha_registro = date('j', $ts) . ' de ' . $meses[(int) date('n', $ts) - 1] . ' de ' . date('Y', $ts);
        }

        $nivel = calcularNivelCliente($es_admin ? 0 : totalComprasUsuario($this->db, $usuario_id));
        $circ = 2 * M_PI * 54;
        $offset = $circ * (1 - $nivel['progreso']);
        $telefono_mostrar = !empty($perfil['telefono']) ? $perfil['telefono'] : 'Sin teléfono registrado';

        $this->render('perfil', [
            'usuario_logueado' => $usuario_logueado,
            'usuario_id'       => $usuario_id,
            'es_admin'         => $es_admin,
            'perfil'           => $perfil,
            'usuario_nombre'   => $usuario_nombre,
            'usuario_rol'      => $usuario_rol,
            'iniciales'        => $iniciales,
            'avatar_url'       => $avatar_url,
            'fecha_registro'   => $fecha_registro,
            'nivel'            => $nivel,
            'circ'             => $circ,
            'offset'           => $offset,
            'telefono_mostrar' => $telefono_mostrar
        ]);
    }

    public function actualizar() {
        $usuarioSesion = requerirLogin();
        requerirCsrf();

        $usuarioId = (int)($usuarioSesion['id'] ?? 0);

        $nombre = trim((string) ($_POST['nombre'] ?? ''));
        $telefono = trim((string) ($_POST['telefono'] ?? ''));

        $largoNombre = mb_strlen($nombre);
        if ($largoNombre < 3 || $largoNombre > 100) {
            responderJsonSeguro(['ok' => false, 'mensaje' => 'El nombre debe tener entre 3 y 100 caracteres.'], 400);
        }
        if ($telefono !== '' && !preg_match('/^\+?[0-9 ()\-]{7,20}$/', $telefono)) {
            responderJsonSeguro(['ok' => false, 'mensaje' => 'Escribe un teléfono válido (solo números, espacios, +, - o paréntesis).'], 400);
        }
        $telefonoDb = ($telefono === '') ? null : $telefono;

        $ok = $this->usuarioModel->actualizarPerfil($usuarioId, $nombre, $telefonoDb);
        if (!$ok) {
            responderJsonSeguro(['ok' => false, 'mensaje' => 'No se pudo actualizar tu perfil.'], 500);
        }

        $_SESSION['usuario']['nombre'] = $nombre;

        responderJsonSeguro([
            'ok' => true,
            'mensaje' => 'Tus datos se guardaron correctamente.',
            'nombre' => $nombre,
            'telefono' => $telefono,
        ]);
    }

    public function cambiar_password() {
        $usuarioSesion = requerirLogin();
        requerirCsrf();

        $usuarioId = (int)($usuarioSesion['id'] ?? 0);

        $actual = (string) ($_POST['password_actual'] ?? '');
        $nueva = (string) ($_POST['password_nueva'] ?? '');
        $confirm = (string) ($_POST['password_confirm'] ?? '');

        if ($actual === '' || $nueva === '' || $confirm === '') {
            responderJsonSeguro(['ok' => false, 'mensaje' => 'Completa todos los campos de contraseña.'], 400);
        }
        if ($nueva !== $confirm) {
            responderJsonSeguro(['ok' => false, 'mensaje' => 'La confirmación no coincide con la nueva contraseña.'], 400);
        }
        if (mb_strlen($nueva) < 6) {
            responderJsonSeguro(['ok' => false, 'mensaje' => 'La nueva contraseña debe tener al menos 6 caracteres.'], 400);
        }

        $passwordHash = $this->usuarioModel->obtenerPasswordHash($usuarioId);

        if (!$passwordHash || !password_verify($actual, $passwordHash)) {
            responderJsonSeguro(['ok' => false, 'mensaje' => 'La contraseña actual no es correcta.'], 400);
        }

        $hash = password_hash($nueva, PASSWORD_DEFAULT);
        $ok = $this->usuarioModel->actualizarPassword($usuarioId, $hash);

        if (!$ok) {
            responderJsonSeguro(['ok' => false, 'mensaje' => 'No se pudo actualizar la contraseña.'], 500);
        }

        responderJsonSeguro(['ok' => true, 'mensaje' => 'Contraseña actualizada correctamente.']);
    }

    public function subir_avatar() {
        $usuarioSesion = requerirLogin();
        requerirCsrf();

        $usuarioId = (int)($usuarioSesion['id'] ?? 0);

        if (empty($_FILES['avatar']) || !is_uploaded_file($_FILES['avatar']['tmp_name'])) {
            responderJsonSeguro(['ok' => false, 'mensaje' => 'No se subió ningún archivo.'], 400);
        }

        $file = $_FILES['avatar'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            responderJsonSeguro(['ok' => false, 'mensaje' => 'Error al subir el archivo (código ' . $file['error'] . ').'], 400);
        }

        $maxBytes = 2 * 1024 * 1024;
        if ($file['size'] > $maxBytes) {
            responderJsonSeguro(['ok' => false, 'mensaje' => 'La foto no debe superar los 2 MB.'], 400);
        }

        $permitidos = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!isset($permitidos[$mime])) {
            responderJsonSeguro(['ok' => false, 'mensaje' => 'Solo se permiten imágenes JPG, PNG o WEBP.'], 400);
        }
        $ext = $permitidos[$mime];

        $dirAvatars = __DIR__ . '/../Public/img/avatars';
        if (!is_dir($dirAvatars)) {
            @mkdir($dirAvatars, 0755, true);
        }
        if (!is_writable($dirAvatars)) {
            responderJsonSeguro(['ok' => false, 'mensaje' => 'El servidor no puede guardar la imagen.'], 500);
        }

        $nombreArchivo = 'usr_' . $usuarioId . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        $rutaDestino = $dirAvatars . '/' . $nombreArchivo;

        if (!move_uploaded_file($file['tmp_name'], $rutaDestino)) {
            responderJsonSeguro(['ok' => false, 'mensaje' => 'No se pudo mover el archivo al destino.'], 500);
        }

        $relativoDb = 'avatars/' . $nombreArchivo;

        $viejo = $this->usuarioModel->obtenerAvatar($usuarioId);
        $ok = $this->usuarioModel->actualizarAvatar($usuarioId, $relativoDb);

        if (!$ok) {
            @unlink($rutaDestino);
            responderJsonSeguro(['ok' => false, 'mensaje' => 'No se pudo actualizar tu avatar en la base de datos.'], 500);
        }

        if (!empty($viejo) && strpos($viejo, 'avatars/') === 0) {
            $archivoViejo = __DIR__ . '/../Public/img/' . $viejo;
            if (is_file($archivoViejo)) {
                @unlink($archivoViejo);
            }
        }

        $_SESSION['usuario']['avatar'] = $relativoDb;

        responderJsonSeguro([
            'ok' => true,
            'mensaje' => 'Foto de perfil actualizada correctamente.',
            'avatar_url' => asset($this->basePath . 'img/' . $relativoDb),
        ]);
    }

    public function preferencias() {
        $usuarioSesion = requerirLogin();
        requerirCsrf();

        $usuarioId = (int)($usuarioSesion['id'] ?? 0);

        $notifPedidos = !empty($_POST['notif_pedidos']) ? 1 : 0;
        $notifPromos = !empty($_POST['notif_promos']) ? 1 : 0;

        $ok = $this->usuarioModel->actualizarPreferencias($usuarioId, $notifPedidos, $notifPromos);

        if (!$ok) {
            responderJsonSeguro(['ok' => false, 'mensaje' => 'No se pudieron guardar las preferencias.'], 500);
        }

        responderJsonSeguro([
            'ok' => true,
            'mensaje' => 'Preferencias guardadas.',
            'notif_pedidos' => $notifPedidos,
            'notif_promos' => $notifPromos,
        ]);
    }
}

// Bloque de compatibilidad directa para llamadas fetch: Controllers/PerfilController.php?action=...
if (basename(str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '')) === 'PerfilController.php') {
    $ctrl = new PerfilController();
    $action = $_GET['action'] ?? $_POST['action'] ?? '';

    switch ($action) {
        case 'actualizar':
            $ctrl->actualizar();
            break;
        case 'cambiar_password':
            $ctrl->cambiar_password();
            break;
        case 'subir_avatar':
            $ctrl->subir_avatar();
            break;
        case 'preferencias':
            $ctrl->preferencias();
            break;
        default:
            responderJsonSeguro(['ok' => false, 'mensaje' => 'Acción no válida.'], 400);
            break;
    }
}
