<?php
/**
 * Fancy Italian Soda - Modelo Inventario
 * Gestión de insumos y materia prima, con soporte para stock de productos
 */

require_once __DIR__ . '/../Config/Database.php';

class Inventario {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: getDBConnection();
    }

    /**
     * Lista todos los insumos de la tabla inventario
     */
    public function listarInsumos() {
        if (!$this->conn) return [];
        $res = $this->conn->query("SELECT * FROM inventario ORDER BY estado DESC, item ASC");
        $lista = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $row['id'] = (int)$row['id'];
                $row['stock_actual'] = (int)$row['stock_actual'];
                $row['stock_minimo'] = (int)$row['stock_minimo'];
                $lista[] = $row;
            }
        }
        return $lista;
    }

    /**
     * Busca un insumo por ID
     */
    public function buscarPorId($id) {
        if (!$this->conn) return null;
        $id = (int)$id;
        $stmt = $this->conn->prepare("SELECT * FROM inventario WHERE id = ? LIMIT 1");
        if (!$stmt) return null;

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $item = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        return $item;
    }

    /**
     * Ajusta el stock de un insumo y recalcula su estado (optimo, bajo, critico)
     */
    public function ajustarStock($id, $nuevoStock) {
        if (!$this->conn) return false;
        $id = (int)$id;
        $nuevoStock = max(0, (int)$nuevoStock);

        // Obtener el stock mínimo para calcular el estado
        $insumo = $this->buscarPorId($id);
        if (!$insumo) return false;

        $minimo = (int)$insumo['stock_minimo'];
        $estado = 'optimo';
        if ($nuevoStock <= 0) {
            $estado = 'critico';
        } elseif ($nuevoStock <= $minimo) {
            $estado = 'bajo';
        }

        $stmt = $this->conn->prepare("UPDATE inventario SET stock_actual = ?, estado = ? WHERE id = ?");
        if (!$stmt) return false;

        $stmt->bind_param("isi", $nuevoStock, $estado, $id);
        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }

    /**
     * Crea un nuevo insumo
     */
    public function crearInsumo($item, $categoria, $stockActual, $stockMinimo, $unidad = 'unidades') {
        if (!$this->conn) return false;
        $stockActual = (int)$stockActual;
        $stockMinimo = (int)$stockMinimo;

        $estado = 'optimo';
        if ($stockActual <= 0) {
            $estado = 'critico';
        } elseif ($stockActual <= $stockMinimo) {
            $estado = 'bajo';
        }

        $stmt = $this->conn->prepare("INSERT INTO inventario (item, categoria, stock_actual, stock_minimo, unidad, estado) VALUES (?, ?, ?, ?, ?, ?)");
        if (!$stmt) return false;

        $stmt->bind_param("ssiiss", $item, $categoria, $stockActual, $stockMinimo, $unidad, $estado);
        $exito = $stmt->execute();
        $id = $exito ? $this->conn->insert_id : false;
        $stmt->close();
        return $id;
    }

    /**
     * Actualiza información de un insumo
     */
    public function actualizarInsumo($id, $item, $categoria, $stockActual, $stockMinimo, $unidad) {
        if (!$this->conn) return false;
        $id = (int)$id;
        $stockActual = (int)$stockActual;
        $stockMinimo = (int)$stockMinimo;

        $estado = 'optimo';
        if ($stockActual <= 0) {
            $estado = 'critico';
        } elseif ($stockActual <= $stockMinimo) {
            $estado = 'bajo';
        }

        $stmt = $this->conn->prepare("UPDATE inventario SET item = ?, categoria = ?, stock_actual = ?, stock_minimo = ?, unidad = ?, estado = ? WHERE id = ?");
        if (!$stmt) return false;

        $stmt->bind_param("ssiissi", $item, $categoria, $stockActual, $stockMinimo, $unidad, $estado, $id);
        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }

    /**
     * Elimina un insumo
     */
    public function eliminarInsumo($id) {
        if (!$this->conn) return false;
        $id = (int)$id;
        $stmt = $this->conn->prepare("DELETE FROM inventario WHERE id = ?");
        if (!$stmt) return false;

        $stmt->bind_param("i", $id);
        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }

    /**
     * Lista los insumos con stock bajo o crítico (stock_actual <= stock_minimo)
     */
    public function listarBajoStock() {
        return array_values(array_filter(
            $this->listarInsumos(),
            fn($row) => $row['stock_actual'] <= $row['stock_minimo']
        ));
    }

    /**
     * Cuenta total de insumos con stock bajo o crítico
     */
    public function contarBajoStock() {
        if (!$this->conn) return 0;
        $res = $this->conn->query("SELECT COUNT(id) AS total FROM inventario WHERE stock_actual <= stock_minimo");
        $row = $res ? $res->fetch_assoc() : null;
        return $row ? (int)$row['total'] : 0;
    }

    /**
     * Obtiene el consolidado de insumos y productos con stock para la pantalla de admin
     */
    public function obtenerConsolidado() {
        $insumos = $this->listarInsumos();
        
        // Incluir también los productos (sodas)
        $sodas = [];
        if ($this->conn) {
            $res = $this->conn->query("SELECT id, nombre AS item, 'Sodas Terminadas' AS categoria, stock AS stock_actual, stock_minimo, 'vasos' AS unidad, CASE WHEN stock <= 0 THEN 'critico' WHEN stock <= stock_minimo THEN 'bajo' ELSE 'optimo' END AS estado FROM productos ORDER BY stock ASC");
            if ($res) {
                while ($r = $res->fetch_assoc()) {
                    $r['es_producto'] = true;
                    $r['id'] = (int)$r['id'];
                    $r['stock_actual'] = (int)$r['stock_actual'];
                    $r['stock_minimo'] = (int)$r['stock_minimo'];
                    $sodas[] = $r;
                }
            }
        }

        return [
            'insumos' => $insumos,
            'sodas' => $sodas,
            'alertas_insumos' => $this->contarBajoStock(),
            'alertas_sodas' => count(array_filter($sodas, fn($s) => $s['estado'] !== 'optimo'))
        ];
    }
}

