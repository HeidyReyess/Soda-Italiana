<?php
/**
 * Fancy Italian Soda - Módulo Pedidos (Nuevo Pedido, Proceso, Completados, Historial)
 * Vista MVC (Fase 29)
 */
$pagina_activa = 'pedidos';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars(obtenerCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
    <title>Fancy Italian Soda - Pedidos</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">

    <!-- CSS Modularizado con Busteo de Caché asset() -->
    <link rel="stylesheet" href="<?= asset($base_path . 'css/variables.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/sidebar.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/dashboard.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/pedidos.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/ticket.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/responsive.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/style.css') ?>">

    <!-- Scripts con Busteo de Caché asset() -->
    <script src="<?= asset($base_path . 'js/main.js') ?>" defer></script>
    <script src="<?= asset($base_path . 'js/ticket.js') ?>" defer></script>
    <script src="<?= asset($base_path . 'js/pedidos.js') ?>" defer></script>
</head>
<body>

<div class="dashboard-layout pedidos-layout">

    <?php
    $pagina_activa = 'pedidos';
    require __DIR__ . ($es_admin ? '/partials/sidebar_admin.php' : '/partials/sidebar_cliente.php');
    ?>

    <!-- ══════════ MAIN WORKSPACE ══════════ -->
    <main class="dashboard-main pedidos-main">

        <!-- 1. Topbar Header -->
        <header class="dashboard-topbar pedidos-topbar">
            <div class="pedidos-topbar-title">
                <div class="pedidos-header-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="8" cy="21" r="1.6"></circle>
                        <circle cx="19" cy="21" r="1.6"></circle>
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                    </svg>
                </div>
                <div class="pedidos-heading-text">
                    <div class="pedidos-title-row">
                        <h1 class="pedidos-title">Pedidos</h1>
                        <svg class="pedidos-gold-leaf" viewBox="0 0 32 32" aria-hidden="true">
                            <defs>
                                <linearGradient id="pedGoldLeafGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#f6d57a"/>
                                    <stop offset="55%" stop-color="#d8a83e"/>
                                    <stop offset="100%" stop-color="#b88424"/>
                                </linearGradient>
                            </defs>
                            <path d="M26.5 4.5C18.2 4.8 11.4 8.7 8.4 15.2c-1.8 3.9-1.6 8-.4 10.6 2.7 1.1 7 .9 10.8-1.1 6.3-3.2 9.4-10.3 7.7-20.2z" fill="url(#pedGoldLeafGrad)"/>
                            <path d="M7.5 26.5C12.2 21 17.5 15.2 24.2 8.2" stroke="#fff7df" stroke-width="1.6" stroke-linecap="round" fill="none" opacity="0.85"/>
                        </svg>
                    </div>
                    <p class="pedidos-subtitle">Gestiona y registra pedidos de tus clientes</p>
                </div>
            </div>

            <div class="topbar-actions">
                <?php require __DIR__ . '/partials/notificaciones.php'; ?>
                <?php require __DIR__ . '/partials/user_menu.php'; ?>
            </div>
        </header>

        <!-- 2. Barra de Navegación Secundaria (Píldoras) -->
        <nav class="pedidos-subnav" aria-label="Navegación de Pedidos">
            <button class="subnav-btn is-active" data-tab="nuevo" type="button">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                <span>Nuevo Pedido</span>
            </button>
            <button class="subnav-btn" data-tab="proceso" type="button">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9.5"></circle>
                    <polyline points="12 7 12 12 15.5 14"></polyline>
                </svg>
                <span>Pedidos en Proceso</span>
            </button>
            <button class="subnav-btn" data-tab="completados" type="button">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <span>Pedidos Completados</span>
            </button>
            <button class="subnav-btn" data-tab="historial" type="button">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                <span>Historial</span>
            </button>
        </nav>

        <!-- Banner de confirmación de pedido exitoso (sin alert()) -->
        <div class="order-success-banner" id="orderSuccessBanner" role="status" aria-live="polite" hidden>
            <div class="order-success-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="8.5 12.5 11 15 16 9.5"></polyline>
                </svg>
            </div>
            <div class="order-success-body">
                <div class="order-success-top">
                    <strong class="order-success-heading">¡Pedido registrado con éxito!</strong>
                    <span class="order-code-pill order-success-code" id="orderSuccessCode">PED-000000</span>
                </div>
                <p class="order-success-detail" id="orderSuccessDetail">Tu pedido fue enviado a preparación.</p>
            </div>
            <div class="order-success-actions">
                <button type="button" class="btn-ticket-pill js-ver-ticket" id="btnSuccessVerTicket" data-id="" title="Ver ticket de compra">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"></path>
                        <line x1="8" y1="8" x2="16" y2="8"></line>
                        <line x1="8" y1="12" x2="16" y2="12"></line>
                    </svg>
                    <span>Ver Ticket</span>
                </button>
                <button type="button" class="order-success-link" id="btnVerPedidosProceso">Ver en Proceso →</button>
                <button type="button" class="order-success-close" id="btnCerrarSuccessBanner" aria-label="Cerrar aviso">&times;</button>
            </div>
        </div>

        <!-- 3. Pestaña Principal: Crear Nuevo Pedido (Split View) -->
        <section class="pedidos-workspace-grid" id="tabNuevoPedido">

            <!-- Columna Izquierda: Catálogo y Selección -->
            <div class="pedidos-catalog-area">

                <!-- Paso 1: Selecciona una categoría -->
                <div class="ped-step-block">
                    <h2 class="step-label">1. Selecciona una categoría</h2>
                    <div class="ped-categories-row" role="tablist" aria-label="Categorías de bebidas">
                        <button type="button" class="ped-cat-pill is-active" data-cat="todas" role="tab" aria-selected="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                                <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                                <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                                <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                            </svg>
                            <span>Todas</span>
                        </button>
                        <button type="button" class="ped-cat-pill" data-cat="clasicas" role="tab" aria-selected="false">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 8h12l-1.5 13h-9L6 8z"></path>
                                <path d="M15 3l-2 5"></path>
                                <circle cx="11" cy="14" r="1.2"></circle>
                            </svg>
                            <span>Clásicas</span>
                        </button>
                        <button type="button" class="ped-cat-pill" data-cat="frutales" role="tab" aria-selected="false">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 21c-4.5 0-7-3.6-7-7.8 0-3.2 2.4-5.7 5.2-5.7 1.1 0 1.8.4 1.8.4s.7-.4 1.8-.4c2.8 0 5.2 2.5 5.2 5.7 0 4.2-2.5 7.8-7 7.8z"></path>
                                <path d="M12 7.5C12 5 13.8 3.2 16 3"></path>
                            </svg>
                            <span>Frutales</span>
                        </button>
                        <button type="button" class="ped-cat-pill" data-cat="tropicales" role="tab" aria-selected="false">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                            </svg>
                            <span>Tropicales</span>
                        </button>
                        <button type="button" class="ped-cat-pill" data-cat="especiales" role="tab" aria-selected="false">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                            </svg>
                            <span>Especiales</span>
                        </button>
                    </div>
                </div>

                <!-- Paso 2: Elige una bebida -->
                <div class="ped-step-block">
                    <h2 class="step-label">2. Elige una bebida</h2>

                    <div class="ped-drinks-grid" id="pedDrinksGrid">
                        <?php foreach ($sodas_catalogo as $soda):
                            $agotado = ($soda['stock'] <= 0);
                        ?>
                        <article class="ped-drink-card<?= $agotado ? ' is-out-of-stock' : '' ?>"
                                 data-id="<?= $soda['id'] ?>"
                                 data-nombre="<?= htmlspecialchars($soda['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                                 data-precio="<?= $soda['precio'] ?>"
                                 data-stock="<?= $soda['stock'] ?>"
                                 data-categoria="<?= htmlspecialchars($soda['categoria'], ENT_QUOTES, 'UTF-8') ?>"
                                 data-imagen="<?= htmlspecialchars($soda['imagen'], ENT_QUOTES, 'UTF-8') ?>">

                            <div class="ped-drink-thumb-wrap<?= $soda['imagen_modo'] === 'cover' ? ' is-cover-wrap' : '' ?>">
                                <img class="ped-drink-thumb-img<?= $soda['imagen_modo'] === 'cover' ? ' is-cover' : '' ?>"
                                     src="<?= htmlspecialchars($soda['imagen'], ENT_QUOTES, 'UTF-8') ?>"
                                     alt="<?= htmlspecialchars($soda['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                                     loading="lazy">
                            </div>

                            <h3 class="ped-drink-title">
                                <span class="ped-drink-line1"><?= htmlspecialchars($soda['linea1'], ENT_QUOTES, 'UTF-8') ?></span>
                                <?php if ($soda['linea2'] !== ''): ?>
                                <span class="ped-drink-line2"><?= htmlspecialchars($soda['linea2'], ENT_QUOTES, 'UTF-8') ?></span>
                                <?php endif; ?>
                            </h3>

                            <div class="ped-drink-stock-info">
                                Stock: <strong class="js-card-stock-val"><?= $soda['stock'] ?></strong>
                            </div>

                            <div class="ped-drink-card-footer">
                                <span class="ped-drink-price">$ <?= number_format($soda['precio'], 0, ',', '.') ?></span>
                                <?php if (!$agotado): ?>
                                <button class="btn-round-add js-card-add" data-id="<?= $soda['id'] ?>" type="button" title="Agregar <?= htmlspecialchars($soda['nombre'], ENT_QUOTES, 'UTF-8') ?>" aria-label="Agregar <?= htmlspecialchars($soda['nombre'], ENT_QUOTES, 'UTF-8') ?>">+</button>
                                <?php else: ?>
                                <div class="ped-agotado-wrap">
                                    <span class="badge-agotado">Agotado</span>
                                    <button class="btn-round-add is-disabled" type="button" disabled aria-label="Producto agotado">+</button>
                                </div>
                                <?php endif; ?>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>

            <!-- Columna Derecha: Detalle del Pedido (Sticky en escritorio) -->
            <aside class="ped-summary-panel" id="pedSummaryPanel" aria-label="Detalle del Pedido">

                <!-- Encabezado del Detalle -->
                <div class="summary-header">
                    <span class="summary-header-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="8" cy="21" r="1.5"></circle>
                            <circle cx="19" cy="21" r="1.5"></circle>
                            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                        </svg>
                    </span>
                    <h2 class="summary-title">Detalle del Pedido</h2>
                </div>

                <!-- Lista de Sodas Seleccionadas / Estado Vacío -->
                <div class="summary-items-list" id="summaryItemsList">
                    <!-- Renderizado reactivamente por pedidos.js -->
                </div>

                <!-- Personalizaciones (opcional) -->
                <div class="customizations-section">
                    <div class="customizations-title">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="4" y1="21" x2="4" y2="14"></line>
                            <line x1="4" y1="10" x2="4" y2="3"></line>
                            <line x1="12" y1="21" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12" y2="3"></line>
                            <line x1="20" y1="21" x2="20" y2="16"></line>
                            <line x1="20" y1="12" x2="20" y2="3"></line>
                            <line x1="1" y1="14" x2="7" y2="14"></line>
                            <line x1="9" y1="8" x2="15" y2="8"></line>
                            <line x1="17" y1="16" x2="23" y2="16"></line>
                        </svg>
                        <span>Personalizaciones (opcional)</span>
                    </div>

                    <!-- Tamaño -->
                    <div class="size-picker-row">
                        <span class="picker-label">Tamaño</span>
                        <div class="size-pills-group" role="radiogroup" aria-label="Tamaño de bebida">
                            <button type="button" class="size-pill" data-size="12 oz" aria-pressed="false">12 oz</button>
                            <button type="button" class="size-pill is-active" data-size="16 oz" aria-pressed="true">16 oz</button>
                            <button type="button" class="size-pill" data-size="22 oz" aria-pressed="false">22 oz</button>
                        </div>
                    </div>

                    <!-- Extras (todos desmarcados inicialmente en sincronía con JS) -->
                    <div class="extras-picker-row">
                        <span class="picker-label">Extras</span>

                        <div class="extra-item-line" data-extra="perlas" role="checkbox" aria-checked="false" tabindex="0">
                            <div class="extra-checkbox-wrap">
                                <span class="custom-checkbox"></span>
                                <span>Perlas explosivas</span>
                            </div>
                            <span class="extra-price-tag">+$2.000</span>
                        </div>

                        <div class="extra-item-line" data-extra="chantilly" role="checkbox" aria-checked="false" tabindex="0">
                            <div class="extra-checkbox-wrap">
                                <span class="custom-checkbox"></span>
                                <span>Crema chantilly</span>
                            </div>
                            <span class="extra-price-tag">+$2.000</span>
                        </div>

                        <div class="extra-item-line" data-extra="fruta" role="checkbox" aria-checked="false" tabindex="0">
                            <div class="extra-checkbox-wrap">
                                <span class="custom-checkbox"></span>
                                <span>Fruta natural</span>
                            </div>
                            <span class="extra-price-tag">+$1.500</span>
                        </div>
                    </div>
                </div>

                <!-- Método de Pago en Píldoras -->
                <div class="payment-section">
                    <span class="picker-label">Método de pago</span>
                    <div class="payment-pills-group" role="radiogroup" aria-label="Método de pago">
                        <button type="button" class="payment-pill is-active" data-method="Efectivo" aria-pressed="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="6" width="20" height="12" rx="2"></rect>
                                <circle cx="12" cy="12" r="2.5"></circle>
                            </svg>
                            <span>Efectivo</span>
                        </button>
                        <button type="button" class="payment-pill" data-method="Nequi" aria-pressed="false">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="6" y="2" width="12" height="20" rx="2.5"></rect>
                                <line x1="12" y1="18" x2="12.01" y2="18"></line>
                            </svg>
                            <span>Nequi</span>
                        </button>
                        <button type="button" class="payment-pill" data-method="Tarjeta" aria-pressed="false">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                <line x1="2" y1="10" x2="22" y2="10"></line>
                            </svg>
                            <span>Tarjeta</span>
                        </button>
                    </div>
                </div>

                <!-- Desglose de Precios (Subtotal y Extras) -->
                <div class="summary-breakdown">
                    <div class="breakdown-row">
                        <span>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Subtotal
                        </span>
                        <span id="summarySubtotal">$ 0</span>
                    </div>
                    <div class="breakdown-row">
                        <span>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Extras
                        </span>
                        <span id="summaryExtras">$ 0</span>
                    </div>
                </div>

                <!-- Banner Dorado: Total a pagar -->
                <div class="banner-total-pagar">
                    <span class="total-pagar-label">Total a pagar</span>
                    <span class="total-pagar-val" id="summaryTotalPagar">$ 0</span>
                </div>

                <!-- Confirmación inline al cancelar (evita dialogos bruscos) -->
                <div class="cancel-confirm-inline" id="cancelConfirmInline" hidden>
                    <span>¿Vaciar el pedido actual?</span>
                    <div class="cancel-confirm-btns">
                        <button type="button" class="btn-cancel-inline-no" id="btnCancelInlineNo">Volver</button>
                        <button type="button" class="btn-cancel-inline-yes" id="btnCancelInlineYes">Sí, vaciar</button>
                    </div>
                </div>

                <!-- Botones de Acción (Cancelar / Confirmar Pedido) -->
                <div class="summary-actions-row">
                    <button type="button" class="btn-order-cancel" id="btnCancelarPedido" title="Vaciar pedido">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        </svg>
                        <span>Cancelar</span>
                    </button>
                    <button type="button" class="btn-order-confirm" id="btnConfirmarPedido" title="Confirmar y registrar pedido">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="9 12 11.5 14.5 16 9.5"></polyline>
                        </svg>
                        <span>Confirmar Pedido</span>
                    </button>
                </div>

            </aside>

        </section>

        <!-- 4. Pestaña Secundaria: Listado de Pedidos (Proceso, Completados, Historial) -->
        <section class="pedidos-tab-content" id="tabListaPedidos">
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
                            <h2 class="admin-section-title" id="pedidosTabTitle">Pedidos en Proceso</h2>
                            <p class="admin-table-subtitle" id="pedidosTabSubtitle"><?= $es_admin ? 'Consulta y seguimiento de pedidos registrados en el sistema' : 'Historial y seguimiento de tus pedidos realizados' ?></p>
                        </div>
                    </div>
                    <button type="button" class="panel-pill-outline ped-btn-go-new" id="btnGoNuevoPedido">
                        <span>+ Registrar Nuevo</span>
                    </button>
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
                                <th>
                                    <span class="th-content">
                                        <svg viewBox="0 0 24 24"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"></path><line x1="8" y1="8" x2="16" y2="8"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
                                        Ticket
                                    </span>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="pedidosTableBody">
                            <!-- Inyectado por JS desde la base de datos -->
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

    </main>

</div>

<!-- Botón flotante móvil para ir al Detalle del Pedido -->
<button type="button" class="mobile-cart-fab" id="mobileCartFab" hidden aria-label="Ver detalle del pedido">
    <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="8" cy="21" r="1.5"></circle>
        <circle cx="19" cy="21" r="1.5"></circle>
        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
    </svg>
    <span id="mobileCartFabText">Ver pedido (0)</span>
</button>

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
