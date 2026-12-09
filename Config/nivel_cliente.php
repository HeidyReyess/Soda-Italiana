<?php
/**
 * Fancy Italian Soda - Regla ÚNICA de puntos y niveles del cliente.
 * La usan dashboard_cliente.php y perfil.php para que siempre muestren lo mismo.
 *
 *  - 1 punto por cada $200 comprados (pedidos no cancelados).
 *  - Bronce: 0–74 pts · Plata: 75–149 pts · Oro: 150–249 pts · Diamante: 250+ pts
 *    (75 pts = $15.000 y 150 pts = $30.000, los mismos cortes que ya usaba el panel).
 */

if (!function_exists('calcularNivelCliente')) {
    /**
     * @param float $totalCompras  Suma de pedidos no cancelados del usuario.
     * @return array{puntos:int, nivel:string, meta:int, siguiente:?string, progreso:float}
     */
    function calcularNivelCliente($totalCompras) {
        $puntos = (int) floor(((float) $totalCompras) / 200);

        $niveles = [
            ['nombre' => 'Bronce',   'desde' => 0],
            ['nombre' => 'Plata',    'desde' => 75],
            ['nombre' => 'Oro',      'desde' => 150],
            ['nombre' => 'Diamante', 'desde' => 250],
        ];

        $actual = $niveles[0];
        $siguiente = null;
        foreach ($niveles as $i => $n) {
            if ($puntos >= $n['desde']) {
                $actual = $n;
                $siguiente = $niveles[$i + 1] ?? null;
            }
        }

        $meta = $siguiente ? $siguiente['desde'] : $actual['desde'];
        $progreso = $siguiente
            ? max(0, min(1, ($puntos - $actual['desde']) / max(1, $siguiente['desde'] - $actual['desde'])))
            : 1.0;

        return [
            'puntos'    => $puntos,
            'nivel'     => $actual['nombre'],
            'meta'      => $meta,
            'siguiente' => $siguiente ? $siguiente['nombre'] : null,
            'progreso'  => $progreso,
        ];
    }
}

if (!function_exists('totalComprasUsuario')) {
    /** Suma real de los pedidos no cancelados del usuario. */
    function totalComprasUsuario($db, $usuarioId) {
        $total = 0.0;
        if (!$db || $usuarioId <= 0) return $total;
        $stmt = $db->prepare("SELECT COALESCE(SUM(total), 0) AS t FROM pedidos WHERE usuario_id = ? AND estado <> 'cancelado'");
        if ($stmt) {
            $stmt->bind_param('i', $usuarioId);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $total = (float) ($row['t'] ?? 0);
            $stmt->close();
        }
        return $total;
    }
}
