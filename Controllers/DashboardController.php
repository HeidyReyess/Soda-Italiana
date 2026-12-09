<?php
/**
 * Fancy Italian Soda - DashboardController
 * Controlador para la gestión y presentación de Paneles (Admin y Cliente)
 */

require_once __DIR__ . '/../Config/bootstrap.php';
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../Config/nivel_cliente.php';

class DashboardController extends Controller
{
    /**
     * Enrutador central según el rol del usuario autenticado
     */
    public function index(): void
    {
        $usuario = $this->requireLogin();
        if (esAdmin()) {
            $this->admin();
        } else {
            $this->cliente();
        }
    }

    /**
     * Panel del Administrador
     */
    public function admin(): void
    {
        $usuario = $this->requireAdmin();

        $pedidoModel = new Pedido($this->db);
        $productoModel = new Producto($this->db);
        $usuarioModel = new Usuario($this->db);
        $inventarioModel = new Inventario($this->db);
        $clienteModel = new Cliente($this->db);

        // 1. KPIs de hoy
        $metricasHoy = $pedidoModel->obtenerMetricasHoy();
        $ventas_hoy = (float)($metricasHoy['ventas_hoy'] ?? 0.00);
        $pedidos_hoy = (int)($metricasHoy['pedidos_hoy'] ?? 0);
        $clientes_total = $usuarioModel->contarClientes();
        $productos_bajo_stock = $productoModel->contarBajoStock();
        $insumos_bajo_stock = $inventarioModel->contarBajoStock();
        $total_bajo_stock = $productos_bajo_stock + $insumos_bajo_stock;

        // Comparativas
        $compAyer = $pedidoModel->obtenerComparativaAyer();
        $ventas_ayer = (float)$compAyer['ventas_ayer'];
        $pedidos_ayer = (int)$compAyer['pedidos_ayer'];

        $compMes = $clienteModel->obtenerComparativaMes();
        $clientes_mes_actual = (int)$compMes['este_mes'];
        $clientes_mes_anterior = (int)$compMes['mes_anterior'];

        $compSem = $pedidoModel->obtenerComparativaSemanas();
        $ventas_semana_actual_total = (float)$compSem['sem_actual'];
        $ventas_semana_anterior_total = (float)$compSem['sem_anterior'];

        $badge_ventas   = $this->calcularCambioPorcentual($ventas_hoy, $ventas_ayer);
        $badge_pedidos  = $this->calcularCambioPorcentual($pedidos_hoy, $pedidos_ayer);
        $badge_clientes = $this->calcularCambioPorcentual($clientes_mes_actual, $clientes_mes_anterior);
        $badge_semana   = $this->calcularCambioPorcentual($ventas_semana_actual_total, $ventas_semana_anterior_total);

        // 2. Histórico semanal y cálculo de curva SVG
        $ventas_semana_raw = $pedidoModel->obtenerVentasSemana();
        $maxValSemana = 0.0;
        foreach ($ventas_semana_raw as $pt) {
            if ((float)$pt['monto'] > $maxValSemana) {
                $maxValSemana = (float)$pt['monto'];
            }
        }

        if ($maxValSemana <= 0) {
            $yStep = 10000;
        } else {
            $rawStep = ($maxValSemana * 1.25) / 4;
            if ($rawStep <= 5000) {
                $yStep = (int)(ceil($rawStep / 1000) * 1000);
                if ($yStep < 2000) $yStep = 2000;
            } elseif ($rawStep <= 25000) {
                $yStep = (int)(ceil($rawStep / 5000) * 5000);
            } else {
                $yStep = (int)(ceil($rawStep / 10000) * 10000);
            }
        }
        $yMaxEscala = $yStep * 4;
        $yTicks = [
            ['val' => $yStep * 4, 'y' => 34],
            ['val' => $yStep * 3, 'y' => 66],
            ['val' => $yStep * 2, 'y' => 98],
            ['val' => $yStep * 1, 'y' => 130],
            ['val' => 0,          'y' => 162],
        ];

        $xCoords = [92, 148, 204, 260, 316, 372, 428];
        $ventas_semana_datos = [];
        $peakPoint = null;

        foreach ($ventas_semana_raw as $i => $pt) {
            $monto = (float)$pt['monto'];
            $porc = ($yMaxEscala > 0) ? min(1.0, max(0.0, $monto / $yMaxEscala)) : 0.0;
            $yPos = round(162 - ($porc * 128), 1);
            $xPos = $xCoords[$i] ?? (92 + $i * 56);

            $item = [
                'dia'              => $pt['dia'],
                'dia_completo'     => $pt['dia_completo'],
                'monto'            => $monto,
                'monto_formateado' => '$ ' . number_format($monto, 0, ',', '.'),
                'x'                => $xPos,
                'y'                => $yPos,
            ];
            $ventas_semana_datos[] = $item;

            if ($peakPoint === null || $monto > $peakPoint['monto']) {
                $peakPoint = $item;
            }
        }

        $nPts = count($ventas_semana_datos);
        $startX = $nPts > 0 ? $ventas_semana_datos[0]['x'] : 92;
        $endX   = $nPts > 0 ? $ventas_semana_datos[$nPts - 1]['x'] : 428;

        if ($nPts === 0) {
            $curveLinePath = "M {$startX} 162 L {$endX} 162";
        } elseif ($nPts === 1) {
            $curveLinePath = "M {$ventas_semana_datos[0]['x']} {$ventas_semana_datos[0]['y']}";
        } else {
            $dSlopes = [];
            for ($i = 0; $i < $nPts - 1; $i++) {
                $dxSeg = $ventas_semana_datos[$i + 1]['x'] - $ventas_semana_datos[$i]['x'];
                $dySeg = $ventas_semana_datos[$i + 1]['y'] - $ventas_semana_datos[$i]['y'];
                $dSlopes[$i] = ($dxSeg != 0) ? ($dySeg / $dxSeg) : 0.0;
            }

            $tangents = array_fill(0, $nPts, 0.0);
            $tangents[0] = $dSlopes[0];
            $tangents[$nPts - 1] = $dSlopes[$nPts - 2];
            for ($i = 1; $i < $nPts - 1; $i++) {
                if ($dSlopes[$i - 1] * $dSlopes[$i] <= 0) {
                    $tangents[$i] = 0.0;
                } else {
                    $tangents[$i] = ($dSlopes[$i - 1] + $dSlopes[$i]) / 2.0;
                }
            }

            for ($i = 0; $i < $nPts - 1; $i++) {
                if (abs($dSlopes[$i]) < 1e-6) {
                    $tangents[$i] = 0.0;
                    $tangents[$i + 1] = 0.0;
                } else {
                    $alpha = $tangents[$i] / $dSlopes[$i];
                    $beta  = $tangents[$i + 1] / $dSlopes[$i];
                    $h = hypot($alpha, $beta);
                    if ($h > 3.0) {
                        $tau = 3.0 / $h;
                        $tangents[$i]     *= $tau;
                        $tangents[$i + 1] *= $tau;
                    }
                }
            }

            $curveLinePath = "M {$ventas_semana_datos[0]['x']} {$ventas_semana_datos[0]['y']}";
            for ($i = 0; $i < $nPts - 1; $i++) {
                $x0 = $ventas_semana_datos[$i]['x'];
                $y0 = $ventas_semana_datos[$i]['y'];
                $x1 = $ventas_semana_datos[$i + 1]['x'];
                $y1 = $ventas_semana_datos[$i + 1]['y'];
                $dxThird = ($x1 - $x0) / 3.0;

                $cx1 = round($x0 + $dxThird, 2);
                $cy1 = round(max(20.0, min(162.0, $y0 + $tangents[$i] * $dxThird)), 2);
                $cx2 = round($x1 - $dxThird, 2);
                $cy2 = round(max(20.0, min(162.0, $y1 - $tangents[$i + 1] * $dxThird)), 2);

                $curveLinePath .= " C {$cx1} {$cy1}, {$cx2} {$cy2}, {$x1} {$y1}";
            }
        }
        $curveAreaPath = $curveLinePath . " L {$endX} 162 L {$startX} 162 Z";
        $areaPath = $curveAreaPath;
        $peakLabelX = $peakPoint ? max(112, min(414, $peakPoint['x'])) : 260;
        $peakLabelY = $peakPoint ? max(16, $peakPoint['y'] - 24) : 30;

        // 3. Catálogo de sodas destacadas para la cuadrícula
        $productos_destacados = $productoModel->listarTodos(true);
        $productos_catalogo = !empty($productos_destacados) ? array_slice($productos_destacados, 0, 4) : [];

        // 4. Últimos pedidos para la tabla
        $ultimos_pedidos = $pedidoModel->listarTodos(6);
        $pedidos_recientes_admin = $pedidoModel->listarTodos(10);

        // 5. Insumos con bajo stock para la tabla de inventario
        $insumos_alerta = $inventarioModel->listarBajoStock();

        // 6. Mensajes de contacto para el administrador
        $mensajeContactoModel = new MensajeContacto($this->db);
        $mensajes_contacto_admin = $mensajeContactoModel->listarRecientes(10);
        $mensajes_no_leidos = $mensajeContactoModel->contarNoLeidos();

        $this->render('dashboard_admin', [
            'titulo_pagina'           => 'Fancy Italian Soda - Panel de Administración',
            'usuario_nombre'          => $usuario['nombre'] ?? 'Administrador',
            'usuario_rol'             => $usuario['rol'] ?? 'Administrador',
            'ventas_hoy'              => $ventas_hoy,
            'pedidos_hoy'             => $pedidos_hoy,
            'clientes_total'          => $clientes_total,
            'total_bajo_stock'        => $total_bajo_stock,
            'productos_bajo_stock'    => $productos_bajo_stock,
            'insumos_bajo_stock'      => $insumos_bajo_stock,
            'badge_ventas'          => $badge_ventas,
            'badge_pedidos'           => $badge_pedidos,
            'badge_clientes'          => $badge_clientes,
            'badge_semana'            => $badge_semana,
            'yTicks'                  => $yTicks,
            'ventas_semana_datos'     => $ventas_semana_datos,
            'peakPoint'               => $peakPoint,
            'peakLabelX'              => $peakLabelX,
            'peakLabelY'              => $peakLabelY,
            'curveLinePath'           => $curveLinePath,
            'curveAreaPath'           => $curveAreaPath,
            'areaPath'                => $areaPath,
            'productos_destacados'    => $productos_destacados,
            'productos_catalogo'      => $productos_catalogo,
            'ultimos_pedidos'         => $ultimos_pedidos,
            'pedidos_recientes_admin' => $pedidos_recientes_admin,
            'insumos_alerta'          => $insumos_alerta,
            'mensajes_contacto_admin' => $mensajes_contacto_admin,
            'mensajes_no_leidos'      => $mensajes_no_leidos,
        ]);
    }

    /**
     * Panel del Cliente
     */
    public function cliente(): void
    {
        $usuario = $this->requireClient();
        $usuario_id = (int)$usuario['id'];

        $pedidoModel = new Pedido($this->db);
        $favoritoModel = new Favorito($this->db);

        $mis_pedidos = $pedidoModel->listarPorUsuario($usuario_id, 10);
        $mis_pedidos_count = count($mis_pedidos);

        $total_compras = 0.0;
        $pedidos_en_proceso = 0;
        foreach ($mis_pedidos as $p) {
            if ($p['estado'] !== 'cancelado') {
                $total_compras += (float)$p['total'];
            }
            if (in_array($p['estado'], ['pendiente', 'preparando'])) {
                $pedidos_en_proceso++;
            }
        }

        $info_nivel = calcularNivelCliente(totalComprasUsuario($this->db, $usuario_id));
        $puntos_acumulados = $info_nivel['puntos'];
        $nivel_cliente = 'Nivel ' . $info_nivel['nivel'];

        $mis_favoritos = $favoritoModel->listarPorUsuario($usuario_id);
        $sabor_favorito = $pedidoModel->obtenerSaborFavoritoUsuario($usuario_id);
        if ($sabor_favorito === 'Soda Italiana' && !empty($mis_favoritos)) {
            $sabor_favorito = $mis_favoritos[0]['nombre'];
        }

        $this->render('dashboard_cliente', [
            'titulo_pagina'      => 'Fancy Italian Soda - Mi Cuenta (Cliente)',
            'usuario_id'         => $usuario_id,
            'usuario_nombre'     => $usuario['nombre'] ?? 'Cliente',
            'usuario_rol'        => $usuario['rol'] ?? 'Cliente',
            'usuario_email'      => $usuario['email'] ?? '',
            'mis_pedidos'        => $mis_pedidos,
            'mis_pedidos_count'  => $mis_pedidos_count,
            'total_compras'      => $total_compras,
            'pedidos_en_proceso' => $pedidos_en_proceso,
            'puntos_acumulados'  => $puntos_acumulados,
            'nivel_cliente'      => $nivel_cliente,
            'mis_favoritos'      => $mis_favoritos,
            'sabor_favorito'     => $sabor_favorito,
        ]);
    }

    private function calcularCambioPorcentual(float $actual, float $anterior): array
    {
        if ($anterior <= 0.0) {
            return ['mostrar' => false, 'texto' => '', 'clase' => ''];
        }
        $pct = (int)round((($actual - $anterior) / $anterior) * 100);
        if ($pct > 0) {
            return ['mostrar' => true, 'texto' => "↑ +{$pct}%", 'clase' => 'badge-green'];
        }
        if ($pct < 0) {
            return ['mostrar' => true, 'texto' => "↓ {$pct}%", 'clase' => 'badge-red'];
        }
        return ['mostrar' => true, 'texto' => '0%', 'clase' => 'badge-neutral'];
    }
}
