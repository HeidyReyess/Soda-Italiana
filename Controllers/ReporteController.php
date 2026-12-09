<?php
/**
 * Fancy Italian Soda - ReporteController
 * Controlador para el módulo de análisis de ventas y reportes financieros
 */

require_once __DIR__ . '/../Config/bootstrap.php';
require_once __DIR__ . '/Controller.php';

class ReporteController extends Controller {

    private $pedidoModel;
    private $reporteModel;

    public function __construct($db = null) {
        parent::__construct($db);
        $this->pedidoModel = $this->model('Pedido');
        $this->reporteModel = $this->model('Reporte');
    }

    public function index() {
        $usuario_logueado = $this->requireAdmin();
        $usuario_nombre = $usuario_logueado['nombre'] ?? 'Administrador';
        $usuario_rol = $usuario_logueado['rol'] ?? 'Administrador';

        // 1. Resumen general de ventas
        $resumen = $this->reporteModel->obtenerResumenGeneral();
        $ventas_totales = $resumen['ventas_totales'];
        $num_pedidos = $resumen['num_pedidos'];
        $ventas_hoy = $resumen['ventas_hoy'];
        $ticket_promedio = $resumen['ticket_promedio'];

        // 2. Comparativa semanal
        $compSemanas = $this->reporteModel->obtenerComparativaSemanas();
        $ventas_semana_actual_total = $compSemanas['sem_actual'];
        $ventas_semana_anterior_total = $compSemanas['sem_anterior'];

        // 3. Productos más vendidos
        $productos_mas_vendidos = $this->reporteModel->obtenerProductosMasVendidos();

        // 4. Métodos de pago
        $metodos_pago_map = [
            'Nequi'    => ['total' => 0.0, 'pedidos' => 0, 'slug' => 'nequi'],
            'Tarjeta'  => ['total' => 0.0, 'pedidos' => 0, 'slug' => 'tarjeta'],
            'Efectivo' => ['total' => 0.0, 'pedidos' => 0, 'slug' => 'efectivo'],
        ];

        $metodosRaw = $this->reporteModel->obtenerVentasPorMetodoPago();
        foreach ($metodosRaw as $rowPay) {
            $m = trim((string)($rowPay['metodo_pago'] ?? 'Otro'));
            $lower = mb_strtolower($m);
            if (!isset($metodos_pago_map[$m])) {
                $slug = (strpos($lower, 'nequi') !== false) ? 'nequi'
                      : ((strpos($lower, 'tarjeta') !== false) ? 'tarjeta'
                      : ((strpos($lower, 'efectivo') !== false) ? 'efectivo' : 'otro'));
                $metodos_pago_map[$m] = ['total' => 0.0, 'pedidos' => 0, 'slug' => $slug];
            }
            $metodos_pago_map[$m]['total'] += (float)$rowPay['total_metodo'];
            $metodos_pago_map[$m]['pedidos'] += (int)$rowPay['num_pedidos'];
        }

        $mostrar_badge_semana = ($ventas_semana_anterior_total > 0.0);
        $badge_semana_texto = '';
        $badge_semana_clase = 'badge-neutral';
        if ($mostrar_badge_semana) {
            $pctSem = (int)round((($ventas_semana_actual_total - $ventas_semana_anterior_total) / $ventas_semana_anterior_total) * 100);
            if ($pctSem > 0) {
                $badge_semana_texto = "↑ +{$pctSem}%";
                $badge_semana_clase = 'badge-green';
            } elseif ($pctSem < 0) {
                $badge_semana_texto = "↓ {$pctSem}%";
                $badge_semana_clase = 'badge-red';
            } else {
                $badge_semana_texto = '0%';
            }
        }

        $ventas_semana_raw = $this->pedidoModel->obtenerVentasSemana();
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
        $areaPath = "{$curveLinePath} L {$endX} 162 L {$startX} 162 Z";

        $peakLabelX = $peakPoint ? max(112, min(414, $peakPoint['x'])) : 260;
        $peakLabelY = $peakPoint ? max(16, $peakPoint['y'] - 24) : 30;

        $this->render('reportes', [
            'usuario_logueado'            => $usuario_logueado,
            'usuario_nombre'              => $usuario_nombre,
            'usuario_rol'                 => $usuario_rol,
            'ventas_totales'              => $ventas_totales,
            'ventas_hoy'                  => $ventas_hoy,
            'num_pedidos'                 => $num_pedidos,
            'ticket_promedio'             => $ticket_promedio,
            'ventas_semana_actual_total'   => $ventas_semana_actual_total,
            'ventas_semana_anterior_total' => $ventas_semana_anterior_total,
            'productos_mas_vendidos'      => $productos_mas_vendidos,
            'metodos_pago_map'            => $metodos_pago_map,
            'mostrar_badge_semana'        => $mostrar_badge_semana,
            'badge_semana_texto'          => $badge_semana_texto,
            'badge_semana_clase'          => $badge_semana_clase,
            'ventas_semana_datos'         => $ventas_semana_datos,
            'yTicks'                      => $yTicks,
            'curveLinePath'               => $curveLinePath,
            'areaPath'                    => $areaPath,
            'peakLabelX'                  => $peakLabelX,
            'peakLabelY'                  => $peakLabelY
        ]);
    }
}
