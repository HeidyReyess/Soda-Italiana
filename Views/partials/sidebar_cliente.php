<?php
/**
 * Fancy Italian Soda - Menú Lateral Compartido del Cliente
 * Uso: definir $pagina_activa ('inicio'|'pedidos'|'catalogo'|'favoritos')
 * y $base_url antes de incluir este parcial.
 */
$pagina_activa = $pagina_activa ?? '';
$perfil_href = $base_url . '/perfil';
?>
    <!-- ══════════ LEFT SIDEBAR CLIENTE (COMPARTIDO) ══════════ -->
    <aside class="sidebar">
        <!-- Logo & Brand Header (lleva a index.php, sin bandera) -->
        <div class="sidebar-header">
            <a href="<?= $base_url ?>/" class="sidebar-logo" title="Ir a la tienda">
                <div class="sidebar-logo-icon">
                    <img src="<?= $base_url ?>/Public/img/diseno/logo-vaso.png" alt="" width="68" height="68">
                </div>
                <span class="sidebar-brand-name">Fancy Italian <span class="sidebar-brand-soda">Soda</span></span>
            </a>
        </div>

        <!-- Menú del Cliente -->
        <ul class="sidebar-menu">
            <li>
                <a href="<?= $base_url ?>/dashboard_cliente" class="sidebar-menu-item<?= $pagina_activa === 'inicio' ? ' is-active' : '' ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span>Inicio</span>
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>/pedidos" class="sidebar-menu-item<?= $pagina_activa === 'pedidos' ? ' is-active' : '' ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="8" cy="21" r="1.5"></circle>
                        <circle cx="19" cy="21" r="1.5"></circle>
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                    </svg>
                    <span>Hacer Pedido</span>
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>/catalogo" class="sidebar-menu-item<?= $pagina_activa === 'catalogo' ? ' is-active' : '' ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M6 9 L7.5 20 C7.7 21.1 8.6 22 9.8 22 L14.2 22 C15.4 22 16.3 21.1 16.5 20 L18 9"></path>
                        <path d="M5 9 C5 5.5 8.1 4 12 4 C15.9 4 19 5.5 19 9 Z"></path>
                        <line x1="12" y1="4" x2="14" y2="1"></line>
                        <polyline points="9 11 11 13 15 9"></polyline>
                    </svg>
                    <span>Catálogo de Sodas</span>
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>/favoritos" class="sidebar-menu-item<?= $pagina_activa === 'favoritos' ? ' is-active' : '' ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                    </svg>
                    <span>Mis Favoritos</span>
                </a>
            </li>
            <li>
                <a href="<?= $perfil_href ?>" class="sidebar-menu-item<?= $pagina_activa === 'perfil' ? ' is-active' : '' ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span>Mi Perfil</span>
                </a>
            </li>
            <li class="sidebar-menu-separator">
                <a href="<?= $base_url ?>/logout" class="sidebar-menu-item">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    <span>Cerrar sesión</span>
                </a>
            </li>
        </ul>

        <!-- Decoración Inferior: Onda dorada + hielos centrados (~176px) -->
        <div class="sidebar-footer">
            <svg class="sidebar-gold-curve" viewBox="0 0 236 76" fill="none" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <linearGradient id="sidebarGoldWaveCli" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#a8812f" />
                        <stop offset="50%" stop-color="#e5c876" />
                        <stop offset="100%" stop-color="#c9a14a" />
                    </linearGradient>
                    <linearGradient id="sidebarDarkWaveCli" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#580a26" />
                        <stop offset="100%" stop-color="#2c0413" />
                    </linearGradient>
                </defs>
                <path d="M0 32 C 62 62, 148 12, 236 40 L 236 76 L 0 76 Z" fill="url(#sidebarDarkWaveCli)" />
                <path d="M0 28 C 62 58, 148 8, 236 36 L 236 42 C 148 14, 62 64, 0 34 Z" fill="url(#sidebarGoldWaveCli)" />
            </svg>
        </div>
    </aside>

    <!-- Sidebar Toggle (Mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <button class="btn-sidebar-toggle" id="btnSidebarToggle" aria-label="Abrir menú">
        <svg viewBox="0 0 24 24"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
    </button>
    <!-- Abre/cierra el menú lateral en celular con el botón ☰ -->
    <script src="<?= $base_url ?>/Public/js/sidebar.js?v=2" defer></script>
