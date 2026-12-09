<?php
/**
 * Fancy Italian Soda - Directorio de Clientes (Solo Administrador) (Vista MVC)
 */
$pagina_activa = 'clientes';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars(obtenerCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
    <title>Fancy Italian Soda - Clientes</title>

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
    $pagina_activa = 'clientes';
    require __DIR__ . '/partials/sidebar_admin.php';
    ?>

    <!-- ══════════ MAIN CONTENT CLIENTES ══════════ -->
    <main class="dashboard-main">

        <!-- 1. Encabezado -->
        <header class="dashboard-topbar">
            <div class="admin-page-heading">
                <div class="admin-page-icon-box" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="admin-page-title">Clientes</h1>
                    <p class="admin-page-subtitle">Directorio de clientes registrados y resumen de compras</p>
                </div>
            </div>

            <div class="topbar-actions">
                <?php require __DIR__ . '/partials/notificaciones.php'; ?>
                <?php require __DIR__ . '/partials/user_menu.php'; ?>
            </div>
        </header>

        <!-- 2. Tres tarjetas de resumen -->
        <section class="kpi-row-3">
            <div class="kpi-card">
                <div class="kpi-left">
                    <div class="kpi-icon-box kpi-icon-burgundy">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <div class="kpi-data">
                        <span class="kpi-label">Total de clientes</span>
                        <span class="kpi-value"><?= $total_clientes ?></span>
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
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                    <div class="kpi-data">
                        <span class="kpi-label">Clientes activos</span>
                        <span class="kpi-value"><?= $clientes_activos ?></span>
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
                            <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                            <path d="M3 5V12C3 13.66 7.03 15 12 15C16.97 15 21 13.66 21 12V5"></path>
                            <path d="M3 12V19C3 20.66 7.03 22 12 22C16.97 22 21 20.66 21 19V12"></path>
                        </svg>
                    </div>
                    <div class="kpi-data">
                        <span class="kpi-label" title="Suma del historial de compras de todos los clientes">Compras acumuladas</span>
                        <span class="kpi-value">$ <?= number_format($total_vendido_clientes, 0, ',', '.') ?></span>
                    </div>
                </div>
                <svg class="kpi-wave-svg" viewBox="0 0 260 28" fill="none" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0 16 C 65 28, 155 4, 260 18 L 260 28 L 0 28 Z" fill="#fce4ec" fill-opacity="0.75"/>
                    <path d="M0 15 C 65 27, 155 3, 260 17" stroke="#d8a9b8" stroke-width="1.2" stroke-opacity="0.55"/>
                </svg>
            </div>
        </section>

        <!-- 3. Tabla de Clientes con buscador -->
        <section class="admin-section">
            <div class="pedidos-table-card">
                <div class="admin-table-header">
                    <div class="admin-section-heading">
                        <span class="admin-heading-circle" aria-hidden="true">
                            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </span>
                        <div>
                            <h3 class="admin-section-title">Listado de Clientes</h3>
                            <p class="admin-table-subtitle">Filtra por nombre o correo electrónico en tiempo real</p>
                        </div>
                    </div>

                    <div class="clientes-search-bar">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input type="search" id="clientesSearchInput" class="clientes-search-input" placeholder="Buscar por nombre o correo..." autocomplete="off" aria-label="Buscar cliente por nombre o correo">
                    </div>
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
                                        <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                        Teléfono
                                    </span>
                                </th>
                                <th>
                                    <span class="th-content">
                                        <svg viewBox="0 0 24 24"><circle cx="8" cy="21" r="1.5"></circle><circle cx="19" cy="21" r="1.5"></circle><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path></svg>
                                        Pedidos
                                    </span>
                                </th>
                                <th>
                                    <span class="th-content">
                                        <svg viewBox="0 0 24 24"><ellipse cx="12" cy="6" rx="8" ry="3"></ellipse><path d="M4 6v6c0 1.66 3.58 3 8 3s8-1.34 8-3V6"></path></svg>
                                        Total compras
                                    </span>
                                </th>
                                <th style="text-align: right;">
                                    <span class="th-content">
                                        <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                                        Estado
                                    </span>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="clientesTableBody">
                            <?php if (empty($clientes_lista)): ?>
                                <tr>
                                    <td colspan="6" class="table-empty-row">No hay clientes registrados.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($clientes_lista as $cli):
                                    $estadoCli = strtolower(trim((string)($cli['estado'] ?? 'activo')));
                                    $searchKey = mb_strtolower(($cli['nombre'] ?? '') . ' ' . ($cli['email'] ?? ''));
                                ?>
                                    <tr data-search="<?= htmlspecialchars($searchKey, ENT_QUOTES, 'UTF-8') ?>">
                                        <td>
                                            <div class="order-client-cell">
                                                <span class="order-client-avatar" aria-hidden="true">
                                                    <?php if (!empty($cli['avatar_url'])): ?>
                                                        <img src="<?= htmlspecialchars($cli['avatar_url'], ENT_QUOTES, 'UTF-8') ?>" alt="" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%; display: block;">
                                                    <?php else: ?>
                                                        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                                    <?php endif; ?>
                                                </span>
                                                <strong><?= htmlspecialchars($cli['nombre'], ENT_QUOTES, 'UTF-8') ?></strong>
                                            </div>
                                        </td>
                                        <td><?= htmlspecialchars($cli['email'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                                        <td style="white-space: nowrap;"><?= htmlspecialchars($cli['telefono'] ?: '—', ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><strong><?= (int)($cli['pedidos_count'] ?? 0) ?></strong></td>
                                        <td><span class="order-total-text">$ <?= number_format((float)($cli['total_compras'] ?? 0), 0, ',', '.') ?></span></td>
                                        <td style="text-align: right;">
                                            <span class="pedidos-badge <?= $estadoCli === 'activo' ? 'badge-activo' : 'badge-inactivo' ?>">
                                                <?= ucfirst(htmlspecialchars($estadoCli, ENT_QUOTES, 'UTF-8')) ?>
                                            </span>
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

    const searchInput = document.getElementById('clientesSearchInput');
    const tbody = document.getElementById('clientesTableBody');
    if (searchInput && tbody) {
        searchInput.addEventListener('input', () => {
            const q = searchInput.value.trim().toLowerCase();
            const rows = Array.from(tbody.querySelectorAll('tr[data-search]'));
            let visible = 0;

            rows.forEach(row => {
                const hay = row.getAttribute('data-search') || '';
                const ok = q === '' || hay.includes(q);
                row.style.display = ok ? '' : 'none';
                if (ok) visible++;
            });

            let emptyRow = tbody.querySelector('tr.js-search-empty');
            if (rows.length > 0 && visible === 0) {
                if (!emptyRow) {
                    emptyRow = document.createElement('tr');
                    emptyRow.className = 'js-search-empty';
                    emptyRow.innerHTML = '<td colspan="6" class="table-empty-row">No se encontraron clientes con ese nombre o correo.</td>';
                    tbody.appendChild(emptyRow);
                }
            } else if (emptyRow) {
                emptyRow.remove();
            }
        });
    }
});
</script>

</body>
</html>
