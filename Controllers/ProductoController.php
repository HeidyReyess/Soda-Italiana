<?php
/**
 * Fancy Italian Soda - ProductoController
 * Maneja operaciones CRUD para el Catálogo de Productos con control de acceso y CSRF
 */

require_once __DIR__ . '/../Config/bootstrap.php';
require_once __DIR__ . '/Controller.php';

class ProductoController extends Controller {

    private $productoModel;
    private $categoriaModel;

    public function __construct($db = null) {
        parent::__construct($db);
        $this->productoModel = $this->model('Producto');
        $this->categoriaModel = $this->model('Categoria');
    }

    /**
     * 1. Listar productos (PÚBLICO - No exige sesión)
     */
    public function listar() {
        $categoria = $_GET['categoria'] ?? 'todas';
        $busqueda = $_GET['buscar'] ?? null;
        $orden = $_GET['orden'] ?? 'id_asc';

        // Si el usuario es admin puede ver inactivos; si es cliente o visitante solo activos
        $soloActivos = !esAdmin();

        $productos = $this->productoModel->listarTodos($soloActivos, $categoria, $busqueda, $orden);
        $categorias = $this->categoriaModel->listarActivas();
        $conteo = $this->categoriaModel->contarProductosPorCategoria();

        responderJsonSeguro([
            'ok' => true,
            'success' => true,
            'productos' => $productos,
            'data' => $productos,
            'categorias' => $categorias,
            'conteo' => $conteo
        ], 200);
    }

    /**
     * 2. Obtener un producto por ID (PÚBLICO)
     */
    public function obtener() {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'ID de producto inválido.'
            ], 400);
        }

        $prod = $this->productoModel->buscarPorId($id);
        if (!$prod) {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'El producto no existe.'
            ], 404);
        }

        responderJsonSeguro([
            'ok' => true,
            'success' => true,
            'data' => $prod,
            'producto' => $prod
        ], 200);
    }

    /**
     * 3. Crear nuevo producto (SOLO ADMINISTRADOR + CSRF)
     */
    public function crear() {
        requerirAdmin();
        requerirCsrf();

        $nombre = trim($_POST['nombre'] ?? '');
        $categoria_id = (int)($_POST['categoria_id'] ?? 1);
        $precio = (float)($_POST['precio'] ?? 0);
        $stock = isset($_POST['stock']) ? (int)$_POST['stock'] : 40;
        $stock_minimo = isset($_POST['stock_minimo']) ? (int)$_POST['stock_minimo'] : 10;
        $descripcion = trim($_POST['descripcion'] ?? 'Refrescante Soda Italiana artesanal.');
        $estado = ($_POST['estado'] ?? 'activo') === 'inactivo' ? 'inactivo' : 'activo';
        $destacado = isset($_POST['destacado']) ? (int)$_POST['destacado'] : 1;

        if (empty($nombre)) {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'El nombre del producto es obligatorio.'
            ], 400);
        }

        if ($precio <= 0) {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'El precio debe ser un valor mayor a cero.'
            ], 400);
        }

        // Validar categoría existente
        $cat = $this->categoriaModel->buscarPorId($categoria_id);
        if (!$cat) {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'La categoría seleccionada no es válida.'
            ], 400);
        }

        // Manejo de subida de imagen
        $nombreImagen = $this->procesarSubidaImagen();
        if (!$nombreImagen) {
            // Fallback a imagen enviada por formulario o predeterminada
            $nombreImagen = trim($_POST['imagen'] ?? 'soda-fresa.png');
            if (empty($nombreImagen)) {
                $nombreImagen = 'soda-fresa.png';
            }
        }

        $nuevoId = $this->productoModel->crear($categoria_id, $nombre, $descripcion, $precio, $nombreImagen, $stock, $stock_minimo, $destacado, $estado);

        if ($nuevoId) {
            responderJsonSeguro([
                'ok' => true,
                'success' => true,
                'mensaje' => "¡Producto '{$nombre}' creado con éxito!",
                'data' => [
                    'id' => (int)$nuevoId,
                    'nombre' => $nombre,
                    'precio' => $precio,
                    'imagen' => $nombreImagen
                ],
                'id' => (int)$nuevoId
            ], 201);
        } else {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'Error interno al registrar el producto.'
            ], 500);
        }
    }

    /**
     * 4. Editar un producto existente (SOLO ADMINISTRADOR + CSRF)
     */
    public function editar() {
        requerirAdmin();
        requerirCsrf();

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'ID de producto inválido.'
            ], 400);
        }

        // Verificar si el producto existe antes de actualizar
        $prodExistente = $this->productoModel->buscarPorId($id);
        if (!$prodExistente) {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'El producto a editar no existe.'
            ], 404);
        }

        $nombre = trim($_POST['nombre'] ?? $prodExistente['nombre']);
        $categoria_id = (int)($_POST['categoria_id'] ?? $prodExistente['categoria_id']);
        $precio = (float)($_POST['precio'] ?? $prodExistente['precio']);
        $descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : ($prodExistente['descripcion'] ?? '');
        $estado = ($_POST['estado'] ?? $prodExistente['estado']) === 'inactivo' ? 'inactivo' : 'activo';
        $stock = isset($_POST['stock']) ? (int)$_POST['stock'] : (int)$prodExistente['stock'];
        $stock_minimo = isset($_POST['stock_minimo']) ? (int)$_POST['stock_minimo'] : (int)$prodExistente['stock_minimo'];

        if (empty($nombre)) {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'El nombre del producto no puede quedar vacío.'
            ], 400);
        }

        if ($precio <= 0) {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'El precio debe ser un número mayor a cero.'
            ], 400);
        }

        // Subida de imagen si viene un nuevo archivo
        $nuevaImagen = $this->procesarSubidaImagen();
        if (!$nuevaImagen && !empty($_POST['imagen'])) {
            $nuevaImagen = trim($_POST['imagen']);
        }
        $imagenFinal = $nuevaImagen ?: $prodExistente['imagen'];

        $actualizado = $this->productoModel->actualizar($id, $categoria_id, $nombre, $descripcion, $precio, $imagenFinal, $stock, $stock_minimo, $estado);

        if ($actualizado) {
            responderJsonSeguro([
                'ok' => true,
                'success' => true,
                'mensaje' => "¡Producto '{$nombre}' actualizado correctamente!",
                'data' => [
                    'id' => $id,
                    'nombre' => $nombre,
                    'precio' => $precio,
                    'imagen' => $imagenFinal
                ]
            ], 200);
        } else {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'No se realizaron cambios o hubo un error al actualizar.'
            ], 500);
        }
    }

    /**
     * 5. Eliminar un producto (SOLO ADMINISTRADOR + CSRF)
     */
    public function eliminar() {
        requerirAdmin();
        requerirCsrf();

        $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
        if ($id <= 0) {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'ID de producto inválido.'
            ], 400);
        }

        // Verificar si el producto existe antes de intentar eliminar
        $prodExistente = $this->productoModel->buscarPorId($id);
        if (!$prodExistente) {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'El producto a eliminar no existe o ya fue eliminado.'
            ], 404);
        }

        $eliminado = $this->productoModel->eliminar($id);
        if ($eliminado) {
            responderJsonSeguro([
                'ok' => true,
                'success' => true,
                'mensaje' => "Producto '{$prodExistente['nombre']}' eliminado correctamente del catálogo."
            ], 200);
        } else {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'Error al eliminar el producto.'
            ], 500);
        }
    }

    /**
     * Procesa la subida de imagen validando tipo y tamaño (máx 2MB)
     */
    private function procesarSubidaImagen() {
        $archivo = $_FILES['imagen_archivo'] ?? $_FILES['imagen'] ?? null;
        if (!$archivo || empty($archivo['tmp_name']) || $archivo['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        // Validar tamaño máximo: 2 MB
        $maxBytes = 2 * 1024 * 1024;
        if ($archivo['size'] > $maxBytes) {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'La imagen es demasiado pesada. El tamaño máximo permitido es de 2 MB.'
            ], 400);
        }

        // Validar tipo MIME
        $mimesPermitidos = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeDetectado = finfo_file($finfo, $archivo['tmp_name']);
        finfo_close($finfo);

        if (!isset($mimesPermitidos[$mimeDetectado])) {
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'Formato de imagen inválido. Solo se admiten archivos JPG, PNG y WEBP.'
            ], 400);
        }

        $extension = $mimesPermitidos[$mimeDetectado];
        $nombreUnico = 'prod_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
        $destinoCarpeta = __DIR__ . '/../Public/img/productos/';

        if (!is_dir($destinoCarpeta)) {
            @mkdir($destinoCarpeta, 0755, true);
        }

        $rutaFinal = $destinoCarpeta . $nombreUnico;
        if (move_uploaded_file($archivo['tmp_name'], $rutaFinal)) {
            return 'productos/' . $nombreUnico;
        }

        return null;
    }
}

// Bloque de compatibilidad directa para llamadas fetch: Controllers/ProductoController.php?action=...
if (basename(str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '')) === 'ProductoController.php') {
    $ctrl = new ProductoController();
    $action = $_GET['action'] ?? $_POST['action'] ?? '';

    switch ($action) {
        case 'listar':
            $ctrl->listar();
            break;
        case 'obtener':
            $ctrl->obtener();
            break;
        case 'crear':
            $ctrl->crear();
            break;
        case 'editar':
            $ctrl->editar();
            break;
        case 'eliminar':
            $ctrl->eliminar();
            break;
        default:
            responderJsonSeguro([
                'ok' => false,
                'success' => false,
                'mensaje' => 'Acción no permitida.'
            ], 400);
            break;
    }
}
