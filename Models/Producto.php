<?php
/**
 * Fancy Italian Soda - Modelo Producto
 * Gestión de sodas italianas, stock y catálogo con consultas preparadas
 */

require_once __DIR__ . '/../Config/Database.php';

class Producto {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: getDBConnection();
    }

    /**
     * Lista productos con filtro opcional de categoría, búsqueda y ordenamiento
     */
    public function listarTodos($soloActivos = false, $categoriaSlug = null, $busqueda = null, $orden = 'p.id ASC') {
        if (!$this->conn) return [];

        $where = [];
        $params = [];
        $types = "";

        if ($soloActivos) {
            $where[] = "p.estado = 'activo'";
        }

        if ($categoriaSlug && $categoriaSlug !== 'todas') {
            $where[] = "c.slug = ?";
            $params[] = $categoriaSlug;
            $types .= "s";
        }

        if ($busqueda && trim($busqueda) !== '') {
            $where[] = "(p.nombre LIKE ? OR p.descripcion LIKE ?)";
            $searchTerm = '%' . trim($busqueda) . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $types .= "ss";
        }

        $sql = "SELECT p.*, c.nombre AS categoria_nombre, c.slug AS categoria_slug, c.color_gradiente 
                FROM productos p 
                LEFT JOIN categorias c ON p.categoria_id = c.id";

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        // Validar orden seguro
        $ordenesPermitidos = [
            'id_asc' => 'p.id ASC',
            'id_desc' => 'p.id DESC',
            'nombre_asc' => 'p.nombre ASC',
            'nombre_desc' => 'p.nombre DESC',
            'precio_asc' => 'p.precio ASC',
            'precio_desc' => 'p.precio DESC',
            'stock_asc' => 'p.stock ASC',
            'stock_desc' => 'p.stock DESC'
        ];
        $sql .= " ORDER BY " . ($ordenesPermitidos[$orden] ?? 'p.id ASC');

        if (empty($params)) {
            $res = $this->conn->query($sql);
            $lista = [];
            if ($res) {
                while ($row = $res->fetch_assoc()) {
                    $lista[] = $this->formatearProducto($row);
                }
            }
            return $lista;
        }

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return [];

        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $res = $stmt->get_result();
        $lista = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $lista[] = $this->formatearProducto($row);
            }
        }
        $stmt->close();
        return $lista;
    }

    /**
     * Busca un producto por ID
     */
    public function buscarPorId($id) {
        if (!$this->conn) return null;
        $id = (int)$id;
        $stmt = $this->conn->prepare("SELECT p.*, c.nombre AS categoria_nombre, c.slug AS categoria_slug 
                                      FROM productos p 
                                      LEFT JOIN categorias c ON p.categoria_id = c.id 
                                      WHERE p.id = ? LIMIT 1");
        if (!$stmt) return null;

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $prod = $res ? $res->fetch_assoc() : null;
        $stmt->close();

        return $prod ? $this->formatearProducto($prod) : null;
    }

    /**
     * Crea un nuevo producto
     */
    public function crear($categoriaId, $nombre, $descripcion, $precio, $imagen, $stock = 50, $stockMinimo = 10, $destacado = 1, $estado = 'activo') {
        if (!$this->conn) return false;
        $stmt = $this->conn->prepare("INSERT INTO productos (categoria_id, nombre, descripcion, precio, imagen, stock, stock_minimo, destacado, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) return false;

        $categoriaId = (int)$categoriaId;
        $precio = (float)$precio;
        $stock = (int)$stock;
        $stockMinimo = (int)$stockMinimo;
        $destacado = (int)$destacado;

        $stmt->bind_param("issdsiiis", $categoriaId, $nombre, $descripcion, $precio, $imagen, $stock, $stockMinimo, $destacado, $estado);
        $exito = $stmt->execute();
        $id = $exito ? $this->conn->insert_id : false;
        $stmt->close();
        return $id;
    }

    /**
     * Actualiza un producto existente
     */
    public function actualizar($id, $categoriaId, $nombre, $descripcion, $precio, $imagen = null, $stock = null, $stockMinimo = null, $estado = 'activo') {
        if (!$this->conn) return false;
        $id = (int)$id;

        if ($imagen) {
            $stmt = $this->conn->prepare("UPDATE productos SET categoria_id = ?, nombre = ?, descripcion = ?, precio = ?, imagen = ?, stock = COALESCE(?, stock), stock_minimo = COALESCE(?, stock_minimo), estado = ? WHERE id = ?");
            if (!$stmt) return false;
            $stmt->bind_param("issdsiisi", $categoriaId, $nombre, $descripcion, $precio, $imagen, $stock, $stockMinimo, $estado, $id);
        } else {
            $stmt = $this->conn->prepare("UPDATE productos SET categoria_id = ?, nombre = ?, descripcion = ?, precio = ?, stock = COALESCE(?, stock), stock_minimo = COALESCE(?, stock_minimo), estado = ? WHERE id = ?");
            if (!$stmt) return false;
            $stmt->bind_param("issdiisi", $categoriaId, $nombre, $descripcion, $precio, $stock, $stockMinimo, $estado, $id);
        }

        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }

    /**
     * Elimina un producto
     */
    public function eliminar($id) {
        if (!$this->conn) return false;
        $id = (int)$id;
        $stmt = $this->conn->prepare("DELETE FROM productos WHERE id = ?");
        if (!$stmt) return false;

        $stmt->bind_param("i", $id);
        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }

    /**
     * Verifica si hay stock suficiente para una cantidad solicitada
     */
    public function verificarStock($id, $cantidad) {
        if (!$this->conn) return false;
        $id = (int)$id;
        $cantidad = (int)$cantidad;

        $stmt = $this->conn->prepare("SELECT stock FROM productos WHERE id = ? LIMIT 1");
        if (!$stmt) return false;

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();

        if (!$row) return false;
        return ((int)$row['stock'] >= $cantidad);
    }

    /**
     * Descuenta stock de un producto (usado en transacciones de compra)
     */
    public function descontarStock($id, $cantidad) {
        if (!$this->conn) return false;
        $id = (int)$id;
        $cantidad = (int)$cantidad;

        $stmt = $this->conn->prepare("UPDATE productos SET stock = stock - ? WHERE id = ? AND stock >= ?");
        if (!$stmt) return false;

        $stmt->bind_param("iii", $cantidad, $id, $cantidad);
        $stmt->execute();
        $filasAfectadas = $stmt->affected_rows;
        $stmt->close();

        return ($filasAfectadas > 0);
    }

    /**
     * Ajusta manualmente el stock de un producto
     */
    public function ajustarStock($id, $nuevoStock, $nuevoMinimo = null) {
        if (!$this->conn) return false;
        $id = (int)$id;
        $nuevoStock = (int)$nuevoStock;

        if ($nuevoMinimo !== null) {
            $nuevoMinimo = (int)$nuevoMinimo;
            $stmt = $this->conn->prepare("UPDATE productos SET stock = ?, stock_minimo = ? WHERE id = ?");
            if (!$stmt) return false;
            $stmt->bind_param("iii", $nuevoStock, $nuevoMinimo, $id);
        } else {
            $stmt = $this->conn->prepare("UPDATE productos SET stock = ? WHERE id = ?");
            if (!$stmt) return false;
            $stmt->bind_param("ii", $nuevoStock, $id);
        }

        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }

    /**
     * Lista productos con stock bajo o crítico
     */
    public function listarBajoStock() {
        if (!$this->conn) return [];
        $res = $this->conn->query("SELECT p.*, c.nombre AS categoria_nombre FROM productos p LEFT JOIN categorias c ON p.categoria_id = c.id WHERE p.stock <= p.stock_minimo ORDER BY p.stock ASC");
        $lista = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $lista[] = $this->formatearProducto($row);
            }
        }
        return $lista;
    }

    /**
     * Conteo total de productos con stock bajo
     */
    public function contarBajoStock() {
        if (!$this->conn) return 0;
        $res = $this->conn->query("SELECT COUNT(id) AS total FROM productos WHERE stock <= stock_minimo");
        $row = $res ? $res->fetch_assoc() : null;
        return $row ? (int)$row['total'] : 0;
    }

    /**
     * Formatea datos de producto para consistencia de presentación
     */
    private function formatearProducto($p) {
        $tagMap = [
            'clasicas' => ['label' => 'Clásica', 'class' => 'tag-clasica'],
            'frutales' => ['label' => 'Frutal', 'class' => 'tag-frutal'],
            'tropicales' => ['label' => 'Tropical', 'class' => 'tag-tropical'],
            'especiales' => ['label' => 'Especial', 'class' => 'tag-especial']
        ];
        $slug = $p['categoria_slug'] ?? 'clasicas';
        $tagInfo = $tagMap[$slug] ?? ['label' => 'Especial', 'class' => 'tag-especial'];

        $p['id'] = (int)$p['id'];
        $p['categoria_id'] = (int)($p['categoria_id'] ?? 1);
        $p['precio'] = (float)$p['precio'];
        $p['precio_formateado'] = '$ ' . number_format($p['precio'], 0, ',', '.');
        $p['stock'] = (int)($p['stock'] ?? 0);
        $p['stock_minimo'] = (int)($p['stock_minimo'] ?? 10);
        $p['tag_label'] = $tagInfo['label'];
        $p['tag_class'] = $tagInfo['class'];
        $p['esta_disponible'] = ($p['stock'] > 0 && ($p['estado'] ?? 'activo') === 'activo');
        return $p;
    }
}

