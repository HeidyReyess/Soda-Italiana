<?php
/**
 * Fancy Italian Soda - Modelo Cliente
 * Encapsula consultas y métricas de clientes de la base de datos
 */

class Cliente
{
    private mysqli $db;

    public function __construct(?mysqli $db = null)
    {
        $this->db = $db ?? getDBConnection();
    }

    /**
     * Lista todos los clientes con métricas básicas ordenados por compras
     */
    public function listarTodos(): array
    {
        $lista = [];
        if (!$this->db || $this->db->connect_error) {
            return $lista;
        }

        $stmt = $this->db->prepare(
            "SELECT c.id, c.usuario_id, c.nombre, c.email, c.telefono, c.direccion, c.estado, c.created_at,
                    u.avatar,
                    COUNT(p.id) AS pedidos_count,
                    COALESCE(SUM(p.total), 0) AS total_compras
             FROM clientes c
             LEFT JOIN usuarios u ON u.id = c.usuario_id
             LEFT JOIN pedidos p ON p.cliente_id = c.id AND p.estado <> 'cancelado'
             GROUP BY c.id, c.usuario_id, c.nombre, c.email, c.telefono, c.direccion, c.estado, c.created_at, u.avatar
             ORDER BY total_compras DESC, c.id ASC"
        );
        if ($stmt) {
            $stmt->execute();
            $res = $stmt->get_result();
            while ($row = $res->fetch_assoc()) {
                $lista[] = $row;
            }
            $stmt->close();
        }
        return $lista;
    }

    /**
     * Obtiene métricas globales de clientes para el panel de administración
     */
    public function obtenerMetricas(): array
    {
        $metricas = [
            'total'          => 0,
            'activos'        => 0,
            'total_compras'  => 0.0,
        ];

        if (!$this->db || $this->db->connect_error) {
            return $metricas;
        }

        $res = @$this->db->query(
            "SELECT 
                COUNT(*) AS total,
                SUM(CASE WHEN LOWER(estado) = 'activo' THEN 1 ELSE 0 END) AS activos,
                (SELECT COALESCE(SUM(p.total), 0) FROM pedidos p WHERE p.cliente_id IS NOT NULL AND p.estado <> 'cancelado') AS total_compras
             FROM clientes"
        );

        if ($res && ($row = $res->fetch_assoc())) {
            $metricas['total'] = (int)$row['total'];
            $metricas['activos'] = (int)($row['activos'] ?? 0);
            $metricas['total_compras'] = (float)($row['total_compras'] ?? 0.0);
            $res->free();
        }

        return $metricas;
    }

    /**
     * Obtiene un cliente por su ID
     */
    public function obtenerPorId(int $id): ?array
    {
        if (!$this->db || $this->db->connect_error || $id <= 0) {
            return null;
        }

        $stmt = $this->db->prepare(
            "SELECT id, usuario_id, nombre, email, telefono, direccion, pedidos_count, total_compras, estado, created_at
             FROM clientes
             WHERE id = ? LIMIT 1"
        );
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $cliente = $res->fetch_assoc() ?: null;
        $stmt->close();

        return $cliente;
    }

    /**
     * Obtiene un cliente por su usuario_id vinculado
     */
    public function obtenerPorUsuarioId(int $usuarioId): ?array
    {
        if (!$this->db || $this->db->connect_error || $usuarioId <= 0) {
            return null;
        }

        $stmt = $this->db->prepare(
            "SELECT id, usuario_id, nombre, email, telefono, direccion, pedidos_count, total_compras, estado, created_at
             FROM clientes
             WHERE usuario_id = ? LIMIT 1"
        );
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('i', $usuarioId);
        $stmt->execute();
        $res = $stmt->get_result();
        $cliente = $res->fetch_assoc() ?: null;
        $stmt->close();

        return $cliente;
    }

    /**
     * Obtiene comparativa de clientes registrados este mes vs mes anterior
     */
    public function obtenerComparativaMes(): array
    {
        $res = @$this->db->query(
            "SELECT
                SUM(CASE WHEN YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE()) THEN 1 ELSE 0 END) AS este_mes,
                SUM(CASE WHEN YEAR(created_at) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) AND MONTH(created_at) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH)) THEN 1 ELSE 0 END) AS mes_anterior
             FROM clientes"
        );
        if ($res && ($row = $res->fetch_assoc())) {
            return [
                'este_mes' => (int)($row['este_mes'] ?? 0),
                'mes_anterior' => (int)($row['mes_anterior'] ?? 0)
            ];
        }
        return ['este_mes' => 0, 'mes_anterior' => 0];
    }
}
