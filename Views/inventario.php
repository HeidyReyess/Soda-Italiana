<?php
/**
 * Fancy Italian Soda - Vista de Inventario (Administrador) (Vista MVC)
 */
$pagina_activa = 'inventario';

// Helper para resolver miniatura limpia de cada soda
function resolverImagenInventario($prod, $basePath) {
    $img = trim((string)($prod['imagen'] ?? ''));
    // Todas las sodas usan su versión de FONDO BLANCO (Public/img/diseno/prod-*.png)
    $mapaDiseno = [
        'soda-fresa.png'        => 'prod-fresa.png',
        'soda-mora.png'         => 'prod-mora.png',
        'soda-maracuya.png'     => 'prod-maracuya.png',
        'soda-manzana.png'      => 'prod-manzana.png',
        'soda-cereza.png'       => 'prod-cereza.png',
        'soda-durazno.png'      => 'prod-durazno.png',
        'soda-frutos-rojos.png' => 'prod-frutos-rojos.png',
        'soda-limon-menta.png'  => 'prod-limon-menta.png',
        'soda-mango-biche.png'  => 'prod-mango-biche.png',
        'soda-coco-pina.png'    => 'prod-coco-pina.png',
    ];
    if ($img !== '' && isset($mapaDiseno[$img]) && file_exists(__DIR__ . '/../Public/img/diseno/' . $mapaDiseno[$img])) {
        return ['src' => $basePath . 'img/diseno/' . $mapaDiseno[$img], 'modo' => 'contain'];
    }
    if ($img !== '') {
        if (file_exists(__DIR__ . '/../Public/img/productos/' . $img)) {
            return ['src' => $basePath . 'img/productos/' . $img, 'modo' => 'cover'];
        }
        if (file_exists(__DIR__ . '/../Public/img/' . $img)) {
            return ['src' => $basePath . 'img/' . $img, 'modo' => 'cover'];
        }
    }
    return ['src' => $basePath . 'img/diseno/prod-fresa.png', 'modo' => 'contain'];
}

// Helper de color e icono para categoría de soda
function obtenerEstiloCategoriaSoda($slug, $nombre) {
    $s = strtolower(trim((string)$slug . ' ' . (string)$nombre));
    if (strpos($s, 'frutal') !== false) {
        return ['clase' => 'cat-frutales', 'icono' => 'leaf'];
    }
    if (strpos($s, 'clasic') !== false || strpos($s, 'clásic') !== false) {
        return ['clase' => 'cat-clasicas', 'icono' => 'cup'];
    }
    if (strpos($s, 'tropical') !== false) {
        return ['clase' => 'cat-tropicales', 'icono' => 'sun'];
    }
    return ['clase' => 'cat-especiales', 'icono' => 'star'];
}

// Helper de color para categoría de insumo
function obtenerEstiloCategoriaInsumo($catNombre) {
    $c = strtolower(trim((string)$catNombre));
    if (strpos($c, 'jarabe') !== false) return 'cat-frutales';
    if (strpos($c, 'fruta') !== false) return 'cat-tropicales';
    if (strpos($c, 'empaque') !== false) return 'cat-clasicas';
    if (strpos($c, 'bebida') !== false) return 'cat-bebidas';
    return 'cat-especiales';
}

function renderIconoCategoriaInv($tipo) {
    if ($tipo === 'leaf') {
        return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path></svg>';
    }
    if ($tipo === 'cup') {
        return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 8h12l-1.5 13h-9L6 8z"></path><path d="M15 3l-2 5"></path><circle cx="11" cy="14" r="1"></circle></svg>';
    }
    if ($tipo === 'sun') {
        return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2"></path><path d="M12 20v2"></path><path d="m4.93 4.93 1.41 1.41"></path><path d="m17.66 17.66 1.41 1.41"></path><path d="M2 12h2"></path><path d="M20 12h2"></path><path d="m6.34 17.66-1.41 1.41"></path><path d="m19.07 4.93-1.41 1.41"></path></svg>';
    }
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars(obtenerCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
    <title>Fancy Italian Soda - Control de Inventario</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">

    <!-- CSS Modular con Busteo de Caché asset() -->
    <link rel="stylesheet" href="<?= asset($base_path . 'css/variables.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/sidebar.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/dashboard.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/inventario.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/modal.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/responsive.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/style.css') ?>">

    <!-- Scripts con Busteo de Caché asset() -->
    <script src="<?= asset($base_path . 'js/main.js') ?>" defer></script>
</head>
<body>

<div class="dashboard-layout inv-layout">

    <?php
    $pagina_activa = 'inventario';
    require __DIR__ . '/partials/sidebar_admin.php';
    ?>

    <!-- ══════════ MAIN CONTENT ══════════ -->
    <main class="dashboard-main inv-main">
        <div class="inv-content-inner">

            <!-- 1. Topbar Header -->
            <header class="dashboard-topbar inv-topbar">
                <div class="topbar-welcome inv-heading-wrap">
                    <h1 class="inv-page-title">
                        <span>Control de</span>
                        <span class="inv-title-gold">Inventario</span>
                        <svg class="inv-title-leaf" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                            <path d="M23.5 4.5C16.2 4.8 10.2 8.2 7.5 13.8c-1.5 3.3-1.3 6.8-.3 9 2.3.9 5.9.8 9.2-.9 5.4-2.7 8.1-8.7 7.1-17.4z" stroke="#c9a14a" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M6.8 23.2C10.8 18.6 15.2 13.8 21 8" stroke="#c9a14a" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </h1>
                    <p class="inv-page-subtitle">Supervisión y ajuste de existencias de sodas terminadas, insumos y auditoría de movimientos.</p>
                </div>

                <div class="topbar-actions">
                    <?php require __DIR__ . '/partials/notificaciones.php'; ?>
                    <?php require __DIR__ . '/partials/user_menu.php'; ?>
                </div>
            </header>

            <!-- 2. Cuatro Tarjetas de Indicadores (Datos reales) -->
            <section class="inv-kpi-row" aria-label="Indicadores de inventario">
                <!-- 1. Sodas en Catálogo -->
                <article class="inv-kpi-card">
                    <div class="inv-kpi-icon-box" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 8h12l-1.5 13h-9L6 8z"></path>
                            <path d="M5 8h14"></path>
                            <path d="M15.5 3 13 8"></path>
                            <circle cx="11" cy="14" r="1"></circle>
                            <circle cx="13.5" cy="17" r="0.9"></circle>
                        </svg>
                    </div>
                    <div class="inv-kpi-body">
                        <div class="inv-kpi-top">
                            <span class="inv-kpi-label">Sodas en<br>Catálogo</span>
                            <span class="inv-kpi-pill pill-lilac">Catálogo</span>
                        </div>
                        <span class="inv-kpi-value" id="kpiSodasTotal"><?= count($sodas) ?></span>
                    </div>
                </article>

                <!-- 2. Insumos de Bodega -->
                <article class="inv-kpi-card">
                    <div class="inv-kpi-icon-box" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="7" width="20" height="14" rx="2.5"></rect>
                            <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path>
                            <path d="M8 7v14"></path>
                            <path d="M16 7v14"></path>
                        </svg>
                    </div>
                    <div class="inv-kpi-body">
                        <div class="inv-kpi-top">
                            <span class="inv-kpi-label">Insumos<br>de Bodega</span>
                            <span class="inv-kpi-pill pill-yellow">Bodega</span>
                        </div>
                        <span class="inv-kpi-value" id="kpiInsumosTotal"><?= count($insumos) ?></span>
                    </div>
                </article>

                <!-- 3. Sodas bajo stock -->
                <article class="inv-kpi-card">
                    <div class="inv-kpi-icon-box" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9.5"></circle>
                            <polyline points="8.5 12.5 11 15 16 9.5"></polyline>
                        </svg>
                    </div>
                    <div class="inv-kpi-body">
                        <div class="inv-kpi-top">
                            <span class="inv-kpi-label">Sodas bajo<br>stock</span>
                            <span class="inv-kpi-pill <?= $sodas_bajo_stock > 0 ? 'pill-red' : 'pill-green' ?>" id="badgeSodasAlert">
                                <?= $sodas_bajo_stock > 0 ? 'Alerta' : 'Óptimo' ?>
                            </span>
                        </div>
                        <span class="inv-kpi-value" id="kpiSodasBajo"><?= $sodas_bajo_stock ?></span>
                    </div>
                </article>

                <!-- 4. Insumos bajo stock -->
                <article class="inv-kpi-card">
                    <div class="inv-kpi-icon-box" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                            <line x1="12" y1="9" x2="12" y2="13"></line>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                    </div>
                    <div class="inv-kpi-body">
                        <div class="inv-kpi-top">
                            <span class="inv-kpi-label">Insumos<br>bajo stock</span>
                            <span class="inv-kpi-pill <?= $insumos_bajo_stock > 0 ? 'pill-red' : 'pill-green' ?>" id="badgeInsumosAlert">
                                <?= $insumos_bajo_stock > 0 ? 'Alerta' : 'Óptimo' ?>
                            </span>
                        </div>
                        <span class="inv-kpi-value" id="kpiInsumosBajo"><?= $insumos_bajo_stock ?></span>
                    </div>
                </article>
            </section>

            <!-- 3. Selector de Pestañas (3 píldoras grandes + línea rosada debajo) -->
            <div class="inv-tabs-header" role="tablist" aria-label="Secciones de inventario">
                <button type="button" class="inv-tab-btn is-active" id="btnTabSodas" role="tab" aria-selected="true" onclick="switchInvTab('sodas')">
                    <svg class="inv-tab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 8h12l-1.5 13h-9L6 8z"></path>
                        <path d="M15 3l-2 5"></path>
                    </svg>
                    <span>Sodas Preparadas (productos.stock)</span>
                    <span class="inv-tab-badge" id="tabBadgeSodas"><?= count($sodas) ?></span>
                </button>
                <button type="button" class="inv-tab-btn" id="btnTabInsumos" role="tab" aria-selected="false" onclick="switchInvTab('insumos')">
                    <svg class="inv-tab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="7" width="20" height="14" rx="2"></rect>
                        <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path>
                    </svg>
                    <span>Insumos y Materia Prima (tabla inventario)</span>
                    <span class="inv-tab-badge" id="tabBadgeInsumos"><?= count($insumos) ?></span>
                </button>
                <button type="button" class="inv-tab-btn" id="btnTabMovimientos" role="tab" aria-selected="false" onclick="switchInvTab('movimientos')">
                    <svg class="inv-tab-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    <span>Historial de Movimientos</span>
                    <span class="inv-tab-badge" id="tabBadgeMovimientos"><?= count($ultimos_movimientos) ?></span>
                </button>
            </div>

            <!-- 4. Pestaña 1: SODAS (productos.stock) -->
            <section id="panelTabSodas" class="inv-panel">
                <div class="inv-card">
                    <div class="inv-controls-row">
                        <div class="inv-search-wrap">
                            <svg class="inv-search-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input type="text" id="searchSodasInput" class="inv-search-input" placeholder="Buscar soda por nombre..." oninput="filtrarTabla('sodas')">
                        </div>
                        <div class="inv-info-pill">
                            <span class="inv-info-icon" aria-hidden="true">i</span>
                            <span>Ajusta el stock de sodas directamente. El stock descuenta automáticamente con cada pedido.</span>
                        </div>
                    </div>

                    <div class="inv-table-scroll">
                        <table class="inv-table" id="tablaSodas">
                            <thead>
                                <tr>
                                    <th class="col-center" style="width: 72px;">ITEM</th>
                                    <th>NOMBRE DE LA SODA</th>
                                    <th class="col-center">CATEGORÍA</th>
                                    <th class="col-center">PRECIO</th>
                                    <th class="col-center">STOCK ACTUAL</th>
                                    <th class="col-center">MÍNIMO</th>
                                    <th class="col-center">ESTADO</th>
                                    <th class="col-right">ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($sodas as $s):
                                    $stock = (int)$s['stock'];
                                    $minimo = (int)$s['stock_minimo'];
                                    $imgInfo = resolverImagenInventario($s, $base_path);
                                    $catStyle = obtenerEstiloCategoriaSoda($s['categoria_slug'] ?? '', $s['categoria_nombre'] ?? '');

                                    $estadoClase = 'inv-badge-optimo';
                                    $estadoIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>';
                                    $estadoTexto = 'Óptimo';
                                    if ($stock <= 0) {
                                        $estadoClase = 'inv-badge-agotado';
                                        $estadoIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>';
                                        $estadoTexto = 'Agotado';
                                    } elseif ($stock <= $minimo) {
                                        $estadoClase = 'inv-badge-bajo';
                                        $estadoIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>';
                                        $estadoTexto = 'Bajo';
                                    }
                                ?>
                                <tr id="row-soda-<?= $s['id'] ?>" data-nombre="<?= htmlspecialchars(strtolower($s['nombre']), ENT_QUOTES, 'UTF-8') ?>">
                                    <td class="col-center">
                                        <span class="inv-item-id-pill">#<?= $s['id'] ?></span>
                                    </td>
                                    <td>
                                        <div class="inv-soda-cell">
                                            <div class="inv-soda-thumb<?= $imgInfo['modo'] === 'cover' ? ' is-cover-wrap' : '' ?>">
                                                <img class="inv-soda-thumb-img<?= $imgInfo['modo'] === 'cover' ? ' is-cover' : '' ?>"
                                                     src="<?= htmlspecialchars($imgInfo['src'], ENT_QUOTES, 'UTF-8') ?>"
                                                     alt="<?= htmlspecialchars($s['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                                                     loading="lazy">
                                            </div>
                                            <div class="inv-soda-text">
                                                <div class="inv-item-name"><?= htmlspecialchars($s['nombre'], ENT_QUOTES, 'UTF-8') ?></div>
                                                <div class="inv-item-sub"><?= htmlspecialchars($s['descripcion'] ?? 'Soda artesanal italiana preparada al momento.', ENT_QUOTES, 'UTF-8') ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="col-center">
                                        <span class="inv-cat-pill <?= $catStyle['clase'] ?>">
                                            <?= renderIconoCategoriaInv($catStyle['icono']) ?>
                                            <span><?= htmlspecialchars($s['categoria_nombre'] ?? 'Sodas', ENT_QUOTES, 'UTF-8') ?></span>
                                        </span>
                                    </td>
                                    <td class="col-center">
                                        <span class="inv-price-val"><?= $s['precio_formateado'] ?? ('$ ' . number_format($s['precio'], 0, ',', '.')) ?></span>
                                    </td>
                                    <td class="col-center">
                                        <span class="inv-stock-wrap">
                                            <strong class="inv-stock-num" id="stock-val-soda-<?= $s['id'] ?>"><?= $stock ?></strong>
                                            <span class="inv-stock-unit">vasos</span>
                                        </span>
                                    </td>
                                    <td class="col-center">
                                        <span class="inv-min-val"><?= $minimo ?></span>
                                    </td>
                                    <td class="col-center">
                                        <span class="inv-badge <?= $estadoClase ?>" id="badge-soda-<?= $s['id'] ?>">
                                            <?= $estadoIcon ?>
                                            <span><?= $estadoTexto ?></span>
                                        </span>
                                    </td>
                                    <td class="col-right">
                                        <button type="button" class="btn-inv-ajustar" onclick="abrirModalAjuste('soda', <?= $s['id'] ?>, '<?= htmlspecialchars(addslashes($s['nombre']), ENT_QUOTES, 'UTF-8') ?>', <?= $stock ?>, <?= $minimo ?>, 'vasos')">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                                            <span>Ajustar</span>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- 5. Pestaña 2: INSUMOS (tabla inventario) -->
            <section id="panelTabInsumos" class="inv-panel" style="display: none;">
                <div class="inv-card">
                    <div class="inv-controls-row">
                        <div class="inv-search-wrap">
                            <svg class="inv-search-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input type="text" id="searchInsumosInput" class="inv-search-input" placeholder="Buscar insumo (jarabe, vasos, frutas)..." oninput="filtrarTabla('insumos')">
                        </div>
                        <div class="inv-info-pill">
                            <span class="inv-info-icon" aria-hidden="true">i</span>
                            <span>Control de materia prima y bodega para la preparación diaria de sodas artesanales.</span>
                        </div>
                    </div>

                    <div class="inv-table-scroll">
                        <table class="inv-table" id="tablaInsumos">
                            <thead>
                                <tr>
                                    <th class="col-center" style="width: 72px;">ITEM</th>
                                    <th>MATERIA PRIMA / INSUMO</th>
                                    <th class="col-center">CATEGORÍA</th>
                                    <th class="col-center">STOCK ACTUAL</th>
                                    <th class="col-center">MÍNIMO</th>
                                    <th class="col-center">ESTADO</th>
                                    <th class="col-right">ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($insumos as $ins):
                                    $stock = (int)$ins['stock_actual'];
                                    $minimo = (int)$ins['stock_minimo'];
                                    $estado = strtolower($ins['estado'] ?? 'optimo');
                                    $catInsClass = obtenerEstiloCategoriaInsumo($ins['categoria'] ?? 'Insumos');

                                    $estadoClase = 'inv-badge-optimo';
                                    $estadoIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>';
                                    $estadoTexto = 'Óptimo';
                                    if ($estado === 'critico' || $stock <= 0) {
                                        $estadoClase = 'inv-badge-critico';
                                        $estadoIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>';
                                        $estadoTexto = 'Crítico';
                                    } elseif ($estado === 'bajo' || $stock <= $minimo) {
                                        $estadoClase = 'inv-badge-bajo';
                                        $estadoIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>';
                                        $estadoTexto = 'Bajo';
                                    }
                                ?>
                                <tr id="row-insumo-<?= $ins['id'] ?>" data-nombre="<?= htmlspecialchars(strtolower($ins['item'] . ' ' . ($ins['categoria'] ?? '')), ENT_QUOTES, 'UTF-8') ?>">
                                    <td class="col-center">
                                        <span class="inv-item-id-pill">#<?= $ins['id'] ?></span>
                                    </td>
                                    <td>
                                        <div class="inv-item-name"><?= htmlspecialchars($ins['item'], ENT_QUOTES, 'UTF-8') ?></div>
                                        <div class="inv-item-sub">Materia prima de bodega · Unidad: <?= htmlspecialchars($ins['unidad'], ENT_QUOTES, 'UTF-8') ?></div>
                                    </td>
                                    <td class="col-center">
                                        <span class="inv-cat-pill <?= $catInsClass ?>">
                                            <span><?= htmlspecialchars($ins['categoria'] ?? 'Insumos', ENT_QUOTES, 'UTF-8') ?></span>
                                        </span>
                                    </td>
                                    <td class="col-center">
                                        <span class="inv-stock-wrap">
                                            <strong class="inv-stock-num" id="stock-val-insumo-<?= $ins['id'] ?>"><?= $stock ?></strong>
                                            <span class="inv-stock-unit"><?= htmlspecialchars($ins['unidad'], ENT_QUOTES, 'UTF-8') ?></span>
                                        </span>
                                    </td>
                                    <td class="col-center">
                                        <span class="inv-min-val"><?= $minimo ?></span>
                                    </td>
                                    <td class="col-center">
                                        <span class="inv-badge <?= $estadoClase ?>" id="badge-insumo-<?= $ins['id'] ?>">
                                            <?= $estadoIcon ?>
                                            <span><?= $estadoTexto ?></span>
                                        </span>
                                    </td>
                                    <td class="col-right">
                                        <button type="button" class="btn-inv-ajustar" onclick="abrirModalAjuste('insumo', <?= $ins['id'] ?>, '<?= htmlspecialchars(addslashes($ins['item']), ENT_QUOTES, 'UTF-8') ?>', <?= $stock ?>, <?= $minimo ?>, '<?= htmlspecialchars(addslashes($ins['unidad']), ENT_QUOTES, 'UTF-8') ?>')">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                                            <span>Ajustar</span>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- 6. Pestaña 3: HISTORIAL DE MOVIMIENTOS (Últimos 50) -->
            <section id="panelTabMovimientos" class="inv-panel" style="display: none;">
                <div class="inv-card">
                    <div class="inv-controls-row">
                        <div class="inv-search-wrap">
                            <svg class="inv-search-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input type="text" id="searchMovimientosInput" class="inv-search-input" placeholder="Buscar por ítem, motivo o usuario..." oninput="filtrarTabla('movimientos')">
                        </div>
                        <div class="inv-info-pill">
                            <span class="inv-info-icon" aria-hidden="true">i</span>
                            <span>Auditoría de los últimos 50 movimientos: ventas por pedido, devoluciones y ajustes manuales.</span>
                        </div>
                    </div>

                    <div class="inv-table-scroll">
                        <table class="inv-table" id="tablaMovimientos">
                            <thead>
                                <tr>
                                    <th>FECHA</th>
                                    <th class="col-center">TIPO</th>
                                    <th>ÍTEM</th>
                                    <th class="col-center">STOCK (ANTERIOR → NUEVO)</th>
                                    <th class="col-center">VARIACIÓN</th>
                                    <th>MOTIVO</th>
                                    <th>USUARIO</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyMovimientos">
                                <?php if (empty($ultimos_movimientos)): ?>
                                <tr>
                                    <td colspan="7" class="inv-empty-cell">
                                        No hay movimientos de inventario registrados aún.
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($ultimos_movimientos as $m):
                                    $diff = (int)$m['diferencia'];
                                    $diffClase = $diff > 0 ? 'inv-diff-pos' : ($diff < 0 ? 'inv-diff-neg' : 'inv-diff-zero');
                                    $diffText = $diff > 0 ? ('+' . $diff) : ($diff < 0 ? ('−' . abs($diff)) : '0');
                                    $esSoda = ($m['tipo'] === 'soda');
                                ?>
                                <tr data-nombre="<?= htmlspecialchars(strtolower($m['item_nombre'] . ' ' . $m['motivo'] . ' ' . $m['usuario_nombre']), ENT_QUOTES, 'UTF-8') ?>">
                                    <td class="inv-date-cell"><?= htmlspecialchars($m['fecha_formateada'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="col-center">
                                        <span class="inv-cat-pill <?= $esSoda ? 'cat-frutales' : 'cat-tropicales' ?>">
                                            <?= $esSoda ? 'Soda' : 'Insumo' ?>
                                        </span>
                                    </td>
                                    <td><strong class="inv-item-name"><?= htmlspecialchars($m['item_nombre'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                    <td class="col-center">
                                        <span class="inv-stock-flow">
                                            <span class="inv-flow-prev"><?= (int)$m['stock_anterior'] ?></span>
                                            <span class="inv-flow-arrow" aria-hidden="true">→</span>
                                            <strong class="inv-flow-next"><?= (int)$m['stock_nuevo'] ?></strong>
                                        </span>
                                    </td>
                                    <td class="col-center">
                                        <span class="inv-diff-pill <?= $diffClase ?>"><?= $diffText ?></span>
                                    </td>
                                    <td class="inv-motivo-cell"><?= htmlspecialchars($m['motivo'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="inv-user-cell"><?= htmlspecialchars($m['usuario_nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

        </div>

        <!-- 5. Onda Inferior (Área de contenido, NO en el menú lateral) -->
        <div class="inv-bottom-wave-wrap" aria-hidden="true">
            <svg class="inv-bottom-wave-svg" viewBox="0 0 1200 68" fill="none" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="invBottomGold" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#e4c36e"/>
                        <stop offset="50%" stop-color="#c9a14a"/>
                        <stop offset="100%" stop-color="#e6c877"/>
                    </linearGradient>
                    <linearGradient id="invBottomBurgundy" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#690e30"/>
                        <stop offset="55%" stop-color="#7a1238"/>
                        <stop offset="100%" stop-color="#5a0a27"/>
                    </linearGradient>
                </defs>
                <!-- Cinta dorada superior -->
                <path d="M0 24 C 190 54, 420 42, 660 22 C 890 4, 1065 6, 1200 22 L 1200 32 C 1065 16, 890 14, 660 32 C 420 52, 190 62, 0 34 Z" fill="url(#invBottomGold)"/>
                <!-- Onda burdeos base -->
                <path d="M0 32 C 190 60, 420 50, 660 30 C 890 12, 1065 14, 1200 30 L 1200 68 L 0 68 Z" fill="url(#invBottomBurgundy)"/>
            </svg>
        </div>
    </main>

</div>

<!-- ══════════ MODAL DE AJUSTE DE STOCK (Misma lógica intacta) ══════════ -->
<div class="inv-modal-overlay" id="modalAjusteStock">
    <div class="inv-modal-card">
        <div class="inv-modal-header">
            <h3 class="inv-modal-title">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                Ajustar Stock de Inventario
            </h3>
            <button type="button" class="inv-modal-close" onclick="cerrarModalAjuste()">&times;</button>
        </div>

        <form id="formAjusteStock" onsubmit="guardarAjusteStock(event)">
            <input type="hidden" id="modalItemTipo" name="tipo" value="soda">
            <input type="hidden" id="modalItemId" name="id" value="0">
            <input type="hidden" id="modalStockActualHidden" value="0">
            <input type="hidden" id="modalStockMinHidden" value="0">
            <input type="hidden" id="modalOperacionHidden" name="operacion" value="fijar">

            <div class="inv-modal-body">
                <!-- Información del Elemento -->
                <div class="inv-modal-item-info">
                    <div class="inv-modal-item-name" id="modalItemNombre">Soda Italiana Fresa</div>
                    <div class="inv-modal-item-stock">
                        Stock actual: <strong id="modalItemStockActual">45</strong> <span id="modalItemUnidad">vasos</span>
                        &bull; Mínimo requerido: <strong id="modalItemStockMin">10</strong>
                    </div>
                </div>

                <!-- Selector de Operación -->
                <label class="inv-form-label">Tipo de Modificación:</label>
                <div class="inv-op-selector">
                    <button type="button" class="inv-op-btn is-selected" id="btnOpFijar" onclick="setOperacion('fijar')">
                        Fijar Valor
                    </button>
                    <button type="button" class="inv-op-btn" id="btnOpSumar" onclick="setOperacion('sumar')">
                        Sumar (+)
                    </button>
                    <button type="button" class="inv-op-btn" id="btnOpRestar" onclick="setOperacion('restar')">
                        Restar (-)
                    </button>
                </div>

                <!-- Input de Cantidad / Nuevo Stock -->
                <div class="inv-form-group">
                    <label class="inv-form-label" id="lblCantidadInput">Nuevo valor de stock:</label>
                    <input type="number" id="inputCantidad" name="nuevo_stock" class="inv-form-input" min="0" step="1" required oninput="recalcularPreview()">

                    <!-- Botones rápidos -->
                    <div class="inv-quick-deltas" id="quickDeltasWrap" style="display: none;">
                        <span style="font-size: 11px; color: #734853; line-height: 22px; margin-right: 4px;">Rápido:</span>
                        <button type="button" class="inv-delta-btn" onclick="aplicarDeltaRapido(1)">+1</button>
                        <button type="button" class="inv-delta-btn" onclick="aplicarDeltaRapido(5)">+5</button>
                        <button type="button" class="inv-delta-btn" onclick="aplicarDeltaRapido(10)">+10</button>
                        <button type="button" class="inv-delta-btn" onclick="aplicarDeltaRapido(25)">+25</button>
                    </div>
                </div>

                <!-- Previsualización del Resultado -->
                <div class="inv-preview-box">
                    <span>Resultado tras aplicar cambio:</span>
                    <span id="txtPreviewResultado">45 vasos</span>
                </div>

                <!-- Motivo del Ajuste -->
                <div class="inv-form-group" style="margin-bottom: 0;">
                    <label class="inv-form-label" for="selectMotivoPredefinido">Motivo del Ajuste:</label>
                    <select id="selectMotivoPredefinido" class="inv-form-input" style="margin-bottom: 8px;" onchange="seleccionarMotivoRapido(this.value)">
                        <option value="Conteo físico e inventario periódico">Conteo físico e inventario periódico</option>
                        <option value="Recepción de nuevo lote o proveedor">Recepción de nuevo lote o proveedor</option>
                        <option value="Corrección de merma o producto defectuoso">Corrección de merma o producto defectuoso</option>
                        <option value="Consumo interno o prueba de calidad">Consumo interno o prueba de calidad</option>
                        <option value="otro">Otro motivo (especificar abajo)...</option>
                    </select>
                    <input type="text" id="inputMotivo" name="motivo" class="inv-form-input" placeholder="Describe brevemente el motivo..." value="Conteo físico e inventario periódico" required>
                </div>
            </div>

            <div class="inv-modal-footer">
                <button type="button" class="btn-inv-cancel" onclick="cerrarModalAjuste()">Cancelar</button>
                <button type="submit" class="btn-inv-save" id="btnGuardarAjuste">Guardar Ajuste</button>
            </div>
        </form>
    </div>
</div>

<!-- Scripts de Gestión de Pestañas y Modales de Inventario -->
<script>
let currentOperacion = 'fijar';

function escapeHtmlInv(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function switchInvTab(tab) {
    const btnSodas = document.getElementById('btnTabSodas');
    const btnInsumos = document.getElementById('btnTabInsumos');
    const btnMovimientos = document.getElementById('btnTabMovimientos');
    const panelSodas = document.getElementById('panelTabSodas');
    const panelInsumos = document.getElementById('panelTabInsumos');
    const panelMovimientos = document.getElementById('panelTabMovimientos');

    btnSodas.classList.toggle('is-active', tab === 'sodas');
    btnInsumos.classList.toggle('is-active', tab === 'insumos');
    btnMovimientos.classList.toggle('is-active', tab === 'movimientos');

    btnSodas.setAttribute('aria-selected', tab === 'sodas' ? 'true' : 'false');
    btnInsumos.setAttribute('aria-selected', tab === 'insumos' ? 'true' : 'false');
    btnMovimientos.setAttribute('aria-selected', tab === 'movimientos' ? 'true' : 'false');

    panelSodas.style.display = (tab === 'sodas') ? 'block' : 'none';
    panelInsumos.style.display = (tab === 'insumos') ? 'block' : 'none';
    panelMovimientos.style.display = (tab === 'movimientos') ? 'block' : 'none';

    if (tab === 'movimientos') {
        cargarMovimientos();
    }
}

function filtrarTabla(tipo) {
    let inputId = 'searchSodasInput';
    let tablaId = 'tablaSodas';
    if (tipo === 'insumos') {
        inputId = 'searchInsumosInput';
        tablaId = 'tablaInsumos';
    } else if (tipo === 'movimientos') {
        inputId = 'searchMovimientosInput';
        tablaId = 'tablaMovimientos';
    }

    const query = document.getElementById(inputId).value.toLowerCase().trim();
    const tbody = document.getElementById(tablaId).querySelector('tbody');
    const rows = tbody.querySelectorAll('tr');

    rows.forEach(tr => {
        const text = tr.getAttribute('data-nombre') || '';
        tr.style.display = text.includes(query) ? '' : 'none';
    });
}

function abrirModalAjuste(tipo, id, nombre, stockActual, stockMin, unidad) {
    document.getElementById('modalItemTipo').value = tipo;
    document.getElementById('modalItemId').value = id;
    document.getElementById('modalStockActualHidden').value = stockActual;
    document.getElementById('modalStockMinHidden').value = stockMin;
    document.getElementById('modalItemNombre').textContent = nombre;
    document.getElementById('modalItemStockActual').textContent = stockActual;
    document.getElementById('modalItemStockMin').textContent = stockMin;
    document.getElementById('modalItemUnidad').textContent = unidad;

    setOperacion('fijar');
    document.getElementById('inputCantidad').value = stockActual;
    document.getElementById('inputMotivo').value = 'Conteo físico e inventario periódico';
    document.getElementById('selectMotivoPredefinido').value = 'Conteo físico e inventario periódico';

    recalcularPreview();

    const modal = document.getElementById('modalAjusteStock');
    modal.classList.add('is-open');
}

function cerrarModalAjuste() {
    const modal = document.getElementById('modalAjusteStock');
    modal.classList.remove('is-open');
}

function setOperacion(op) {
    currentOperacion = op;
    document.getElementById('modalOperacionHidden').value = op;

    const btnFijar = document.getElementById('btnOpFijar');
    const btnSumar = document.getElementById('btnOpSumar');
    const btnRestar = document.getElementById('btnOpRestar');
    const lbl = document.getElementById('lblCantidadInput');
    const deltas = document.getElementById('quickDeltasWrap');
    const input = document.getElementById('inputCantidad');

    btnFijar.classList.toggle('is-selected', op === 'fijar');
    btnSumar.classList.toggle('is-selected', op === 'sumar');
    btnRestar.classList.toggle('is-selected', op === 'restar');

    const stockActual = parseInt(document.getElementById('modalStockActualHidden').value) || 0;

    if (op === 'fijar') {
        lbl.textContent = 'Nuevo valor de stock exacto:';
        deltas.style.display = 'none';
        input.name = 'nuevo_stock';
        input.value = stockActual;
    } else if (op === 'sumar') {
        lbl.textContent = 'Cantidad a sumar (+):';
        deltas.style.display = 'flex';
        input.name = 'cantidad';
        input.value = 5;
    } else if (op === 'restar') {
        lbl.textContent = 'Cantidad a restar (-):';
        deltas.style.display = 'flex';
        input.name = 'cantidad';
        input.value = 1;
    }

    recalcularPreview();
}

function aplicarDeltaRapido(delta) {
    const input = document.getElementById('inputCantidad');
    input.value = delta;
    recalcularPreview();
}

function recalcularPreview() {
    const stockActual = parseInt(document.getElementById('modalStockActualHidden').value) || 0;
    const stockMin = parseInt(document.getElementById('modalStockMinHidden').value) || 10;
    const valorInput = parseInt(document.getElementById('inputCantidad').value) || 0;
    const unidad = document.getElementById('modalItemUnidad').textContent;
    const txtPreview = document.getElementById('txtPreviewResultado');
    const btnGuardar = document.getElementById('btnGuardarAjuste');

    let resultado = stockActual;
    if (currentOperacion === 'fijar') {
        resultado = valorInput;
    } else if (currentOperacion === 'sumar') {
        resultado = stockActual + valorInput;
    } else if (currentOperacion === 'restar') {
        resultado = stockActual - valorInput;
    }

    if (resultado < 0) {
        txtPreview.innerHTML = `<span style="color: #dc2626; font-weight: 700;">¡Inválido! El stock resultante sería negativo (${resultado} ${escapeHtmlInv(unidad)}). Mínimo: 0.</span>`;
        btnGuardar.disabled = true;
        btnGuardar.style.opacity = '0.5';
        return;
    }

    btnGuardar.disabled = false;
    btnGuardar.style.opacity = '1';

    let estadoLabel = 'Óptimo';
    let estadoColor = '#15803d';
    if (resultado <= 0) {
        estadoLabel = 'Agotado';
        estadoColor = '#dc2626';
    } else if (resultado <= stockMin) {
        estadoLabel = 'Stock Bajo';
        estadoColor = '#b45309';
    }

    txtPreview.innerHTML = `<span style="color: ${estadoColor}; font-weight: 700;">${resultado} ${escapeHtmlInv(unidad)} (${estadoLabel})</span>`;
}

function seleccionarMotivoRapido(val) {
    if (val && val !== 'otro') {
        document.getElementById('inputMotivo').value = val;
    } else if (val === 'otro') {
        document.getElementById('inputMotivo').value = '';
        document.getElementById('inputMotivo').focus();
    }
}

async function guardarAjusteStock(e) {
    e.preventDefault();

    const tipo = document.getElementById('modalItemTipo').value;
    const id = document.getElementById('modalItemId').value;
    const operacion = document.getElementById('modalOperacionHidden').value;
    const inputVal = parseInt(document.getElementById('inputCantidad').value);
    const motivo = document.getElementById('inputMotivo').value.trim();
    const btnGuardar = document.getElementById('btnGuardarAjuste');

    if (isNaN(inputVal) || inputVal < 0) {
        alert('Por favor ingresa un número válido mayor o igual a 0.');
        return;
    }

    if ((operacion === 'sumar' || operacion === 'restar') && inputVal <= 0) {
        alert(`La cantidad para ${operacion} debe ser mayor que 0.`);
        return;
    }

    btnGuardar.disabled = true;
    btnGuardar.textContent = 'Guardando...';

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const formData = new FormData();
    formData.append('action', 'ajustar_stock');
    formData.append('tipo', tipo);
    formData.append('id', id);
    formData.append('operacion', operacion);
    if (operacion === 'fijar') {
        formData.append('nuevo_stock', inputVal);
    } else {
        formData.append('cantidad', inputVal);
    }
    formData.append('motivo', motivo);
    formData.append('csrf_token', csrfToken);

    try {
        const response = await fetch('<?= $base_url ?>/Controllers/InventarioController.php?action=ajustar_stock', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-Token': csrfToken
            },
            body: formData
        });

        const data = await response.json();

        if (data.ok || data.success) {
            cerrarModalAjuste();
            actualizarFilaEnVivo(tipo, id, data.data);
            cargarMovimientos();
            if (typeof showToast === 'function') {
                showToast(`✅ ${data.mensaje}`);
            } else {
                alert(`✅ ${data.mensaje}`);
            }
        } else {
            alert(`❌ Error: ${data.mensaje || 'No se pudo guardar el ajuste.'}`);
        }
    } catch (err) {
        alert('❌ Error de conexión al procesar el ajuste.');
    } finally {
        btnGuardar.disabled = false;
        btnGuardar.textContent = 'Guardar Ajuste';
    }
}

function actualizarFilaEnVivo(tipo, id, data) {
    const stockCell = document.getElementById(`stock-val-${tipo}-${id}`);
    const badge = document.getElementById(`badge-${tipo}-${id}`);

    if (stockCell) {
        stockCell.textContent = data.stock_actual;
    }

    if (badge) {
        badge.className = 'inv-badge';
        if (data.estado === 'optimo') {
            badge.classList.add('inv-badge-optimo');
            badge.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg><span>Óptimo</span>';
        } else if (data.estado === 'bajo') {
            badge.classList.add('inv-badge-bajo');
            badge.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg><span>Bajo</span>';
        } else {
            badge.classList.add(tipo === 'soda' ? 'inv-badge-agotado' : 'inv-badge-critico');
            badge.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg><span>' + (tipo === 'soda' ? 'Agotado' : 'Crítico') + '</span>';
        }
    }

    const row = document.getElementById(`row-${tipo}-${id}`);
    if (row) {
        const btn = row.querySelector('.btn-inv-ajustar');
        if (btn) {
            btn.setAttribute('onclick', `abrirModalAjuste('${tipo}', ${id}, '${data.nombre.replace(/'/g, "\\'")}', ${data.stock_actual}, ${data.stock_minimo}, '${data.unidad || 'vasos'}')`);
        }
    }
}

async function cargarMovimientos() {
    try {
        const res = await fetch('<?= $base_url ?>/Controllers/InventarioController.php?action=movimientos&limite=50', {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const json = await res.json();
        if (json.ok && Array.isArray(json.data)) {
            const tbody = document.getElementById('tbodyMovimientos');
            const badgeCount = document.getElementById('tabBadgeMovimientos');
            if (badgeCount) badgeCount.textContent = json.data.length;

            if (json.data.length === 0) {
                tbody.innerHTML = `<tr><td colspan="7" class="inv-empty-cell">No hay movimientos de inventario registrados aún.</td></tr>`;
                return;
            }

            let html = '';
            json.data.forEach(m => {
                const diff = parseInt(m.diferencia) || 0;
                const diffClase = diff > 0 ? 'inv-diff-pos' : (diff < 0 ? 'inv-diff-neg' : 'inv-diff-zero');
                const diffText = diff > 0 ? ('+' + diff) : (diff < 0 ? ('−' + Math.abs(diff)) : '0');
                const esSoda = (m.tipo === 'soda');

                html += `
                <tr data-nombre="${escapeHtmlInv((m.item_nombre + ' ' + m.motivo + ' ' + m.usuario_nombre).toLowerCase())}">
                    <td class="inv-date-cell">${escapeHtmlInv(m.fecha_formateada)}</td>
                    <td class="col-center">
                        <span class="inv-cat-pill ${esSoda ? 'cat-frutales' : 'cat-tropicales'}">${esSoda ? 'Soda' : 'Insumo'}</span>
                    </td>
                    <td><strong class="inv-item-name">${escapeHtmlInv(m.item_nombre)}</strong></td>
                    <td class="col-center">
                        <span class="inv-stock-flow">
                            <span class="inv-flow-prev">${parseInt(m.stock_anterior, 10) || 0}</span>
                            <span class="inv-flow-arrow" aria-hidden="true">→</span>
                            <strong class="inv-flow-next">${parseInt(m.stock_nuevo, 10) || 0}</strong>
                        </span>
                    </td>
                    <td class="col-center">
                        <span class="inv-diff-pill ${diffClase}">${diffText}</span>
                    </td>
                    <td class="inv-motivo-cell">${escapeHtmlInv(m.motivo)}</td>
                    <td class="inv-user-cell">${escapeHtmlInv(m.usuario_nombre)}</td>
                </tr>`;
            });
            tbody.innerHTML = html;
        }
    } catch (err) {
        console.error('Error al recargar movimientos:', err);
    }
}
</script>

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
