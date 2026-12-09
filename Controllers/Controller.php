<?php
/**
 * Fancy Italian Soda - Controlador Base (Fase 29 MVC)
 * Provee conexión a BD, resolución de URLs base, helpers de renderizado y control de acceso
 */

abstract class Controller
{
    protected mysqli $db;
    protected string $baseUrl;
    protected string $basePath;

    public function __construct()
    {
        $this->db = getDBConnection();
        $this->baseUrl = obtenerBaseUrl();
        $this->basePath = obtenerBasePath();
    }

    /**
     * Renderiza una vista inyectando las variables preparadas
     */
    protected function render(string $vista, array $datos = []): void
    {
        $datos += [
            'base_url'  => $this->baseUrl,
            'base_path' => $this->basePath,
        ];

        // Si el usuario autenticado es administrador y la vista no recibió $notificaciones,
        // se preparan automáticamente desde el Modelo Notificacion para que la campana funcione en cualquier vista
        if (esAdmin() && !isset($datos['notificaciones'])) {
            $notifModel = new Notificacion($this->db);
            $datos['notificaciones'] = $notifModel->obtenerParaAdmin();
        }

        extract($datos, EXTR_SKIP);
        require __DIR__ . '/../Views/' . $vista . '.php';
    }

    /**
     * Redirige a una ruta relativa a la raíz de la app
     */
    protected function redirect(string $ruta): never
    {
        $destino = (str_starts_with($ruta, 'http://') || str_starts_with($ruta, 'https://'))
            ? $ruta
            : ($this->baseUrl . (str_starts_with($ruta, '/') ? $ruta : '/' . $ruta));

        header('Location: ' . $destino);
        exit;
    }

    /**
     * Exige que exista una sesión de usuario activa (redirige a login si no)
     */
    protected function requireLogin(): array
    {
        $u = $_SESSION['usuario'] ?? null;
        if (!$u) {
            $this->redirect('login');
        }
        return $u;
    }

    /**
     * Exige que el usuario tenga rol de administrador (redirige cliente a su dashboard)
     */
    protected function requireAdmin(): array
    {
        $u = $this->requireLogin();
        if (!esAdmin()) {
            $this->redirect('dashboard_cliente');
        }
        return $u;
    }

    /**
     * Exige que el usuario tenga rol de cliente (redirige admin a dashboard_admin)
     */
    protected function requireClient(): array
    {
        $u = $this->requireLogin();
        if (esAdmin()) {
            $this->redirect('dashboard_admin');
        }
        return $u;
    }

    /**
     * Instancia un modelo pasándole la conexión activa
     */
    protected function model(string $modelo)
    {
        if (!class_exists($modelo)) {
            $archivo = __DIR__ . '/../Models/' . $modelo . '.php';
            if (file_exists($archivo)) {
                require_once $archivo;
            }
        }
        return new $modelo($this->db);
    }

    /**
     * Responde JSON estructurado y termina la ejecución
     */
    protected function json(array $data, int $httpCode = 200): never
    {
        responderJsonSeguro($data, $httpCode);
    }
}
