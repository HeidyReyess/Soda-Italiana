<?php
/**
 * Fancy Italian Soda - Dashboard Administrador (Vista)
 * Variables inyectadas por DashboardController:
 * $base_url, $base_path, $usuario_nombre, $usuario_rol,
 * $ventas_hoy, $pedidos_hoy, $clientes_total, $total_bajo_stock,
 * $badge_ventas, $badge_pedidos, $badge_clientes, $badge_semana,
 * $yTicks, $ventas_semana_datos, $peakPoint, $peakLabelX, $peakLabelY,
 * $curveLinePath, $curveAreaPath, $areaPath, $productos_destacados,
 * $productos_catalogo, $ultimos_pedidos, $pedidos_recientes_admin,
 * $insumos_alerta, $mensajes_contacto_admin, $mensajes_no_leidos, $notificaciones
 */

$pagina_activa = 'inicio';
$usuario_nombre = $usuario_nombre ?? 'Administrador';
$usuario_rol = $usuario_rol ?? 'Administrador';

// Helper para resolver imagen nítida del catálogo
function resolverImagenSodaAdmin($prod, $basePath) {
    $prodId = (int)($prod['id'] ?? 0);
    $nombre = mb_strtolower((string)($prod['nombre'] ?? ''));
    $mapaDiseno = [
        1 => 'prod-fresa.png',
        2 => 'prod-mora.png',
        3 => 'prod-maracuya.png',
        4 => 'prod-manzana.png',
    ];
    if (isset($mapaDiseno[$prodId]) && file_exists(__DIR__ . '/../Public/img/diseno/' . $mapaDiseno[$prodId])) {
        return $basePath . 'img/diseno/' . $mapaDiseno[$prodId];
    }
    if (strpos($nombre, 'fresa') !== false) return $basePath . 'img/diseno/prod-fresa.png';
    if (strpos($nombre, 'mora') !== false) return $basePath . 'img/diseno/prod-mora.png';
    if (strpos($nombre, 'maracuya') !== false || strpos($nombre, 'maracuyá') !== false) return $basePath . 'img/diseno/prod-maracuya.png';
    if (strpos($nombre, 'manzana') !== false) return $basePath . 'img/diseno/prod-manzana.png';

    $img = $prod['imagen'] ?? '';
    if (!empty($img) && file_exists(__DIR__ . '/../Public/img/productos/' . $img)) {
        return $basePath . 'img/productos/' . $img;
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
    <title>Fancy Italian Soda - Dashboard Administrador</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">

    <!-- Modular CSS Stylesheets con Busteo de Caché asset() -->
    <link rel="stylesheet" href="<?= asset($base_path . 'css/variables.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/sidebar.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/dashboard.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/ticket.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/modal.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/responsive.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/style.css') ?>">

    <!-- Scripts con Busteo de Caché asset() -->
    <script src="<?= asset($base_path . 'js/main.js') ?>" defer></script>
    <script src="<?= asset($base_path . 'js/ticket.js') ?>" defer></script>
</head>
<body>

<div class="dashboard-layout">

    <?php
    $pagina_activa = 'inicio';
    require __DIR__ . '/partials/sidebar_admin.php';
    ?>

    <!-- ══════════ MAIN CONTENT ADMINISTRADOR ══════════ -->
    <main class="dashboard-main admin-dashboard-main">

        <!-- 1. Topbar Header (Saludo + Buscador + Campana + Perfil) -->
        <header class="dashboard-topbar">
            <div class="topbar-welcome">
                <h1 class="greeting-title">¡Hola, <?= htmlspecialchars($usuario_nombre, ENT_QUOTES, 'UTF-8') ?>!</h1>
                <div class="greeting-subtitle-row">
                    <span class="greeting-wave-badge" aria-hidden="true">👋</span>
                    <p class="greeting-subtitle">Bienvenida al sistema administrativo de Fancy Italian Soda</p>
                </div>
            </div>

            <div class="topbar-search-wrap">
                <svg class="topbar-search-icon" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="search" id="adminSystemSearch" class="topbar-search-input" placeholder="Buscar en el sistema..." autocomplete="off" aria-label="Buscar pedidos recientes">
            </div>

            <div class="topbar-actions">
                <?php require __DIR__ . '/partials/notificaciones.php'; ?>
                <?php require __DIR__ . '/partials/user_menu.php'; ?>
            </div>
        </header>

        <!-- 2. KPI Metrics Row (4 Tarjetas de estadísticas) -->
        <section class="kpi-row">
            <!-- Metric 1: Ventas hoy (Vino #8c1340) -->
            <div class="kpi-card kpi-card-ventas">
                <div class="kpi-left">
                    <div class="kpi-icon-box kpi-icon-wine">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 9l1-4h16l1 4"></path>
                            <path d="M3 9a2 2 0 0 0 4 0 2 2 0 0 0 4 0 2 2 0 0 0 4 0 2 2 0 0 0 5 0"></path>
                            <path d="M5 10v10h14V10"></path>
                            <path d="M10 20v-5h4v5"></path>
                        </svg>
                    </div>
                    <div class="kpi-data">
                        <span class="kpi-label">Ventas hoy</span>
                        <span class="kpi-value">$ <?= number_format($ventas_hoy, 0, ',', '.') ?></span>
                    </div>
                </div>
                <?php if (!empty($badge_ventas['mostrar'])): ?>
                    <div class="kpi-badge <?= $badge_ventas['clase'] ?>" title="Comparado con ayer">
                        <?= $badge_ventas['texto'] ?>
                    </div>
                <?php endif; ?>
                <span class="kpi-corner-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 17l6-6 4 4 7-8"></path>
                        <path d="M15 7h5v5"></path>
                        <line x1="5" y1="21" x2="5" y2="18"></line>
                        <line x1="10" y1="21" x2="10" y2="15"></line>
                        <line x1="15" y1="21" x2="15" y2="16"></line>
                        <line x1="20" y1="21" x2="20" y2="12"></line>
                    </svg>
                </span>
                <svg class="kpi-wave-svg" viewBox="0 0 260 32" fill="none" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0 18 C 68 30, 162 4, 260 18 L 260 32 L 0 32 Z" fill="#fce4ee" fill-opacity="0.82"/>
                    <path d="M0 17 C 68 29, 162 3, 260 17" stroke="#f3bdd2" stroke-width="1.2" stroke-opacity="0.65"/>
                </svg>
            </div>

            <!-- Metric 2: Pedidos hoy (Dorado #d9b45a + fondo crema claro) -->
            <div class="kpi-card kpi-card-pedidos">
                <div class="kpi-left">
                    <div class="kpi-icon-box kpi-icon-gold-circle">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="8" cy="21" r="1.5"></circle>
                            <circle cx="19" cy="21" r="1.5"></circle>
                            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                        </svg>
                    </div>
                    <div class="kpi-data">
                        <span class="kpi-label">Pedidos hoy</span>
                        <span class="kpi-value"><?= $pedidos_hoy ?></span>
                    </div>
                </div>
                <?php if (!empty($badge_pedidos['mostrar'])): ?>
                    <div class="kpi-badge <?= $badge_pedidos['clase'] ?>" title="Comparado con ayer">
                        <?= $badge_pedidos['texto'] ?>
                    </div>
                <?php endif; ?>
                <span class="kpi-corner-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="20" r="1.4"></circle>
                        <circle cx="18" cy="20" r="1.4"></circle>
                        <path d="M2.5 3h2.2l2.3 11.2a1.8 1.8 0 0 0 1.8 1.4h9.2a1.8 1.8 0 0 0 1.75-1.4l1.45-6.7H6"></path>
                    </svg>
                </span>
                <svg class="kpi-wave-svg" viewBox="0 0 260 32" fill="none" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0 18 C 72 6, 172 28, 260 15 L 260 32 L 0 32 Z" fill="#faeed0" fill-opacity="0.88"/>
                    <path d="M0 17 C 72 5, 172 27, 260 14" stroke="#ebd498" stroke-width="1.2" stroke-opacity="0.65"/>
                </svg>
            </div>

            <!-- Metric 3: Clientes (Rosa fuerte #e0457b) -->
            <div class="kpi-card kpi-card-clientes">
                <div class="kpi-left">
                    <div class="kpi-icon-box kpi-icon-rose">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <div class="kpi-data">
                        <span class="kpi-label">Clientes</span>
                        <span class="kpi-value"><?= $clientes_total ?></span>
                    </div>
                </div>
                <?php if (!empty($badge_clientes['mostrar'])): ?>
                    <div class="kpi-badge <?= $badge_clientes['clase'] ?>" title="Nuevos este mes vs mes anterior">
                        <?= $badge_clientes['texto'] ?>
                    </div>
                <?php endif; ?>
                <span class="kpi-corner-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="3.5"></circle>
                        <path d="M22 21v-2a3.5 3.5 0 0 0-2.6-3.4"></path>
                        <path d="M16.5 3.6a3.5 3.5 0 0 1 0 6.8"></path>
                    </svg>
                </span>
                <svg class="kpi-wave-svg" viewBox="0 0 260 32" fill="none" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0 17 C 70 29, 165 5, 260 19 L 260 32 L 0 32 Z" fill="#fde3ed" fill-opacity="0.88"/>
                    <path d="M0 16 C 70 28, 165 4, 260 18" stroke="#f7bcd3" stroke-width="1.2" stroke-opacity="0.65"/>
                </svg>
            </div>

            <!-- Metric 4: Bajo stock (Lila #b98ce0) -->
            <div class="kpi-card kpi-card-stock">
                <div class="kpi-left">
                    <div class="kpi-icon-box kpi-icon-lilac">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"></path>
                            <path d="m3.3 7 8.7 5 8.7-5"></path>
                            <path d="M12 22V12"></path>
                        </svg>
                    </div>
                    <div class="kpi-data">
                        <span class="kpi-label">Bajo stock</span>
                        <span class="kpi-value"><?= $total_bajo_stock ?></span>
                        <span class="kpi-subnote"><?= (int)($productos_bajo_stock ?? 0) ?> sodas &bull; <?= (int)($insumos_bajo_stock ?? 0) ?> insumos</span>
                    </div>
                </div>
                <span class="kpi-corner-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                        <line x1="12" y1="9" x2="12" y2="13"></line>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                </span>
                <svg class="kpi-wave-svg" viewBox="0 0 260 32" fill="none" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0 19 C 78 7, 178 27, 260 14 L 260 32 L 0 32 Z" fill="#f1e7fc" fill-opacity="0.9"/>
                    <path d="M0 18 C 78 6, 178 26, 260 13" stroke="#d8bff2" stroke-width="1.2" stroke-opacity="0.65"/>
                </svg>
            </div>
        </section>

        <!-- 3. Hero Banner Administrativo (Fancy Italian Soda + 3 sodas + onda vino/dorada) -->
        <section class="dashboard-banner">
            <div class="banner-content">
                <div class="banner-eyebrow">
                    <span>FANCY ITALIAN SODA</span>
                </div>
                <h2 class="banner-title">
                    <span class="banner-title-line1">
                        <span class="title-sodas">Fancy Italian</span>
                        <svg class="banner-leaf-svg" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                        </svg>
                    </span>
                    <span class="banner-title-line2">
                        <span class="title-italianas">Soda</span>
                        <svg class="banner-leaf-svg banner-leaf-svg--sm" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                        </svg>
                    </span>
                </h2>
                <p class="banner-subtitle">
                    Panel de administración, control de inventario, pedidos y ventas en tiempo real.
                </p>
                <div class="banner-cta-row">
                    <a href="<?= $base_url ?>/pedidos" class="btn-create-order" title="Crear nuevo pedido">
                        <span>Crear nuevo pedido</span>
                        <span class="plus-symbol">+</span>
                    </a>
                </div>
            </div>

            <div class="banner-image-wrap">
                <img class="banner-drinks-img" src="<?= asset($base_path . 'img/diseno/banner-sodas.png') ?>" alt="Sodas Italianas Fancy Italian Soda">
            </div>

            <!-- Onda vino con línea dorada fina de izquierda a derecha en la base del banner -->
            <svg class="banner-bottom-wave" viewBox="0 0 1200 44" fill="none" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <linearGradient id="bannerGoldLine" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#e3c575" />
                        <stop offset="50%" stop-color="#c9a04a" />
                        <stop offset="100%" stop-color="#b58932" />
                    </linearGradient>
                    <linearGradient id="bannerBurgundyWave" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#8c1340" />
                        <stop offset="55%" stop-color="#6b0a30" />
                        <stop offset="100%" stop-color="#4d0622" />
                    </linearGradient>
                </defs>
                <path d="M0 40 C 310 43, 620 12, 1200 18 L 1200 44 L 0 44 Z" fill="url(#bannerBurgundyWave)" />
                <path d="M0 39 C 310 42, 620 11, 1200 17" stroke="url(#bannerGoldLine)" stroke-width="2.4" fill="none" />
            </svg>
        </section>

        <!-- 4. Bottom Grid: Catálogo de Sodas + Gráfica de Ventas Semanales (misma altura) -->
        <section class="dashboard-bottom-grid">

            <!-- Panel Izquierdo: Catálogo de Sodas -->
            <div class="catalog-panel">
                <div class="panel-header">
                    <h3 class="panel-title">
                        <span class="panel-title-icon">
                            <svg width="20" height="20" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 8 L26 8 L23 24 C22.5 27 20 29 17 29 C14 29 11.5 27 11 24 Z" stroke="#7a1238" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6.5 8 L27.5 8" stroke="#7a1238" stroke-width="2.2" stroke-linecap="round"/>
                                <path d="M21 3 L18 8 L14 24" stroke="#c9a14a" stroke-width="2.2" stroke-linecap="round"/>
                            </svg>
                        </span>
                        Catálogo de Sodas
                    </h3>
                    <a href="<?= $base_url ?>/catalogo" class="panel-pill-link">Ver todo →</a>
                </div>

                <div class="catalog-drinks-row">
                    <?php foreach ($productos_catalogo as $prod):
                        $img_src = resolverImagenSodaAdmin($prod, $base_path);
                    ?>
                        <div class="catalog-drink-card">
                            <div class="drink-thumb-container">
                                <img class="drink-thumb-img" src="<?= asset($img_src) ?>" alt="<?= htmlspecialchars($prod['nombre'], ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <span class="drink-name"><?= htmlspecialchars(str_replace('Soda Italiana ', '', $prod['nombre']), ENT_QUOTES, 'UTF-8') ?></span>
                            <div class="drink-footer">
                                <span class="drink-price-pill"><?= $prod['precio_formateado'] ?? '$ ' . number_format($prod['precio'], 0, ',', '.') ?></span>
                                <a href="<?= $base_url ?>/pedidos" class="btn-catalog-cart" title="Ir a crear pedido" aria-label="Pedir <?= htmlspecialchars($prod['nombre'], ENT_QUOTES, 'UTF-8') ?>">
                                    <svg viewBox="0 0 24 24">
                                        <circle cx="8" cy="21" r="1.5"></circle>
                                        <circle cx="19" cy="21" r="1.5"></circle>
                                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Panel Derecho: Ventas de la semana (Gráfica SVG dinámica con escala real + etiqueta en pico) -->
            <div class="chart-panel" id="ventas">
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
                    <?php if (!empty($badge_semana['mostrar'])): ?>
                        <div class="chart-compare-wrap">
                            <span class="kpi-badge <?= $badge_semana['clase'] ?>" title="Últimos 7 días contra los 7 días anteriores">
                                <?= $badge_semana['texto'] ?>
                            </span>
                            <span class="chart-compare-label">vs. semana anterior</span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="chart-container">
                    <svg class="chart-svg" viewBox="0 0 465 196" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="chartBurgundyGradDash" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#7a1238" />
                                <stop offset="50%" stop-color="#9e1c4a" />
                                <stop offset="100%" stop-color="#7a1238" />
                            </linearGradient>
                            <linearGradient id="chartAreaGradDash" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" stop-color="#e598b3" stop-opacity="0.48" />
                                <stop offset="65%" stop-color="#f7ccd9" stop-opacity="0.22" />
                                <stop offset="100%" stop-color="#fceef2" stop-opacity="0.02" />
                            </linearGradient>
                        </defs>

                        <!-- Ejes Y dinámicos según valor máximo real -->
                        <?php foreach ($yTicks as $tick): ?>
                            <text x="68" y="<?= $tick['y'] + 4 ?>" class="chart-axis-text" text-anchor="end">$ <?= number_format($tick['val'], 0, ',', '.') ?></text>
                            <line x1="76" y1="<?= $tick['y'] ?>" x2="446" y2="<?= $tick['y'] ?>" class="chart-grid-line"/>
                        <?php endforeach; ?>

                        <!-- Ejes X -->
                        <?php foreach ($ventas_semana_datos as $pt): ?>
                            <text x="<?= $pt['x'] ?>" y="182" class="chart-axis-text" text-anchor="middle"><?= htmlspecialchars($pt['dia'], ENT_QUOTES, 'UTF-8') ?></text>
                        <?php endforeach; ?>

                        <!-- Área degradada rosada bajo la curva suave -->
                        <path d="<?= $areaPath ?>" fill="url(#chartAreaGradDash)"/>

                        <!-- Curva suave Bézier de tendencia -->
                        <path d="<?= $curveLinePath ?>" fill="none" stroke="url(#chartBurgundyGradDash)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>

                        <!-- Puntos de datos dinámicos -->
                        <?php foreach ($ventas_semana_datos as $pt): ?>
                            <circle cx="<?= $pt['x'] ?>" cy="<?= $pt['y'] ?>" r="4.8" class="chart-point" data-day="<?= htmlspecialchars($pt['dia_completo'], ENT_QUOTES, 'UTF-8') ?>" data-val="<?= htmlspecialchars($pt['monto_formateado'], ENT_QUOTES, 'UTF-8') ?>" />
                        <?php endforeach; ?>

                        <!-- Etiqueta burdeos sobre el punto más alto -->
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

        </section>

        <!-- 5. Gestión de Pedidos Recientes (Diseño con círculo burdeos, encabezados rosados con íconos y píldoras) -->
        <section class="admin-section" id="pedidos-recientes">
            <div class="pedidos-table-card">
                <div class="admin-table-header">
                    <div class="admin-section-heading">
                        <span class="admin-heading-circle" aria-hidden="true">
                            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="8" cy="21" r="1.5"></circle>
                                <circle cx="19" cy="21" r="1.5"></circle>
                                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                            </svg>
                        </span>
                        <div>
                            <h3 class="admin-section-title">Gestión de Pedidos Recientes</h3>
                            <p class="admin-table-subtitle">Actualiza el estado de los pedidos de tus clientes en tiempo real</p>
                        </div>
                    </div>
                    <a href="<?= $base_url ?>/pedidos" class="panel-pill-outline">Ver todos en Pedidos →</a>
                </div>

                <div class="admin-table-scroll">
                    <table class="pedidos-table">
                        <thead>
                            <tr>
                                <th>
                                    <span class="th-content">
                                        <svg viewBox="0 0 24 24"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
                                        Código
                                    </span>
                                </th>
                                <th>
                                    <span class="th-content">
                                        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                        Cliente
                                    </span>
                                </th>
                                <th>
                                    <span class="th-content">
                                        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                        Fecha
                                    </span>
                                </th>
                                <th>
                                    <span class="th-content">
                                        <svg viewBox="0 0 24 24"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                                        Método
                                    </span>
                                </th>
                                <th>
                                    <span class="th-content">
                                        <svg viewBox="0 0 24 24"><ellipse cx="12" cy="6" rx="8" ry="3"></ellipse><path d="M4 6v6c0 1.66 3.58 3 8 3s8-1.34 8-3V6"></path><path d="M4 12v6c0 1.66 3.58 3 8 3s8-1.34 8-3v-6"></path></svg>
                                        Total
                                    </span>
                                </th>
                                <th>
                                    <span class="th-content">
                                        <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                                        Estado
                                    </span>
                                </th>
                                <th style="text-align: right;">
                                    <span class="th-content">
                                        <svg viewBox="0 0 24 24"><polyline points="23 4 23 10 17 10"></polyline><polyline points="1 20 1 14 7 14"></polyline><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
                                        Cambiar Estado
                                    </span>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="adminPedidosTableBody">
                            <?php if (empty($pedidos_recientes_admin)): ?>
                                <tr>
                                    <td colspan="7" class="table-empty-row">
                                        No hay pedidos registrados en el sistema.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($pedidos_recientes_admin as $ped):
                                    $metodoLower = mb_strtolower(trim((string)($ped['metodo_pago'] ?? '')));
                                ?>
                                    <tr data-pedido-id="<?= (int)$ped['id'] ?>">
                                        <td>
                                            <button type="button" class="order-code-pill order-code-btn js-ver-ticket" data-id="<?= (int)$ped['id'] ?>" title="Ver ticket de compra">
                                                <?= htmlspecialchars($ped['codigo_pedido'], ENT_QUOTES, 'UTF-8') ?>
                                                <svg class="ticket-mini-icon" viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"></path>
                                                    <line x1="8" y1="8" x2="16" y2="8"></line>
                                                    <line x1="8" y1="12" x2="16" y2="12"></line>
                                                </svg>
                                            </button>
                                        </td>
                                        <td>
                                            <div class="order-client-cell">
                                                <span class="order-client-avatar" aria-hidden="true">
                                                    <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                                </span>
                                                <div>
                                                    <strong><?= htmlspecialchars($ped['cliente_nombre'] ?? 'Cliente', ENT_QUOTES, 'UTF-8') ?></strong>
                                                    <?php if (!empty($ped['cliente_telefono'])): ?>
                                                        <span class="table-cell-sub"><?= htmlspecialchars($ped['cliente_telefono'], ENT_QUOTES, 'UTF-8') ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td style="white-space: nowrap; color: #5b3844;"><?= htmlspecialchars($ped['fecha_formateada'] ?? substr($ped['fecha_pedido'], 0, 16), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <span class="payment-method-cell">
                                                <?php if (strpos($metodoLower, 'nequi') !== false): ?>
                                                    <span class="pay-icon pay-nequi" aria-hidden="true">N</span>
                                                <?php elseif (strpos($metodoLower, 'tarjeta') !== false): ?>
                                                    <span class="pay-icon pay-tarjeta" aria-hidden="true">
                                                        <svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                                                    </span>
                                                <?php elseif (strpos($metodoLower, 'efectivo') !== false): ?>
                                                    <span class="pay-icon pay-efectivo" aria-hidden="true">
                                                        <svg viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2.5"></circle></svg>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="pay-icon pay-otro" aria-hidden="true">
                                                        <svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                                                    </span>
                                                <?php endif; ?>
                                                <span><?= htmlspecialchars($ped['metodo_pago'], ENT_QUOTES, 'UTF-8') ?></span>
                                            </span>
                                        </td>
                                        <td><span class="order-total-text"><?= $ped['total_formateado'] ?? '$ ' . number_format($ped['total'], 0, ',', '.') ?></span></td>
                                        <td>
                                            <span class="pedidos-badge js-status-badge badge-<?= htmlspecialchars($ped['estado'], ENT_QUOTES, 'UTF-8') ?>" id="badge-estado-<?= (int)$ped['id'] ?>">
                                                <?= ucfirst(htmlspecialchars($ped['estado'], ENT_QUOTES, 'UTF-8')) ?>
                                            </span>
                                        </td>
                                        <td style="text-align: right;">
                                            <?php if ($ped['estado'] === 'cancelado'): ?>
                                                <select class="admin-status-select js-select-estado" data-id="<?= (int)$ped['id'] ?>" disabled title="Estado final (no modificable)">
                                                    <option value="cancelado" selected>Cancelado ✕</option>
                                                </select>
                                            <?php elseif ($ped['estado'] === 'entregado' || $ped['estado'] === 'completado'): ?>
                                                <select class="admin-status-select js-select-estado" data-id="<?= (int)$ped['id'] ?>" disabled title="Estado final (no modificable)">
                                                    <option value="entregado" selected>Entregado ✓</option>
                                                </select>
                                            <?php elseif ($ped['estado'] === 'preparando'): ?>
                                                <select class="admin-status-select js-select-estado" data-id="<?= (int)$ped['id'] ?>">
                                                    <option value="preparando" selected>Preparando 🍓</option>
                                                    <option value="entregado">Entregado ✓</option>
                                                    <option value="cancelado">Cancelado ✕</option>
                                                </select>
                                            <?php else: /* pendiente */ ?>
                                                <select class="admin-status-select js-select-estado" data-id="<?= (int)$ped['id'] ?>">
                                                    <option value="pendiente" selected>Pendiente ⏳</option>
                                                    <option value="preparando">Preparando 🍓</option>
                                                    <option value="cancelado">Cancelado ✕</option>
                                                </select>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- 6. Mensajes de Contacto (Últimos 10, sobre abierto en estado vacío) -->
        <section class="admin-section" id="mensajes">
            <div class="pedidos-table-card">
                <div class="admin-table-header">
                    <div class="admin-section-heading">
                        <span class="admin-heading-circle" aria-hidden="true">
                            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="16" x="2" y="4" rx="3"></rect>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                            </svg>
                        </span>
                        <div>
                            <h3 class="admin-section-title">Mensajes de contacto</h3>
                            <p class="admin-table-subtitle">Últimos 10 mensajes enviados desde el formulario público de la tienda</p>
                        </div>
                    </div>
                    <span class="panel-pill-outline">
                        ✉ Sin leer: <strong id="contactoUnreadCount"><?= (int)$mensajes_no_leidos ?></strong>
                    </span>
                </div>

                <div class="admin-table-scroll">
                    <table class="pedidos-table">
                        <thead>
                            <tr>
                                <th>
                                    <span class="th-content">
                                        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                        Nombre
                                    </span>
                                </th>
                                <th>
                                    <span class="th-content">
                                        <svg viewBox="0 0 24 24"><rect width="20" height="16" x="2" y="4" rx="3"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>
                                        Correo
                                    </span>
                                </th>
                                <th>
                                    <span class="th-content">
                                        <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                                        Mensaje
                                    </span>
                                </th>
                                <th>
                                    <span class="th-content">
                                        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                        Fecha
                                    </span>
                                </th>
                                <th>
                                    <span class="th-content">
                                        <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                                        Estado
                                    </span>
                                </th>
                                <th style="text-align: right;">
                                    <span class="th-content">
                                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                                        Acción
                                    </span>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="adminContactoTableBody">
                            <?php if (empty($mensajes_contacto_admin)): ?>
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-messages-state">
                                            <!-- Ilustración SVG de sobre abierto con líneas (burdeos/rosado ~90px) -->
                                            <svg viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <circle cx="48" cy="48" r="44" fill="#fdf0f4"/>
                                                <path d="M22 38 L48 20 L74 38 V68 C74 71.3 71.3 74 68 74 H28 C24.7 74 22 71.3 22 68 V38 Z" fill="#ffffff" stroke="#7a1238" stroke-width="2.4" stroke-linejoin="round"/>
                                                <rect x="30" y="29" width="36" height="28" rx="4" fill="#fde8ee" stroke="#c97a96" stroke-width="1.6"/>
                                                <line x1="37" y1="37" x2="59" y2="37" stroke="#7a1238" stroke-width="2" stroke-linecap="round"/>
                                                <line x1="37" y1="43" x2="54" y2="43" stroke="#b96d88" stroke-width="2" stroke-linecap="round"/>
                                                <line x1="37" y1="49" x2="49" y2="49" stroke="#d49eb0" stroke-width="2" stroke-linecap="round"/>
                                                <path d="M22 39 L48 56 L74 39" stroke="#7a1238" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M22 70 L39 54 M74 70 L57 54" stroke="#d8a9b8" stroke-width="1.8" stroke-linecap="round"/>
                                            </svg>
                                            <p>No hay mensajes de contacto recibidos todavía.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($mensajes_contacto_admin as $msg):
                                    $esLeido = ((int)$msg['leido'] === 1);
                                ?>
                                    <tr data-mensaje-id="<?= (int)$msg['id'] ?>">
                                        <td>
                                            <div class="order-client-cell">
                                                <span class="order-client-avatar" aria-hidden="true">
                                                    <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                                </span>
                                                <div>
                                                    <strong><?= htmlspecialchars($msg['nombre'], ENT_QUOTES, 'UTF-8') ?></strong>
                                                    <?php if (!empty($msg['telefono'])): ?>
                                                        <span class="table-cell-sub"><?= htmlspecialchars($msg['telefono'], ENT_QUOTES, 'UTF-8') ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="mailto:<?= htmlspecialchars($msg['email'], ENT_QUOTES, 'UTF-8') ?>" style="color: #7a1238; font-weight: 600;">
                                                <?= htmlspecialchars($msg['email'], ENT_QUOTES, 'UTF-8') ?>
                                            </a>
                                        </td>
                                        <td class="table-cell-message">
                                            <?= nl2br(htmlspecialchars($msg['mensaje'], ENT_QUOTES, 'UTF-8')) ?>
                                        </td>
                                        <td style="white-space: nowrap; color: #5b3844;">
                                            <?= htmlspecialchars(substr((string)$msg['created_at'], 0, 16), ENT_QUOTES, 'UTF-8') ?>
                                        </td>
                                        <td>
                                            <span class="pedidos-badge js-contacto-badge <?= $esLeido ? 'badge-entregado' : 'badge-pendiente' ?>">
                                                <?= $esLeido ? 'Leído' : 'Nuevo' ?>
                                            </span>
                                        </td>
                                        <td style="text-align: right;">
                                            <?php if ($esLeido): ?>
                                                <button type="button" class="btn-admin-read" disabled>
                                                    Leído ✓
                                                </button>
                                            <?php else: ?>
                                                <button type="button" class="btn-admin-read js-marcar-leido" data-id="<?= (int)$msg['id'] ?>">
                                                    Marcar leído
                                                </button>
                                            <?php endif; ?>
                                        </td>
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
    // 1. Menú lateral colapsable en móvil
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

    // 2. Buscador en vivo de la barra superior -> filtra tabla de pedidos recientes
    const searchInput = document.getElementById('adminSystemSearch');
    const pedidosTbody = document.getElementById('adminPedidosTableBody');
    if (searchInput && pedidosTbody) {
        searchInput.addEventListener('input', () => {
            const q = searchInput.value.trim().toLowerCase();
            const rows = Array.from(pedidosTbody.querySelectorAll('tr[data-pedido-id]'));
            let visibleCount = 0;

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const match = q === '' || text.includes(q);
                row.style.display = match ? '' : 'none';
                if (match) visibleCount++;
            });

            let noMatchRow = pedidosTbody.querySelector('tr.js-search-empty');
            if (rows.length > 0 && visibleCount === 0) {
                if (!noMatchRow) {
                    noMatchRow = document.createElement('tr');
                    noMatchRow.className = 'js-search-empty';
                    noMatchRow.innerHTML = '<td colspan="7" class="table-empty-row">No se encontraron pedidos que coincidan con tu búsqueda.</td>';
                    pedidosTbody.appendChild(noMatchRow);
                }
            } else if (noMatchRow) {
                noMatchRow.remove();
            }
        });
    }
});
</script>

</body>
</html>
