<?php
/**
 * Fancy Italian Soda - Modelo Reporte
 * Centraliza las consultas de estadísticas, KPIs financieros, ventas y métodos de pago
 */

require_once __DIR__ . '/../Config/Database.php';

class Reporte {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: getDBConnection();
    }

    /**
     * Obtiene el resumen general de ventas: totales, pedidos y ventas de hoy
     */
    public function obtenerResumenGeneral(): array {
        $datos = [
            'ventas_totales'  => 0.0,
            'num_pedidos'     => 0,
            'ventas_hoy'      => 0.0,
            'ticket_promedio' => 0.0
        ];
        if (!$this->conn) return $datos;

        $stmt = $this->conn->prepare(
            "SELECT
                COALESCE(SUM(total), 0) AS ventas_totales,
                COUNT(id) AS num_pedidos,
                COALESCE(SUM(CASE WHEN DATE(fecha_pedido) = CURDATE() THEN total ELSE 0 END), 0) AS ventas_hoy
             FROM pedidos
             WHERE estado != 'cancelado'"
        );
        if ($stmt) {
            $stmt->execute();
            $res = $stmt->get_result();
            if ($row = $res->fetch_assoc()) {
                $datos['ventas_totales'] = (float)$row['ventas_totales'];
                $datos['num_pedidos'] = (int)$row['num_pedidos'];
                $datos['ventas_hoy'] = (float)$row['ventas_hoy'];
                $datos['ticket_promedio'] = ($datos['num_pedidos'] > 0) ? ($datos['ventas_totales'] / $datos['num_pedidos']) : 0.0;
            }
            $stmt->close();
        }

        return $datos;
    }

    /**
     * Obtiene la comparativa de ventas de los últimos 7 días contra los 7 días anteriores
     */
    public function obtenerComparativaSemanas(): array {
        $datos = [
            'sem_actual'   => 0.0,
            'sem_anterior' => 0.0
        ];
        if (!$this->conn) return $datos;

        $stmt = $this->conn->prepare(
            "SELECT
                COALESCE(SUM(CASE WHEN fecha_pedido >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) THEN total ELSE 0 END), 0) AS sem_actual,
                COALESCE(SUM(CASE WHEN fecha_pedido >= DATE_SUB(CURDATE(), INTERVAL 13 DAY) AND fecha_pedido < DATE_SUB(CURDATE(), INTERVAL 6 DAY) THEN total ELSE 0 END), 0) AS sem_anterior
             FROM pedidos
             WHERE estado != 'cancelado'"
        );
        if ($stmt) {
            $stmt->execute();
            $res = $stmt->get_result();
            if ($row = $res->fetch_assoc()) {
                $datos['sem_actual'] = (float)$row['sem_actual'];
                $datos['sem_anterior'] = (float)$row['sem_anterior'];
            }
            $stmt->close();
        }

        return $datos;
    }

    /**
     * Obtiene el ranking de productos más vendidos
     */
    public function obtenerProductosMasVendidos(): array {
        if (!$this->conn) return [];

        $productos = [];
        $stmt = $this->conn->prepare(
            "SELECT
                p.id,
                p.nombre,
                COALESCE(SUM(dp.cantidad), 0) AS unidades_vendidas,
                COALESCE(SUM(dp.subtotal), 0) AS total_vendido
             FROM detalle_pedidos dp
             INNER JOIN pedidos ped ON dp.pedido_id = ped.id
             INNER JOIN productos p ON dp.producto_id = p.id
             WHERE ped.estado != 'cancelado'
             GROUP BY p.id, p.nombre
             ORDER BY unidades_vendidas DESC, total_vendido DESC"
        );
        if ($stmt) {
            $stmt->execute();
            $res = $stmt->get_result();
            while ($row = $res->fetch_assoc()) {
                $productos[] = $row;
            }
            $stmt->close();
        }

        return $productos;
    }

    /**
     * Obtiene las ventas agrupadas por método de pago
     */
    public function obtenerVentasPorMetodoPago(): array {
        if (!$this->conn) return [];

        $metodos = [];
        $stmt = $this->conn->prepare(
            "SELECT metodo_pago, COUNT(id) AS num_pedidos, COALESCE(SUM(total), 0) AS total_metodo
             FROM pedidos
             WHERE estado != 'cancelado'
             GROUP BY metodo_pago
             ORDER BY total_metodo DESC"
        );
        if ($stmt) {
            $stmt->execute();
            $res = $stmt->get_result();
            while ($row = $res->fetch_assoc()) {
                $metodos[] = $row;
            }
            $stmt->close();
        }

        return $metodos;
    }
}
