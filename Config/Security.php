<?php
/**
 * Fancy Italian Soda - Config/Security.php
 * Utilidades de seguridad centralizadas: CSRF, autenticación, autorización por rol,
 * configuración estricta de cookies de sesión y busteo de caché para assets.
 */

// 1. Configuración de Cookies de Sesión (HTTPOnly y SameSite=Lax)
if (session_status() === PHP_SESSION_NONE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
    
    // Configurar parámetros seguros de la cookie de sesión
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    
    session_start();
}

/**
 * Retorna la URL de un asset (CSS, JS, imágenes) agregando ?v=filemtime(...) para evitar caché obsoleta
 * @param string $path Ruta relativa o con prefijo (ej: 'Public/css/variables.css')
 * @return string Ruta con parámetro de versión timestamp
 */
function asset($path) {
    if (empty($path)) {
        return '';
    }

    // Remover posibles query strings previas
    $purePath = strtok($path, '?');

    // Limpiar prefijos '../' o './' para resolución en disco
    $normalized = preg_replace('/^(\.\.\/|\.\/)+/', '', $purePath);

    // Buscar en el sistema de archivos relativo a la raíz del proyecto
    $baseDir = dirname(__DIR__); // Directorio raíz de 'bebidas'
    $diskFile = $baseDir . '/' . ltrim($normalized, '/');

    if (!file_exists($diskFile)) {
        // Intentar dentro de Public/ si no venía en la ruta
        $diskFile = $baseDir . '/Public/' . ltrim($normalized, '/');
    }

    $version = file_exists($diskFile) ? filemtime($diskFile) : time();
    $separator = (strpos($path, '?') !== false) ? '&' : '?';

    return $path . $separator . 'v=' . $version;
}

/**
 * Inicializa y retorna el token CSRF de la sesión
 */
function obtenerCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Valida de forma estricta el token CSRF
 * Devuelve false si no hay token en sesión, si no se envió token, o si no coinciden.
 */
function validarCsrfToken() {
    $tokenSesion = $_SESSION['csrf_token'] ?? '';
    if (empty($tokenSesion)) {
        return false;
    }

    // El token puede recibirse por POST o por el header HTTP X-CSRF-Token
    $tokenEnviado = $_POST['csrf_token'] ?? '';
    if (empty($tokenEnviado) && !empty($_SERVER['HTTP_X_CSRF_TOKEN'])) {
        $tokenEnviado = $_SERVER['HTTP_X_CSRF_TOKEN'];
    }

    if (empty($tokenEnviado)) {
        return false;
    }

    return hash_equals($tokenSesion, $tokenEnviado);
}

/**
 * Exige validación CSRF para peticiones POST / PUT / DELETE
 * Si falla, responde 403 Forbidden y detiene la ejecución.
 */
function requerirCsrf() {
    $metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if (in_array($metodo, ['POST', 'PUT', 'DELETE', 'PATCH'])) {
        if (!validarCsrfToken()) {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'Token CSRF inválido o ausente. Por favor recarga la página.'
            ], 403);
            exit;
        }
    }
}

/**
 * Retorna el usuario de la sesión activa o null
 */
function obtenerUsuarioActual() {
    return $_SESSION['usuario'] ?? null;
}

/**
 * Comprueba si el usuario en sesión es administrador
 */
function esAdmin() {
    $usuario = obtenerUsuarioActual();
    if (!$usuario) return false;
    $rol = strtolower(trim($usuario['rol'] ?? ''));
    return ($rol === 'administrador' || $rol === 'admin');
}

/**
 * Exige que el usuario haya iniciado sesión (401 si no hay sesión)
 */
function requerirLogin() {
    $usuario = obtenerUsuarioActual();
    if (!$usuario) {
        responderJsonSeguro([
            'ok' => false,
            'success' => false,
            'mensaje' => 'Debes iniciar sesión para realizar esta acción.'
        ], 401);
        exit;
    }
    return $usuario;
}

/**
 * Exige que el usuario tenga rol de Administrador
 * 401 si no hay sesión iniciada, 403 si el rol es cliente o insuficiente
 */
function requerirAdmin() {
    $usuario = obtenerUsuarioActual();
    if (!$usuario) {
        responderJsonSeguro([
            'ok' => false,
            'success' => false,
            'mensaje' => 'Debes iniciar sesión para realizar esta acción.'
        ], 401);
        exit;
    }

    if (!esAdmin()) {
        responderJsonSeguro([
            'ok' => false,
            'success' => false,
            'mensaje' => 'Acceso denegado: se requieren permisos de administrador.'
        ], 403);
        exit;
    }

    return $usuario;
}

/**
 * Responde JSON con código HTTP y formato consistente
 */
function responderJsonSeguro($data, $httpCode = 200) {
    http_response_code($httpCode);
    if (!isset($data['success'])) {
        $data['success'] = !empty($data['ok']);
    }
    if (!isset($data['ok'])) {
        $data['ok'] = !empty($data['success']);
    }
    if (!isset($data['message']) && isset($data['mensaje'])) {
        $data['message'] = $data['mensaje'];
    }
    if (!isset($data['mensaje']) && isset($data['message'])) {
        $data['mensaje'] = $data['message'];
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
