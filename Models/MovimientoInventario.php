<?php
/**
 * Fancy Italian Soda - Modelo MovimientoInventario
 * Registro y consulta de auditoría para movimientos de inventario (Sodas e Insumos)
 */

class MovimientoInventario {
    private $conn;
    private $tabla = 'movimientos_inventario';

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Registra un movimiento de inventario
     * @param string $tipo 'soda' | 'insumo'
     * @param int $itemId ID del producto o insumo
     * @param int $stockAnterior Stock previo al movimiento
     * @param int $stockNuevo Stock resultante
     * @param string $motivo Razón del movimiento
     * @param int|null $usuarioId ID del usuario responsable (null si es del sistema)
     * @return bool
     */
    public function registrar($tipo, $itemId, $stockAnterior, $stockNuevo, $motivo, $usuarioId = null) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->tabla} (tipo, item_id, stock_anterior, stock_nuevo, motivo, usuario_id, fecha) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        if (!$stmt) {
            error_log("Error al preparar registro de movimiento: " . $this->conn->error);
            return false;
        }

        $usuarioParam = ($usuarioId && $usuarioId > 0) ? (int)$usuarioId : null;
        $stmt->bind_param("siiisi", $tipo, $itemId, $stockAnterior, $stockNuevo, $motivo, $usuarioParam);
        $res = $stmt->execute();
        if (!$res) {
            error_log("Error al registrar movimiento de inventario: " . $stmt->error);
        }
        $stmt->close();
        return $res;
    }

    /**
     * Lista los últimos N movimientos con información contextual del ítem y usuario
     * @param int $limite Límite de movimientos a retornar (default 50)
     * @return array
     */
    public function listarUltimos($limite = 50) {
        $limite = max(1, (int)$limite);
        $sql = "SELECT 
                    m.id,
                    m.tipo,
                    m.item_id,
                    m.stock_anterior,
                    m.stock_nuevo,
                    (m.stock_nuevo - m.stock_anterior) AS diferencia,
                    m.motivo,
                    m.usuario_id,
                    m.fecha,
                    DATE_FORMAT(m.fecha, '%d/%m/%Y %H:%i') AS fecha_formateada,
                    COALESCE(u.nombre, 'Sistema') AS usuario_nombre,
                    CASE 
                        WHEN m.tipo = 'soda' THEN COALESCE(p.nombre, CONCAT('Soda #', m.item_id))
                        WHEN m.tipo = 'insumo' THEN COALESCE(i.item, CONCAT('Insumo #', m.item_id))
                        ELSE 'Desconocido'
                    END AS item_nombre,
                    CASE 
                        WHEN m.tipo = 'insumo' THEN COALESCE(i.unidad, 'unidades')
                        ELSE 'unidades'
                    END AS unidad
                FROM {$this->tabla} m
                LEFT JOIN usuarios u ON m.usuario_id = u.id
                LEFT JOIN productos p ON m.tipo = 'soda' AND m.item_id = p.id
                LEFT JOIN inventario i ON m.tipo = 'insumo' AND m.item_id = i.id
                ORDER BY m.fecha DESC, m.id DESC
                LIMIT ?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log("Error al preparar consulta de movimientos: " . $this->conn->error);
            return [];
        }

        $stmt->bind_param("i", $limite);
        $stmt->execute();
        $res = $stmt->get_result();
        $movimientos = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();

        return $movimientos;
    }
}

