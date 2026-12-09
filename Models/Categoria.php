<?php
/**
 * Fancy Italian Soda - Modelo Categoria
 * Gestión de categorías con consultas preparadas
 */

require_once __DIR__ . '/../Config/Database.php';

class Categoria {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: getDBConnection();
    }

    /**
     * Lista todas las categorías activas
     */
    public function listarActivas() {
        if (!$this->conn) return [];
        $res = $this->conn->query("SELECT id, nombre, slug, descripcion, icono, color_gradiente, estado FROM categorias WHERE estado = 'activo' ORDER BY id ASC");
        $lista = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $lista[] = $row;
            }
        }
        return $lista;
    }

    /**
     * Busca una categoría por ID
     */
    public function buscarPorId($id) {
        if (!$this->conn) return null;
        $stmt = $this->conn->prepare("SELECT * FROM categorias WHERE id = ? LIMIT 1");
        if (!$stmt) return null;

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $cat = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        return $cat;
    }

    /**
     * Busca una categoría por slug
     */
    public function buscarPorSlug($slug) {
        if (!$this->conn) return null;
        $stmt = $this->conn->prepare("SELECT * FROM categorias WHERE slug = ? LIMIT 1");
        if (!$stmt) return null;

        $stmt->bind_param("s", $slug);
        $stmt->execute();
        $res = $stmt->get_result();
        $cat = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        return $cat;
    }

    /**
     * Retorna el número de productos activos por categoría
     */
    public function contarProductosPorCategoria() {
        if (!$this->conn) return [];
        $sql = "SELECT c.id, c.slug, c.nombre, COUNT(p.id) AS total_productos 
                FROM categorias c 
                LEFT JOIN productos p ON c.id = p.categoria_id AND p.estado = 'activo' 
                WHERE c.estado = 'activo' 
                GROUP BY c.id, c.slug, c.nombre 
                ORDER BY c.id ASC";
        $res = $this->conn->query($sql);
        $conteo = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $conteo[$row['slug']] = (int)$row['total_productos'];
            }
        }
        return $conteo;
    }
}

