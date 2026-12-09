<?php
/**
 * Fancy Italian Soda - HomeController
 * Controlador para la Tienda Pública / Landing Page (Index) y Página Nosotros
 */

require_once __DIR__ . '/../Config/bootstrap.php';
require_once __DIR__ . '/Controller.php';

class HomeController extends Controller
{
    /**
     * Muestra la página principal de la tienda
     */
    public function index(): void
    {
        $usuario_logueado = $_SESSION['usuario'] ?? null;
        $usuario_id = (int)($usuario_logueado['id'] ?? 0);

        $productoModel = new Producto($this->db);
        $categoriaModel = new Categoria($this->db);
        $favoritoModel = new Favorito($this->db);

        // Categorías activas
        $categorias_bd = $categoriaModel->listarActivas();

        // Productos destacados (exactamente las 4 sodas del mockup oficial)
        $todos_activos = $productoModel->listarTodos(true);
        $prods_mostrar = array_slice($todos_activos, 0, 4);

        $descripciones_mockup = [
            1 => 'Refrescante y dulce, con el auténtico sabor de la fresa.',
            2 => 'Un toque frutal y refrescante de mora azul.',
            3 => 'Exótica, cítrica y llena de frescura.',
            4 => 'Ligera, refrescante y con un sabor único.'
        ];

        // Contacto
        $contacto = require __DIR__ . '/../Config/contacto.php';

        // Favoritos del usuario si está autenticado
        $ids_favoritos = [];
        if ($usuario_id > 0) {
            $favs_usuario = $favoritoModel->listarPorUsuario($usuario_id);
            $ids_favoritos = array_map(fn($f) => (int)$f['id'], $favs_usuario);
        }

        $this->render('index', [
            'titulo_pagina'        => 'Fancy Italian Soda - Tienda Oficial',
            'usuario_logueado'     => $usuario_logueado,
            'usuario_id'           => $usuario_id,
            'categorias_bd'        => $categorias_bd,
            'prods_mostrar'        => $prods_mostrar,
            'descripciones_mockup' => $descripciones_mockup,
            'contacto'             => $contacto,
            'ids_favoritos'        => $ids_favoritos,
        ]);
    }

    /**
     * Muestra la página Nosotros
     */
    public function nosotros(): void
    {
        $usuario_logueado = $_SESSION['usuario'] ?? null;
        $contacto = require __DIR__ . '/../Config/contacto.php';

        $this->render('nosotros', [
            'titulo_pagina'    => 'Nosotros - Fancy Italian Soda',
            'usuario_logueado' => $usuario_logueado,
            'contacto'         => $contacto,
        ]);
    }
}
