<?php
/**
 * Fancy Italian Soda - Dashboard Cliente (Vista)
 * Vista personalizada exclusivamente para los clientes
 */
$pagina_activa = 'inicio';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars(obtenerCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
    <title>Fancy Italian Soda - Mi Cuenta (Cliente)</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">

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
    require __DIR__ . '/partials/sidebar_cliente.php';
    ?>

    <!-- ══════════ MAIN CONTENT CLIENTE ══════════ -->
    <main class="dashboard-main">

        <!-- 1. Topbar Header Cliente -->
        <header class="dashboard-topbar">
            <div class="topbar-welcome">
                <h1 class="greeting-title">¡Hola, <?= htmlspecialchars(explode(' ', $usuario_nombre)[0]) ?>!</h1>
                <p class="greeting-subtitle">Bienvenido/a a tu espacio exclusivo en Fancy Italian Soda</p>
            </div>

            <div class="topbar-actions">
                <?php require __DIR__ . '/partials/user_menu.php'; ?>
            </div>
        </header>

        <!-- 2. KPI Metrics Row (4 Cards para Cliente Dinámicas) -->
        <div class="admin-dashboard-main cliente-kpis">
        <section class="kpi-row">
            <!-- Metric 1: Mis Pedidos -->
            <div class="kpi-card kpi-card-ventas">
                <div class="kpi-left">
                    <div class="kpi-icon-box kpi-icon-wine">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="8" cy="21" r="1.5"></circle>
                            <circle cx="19" cy="21" r="1.5"></circle>
                            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                        </svg>
                    </div>
                    <div class="kpi-data">
                        <span class="kpi-label">Mis Pedidos</span>
                        <span class="kpi-value"><?= $mis_pedidos_count ?> Pedidos</span>
                    </div>
                </div>
                <div class="kpi-badge badge-green"><?= $pedidos_en_proceso > 0 ? "{$pedidos_en_proceso} en proceso" : 'Al día' ?></div>
                <svg class="kpi-wave-svg" viewBox="0 0 260 32" fill="none" preserveAspectRatio="none" aria-hidden="true"><path d="M0 18 C 68 30, 162 4, 260 18 L 260 32 L 0 32 Z" fill="#fce4ee" fill-opacity="0.85"/><path d="M0 17 C 68 29, 162 3, 260 17" stroke="#f3bdd2" stroke-width="1.2" stroke-opacity="0.65"/></svg>
            </div>

            <!-- Metric 2: Puntos Soda -->
            <div class="kpi-card kpi-card-pedidos">
                <div class="kpi-left">
                    <div class="kpi-icon-box kpi-icon-gold-circle">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                        </svg>
                    </div>
                    <div class="kpi-data">
                        <span class="kpi-label">Puntos Soda</span>
                        <span class="kpi-value"><?= number_format($puntos_acumulados, 0, ',', '.') ?> pts</span>
                    </div>
                </div>
                <div class="kpi-badge badge-green"><?= count($mis_pedidos) > 0 ? '+15 pts hoy' : '0 pts' ?></div>
                <svg class="kpi-wave-svg" viewBox="0 0 260 32" fill="none" preserveAspectRatio="none" aria-hidden="true"><path d="M0 18 C 68 30, 162 4, 260 18 L 260 32 L 0 32 Z" fill="#faeed0" fill-opacity="0.85"/><path d="M0 17 C 68 29, 162 3, 260 17" stroke="#ebd498" stroke-width="1.2" stroke-opacity="0.65"/></svg>
            </div>

            <!-- Metric 3: Total en Compras -->
            <div class="kpi-card kpi-card-clientes">
                <div class="kpi-left">
                    <div class="kpi-icon-box kpi-icon-rose">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                            <path d="M3 5V12C3 13.66 7.03 15 12 15C16.97 15 21 13.66 21 12V5"></path>
                            <path d="M3 12V19C3 20.66 7.03 22 12 22C16.97 22 21 20.66 21 19V12"></path>
                        </svg>
                    </div>
                    <div class="kpi-data">
                        <span class="kpi-label">Total en Compras</span>
                        <span class="kpi-value">$ <?= number_format($total_compras, 0, ',', '.') ?></span>
                    </div>
                </div>
                <div class="kpi-badge badge-green"><?= htmlspecialchars($nivel_cliente) ?></div>
                <svg class="kpi-wave-svg" viewBox="0 0 260 32" fill="none" preserveAspectRatio="none" aria-hidden="true"><path d="M0 18 C 68 30, 162 4, 260 18 L 260 32 L 0 32 Z" fill="#fde3ed" fill-opacity="0.85"/><path d="M0 17 C 68 29, 162 3, 260 17" stroke="#f7bcd3" stroke-width="1.2" stroke-opacity="0.65"/></svg>
            </div>

            <!-- Metric 4: Sabor Favorito -->
            <div class="kpi-card kpi-card-stock">
                <div class="kpi-left">
                    <div class="kpi-icon-box kpi-icon-lilac">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 7h14l-1.6 13a2 2 0 0 1-2 1.8H8.6a2 2 0 0 1-2-1.8Z"></path><line x1="4" y1="7" x2="20" y2="7"></line><line x1="13" y1="7" x2="16" y2="2"></line>
                        </svg>
                    </div>
                    <div class="kpi-data">
                        <span class="kpi-label">Sabor Favorito</span>
                        <span class="kpi-value"><?= htmlspecialchars(str_replace('Soda Italiana ', '', $sabor_favorito)) ?></span>
                    </div>
                </div>
                <div class="kpi-badge badge-green">16 oz</div>
                <svg class="kpi-wave-svg" viewBox="0 0 260 32" fill="none" preserveAspectRatio="none" aria-hidden="true"><path d="M0 18 C 68 30, 162 4, 260 18 L 260 32 L 0 32 Z" fill="#f1e7fc" fill-opacity="0.85"/><path d="M0 17 C 68 29, 162 3, 260 17" stroke="#d8bff2" stroke-width="1.2" stroke-opacity="0.65"/></svg>
            </div>
        </section>
        </div>

        <!-- 3. Hero Banner para Cliente -->
        <!-- Mismo diseño del banner del admin (estilos de .admin-dashboard-main solo para este bloque) -->
        <div class="admin-dashboard-main">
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
                    Refrescantes, frutales y personalizables.<br>
                    ¡Pide tu soda favorita y recíbela recién preparada!
                </p>
                <div class="banner-cta-row">
                    <a href="<?= $base_url ?>/pedidos" class="btn-create-order" title="Hacer nuevo pedido">
                        <span>Hacer nuevo pedido</span>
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
        </div>

        <!-- 4. Bottom Grid: Mis Bebidas Favoritas + Estado de Mis Pedidos Reales -->
        <section class="dashboard-bottom-grid">

            <!-- Panel Izquierdo: Mis Bebidas Favoritas -->
            <div class="catalog-panel">
                <div class="panel-header">
                    <h3 class="panel-title">
                        <span class="panel-title-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#741d34" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                            </svg>
                        </span>
                        Mis Bebidas Favoritas
                    </h3>
                    <a href="<?= $base_url ?>/favoritos" class="panel-link">Ver favoritos →</a>
                </div>

                <div class="catalog-drinks-row">
                    <?php 
                    $favoritos_mostrar = !empty($mis_favoritos) ? array_slice($mis_favoritos, 0, 4) : array_slice($productoModel->listarTodos(true), 0, 4);
                    if (empty($favoritos_mostrar)): 
                    ?>
                        <div style="grid-column: 1 / -1; text-align: center; padding: 25px; color: #8c606e;">
                            <p style="margin: 0 0 8px 0; font-size: 13.5px;">Aún no tienes sodas marcadas como favoritas.</p>
                            <a href="<?= $base_url ?>/catalogo" style="font-size: 12.5px; color: #741d34; font-weight: 600;">Explorar catálogo →</a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($favoritos_mostrar as $prod): 
                            $img = $prod['imagen'] ?? '';
                            $img_src = $base_path . 'img/diseno/prod-fresa.png';
                            $img_blanca = preg_replace('/^soda-/', 'prod-', $img);
                            if (!empty($img)) {
                                if ($img_blanca !== $img && file_exists(__DIR__ . '/../Public/img/diseno/' . $img_blanca)) {
                                    // Versión de fondo blanco, igual que Catálogo, Pedidos e Inventario
                                    $img_src = asset($base_path . 'img/diseno/' . $img_blanca);
                                } elseif (file_exists(__DIR__ . '/../Public/img/productos/' . $img)) {
                                    $img_src = $base_path . 'img/productos/' . $img;
                                } elseif (file_exists(__DIR__ . '/../Public/img/' . $img)) {
                                    $img_src = $base_path . 'img/' . $img;
                                }
                            }
                        ?>
                            <div class="catalog-drink-card">
                                <div class="drink-thumb-container">
                                    <img class="drink-thumb-img" src="<?= $img_src ?>" alt="<?= htmlspecialchars($prod['nombre']) ?>">
                                </div>
                                <span class="drink-name"><?= htmlspecialchars(str_replace('Soda Italiana ', '', $prod['nombre'])) ?></span>
                                <div class="drink-footer">
                                    <span class="drink-price"><?= $prod['precio_formateado'] ?? '$ ' . number_format($prod['precio'], 0, ',', '.') ?></span>
                                    <a href="<?= $base_url ?>/pedidos" class="btn-quick-add" title="Pedir esta soda">+</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Panel Derecho: Mis Pedidos Recientes (Reales) -->
            <div class="client-orders-panel">
                <div class="panel-header">
                    <h3 class="panel-title">
                        <span class="panel-title-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#741d34" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="8" cy="21" r="1.5"></circle>
                                <circle cx="19" cy="21" r="1.5"></circle>
                                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                            </svg>
                        </span>
                        Mis Pedidos Recientes
                    </h3>
                    <a href="<?= $base_url ?>/pedidos" class="panel-link">Nuevo pedido +</a>
                </div>

                <div class="client-orders-list">
                    <?php if (empty($mis_pedidos)): ?>
                        <div style="text-align: center; padding: 30px; color: #8c606e;">
                            <p style="margin: 0 0 10px 0; font-size: 14px;">Aún no tienes pedidos registrados.</p>
                            <a href="<?= $base_url ?>/pedidos" style="display: inline-block; padding: 7px 16px; border-radius: 9999px; background: #6a192f; color: #fff; font-size: 12.5px; text-decoration: none;">¡Hacer mi primer pedido!</a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($mis_pedidos as $ped): 
                            $itemsNombres = [];
                            if (!empty($ped['items'])) {
                                foreach ($ped['items'] as $it) {
                                    $itemsNombres[] = $it['cantidad'] . 'x ' . str_replace('Soda Italiana ', '', $it['producto_nombre'] ?? 'Soda');
                                }
                            }
                            $resumenItems = !empty($itemsNombres) ? implode(', ', $itemsNombres) : 'Soda Italiana';
                        ?>
                            <div class="client-order-item">
                                <div class="client-order-info">
                                    <div class="client-order-icon">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M6 9 L7.5 20 C7.7 21.1 8.6 22 9.8 22 L14.2 22 C15.4 22 16.3 21.1 16.5 20 L18 9"></path>
                                            <line x1="12" y1="4" x2="14" y2="1"></line>
                                        </svg>
                                    </div>
                                    <div class="client-order-details">
                                        <span class="client-order-name"><?= htmlspecialchars($resumenItems) ?></span>
                                        <span class="client-order-meta">
                                            <button type="button" class="client-ticket-link js-ver-ticket" data-id="<?= (int)$ped['id'] ?>" title="Ver ticket de compra">
                                                Pedido <?= htmlspecialchars($ped['codigo_pedido']) ?>
                                                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"></path>
                                                </svg>
                                            </button>
                                            • <?= htmlspecialchars($ped['fecha_formateada']) ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="client-order-status-wrap">
                                    <button type="button" class="btn-ticket-pill js-ver-ticket" data-id="<?= (int)$ped['id'] ?>" title="Ver ticket de compra">
                                        <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"></path>
                                        </svg>
                                        <span>Ticket</span>
                                    </button>
                                    <span class="client-order-price"><?= $ped['total_formateado'] ?></span>
                                    <span class="client-status-badge <?= $ped['estado_class'] ?>">
                                        <?= htmlspecialchars($ped['estado_label']) ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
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

