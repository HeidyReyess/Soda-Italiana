<?php
/**
 * Fancy Italian Soda - AuthController (MVC)
 * Controlador para Inicio de Sesión, Registro y Cierre de Sesión
 */

require_once __DIR__ . '/../Config/bootstrap.php';
require_once __DIR__ . '/Controller.php';

class AuthController extends Controller
{
    private Usuario $usuarioModel;

    public function __construct()
    {
        parent::__construct();
        $this->usuarioModel = new Usuario($this->db);
    }

    /**
     * Muestra la vista de Inicio de Sesión
     */
    public function mostrarLogin(): void
    {
        if (isset($_SESSION['usuario'])) {
            $this->redirect('/dashboard');
        }

        $saved_email = $_COOKIE['soda_user_email'] ?? '';
        $csrf_token = obtenerCsrfToken();

        $this->render('login', [
            'titulo_pagina' => 'Fancy Italian Soda - Iniciar Sesión',
            'saved_email'   => $saved_email,
            'csrf_token'    => $csrf_token,
        ]);
    }

    /**
     * Muestra la vista de Registro
     */
    public function mostrarRegistro(): void
    {
        if (isset($_SESSION['usuario'])) {
            $this->redirect('/dashboard');
        }

        $csrf_token = obtenerCsrfToken();

        $this->render('register', [
            'titulo_pagina' => 'Fancy Italian Soda - Crear Cuenta',
            'csrf_token'    => $csrf_token,
        ]);
    }

    /**
     * Procesa el inicio de sesión
     */
    public function login(): void
    {
        $isAjax = $this->esAjax();

        if (!validarCsrfToken()) {
            $this->responderJson([
                'ok'      => false,
                'success' => false,
                'mensaje' => 'Token CSRF inválido o ausente. Por favor recarga la página.',
                'message' => 'Token CSRF inválido o ausente. Por favor recarga la página.'
            ], $isAjax, 'login?error=csrf', 403);
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $recordarme = isset($_POST['recordarme']) && $_POST['recordarme'] === '1';

        if (empty($email) || empty($password)) {
            $this->responderJson([
                'ok'      => false,
                'success' => false,
                'mensaje' => 'Por favor completa todos los campos requeridos.',
                'message' => 'Por favor completa todos los campos requeridos.'
            ], $isAjax, 'login?error=empty');
            return;
        }

        if (!$this->db || $this->db->connect_error) {
            $this->responderJson([
                'ok'      => false,
                'success' => false,
                'mensaje' => 'Error de conexión con la base de datos. Por favor verifica que el servicio de MySQL esté activo.',
                'message' => 'Error de conexión con la base de datos.'
            ], $isAjax, 'login?error=db');
            return;
        }

        $usuario = $this->usuarioModel->buscarPorEmail($email);

        if (!$usuario) {
            $this->responderJson([
                'ok'      => false,
                'success' => false,
                'mensaje' => 'El correo electrónico o la contraseña son incorrectos.',
                'message' => 'El correo electrónico o la contraseña son incorrectos.'
            ], $isAjax, 'login?error=credentials');
            return;
        }

        if (strtolower(trim($usuario['estado'] ?? '')) !== 'activo') {
            $this->responderJson([
                'ok'      => false,
                'success' => false,
                'mensaje' => 'Tu cuenta se encuentra inactiva. Contacta al administrador.',
                'message' => 'Tu cuenta se encuentra inactiva. Contacta al administrador.'
            ], $isAjax, 'login?error=inactive');
            return;
        }

        if (!password_verify($password, $usuario['password'])) {
            $this->responderJson([
                'ok'      => false,
                'success' => false,
                'mensaje' => 'El correo electrónico o la contraseña son incorrectos.',
                'message' => 'El correo electrónico o la contraseña son incorrectos.'
            ], $isAjax, 'login?error=credentials');
            return;
        }

        $this->iniciarSesionUsuario((int)$usuario['id'], $usuario['nombre'], $usuario['email'], $usuario['rol']);

        if ($recordarme) {
            setcookie('soda_user_email', $usuario['email'], time() + (86400 * 30), "/");
        } else {
            setcookie('soda_user_email', '', time() - 3600, "/");
        }

        $rolUser = strtolower(trim($usuario['rol'] ?? ''));
        $redirectTarget = ($rolUser === 'administrador' || $rolUser === 'admin') ? 'dashboard_admin' : 'dashboard_cliente';

        $this->responderJson([
            'ok'       => true,
            'success'  => true,
            'mensaje'  => "¡Bienvenido/a de nuevo, {$usuario['nombre']}!",
            'message'  => "¡Bienvenido/a de nuevo, {$usuario['nombre']}!",
            'redirect' => $redirectTarget,
            'data'     => [
                'id'     => (int)$usuario['id'],
                'nombre' => $usuario['nombre'],
                'email'  => $usuario['email'],
                'rol'    => $usuario['rol']
            ],
            'usuario'  => [
                'id'     => (int)$usuario['id'],
                'nombre' => $usuario['nombre'],
                'email'  => $usuario['email'],
                'rol'    => $usuario['rol']
            ]
        ], $isAjax, $redirectTarget);
    }

    /**
     * Procesa el registro de nuevos usuarios
     */
    public function register(): void
    {
        $isAjax = $this->esAjax();

        if (!validarCsrfToken()) {
            $this->responderJson([
                'ok'      => false,
                'success' => false,
                'mensaje' => 'Token CSRF inválido o ausente. Por favor recarga la página.',
                'message' => 'Token CSRF inválido o ausente. Por favor recarga la página.'
            ], $isAjax, 'register?error=csrf', 403);
            return;
        }

        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $confirm_password = trim($_POST['confirm_password'] ?? $_POST['password_confirm'] ?? '');

        if (empty($nombre) || empty($email) || empty($password) || empty($confirm_password)) {
            $this->responderJson([
                'ok'      => false,
                'success' => false,
                'mensaje' => 'Por favor completa todos los campos del formulario.',
                'message' => 'Por favor completa todos los campos del formulario.'
            ], $isAjax, 'register?error=empty');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->responderJson([
                'ok'      => false,
                'success' => false,
                'mensaje' => 'El formato del correo electrónico no es válido.',
                'message' => 'El formato del correo electrónico no es válido.'
            ], $isAjax, 'register?error=email');
            return;
        }

        if (strlen($password) < 6) {
            $this->responderJson([
                'ok'      => false,
                'success' => false,
                'mensaje' => 'La contraseña debe tener al menos 6 caracteres.',
                'message' => 'La contraseña debe tener al menos 6 caracteres.'
            ], $isAjax, 'register?error=length');
            return;
        }

        if ($password !== $confirm_password) {
            $this->responderJson([
                'ok'      => false,
                'success' => false,
                'mensaje' => 'Las contraseñas no coinciden. Por favor verifícalas.',
                'message' => 'Las contraseñas no coinciden. Por favor verifícalas.'
            ], $isAjax, 'register?error=match');
            return;
        }

        if (!$this->db || $this->db->connect_error) {
            $this->responderJson([
                'ok'      => false,
                'success' => false,
                'mensaje' => 'Error de conexión con la base de datos.',
                'message' => 'Error de conexión con la base de datos.'
            ], $isAjax, 'register?error=db');
            return;
        }

        if ($this->usuarioModel->emailExiste($email)) {
            $this->responderJson([
                'ok'      => false,
                'success' => false,
                'mensaje' => 'Este correo electrónico ya está registrado. Intenta iniciar sesión.',
                'message' => 'Este correo electrónico ya está registrado. Intenta iniciar sesión.'
            ], $isAjax, 'register?error=exists');
            return;
        }

        $hashPassword = password_hash($password, PASSWORD_BCRYPT);
        $rol = 'Cliente';

        $nuevoId = $this->usuarioModel->crear($nombre, $email, $telefono, $hashPassword, $rol);

        if ($nuevoId) {
            $this->iniciarSesionUsuario((int)$nuevoId, $nombre, $email, $rol);

            // Correo de bienvenida al cliente (si el envío falla, el registro sigue normal)
            require_once __DIR__ . '/../Config/Mailer.php';
            enviarCorreoBienvenida($email, $nombre);

            $this->responderJson([
                'ok'       => true,
                'success'  => true,
                'mensaje'  => '¡Tu cuenta ha sido creada exitosamente! Bienvenido a Fancy Italian Soda.',
                'message'  => '¡Tu cuenta ha sido creada exitosamente! Bienvenido a Fancy Italian Soda.',
                'redirect' => 'dashboard_cliente',
                'data'     => [
                    'id'     => (int)$nuevoId,
                    'nombre' => $nombre,
                    'email'  => $email,
                    'rol'    => $rol
                ]
            ], $isAjax, 'dashboard_cliente');
        } else {
            error_log("Error al crear usuario en registro: {$email}");
            $this->responderJson([
                'ok'      => false,
                'success' => false,
                'mensaje' => 'Ocurrió un error al crear la cuenta. Por favor intenta de nuevo.',
                'message' => 'Ocurrió un error al crear la cuenta. Por favor intenta de nuevo.'
            ], $isAjax, 'register?error=insert');
        }
    }

    /**
     * Autenticación con Google (placeholder limpio)
     */
    public function google(): void
    {
        $this->responderJson([
            'ok'      => false,
            'success' => false,
            'mensaje' => 'El inicio de sesión con Google no está configurado actualmente.',
            'message' => 'El inicio de sesión con Google no está configurado actualmente.'
        ], $this->esAjax(), 'login?error=google_not_configured');
    }

    /**
     * Cierra la sesión de forma limpia e invalida cookies
     */
    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        setcookie('soda_user_email', '', time() - 3600, "/");

        $cambiar_cuenta = (isset($_GET['cambiar']) && (string)$_GET['cambiar'] === '1');
        $query = $cambiar_cuenta ? '?cambiar=1' : '?logout=1';
        $this->redirect('/login' . $query);
    }

    private function iniciarSesionUsuario(int $id, string $nombre, string $email, string $rol): void
    {
        session_regenerate_id(true);
        $_SESSION['usuario'] = [
            'id'          => $id,
            'nombre'      => $nombre,
            'email'       => $email,
            'rol'         => $rol,
            'hora_inicio' => time()
        ];
    }

    private function esAjax(): bool
    {
        return (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') || 
               (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) ||
               (isset($_POST['is_ajax']) && $_POST['is_ajax'] === '1') ||
               (isset($_GET['is_ajax']) && $_GET['is_ajax'] === '1');
    }

    private function responderJson(array $data, bool $isAjax, string $redirectFallback = '', int $httpCode = 200): void
    {
        http_response_code($httpCode);
        $baseUrl = $this->baseUrl;
        $target = !empty($data['redirect']) ? $data['redirect'] : $redirectFallback;
        $target = ltrim($target, '/');
        $redirectUrl = ($baseUrl !== '' ? $baseUrl : '') . '/' . $target;

        if ($isAjax) {
            $data['redirect_url'] = $redirectUrl;
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($data, JSON_UNESCAPED_UNICODE);
            exit;
        } else {
            header("Location: " . $redirectUrl);
            exit;
        }
    }
}

// ─────────────────────────────────────────────────────────────
// Compatibilidad directa con peticiones a Controllers/AuthController.php?action=...
// ─────────────────────────────────────────────────────────────
if (basename(str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '')) === 'AuthController.php') {
    require_once __DIR__ . '/../Config/bootstrap.php';
    $authCtrl = new AuthController();
    $action = $_GET['action'] ?? $_POST['action'] ?? '';
    match ($action) {
        'login'    => $authCtrl->login(),
        'register' => $authCtrl->register(),
        'logout'   => $authCtrl->logout(),
        'google'   => $authCtrl->google(),
        default    => responderJsonSeguro([
            'ok'      => false,
            'success' => false,
            'mensaje' => 'Acción de autenticación no válida.'
        ], 400),
    };
}
