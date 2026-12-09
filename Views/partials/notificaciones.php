<?php
/**
 * Fancy Italian Soda - Campana y Panel Desplegable de Notificaciones (Views/partials/notificaciones.php)
 * SOLO ADMINISTRADOR: calcula alertas reales desde la base de datos únicamente si la sesión es admin.
 * Requiere: $base_url
 */

$notif_rol = strtolower(trim((string)($_SESSION['usuario']['rol'] ?? '')));
$notif_es_admin = ($notif_rol === 'administrador' || $notif_rol === 'admin');

// El cliente nunca ve esta campana ni consulta datos internos del negocio
if (!$notif_es_admin) {
    return;
}

$notif_base_url = isset($base_url) ? $base_url : '';
$notif_stock_bajo = [];
$notif_mensajes_count = 0;
$notif_mensajes_recientes = [];
$notif_pedidos_pendientes = 0;

if (isset($notificaciones) && is_array($notificaciones)) {
    $notif_stock_bajo = $notificaciones['stock_bajo'] ?? [];
    $notif_mensajes_count = (int)($notificaciones['mensajes_count'] ?? 0);
    $notif_pedidos_pendientes = (int)($notificaciones['pedidos_pendientes'] ?? 0);
    foreach ($notificaciones['mensajes_recientes'] ?? [] as $rowM) {
        $texto = trim((string)($rowM['mensaje'] ?? ''));
        if (function_exists('mb_strlen') && mb_strlen($texto, 'UTF-8') > 60) {
            $texto = mb_substr($texto, 0, 57, 'UTF-8') . '...';
        } elseif (strlen($texto) > 60) {
            $texto = substr($texto, 0, 57) . '...';
        }
        $notif_mensajes_recientes[] = [
            'nombre' => (string)($rowM['nombre'] ?? 'Visitante'),
            'resumen' => $texto
        ];
    }
}

$notif_stock_count = count($notif_stock_bajo);
$notif_total_alertas = $notif_stock_count + $notif_mensajes_count + $notif_pedidos_pendientes;
?>
                <!-- Campana de Notificaciones Real (Solo Admin) -->
                <div class="notif-wrapper" id="notifWrapper">
                    <button class="btn-notification" id="notifBellBtn" type="button" aria-label="Notificaciones del sistema" aria-haspopup="true" aria-expanded="false" aria-controls="notifDropdownPanel" title="Notificaciones del sistema">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
                            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
                        </svg>
                        <?php if ($notif_total_alertas > 0): ?>
                            <span class="notification-badge" id="notifBadgeCount"><?= $notif_total_alertas > 99 ? '99+' : $notif_total_alertas ?></span>
                        <?php endif; ?>
                    </button>

                    <!-- Panel Desplegable de Alertas Reales -->
                    <div class="notif-dropdown-panel" id="notifDropdownPanel" role="region" aria-label="Centro de notificaciones">
                        <div class="notif-panel-header">
                            <span class="notif-panel-title">Notificaciones</span>
                            <?php if ($notif_total_alertas > 0): ?>
                                <span class="notif-panel-count"><?= $notif_total_alertas ?> <?= $notif_total_alertas === 1 ? 'alerta' : 'alertas' ?></span>
                            <?php else: ?>
                                <span class="notif-panel-count is-ok">Al día</span>
                            <?php endif; ?>
                        </div>

                        <?php if ($notif_total_alertas === 0): ?>
                            <div class="notif-empty-state">
                                <span class="notif-empty-check" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="8.5 12.5 11 15 16 9.5"></polyline>
                                    </svg>
                                </span>
                                <p class="notif-empty-text">Todo en orden, no hay alertas</p>
                            </div>
                        <?php else: ?>
                            <div class="notif-panel-body">
                                <!-- Bloque 1: Stock bajo -->
                                <?php if ($notif_stock_count > 0): ?>
                                    <div class="notif-section">
                                        <div class="notif-section-head">
                                            <span class="notif-section-title">Stock bajo</span>
                                            <span class="notif-section-pill is-danger"><?= $notif_stock_count ?></span>
                                        </div>
                                        <ul class="notif-list">
                                            <?php foreach ($notif_stock_bajo as $itemBajo): ?>
                                                <li class="notif-item">
                                                    <span class="notif-red-dot" aria-hidden="true"></span>
                                                    <span class="notif-item-name"><?= htmlspecialchars($itemBajo['nombre'], ENT_QUOTES, 'UTF-8') ?></span>
                                                    <span class="notif-item-qty"><?= $itemBajo['actual'] ?> / <?= $itemBajo['minimo'] ?><?= $itemBajo['unidad'] !== '' ? ' ' . htmlspecialchars($itemBajo['unidad'], ENT_QUOTES, 'UTF-8') : '' ?></span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                        <a href="<?= $notif_base_url ?>/inventario" class="notif-section-link">Ir a Inventario →</a>
                                    </div>
                                <?php endif; ?>

                                <!-- Bloque 2: Mensajes nuevos -->
                                <?php if ($notif_mensajes_count > 0): ?>
                                    <div class="notif-section">
                                        <div class="notif-section-head">
                                            <span class="notif-section-title">Mensajes nuevos</span>
                                            <span class="notif-section-pill"><?= $notif_mensajes_count ?></span>
                                        </div>
                                        <ul class="notif-list notif-msg-list">
                                            <?php foreach ($notif_mensajes_recientes as $msgRec): ?>
                                                <li class="notif-msg-item">
                                                    <strong class="notif-msg-author"><?= htmlspecialchars($msgRec['nombre'], ENT_QUOTES, 'UTF-8') ?></strong>
                                                    <span class="notif-msg-preview"><?= htmlspecialchars($msgRec['resumen'], ENT_QUOTES, 'UTF-8') ?></span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                        <a href="<?= $notif_base_url ?>/dashboard_admin#mensajes" class="notif-section-link">Ver mensajes →</a>
                                    </div>
                                <?php endif; ?>

                                <!-- Bloque 3: Pedidos pendientes -->
                                <?php if ($notif_pedidos_pendientes > 0): ?>
                                    <div class="notif-section">
                                        <div class="notif-section-head">
                                            <span class="notif-section-title">Pedidos pendientes</span>
                                            <span class="notif-section-pill is-warn"><?= $notif_pedidos_pendientes ?></span>
                                        </div>
                                        <p class="notif-section-desc">
                                            Tienes <strong><?= $notif_pedidos_pendientes ?></strong> <?= $notif_pedidos_pendientes === 1 ? 'pedido pendiente' : 'pedidos pendientes' ?> por preparar.
                                        </p>
                                        <a href="<?= $notif_base_url ?>/pedidos?tab=proceso" class="notif-section-link">Ver pedidos →</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <script>
                (function() {
                    if (window.__sodaNotifMenuBound) return;
                    const wrap = document.getElementById('notifWrapper');
                    const btn = document.getElementById('notifBellBtn');
                    const panel = document.getElementById('notifDropdownPanel');
                    if (!wrap || !btn || !panel) return;
                    window.__sodaNotifMenuBound = true;

                    const closeNotif = () => {
                        panel.classList.remove('show');
                        btn.setAttribute('aria-expanded', 'false');
                    };

                    const closeUserMenu = () => {
                        const userMenu = document.getElementById('userDropdownMenu');
                        const userBtn = document.getElementById('userProfileBtn');
                        if (userMenu) userMenu.classList.remove('show');
                        if (userBtn) userBtn.setAttribute('aria-expanded', 'false');
                    };

                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        const willOpen = !panel.classList.contains('show');
                        if (willOpen) {
                            closeUserMenu();
                            panel.classList.add('show');
                            btn.setAttribute('aria-expanded', 'true');
                        } else {
                            closeNotif();
                        }
                    });

                    document.addEventListener('click', (e) => {
                        if (!wrap.contains(e.target)) closeNotif();
                    });

                    document.addEventListener('keydown', (e) => {
                        if (e.key === 'Escape' && panel.classList.contains('show')) closeNotif();
                    });
                })();
                </script>
