<?php
/**
 * Fancy Italian Soda - Ventas y Reportes (Solo Administrador) (Vista MVC)
 */
$pagina_activa = 'reportes';

function resolverImagenProductoReporte($prodId, $nombre, $basePath) {
    // Versión de FONDO BLANCO de cada soda (Public/img/diseno/prod-*.png), igual que en Inventario y Pedidos
    $n = mb_strtolower((string)$nombre);
    $mapa = [
        'frutos rojos' => 'prod-frutos-rojos.png',
        'fresa'        => 'prod-fresa.png',
        'mora'         => 'prod-mora.png',
        'maracuy'      => 'prod-maracuya.png',
        'mango'        => 'prod-mango-biche.png',
        'manzana'      => 'prod-manzana.png',
        'coco'         => 'prod-coco-pina.png',
        'cereza'       => 'prod-cereza.png',
        'durazno'      => 'prod-durazno.png',
        'lim'          => 'prod-limon-menta.png',
    ];
    foreach ($mapa as $clave => $archivo) {
        if (strpos($n, $clave) !== false && file_exists(__DIR__ . '/../Public/img/diseno/' . $archivo)) {
            return $basePath . 'img/diseno/' . $archivo;
        }
    }
    return $basePath . 'img/diseno/prod-fresa.png';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars(obtenerCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
    <title>Fancy Italian Soda - Ventas y reportes</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">

    <!-- Modular CSS Stylesheets -->
    <link rel="stylesheet" href="<?= asset($base_path . 'css/variables.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/sidebar.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/dashboard.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/responsive.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/style.css') ?>">

    <script src="<?= asset($base_path . 'js/main.js') ?>" defer></script>
</head>
<body>

<div class="dashboard-layout">

    <?php
    $pagina_activa = 'reportes';
    require __DIR__ . '/partials/sidebar_admin.php';
    ?>

    <!-- ══════════ MAIN CONTENT VENTAS Y REPORTES ══════════ -->
    <main class="dashboard-main">

        <!-- 1. Encabezado -->
        <header class="dashboard-topbar">
            <div class="admin-page-heading">
                <div class="admin-page-icon-box" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <line x1="18" y1="20" x2="18" y2="10"></line>
                        <line x1="12" y1="20" x2="12" y2="4"></line>
                        <line x1="6" y1="20" x2="6" y2="14"></line>
                        <path d="m3 14 6-6 6 6 6-6"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="admin-page-title">Ventas y reportes</h1>
                    <p class="admin-page-subtitle">Resumen de ventas reales, productos más vendidos y métodos de pago</p>
                </div>
            </div>

            <div class="topbar-actions">
                <?php require __DIR__ . '/partials/notificaciones.php'; ?>
                <?php require __DIR__ . '/partials/user_menu.php'; ?>
            </div>
        </header>

        <!-- 2. Cuatro tarjetas KPI financieras reales -->
        <section class="kpi-row">
            <div class="kpi-card">
                <div class="kpi-left">
                    <div class="kpi-icon-box kpi-icon-burgundy">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                            <path d="M3 5V12C3 13.66 7.03 15 12 15C16.97 15 21 13.66 21 12V5"></path>
                            <path d="M3 12V19C3 20.66 7.03 22 12 22C16.97 22 21 20.66 21 19V12"></path>
                        </svg>
                    </div>
                    <div class="kpi-data">
                        <span class="kpi-label">Ventas totales</span>
                        <span class="kpi-value">$ <?= number_format($ventas_totales, 0, ',', '.') ?></span>
                    </div>
                </div>
                <svg class="kpi-wave-svg" viewBox="0 0 260 28" fill="none" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0 16 C 65 28, 155 4, 260 18 L 260 28 L 0 28 Z" fill="#fce4ec" fill-opacity="0.75"/>
                    <path d="M0 15 C 65 27, 155 3, 260 17" stroke="#d8a9b8" stroke-width="1.2" stroke-opacity="0.55"/>
                </svg>
            </div>

            <div class="kpi-card">
                <div class="kpi-left">
                    <div class="kpi-icon-box kpi-icon-gold">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"></circle>
                            <polyline points="12 7 12 12 15.5 14"></polyline>
                        </svg>
                    </div>
                    <div class="kpi-data">
                        <span class="kpi-label">Ventas de hoy</span>
                        <span class="kpi-value">$ <?= number_format($ventas_hoy, 0, ',', '.') ?></span>
                    </div>
                </div>
                <svg class="kpi-wave-svg" viewBox="0 0 260 28" fill="none" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0 18 C 75 6, 175 26, 260 14 L 260 28 L 0 28 Z" fill="#fbf0d5" fill-opacity="0.8"/>
                    <path d="M0 17 C 75 5, 175 25, 260 13" stroke="#c9a14a" stroke-width="1.2" stroke-opacity="0.45"/>
                </svg>
            </div>

            <div class="kpi-card">
                <div class="kpi-left">
                    <div class="kpi-icon-box kpi-icon-burgundy">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="8" cy="21" r="1.5"></circle>
                            <circle cx="19" cy="21" r="1.5"></circle>
                            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                        </svg>
                    </div>
                    <div class="kpi-data">
                        <span class="kpi-label">Número de pedidos</span>
                        <span class="kpi-value"><?= $num_pedidos ?></span>
                    </div>
                </div>
                <svg class="kpi-wave-svg" viewBox="0 0 260 28" fill="none" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0 16 C 65 28, 155 4, 260 18 L 260 28 L 0 28 Z" fill="#fce4ec" fill-opacity="0.75"/>
                    <path d="M0 15 C 65 27, 155 3, 260 17" stroke="#d8a9b8" stroke-width="1.2" stroke-opacity="0.55"/>
                </svg>
            </div>

            <div class="kpi-card">
                <div class="kpi-left">
                    <div class="kpi-icon-box kpi-icon-gold">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="1" x2="12" y2="23"></line>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg>
                    </div>
                    <div class="kpi-data">
                        <span class="kpi-label">Ticket promedio</span>
                        <span class="kpi-value">$ <?= number_format($ticket_promedio, 0, ',', '.') ?></span>
                    </div>
                </div>
                <svg class="kpi-wave-svg" viewBox="0 0 260 28" fill="none" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0 18 C 75 6, 175 26, 260 14 L 260 28 L 0 28 Z" fill="#fbf0d5" fill-opacity="0.8"/>
                    <path d="M0 17 C 75 5, 175 25, 260 13" stroke="#c9a14a" stroke-width="1.2" stroke-opacity="0.45"/>
                </svg>
            </div>
        </section>

        <!-- 3. Gráfica Ventas de la semana + Ventas por método de pago -->
        <section class="reportes-mid-grid">
            <!-- Izquierda: Gráfica curva suave Bézier -->
            <div class="chart-panel">
                <div class="panel-header">
                    <h3 class="panel-title">
                        <span class="panel-title-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#7a1238" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="20" x2="18" y2="10"></line>
                                <line x1="12" y1="20" x2="12" y2="4"></line>
                                <line x1="6" y1="20" x2="6" y2="14"></line>
                            </svg>
                        </span>
                        Ventas de la semana
                    </h3>
                    <?php if ($mostrar_badge_semana): ?>
                        <div class="chart-compare-wrap">
                            <span class="kpi-badge <?= $badge_semana_clase ?>">
                                <?= $badge_semana_texto ?>
                            </span>
                            <span class="chart-compare-label">vs. semana anterior</span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="chart-container">
                    <svg class="chart-svg" viewBox="0 0 465 196" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="chartBurgundyGradRep" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#7a1238" />
                                <stop offset="50%" stop-color="#9e1c4a" />
                                <stop offset="100%" stop-color="#7a1238" />
                            </linearGradient>
                            <linearGradient id="chartAreaGradRep" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" stop-color="#e598b3" stop-opacity="0.48" />
                                <stop offset="65%" stop-color="#f7ccd9" stop-opacity="0.22" />
                                <stop offset="100%" stop-color="#fceef2" stop-opacity="0.02" />
                            </linearGradient>
                        </defs>

                        <?php foreach ($yTicks as $tick): ?>
                            <text x="68" y="<?= $tick['y'] + 4 ?>" class="chart-axis-text" text-anchor="end">$ <?= number_format($tick['val'], 0, ',', '.') ?></text>
                            <line x1="76" y1="<?= $tick['y'] ?>" x2="446" y2="<?= $tick['y'] ?>" class="chart-grid-line"/>
                        <?php endforeach; ?>

                        <?php foreach ($ventas_semana_datos as $pt): ?>
                            <text x="<?= $pt['x'] ?>" y="182" class="chart-axis-text" text-anchor="middle"><?= htmlspecialchars($pt['dia'], ENT_QUOTES, 'UTF-8') ?></text>
                        <?php endforeach; ?>

                        <path d="<?= $areaPath ?>" fill="url(#chartAreaGradRep)"/>
                        <path d="<?= $curveLinePath ?>" fill="none" stroke="url(#chartBurgundyGradRep)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>

                        <?php foreach ($ventas_semana_datos as $pt): ?>
                            <circle cx="<?= $pt['x'] ?>" cy="<?= $pt['y'] ?>" r="4.8" class="chart-point" data-day="<?= htmlspecialchars($pt['dia_completo'], ENT_QUOTES, 'UTF-8') ?>" data-val="<?= htmlspecialchars($pt['monto_formateado'], ENT_QUOTES, 'UTF-8') ?>" />
                        <?php endforeach; ?>

                        <?php if ($peakPoint && $peakPoint['monto'] > 0): ?>
                            <g>
                                <rect x="<?= $peakLabelX - 42 ?>" y="<?= $peakLabelY - 12 ?>" width="84" height="22" rx="11" class="chart-peak-badge-rect"/>
                                <text x="<?= $peakLabelX ?>" y="<?= $peakLabelY + 3 ?>" text-anchor="middle" class="chart-peak-badge-text"><?= htmlspecialchars($peakPoint['monto_formateado'], ENT_QUOTES, 'UTF-8') ?></text>
                            </g>
                        <?php endif; ?>
                    </svg>
                    <div class="chart-tooltip" id="chartTooltip"></div>
                </div>
            </div>

            <!-- Derecha: Ventas por método de pago -->
            <div class="chart-panel">
                <div class="panel-header">
                    <h3 class="panel-title">
                        <span class="panel-title-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#7a1238" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                <line x1="2" y1="10" x2="22" y2="10"></line>
                            </svg>
                        </span>
                        Ventas por método de pago
                    </h3>
                </div>

                <div class="payment-bars-list">
                    <?php foreach ($metodos_pago_map as $metodoNombre => $info):
                        $pct = ($ventas_totales > 0) ? round(($info['total'] / $ventas_totales) * 100) : 0;
                        $slug = $info['slug'];
                    ?>
                        <div class="payment-bar-item">
                            <div class="payment-bar-top">
                                <span class="payment-method-pill method-<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($metodoNombre, ENT_QUOTES, 'UTF-8') ?>
                                    <span style="opacity:0.75; font-weight:600;">(<?= (int)$info['pedidos'] ?>)</span>
                                </span>
                                <div class="payment-bar-amounts">
                                    <span class="payment-bar-total">$ <?= number_format($info['total'], 0, ',', '.') ?></span>
                                    <span class="payment-bar-pct"><?= $pct ?>%</span>
                                </div>
                            </div>
                            <div class="payment-bar-track">
                                <div class="payment-bar-fill fill-<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>" style="width: <?= max(0, min(100, $pct)) ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- 4. Tabla Productos más vendidos -->
        <section class="admin-section">
            <div class="pedidos-table-card">
                <div class="admin-table-header">
                    <div class="admin-section-heading">
                        <span class="admin-heading-circle" aria-hidden="true">
                            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 9 L7.5 20 C7.7 21.1 8.6 22 9.8 22 L14.2 22 C15.4 22 16.3 21.1 16.5 20 L18 9"></path>
                                <path d="M5 9 C5 5.5 8.1 4 12 4 C15.9 4 19 5.5 19 9 Z"></path>
                                <line x1="12" y1="4" x2="14" y2="1"></line>
                            </svg>
                        </span>
                        <div>
                            <h3 class="admin-section-title">Productos más vendidos</h3>
                            <p class="admin-table-subtitle">Ranking calculado desde detalle de pedidos (excluyendo cancelados)</p>
                        </div>
                    </div>
                    <span class="panel-pill-outline">Total: <?= count($productos_mas_vendidos) ?> productos</span>
                </div>

                <div class="admin-table-scroll">
                    <table class="pedidos-table">
                        <thead>
                            <tr>
                                <th>
                                    <span class="th-content">
                                        <svg viewBox="0 0 24 24"><path d="M6 9 L7.5 20 C7.7 21.1 8.6 22 9.8 22 L14.2 22 C15.4 22 16.3 21.1 16.5 20 L18 9"></path><path d="M5 9 C5 5.5 8.1 4 12 4 C15.9 4 19 5.5 19 9 Z"></path></svg>
                                        Producto
                                    </span>
                                </th>
                                <th>
                                    <span class="th-content">
                                        <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="14" width="7" height="7" rx="1"></rect><rect x="3" y="14" width="7" height="7" rx="1"></rect></svg>
                                        Unidades vendidas
                                    </span>
                                </th>
                                <th style="text-align: right;">
                                    <span class="th-content">
                                        <svg viewBox="0 0 24 24"><ellipse cx="12" cy="6" rx="8" ry="3"></ellipse><path d="M4 6v6c0 1.66 3.58 3 8 3s8-1.34 8-3V6"></path></svg>
                                        Total
                                    </span>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($productos_mas_vendidos)): ?>
                                <tr>
                                    <td colspan="3" class="table-empty-row">Aún no hay ventas registradas para mostrar el ranking.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($productos_mas_vendidos as $prod):
                                    $thumb = resolverImagenProductoReporte((int)$prod['id'], $prod['nombre'], $base_path);
                                ?>
                                    <tr>
                                        <td>
                                            <div class="top-prod-cell">
                                                <img class="top-prod-thumb" src="<?= asset($thumb) ?>" alt="<?= htmlspecialchars($prod['nombre'], ENT_QUOTES, 'UTF-8') ?>">
                                                <strong><?= htmlspecialchars($prod['nombre'], ENT_QUOTES, 'UTF-8') ?></strong>
                                            </div>
                                        </td>
                                        <td><strong><?= (int)$prod['unidades_vendidas'] ?></strong> uds.</td>
                                        <td style="text-align: right;"><span class="order-total-text">$ <?= number_format((float)$prod['total_vendido'], 0, ',', '.') ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

    </main>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle = document.getElementById('btnSidebarToggle');
    if (sidebar && overlay && toggle) {
        toggle.addEventListener('click', () => {
            sidebar.classList.add('is-open');
            overlay.classList.add('is-open');
        });
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('is-open');
            overlay.classList.remove('is-open');
        });
    }
});
</script>

</body>
</html>
