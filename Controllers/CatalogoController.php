<?php
/**
 * Fancy Italian Soda - CatalogoController
 * Gestiona la visualización del catálogo de productos y sus categorías
 */

require_once __DIR__ . '/../Config/bootstrap.php';
require_once __DIR__ . '/Controller.php';

class CatalogoController extends Controller {

    public function index() {
        $usuario_logueado = $this->requireLogin();
        $usuario_nombre = $usuario_logueado['nombre'] ?? 'Usuario';
        $usuario_rol = $usuario_logueado['rol'] ?? 'Cliente';
        $es_admin = esAdmin();

        $productoModel = $this->model('Producto');
        $categoriaModel = $this->model('Categoria');

        $categorias_db = $categoriaModel->listarActivas();
        $conteos_cat = $categoriaModel->contarProductosPorCategoria();
        $productos_raw = $productoModel->listarTodos(!$es_admin);

        $base_path = $this->basePath;
        $base_url = $this->baseUrl;

        $productos_catalogo = [];
        foreach ($productos_raw as $p) {
            $img = $p['imagen'] ?? '';
            if (empty($img)) {
                $imgSrc = $base_path . 'img/dash-soda-fresa.png';
            } elseif (strpos($img, 'http') === 0 || strpos($img, '/') === 0) {
                $imgSrc = $img;
            } elseif (strpos($img, 'productos/') === 0) {
                $imgSrc = $base_path . 'img/' . $img;
            } elseif (strpos($img, 'Public/') === 0) {
                $imgSrc = ($base_url ?: '') . '/' . $img;
            } else {
                $versionBlanca = preg_replace('/^soda-/', 'prod-', $img);
                if ($versionBlanca !== $img && file_exists(__DIR__ . '/../Public/img/diseno/' . $versionBlanca)) {
                    $imgSrc = asset($base_path . 'img/diseno/' . $versionBlanca);
                } else {
                    $imgSrc = $base_path . 'img/' . $img;
                }
            }
            $p['imagen_url'] = $imgSrc;
            $productos_catalogo[] = $p;
        }

        $conteo_todas = count($productos_catalogo);
        $conteo_clasicas = $conteos_cat['clasicas'] ?? 0;
        $conteo_frutales = $conteos_cat['frutales'] ?? 0;
        $conteo_tropicales = $conteos_cat['tropicales'] ?? 0;
        $conteo_especiales = $conteos_cat['especiales'] ?? 0;

        $this->render('catalogo', [
            'usuario_logueado' => $usuario_logueado,
            'usuario_nombre' => $usuario_nombre,
            'usuario_rol' => $usuario_rol,
            'es_admin' => $es_admin,
            'categorias_db' => $categorias_db,
            'conteos_cat' => $conteos_cat,
            'productos_catalogo' => $productos_catalogo,
            'conteo_todas' => $conteo_todas,
            'conteo_clasicas' => $conteo_clasicas,
            'conteo_frutales' => $conteo_frutales,
            'conteo_tropicales' => $conteo_tropicales,
            'conteo_especiales' => $conteo_especiales
        ]);
    }
}
