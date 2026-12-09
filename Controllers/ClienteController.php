<?php
/**
 * Fancy Italian Soda - ClienteController
 * Controlador para la gestión y visualización del directorio de clientes
 */

require_once __DIR__ . '/../Config/bootstrap.php';
require_once __DIR__ . '/Controller.php';

class ClienteController extends Controller {

    private $clienteModel;

    public function __construct($db = null) {
        parent::__construct($db);
        $this->clienteModel = $this->model('Cliente');
    }

    public function index() {
        $usuario_logueado = $this->requireAdmin();
        $usuario_nombre = $usuario_logueado['nombre'] ?? 'Administrador';
        $usuario_rol = $usuario_logueado['rol'] ?? 'Administrador';

        $clientes_lista = $this->clienteModel->listarTodos();

        // Foto de perfil de cada cliente (solo si subió una y el archivo existe)
        foreach ($clientes_lista as &$cli) {
            $cli['avatar_url'] = '';
            $avatar = (string)($cli['avatar'] ?? '');
            if ($avatar !== '' && strpos($avatar, 'avatars/') === 0
                && is_file(__DIR__ . '/../Public/img/' . $avatar)) {
                $cli['avatar_url'] = asset($this->basePath . 'img/' . $avatar);
            }
        }
        unset($cli);
        $metricas = $this->clienteModel->obtenerMetricas();

        $total_clientes = $metricas['total'] ?? 0;
        $clientes_activos = $metricas['activos'] ?? 0;
        $total_vendido_clientes = $metricas['total_compras'] ?? 0.0;

        $this->render('clientes', [
            'usuario_logueado'       => $usuario_logueado,
            'usuario_nombre'         => $usuario_nombre,
            'usuario_rol'            => $usuario_rol,
            'clientes_lista'         => $clientes_lista,
            'total_clientes'         => $total_clientes,
            'clientes_activos'       => $clientes_activos,
            'total_vendido_clientes' => $total_vendido_clientes
        ]);
    }
}
