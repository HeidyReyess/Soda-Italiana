<?php
/**
 * Fancy Italian Soda - Front Controller Central
 * Enruta todas las solicitudes hacia el Controlador y Acción correspondientes
 * mediante lista blanca estricta y validación de métodos HTTP.
 */

require_once __DIR__ . '/Config/bootstrap.php';

// 1. Obtener la ruta solicitada
$url = trim($_GET['url'] ?? '', '/');

// Si no viene por parámetro url, extraerlo de REQUEST_URI
if ($url === '') {
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
    $baseUrl = obtenerBaseUrl();
    if ($baseUrl !== '' && str_starts_with($uri, $baseUrl)) {
        $uri = substr($uri, strlen($baseUrl));
    }
    $url = trim($uri, '/');
}

// Limpiar extensiones .php si vienen en la URL (ej. catalogo.php -> catalogo)
$url = preg_replace('/\.php$/i', '', $url);

// 2. Método HTTP de la petición
$metodoHttp = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

// 3. Tabla / Lista blanca de rutas mapeadas
// Formato: 'ruta' => ['Controlador', 'accion', ['METODOS_PERMITIDOS']]
$rutas = [
    // Rutas públicas y navegación principal
    ''                  => ['HomeController', 'index', ['GET']],
    'inicio'            => ['HomeController', 'index', ['GET']],
    'index'             => ['HomeController', 'index', ['GET']],
    'nosotros'          => ['HomeController', 'nosotros', ['GET']],

    // Autenticación
    'login'             => ['AuthController', 'mostrarLogin', ['GET']],
    'login/post'        => ['AuthController', 'login', ['POST']],
    'register'          => ['AuthController', 'mostrarRegistro', ['GET']],
    'register/post'     => ['AuthController', 'register', ['POST']],
    'logout'            => ['AuthController', 'logout', ['GET', 'POST']],
    'auth/google'       => ['AuthController', 'google', ['GET', 'POST']],

    // Dashboards
    'dashboard'         => ['DashboardController', 'index', ['GET']],
    'dashboard/admin'   => ['DashboardController', 'admin', ['GET']],
    'dashboard_admin'   => ['DashboardController', 'admin', ['GET']],
    'dashboard/cliente' => ['DashboardController', 'cliente', ['GET']],
    'dashboard_cliente' => ['DashboardController', 'cliente', ['GET']],

    // Módulos
    'catalogo'          => ['CatalogoController', 'index', ['GET']],
    'pedidos'           => ['PedidoController', 'index', ['GET']],
    'inventario'        => ['InventarioController', 'index', ['GET']],
    'favoritos'         => ['FavoritoController', 'index', ['GET']],
    'perfil'            => ['PerfilController', 'index', ['GET']],
    'clientes'          => ['ClienteController', 'index', ['GET']],
    'reportes'          => ['ReporteController', 'index', ['GET']],

    // Endpoints API / Acciones
    'producto/listar'          => ['ProductoController', 'listar', ['GET']],
    'producto/obtener'         => ['ProductoController', 'obtener', ['GET']],
    'producto/crear'           => ['ProductoController', 'crear', ['POST']],
    'producto/editar'          => ['ProductoController', 'editar', ['POST']],
    'producto/eliminar'        => ['ProductoController', 'eliminar', ['POST']],

    'pedido/crear'             => ['PedidoController', 'crear', ['POST']],
    'pedido/listar'            => ['PedidoController', 'listar', ['GET']],
    'pedido/metricas'          => ['PedidoController', 'metricas', ['GET']],
    'pedido/cambiar_estado'    => ['PedidoController', 'cambiar_estado', ['POST']],
    'pedido/ticket'            => ['PedidoController', 'ticket', ['GET']],

    'inventario/consolidado'   => ['InventarioController', 'consolidado', ['GET']],
    'inventario/movimientos'   => ['InventarioController', 'movimientos', ['GET']],
    'inventario/ajustar_stock' => ['InventarioController', 'ajustar_stock', ['POST']],

    'favorito/listar'          => ['FavoritoController', 'listar', ['GET']],
    'favorito/agregar'         => ['FavoritoController', 'agregar', ['POST']],
    'favorito/eliminar'        => ['FavoritoController', 'eliminar', ['POST']],
    'favorito/toggle'          => ['FavoritoController', 'toggle', ['POST']],

    'perfil/actualizar'        => ['PerfilController', 'actualizar', ['POST']],
    'perfil/cambiar_password'  => ['PerfilController', 'cambiar_password', ['POST']],
    'perfil/subir_avatar'      => ['PerfilController', 'subir_avatar', ['POST']],
    'perfil/preferencias'      => ['PerfilController', 'preferencias', ['POST']],

    'contacto/enviar'          => ['ContactoController', 'enviar', ['POST']],
    'contacto/listar'          => ['ContactoController', 'listar', ['GET']],
    'contacto/marcar_leido'    => ['ContactoController', 'marcar_leido', ['POST']],

    '404'                      => ['ErrorController', 'notFound', ['GET', 'POST']],
];

// Si es un POST directo hacia login o register sin sufijo, mapearlo a su acción de procesamiento POST
if ($metodoHttp === 'POST') {
    if ($url === 'login') {
        $url = 'login/post';
    } elseif ($url === 'register') {
        $url = 'register/post';
    }
}

// 4. Despacho con Lista Blanca y Validación de Método HTTP
if (isset($rutas[$url])) {
    [$controladorClase, $accion, $metodosPermitidos] = $rutas[$url];

    // Validar método HTTP
    if (!in_array($metodoHttp, $metodosPermitidos, true)) {
        http_response_code(405);
        header('Allow: ' . implode(', ', $metodosPermitidos));
        if (str_starts_with($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') || isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode([
                'ok' => false,
                'mensaje' => "Método {$metodoHttp} no permitido para esta ruta. Métodos válidos: " . implode(', ', $metodosPermitidos)
            ], JSON_UNESCAPED_UNICODE);
        } else {
            echo "<h1>405 Método no permitido</h1><p>El método {$metodoHttp} no está permitido para esta ruta.</p>";
        }
        exit;
    }

    if (class_exists($controladorClase) && method_exists($controladorClase, $accion)) {
        $instancia = new $controladorClase();
        $instancia->$accion();
        exit;
    }
}

// 5. Si la ruta no está en la lista blanca, responder 404 real mediante ErrorController
$errorController = new ErrorController();
$errorController->notFound();
