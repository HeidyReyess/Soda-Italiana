<?php
/**
 * Fancy Italian Soda - Modelo Favorito
 * Gestión de bebidas favoritas de los clientes con consultas preparadas
 */

require_once __DIR__ . '/../Config/Database.php';

class Favorito {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: getDBConnection();
    }

    /**
     * Lista los productos marcados como favoritos por un usuario
     */
    public function listarPorUsuario($usuarioId) {
        if (!$this->conn) return [];
        $usuarioId = (int)$usuarioId;

        $stmt = $this->conn->prepare("SELECT p.*, c.nombre AS categoria_nombre, c.slug AS categoria_slug, f.created_at AS fecha_favorito 
                                      FROM favoritos f 
                                      INNER JOIN productos p ON f.producto_id = p.id 
                                      LEFT JOIN categorias c ON p.categoria_id = c.id 
                                      WHERE f.usuario_id = ? 
                                      ORDER BY f.id DESC");
        if (!$stmt) return [];

        $stmt->bind_param("i", $usuarioId);
        $stmt->execute();
        $res = $stmt->get_result();
        $lista = [];

        $tagMap = [
            'clasicas' => ['label' => 'Clásica', 'class' => 'tag-clasica'],
            'frutales' => ['label' => 'Frutal', 'class' => 'tag-frutal'],
            'tropicales' => ['label' => 'Tropical', 'class' => 'tag-tropical'],
            'especiales' => ['label' => 'Especial', 'class' => 'tag-especial']
        ];

        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $slug = $row['categoria_slug'] ?? 'clasicas';
                $tagInfo = $tagMap[$slug] ?? ['label' => 'Especial', 'class' => 'tag-especial'];

                $row['id'] = (int)$row['id'];
                $row['precio'] = (float)$row['precio'];
                $row['precio_formateado'] = '$ ' . number_format($row['precio'], 0, ',', '.');
                $row['stock'] = (int)$row['stock'];
                $row['tag_label'] = $tagInfo['label'];
                $row['tag_class'] = $tagInfo['class'];
                $row['disponible'] = ($row['stock'] > 0 && ($row['estado'] ?? 'activo') === 'activo');
                $lista[] = $row;
            }
        }
        $stmt->close();
        return $lista;
    }

    /**
     * Comprueba si un producto específico está en los favoritos del usuario
     */
    public function esFavorito($usuarioId, $productoId) {
        if (!$this->conn) return false;
        $usuarioId = (int)$usuarioId;
        $productoId = (int)$productoId;

        $stmt = $this->conn->prepare("SELECT id FROM favoritos WHERE usuario_id = ? AND producto_id = ? LIMIT 1");
        if (!$stmt) return false;

        $stmt->bind_param("ii", $usuarioId, $productoId);
        $stmt->execute();
        $res = $stmt->get_result();
        $existe = ($res && $res->num_rows > 0);
        $stmt->close();
        return $existe;
    }

    /**
     * Verifica si un producto existe y se encuentra activo en el catálogo
     */
    public function productoExisteYActivo($productoId) {
        if (!$this->conn) return false;
        $productoId = (int)$productoId;

        $stmt = $this->conn->prepare("SELECT id, estado FROM productos WHERE id = ? LIMIT 1");
        if (!$stmt) return false;

        $stmt->bind_param("i", $productoId);
        $stmt->execute();
        $res = $stmt->get_result();
        $prod = $res ? $res->fetch_assoc() : null;
        $stmt->close();

        return ($prod !== null && ($prod['estado'] ?? 'activo') === 'activo');
    }

    /**
     * Agrega un producto a favoritos
     */
    public function agregar($usuarioId, $productoId) {
        if (!$this->conn) return false;
        $usuarioId = (int)$usuarioId;
        $productoId = (int)$productoId;

        $stmt = $this->conn->prepare("INSERT IGNORE INTO favoritos (usuario_id, producto_id) VALUES (?, ?)");
        if (!$stmt) return false;

        $stmt->bind_param("ii", $usuarioId, $productoId);
        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }

    /**
     * Elimina un producto de favoritos
     */
    public function eliminar($usuarioId, $productoId) {
        if (!$this->conn) return false;
        $usuarioId = (int)$usuarioId;
        $productoId = (int)$productoId;

        $stmt = $this->conn->prepare("DELETE FROM favoritos WHERE usuario_id = ? AND producto_id = ?");
        if (!$stmt) return false;

        $stmt->bind_param("ii", $usuarioId, $productoId);
        $exito = $stmt->execute();
        $filasAfectadas = $stmt->affected_rows;
        $stmt->close();
        return ($filasAfectadas > 0);
    }

    /**
     * Alterna un producto en favoritos (agrega si no está, quita si ya está)
     */
    public function toggle($usuarioId, $productoId) {
        $usuarioId = (int)$usuarioId;
        $productoId = (int)$productoId;

        if ($this->esFavorito($usuarioId, $productoId)) {
            $this->eliminar($usuarioId, $productoId);
            return [
                'ok' => true,
                'es_favorito' => false,
                'mensaje' => 'Soda eliminada de tus favoritos.'
            ];
        } else {
            $this->agregar($usuarioId, $productoId);
            return [
                'ok' => true,
                'es_favorito' => true,
                'mensaje' => '¡Soda agregada a tus favoritos!'
            ];
        }
    }
}

