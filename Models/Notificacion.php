<?php
/**
 * Fancy Italian Soda - Modelo Notificacion
 * Encapsula la obtención de alertas en tiempo real para el panel de administración:
 * - Stock bajo de sodas e insumos
 * - Pedidos pendientes de atención
 * - Mensajes de contacto recibidos y no leídos
 */

class Notificacion
{
    private mysqli $db;

    public function __construct(?mysqli $db = null)
    {
        $this->db = $db ?? getDBConnection();
    }

    /**
     * Obtiene el consolidado de notificaciones para el Administrador
     */
    public function obtenerParaAdmin(): array
    {
        $stockBajo = [];
        $mensajesCount = 0;
        $mensajesRecientes = [];
        $pedidosPendientes = 0;

        if (!$this->db || $this->db->connect_error) {
            return [
                'stock_bajo'         => [],
                'mensajes_count'     => 0,
                'mensajes_recientes' => [],
                'pedidos_pendientes' => 0,
                'total_alertas'      => 0,
            ];
        }

        // 1a. Sodas con stock bajo (productos.stock <= stock_minimo)
        $resProd = @$this->db->query(
            "SELECT nombre, stock, stock_minimo
             FROM productos
             WHERE estado = 'activo' AND stock <= stock_minimo
             ORDER BY stock ASC, nombre ASC"
        );
        if ($resProd) {
            while ($row = $resProd->fetch_assoc()) {
                $stockBajo[] = [
                    'nombre' => (string)$row['nombre'],
                    'actual' => (int)$row['stock'],
                    'minimo' => (int)$row['stock_minimo'],
                    'unidad' => 'u.'
                ];
            }
            $resProd->free();
        }

        // 1b. Insumos con stock bajo (inventario.stock_actual <= stock_minimo)
        $resInv = @$this->db->query(
            "SELECT item, stock_actual, stock_minimo, unidad
             FROM inventario
             WHERE stock_actual <= stock_minimo
             ORDER BY stock_actual ASC, item ASC"
        );
        if ($resInv) {
            while ($row = $resInv->fetch_assoc()) {
                $stockBajo[] = [
                    'nombre' => (string)$row['item'],
                    'actual' => (int)$row['stock_actual'],
                    'minimo' => (int)$row['stock_minimo'],
                    'unidad' => trim((string)($row['unidad'] ?? '')) ?: 'u.'
                ];
            }
            $resInv->free();
        }

        // 2. Pedidos pendientes de atención
        $resPed = @$this->db->query(
            "SELECT COUNT(*) AS total
             FROM pedidos
             WHERE estado = 'pendiente'"
        );
        if ($resPed && ($row = $resPed->fetch_assoc())) {
            $pedidosPendientes = (int)$row['total'];
            $resPed->free();
        }

        // 3. Mensajes de contacto no leídos y recientes
        $resMsg = @$this->db->query(
            "SELECT COUNT(*) AS total
             FROM mensajes_contacto
             WHERE leido = 0"
        );
        if ($resMsg && ($row = $resMsg->fetch_assoc())) {
            $mensajesCount = (int)$row['total'];
            $resMsg->free();
        }

        $resRecientes = @$this->db->query(
            "SELECT id, nombre, email, mensaje, created_at
             FROM mensajes_contacto
             WHERE leido = 0
             ORDER BY created_at DESC
             LIMIT 5"
        );
        if ($resRecientes) {
            while ($row = $resRecientes->fetch_assoc()) {
                $mensajesRecientes[] = $row;
            }
            $resRecientes->free();
        }

        $totalAlertas = count($stockBajo) + $pedidosPendientes + $mensajesCount;

        return [
            'stock_bajo'         => $stockBajo,
            'mensajes_count'     => $mensajesCount,
            'mensajes_recientes' => $mensajesRecientes,
            'pedidos_pendientes' => $pedidosPendientes,
            'total_alertas'      => $totalAlertas,
        ];
    }
}
