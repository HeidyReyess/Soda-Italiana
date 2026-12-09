<?php
/**
 * Fancy Italian Soda - Mis Favoritos (Vista MVC)
 */
$pagina_activa = 'favoritos';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars(obtenerCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
    <title>Fancy Italian Soda - Mis Favoritos</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">

    <!-- Modular CSS Stylesheets con Busteo de Caché asset() -->
    <link rel="stylesheet" href="<?= asset($base_path . 'css/variables.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/sidebar.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/dashboard.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/catalogo.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/responsive.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/style.css') ?>">

    <!-- Scripts con Busteo de Caché asset() -->
    <script src="<?= asset($base_path . 'js/main.js') ?>" defer></script>

    <style>
        .fav-hero-banner {
            background: linear-gradient(135deg, #ffffff 0%, #fff0f3 100%);
            border: 1.5px solid rgba(240, 210, 218, 0.85);
            border-radius: 18px;
            padding: 22px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            box-shadow: 0 4px 18px rgba(100, 20, 40, 0.05);
            position: relative;
            overflow: hidden;
        }
        .fav-hero-left {
            display: flex;
            align-items: center;
            gap: 18px;
        }
        .fav-heart-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: #ffe4e6;
            border: 1.5px solid #fecdd3;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #be123c;
            flex-shrink: 0;
        }
        .fav-hero-title {
            font-size: 19px;
            font-weight: 700;
            color: #2b0b14;
            margin: 0;
        }
        .fav-hero-subtitle {
            font-size: 13.5px;
            color: #734853;
            margin: 4px 0 0 0;
        }
        .fav-hero-img {
            height: 80px;
            object-fit: contain;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.15));
        }
        .fav-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }
        .fav-search-wrap {
            position: relative;
            flex: 1;
            min-width: 260px;
            max-width: 520px;
        }
        .fav-search-wrap svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 17px;
            height: 17px;
            stroke: #8c606e;
            pointer-events: none;
        }
        .fav-search-input {
            width: 100%;
            padding: 10px 14px 10px 42px;
            border-radius: 9999px;
            border: 1.5px solid rgba(240, 210, 218, 0.9);
            background: #ffffff;
            font-size: 13.5px;
            color: #2b0b14;
            outline: none;
            transition: all 0.2s ease;
        }
        .fav-search-input:focus {
            border-color: #741d34;
            box-shadow: 0 0 0 3px rgba(116, 29, 52, 0.12);
        }
        .fav-sort-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            border: 1.5px solid rgba(240, 210, 218, 0.9);
            border-radius: 9999px;
            padding: 4px 14px 4px 10px;
        }
        .fav-sort-wrap svg {
            width: 16px;
            height: 16px;
            stroke: #741d34;
        }
        .fav-sort-select {
            border: none;
            background: transparent;
            font-size: 13px;
            font-weight: 600;
            color: #2b0b14;
            outline: none;
            cursor: pointer;
        }
        .fav-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }
        @media (max-width: 1200px) {
            .fav-grid { grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 860px) {
            .fav-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 540px) {
            .fav-grid { grid-template-columns: 1fr; }
        }
        .fav-card {
            position: relative;
            background: #ffffff;
            border: 1.5px solid rgba(242, 215, 222, 0.85);
            border-radius: 18px;
            padding: 16px 14px 14px 14px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 16px rgba(140, 40, 65, 0.05);
        }
        .fav-card:hover {
            transform: translateY(-3px);
            border-color: #d896a6;
            box-shadow: 0 8px 24px rgba(140, 40, 65, 0.1);
        }
        .fav-card-heart-icon {
            position: absolute;
            top: 12px;
            left: 12px;
            color: #e11d48;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
        }
        .fav-card-actions-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
        }
        .btn-fav-add-order {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 12px;
            border-radius: 9999px;
            background: linear-gradient(135deg, #fde3a7 0%, #f9ce74 100%);
            border: 1.5px solid #f5cf6d;
            color: #360c16;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .btn-fav-add-order:hover {
            background: #f5cf6d;
            transform: translateY(-1px);
        }
        .btn-fav-delete-action {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            border: 1.5px solid #fecdd3;
            background: #fff1f2;
            color: #be123c;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }
        .btn-fav-delete-action:hover {
            background: #ffe4e6;
            border-color: #f43f5e;
            transform: scale(1.05);
        }

        /* Encabezado (estas clases vienen de pedidos.css, que esta página no carga) */
        .pedidos-topbar-title {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .pedidos-header-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 8px 18px rgba(116, 29, 52, 0.22);
        }
        .pedidos-header-icon svg {
            width: 28px;
            height: 28px;
        }
        .pedidos-title {
            margin: 0;
            font-size: 32px;
            font-weight: 800;
            color: #7a1238;
            line-height: 1.15;
        }
        .pedidos-subtitle {
            margin: 4px 0 0;
            font-size: 15px;
            color: #6b4a55;
        }
    </style>

    <!-- Scripts -->
</head>
<body>

<div class="dashboard-layout">

    <?php
    $pagina_activa = 'favoritos';
    require __DIR__ . '/partials/sidebar_cliente.php';
    ?>

    <!-- ══════════ MAIN CONTENT FAVORITOS ══════════ -->
    <main class="dashboard-main">

        <!-- Topbar Header -->
        <header class="dashboard-topbar">
            <div class="pedidos-topbar-title">
                <div class="pedidos-header-icon" style="background: #741d34;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                    </svg>
                </div>
                <div>
                    <h1 class="pedidos-title">Mis Favoritos</h1>
                    <p class="pedidos-subtitle">Tu selección de sodas italianas favoritas</p>
                </div>
            </div>

            <div class="topbar-actions">
                <?php require __DIR__ . '/partials/user_menu.php'; ?>
            </div>
        </header>

        <!-- Hero Banner Favoritos -->
        <section class="fav-hero-banner">
            <div class="fav-hero-left">
                <div class="fav-heart-icon-box">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="#be123c">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="fav-hero-title">Tus bebidas favoritas</h2>
                    <p class="fav-hero-subtitle">Aquí encuentras las sodas italianas que marcaste como favoritas.</p>
                </div>
            </div>
            <div>
                <img class="fav-hero-img" src="<?= $base_path ?>img/hero-drinks-pink.png" alt="Sodas Italianas">
            </div>
        </section>

        <!-- Toolbar de Búsqueda y Ordenamiento -->
        <div class="fav-toolbar">
            <div class="fav-search-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" id="favSearchInput" class="fav-search-input" placeholder="Buscar en mis favoritos...">
            </div>

            <div class="fav-sort-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="4" y1="6" x2="20" y2="6"></line>
                    <line x1="8" y1="12" x2="20" y2="12"></line>
                    <line x1="14" y1="18" x2="20" y2="18"></line>
                </svg>
                <label for="favSortSelect" style="font-size: 13px; color: #734853; font-weight: 500;">Ordenar por:</label>
                <select id="favSortSelect" class="fav-sort-select">
                    <option value="nombre">Nombre</option>
                    <option value="precio-asc">Menor precio</option>
                    <option value="precio-desc">Mayor precio</option>
                </select>
            </div>
        </div>

        <!-- Grid de Sodas Favoritas -->
        <div class="fav-grid" id="favGrid">
            <?php if (empty($mis_favoritos)): ?>
                <div id="favEmptyState" style="grid-column: 1 / -1; text-align: center; padding: 48px 20px; background: #fff; border-radius: 18px; border: 1.5px dashed #f2d7de;">
                    <div style="font-size: 40px; margin-bottom: 12px;">🥤</div>
                    <h3 style="font-size: 18px; color: #2b0b14; margin: 0 0 8px 0;">No tienes sodas favoritas guardadas</h3>
                    <p style="font-size: 13.5px; color: #734853; max-width: 420px; margin: 0 auto 18px auto;">
                        Explora nuestro catálogo para marcar tus sabores preferidos con un corazón y tenerlos siempre a mano.
                    </p>
                    <a href="<?= $base_url ?>/catalogo" class="btn-create-order" style="display: inline-flex; text-decoration: none;">
                        <span>Explorar Catálogo</span>
                    </a>
                </div>
            <?php else: ?>
                <?php foreach ($mis_favoritos as $prod): 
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
                    <div class="fav-card js-fav-card" data-id="<?= $prod['id'] ?>" data-nombre="<?= htmlspecialchars(strtolower($prod['nombre'])) ?>" data-precio="<?= (float)$prod['precio'] ?>">
                        <!-- Icono Corazón Rojo -->
                        <span class="fav-card-heart-icon" title="Favorito guardado">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="#e11d48">
                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                            </svg>
                        </span>

                        <!-- Badge de Categoría -->
                        <span class="cat-badge-tag <?= $prod['tag_class'] ?>">
                            <?= htmlspecialchars($prod['tag_label']) ?>
                        </span>

                        <!-- Imagen -->
                        <div class="cat-thumb-wrap" style="margin-top: 10px;">
                            <img class="cat-thumb-img" src="<?= $img_src ?>" alt="<?= htmlspecialchars($prod['nombre']) ?>">
                        </div>

                        <!-- Nombre y Precio -->
                        <div class="cat-card-name"><?= htmlspecialchars($prod['nombre']) ?></div>
                        <div class="cat-card-price"><?= $prod['precio_formateado'] ?></div>

                        <!-- Badge Estado -->
                        <span class="cat-status-badge">✓ Disponible</span>

                        <!-- Fila de Acciones: Agregar a pedido + Eliminar de favoritos -->
                        <div class="fav-card-actions-row">
                            <a href="<?= $base_url ?>/pedidos" class="btn-fav-add-order" title="Hacer pedido de esta soda">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="8" cy="21" r="1.5"></circle><circle cx="19" cy="21" r="1.5"></circle><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path></svg>
                                <span>Agregar al pedido</span>
                            </a>
                            <button class="btn-fav-delete-action js-remove-fav-btn" data-id="<?= $prod['id'] ?>" data-nombre="<?= htmlspecialchars($prod['nombre']) ?>" title="Eliminar de favoritos">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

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

<script>
document.addEventListener('DOMContentLoaded', () => {
    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    function getAppRoot() {
        const match = window.location.pathname.match(/^(.*?\/bebidas[\w-]*)/i);
        return match ? match[1] : '';
    }

    const searchInput = document.getElementById('favSearchInput');
    const sortSelect = document.getElementById('favSortSelect');
    const favGrid = document.getElementById('favGrid');

    // 1. Filtrado en vivo por texto
    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            const q = e.target.value.toLowerCase().trim();
            const cards = favGrid.querySelectorAll('.js-fav-card');
            cards.forEach(card => {
                const nombre = card.dataset.nombre || '';
                card.style.display = nombre.includes(q) ? 'flex' : 'none';
            });
        });
    }

    // 2. Ordenamiento en vivo
    if (sortSelect) {
        sortSelect.addEventListener('change', (e) => {
            const val = e.target.value;
            const cards = Array.from(favGrid.querySelectorAll('.js-fav-card'));
            cards.sort((a, b) => {
                if (val === 'nombre') {
                    return (a.dataset.nombre || '').localeCompare(b.dataset.nombre || '');
                } else if (val === 'precio-asc') {
                    return parseFloat(a.dataset.precio || 0) - parseFloat(b.dataset.precio || 0);
                } else if (val === 'precio-desc') {
                    return parseFloat(b.dataset.precio || 0) - parseFloat(a.dataset.precio || 0);
                }
                return 0;
            });
            cards.forEach(card => favGrid.appendChild(card));
        });
    }

    // 3. Eliminar de favoritos con fetch + CSRF
    favGrid.addEventListener('click', async (e) => {
        const btn = e.target.closest('.js-remove-fav-btn');
        if (!btn) return;
        e.preventDefault();

        const prodId = btn.dataset.id;
        const prodNombre = btn.dataset.nombre || 'Soda';
        const card = btn.closest('.js-fav-card');

        btn.disabled = true;
        const formData = new FormData();
        formData.append('action', 'eliminar');
        formData.append('producto_id', prodId);
        formData.append('csrf_token', getCsrfToken());

        try {
            const res = await fetch(`${getAppRoot()}/Controllers/FavoritoController.php?action=eliminar`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-Token': getCsrfToken()
                },
                body: formData
            });
            const data = await res.json();
            if (data.ok || data.success) {
                if (card) {
                    card.style.transition = 'all 0.3s ease';
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.85)';
                    setTimeout(() => {
                        card.remove();
                        if (favGrid.querySelectorAll('.js-fav-card').length === 0) {
                            favGrid.innerHTML = `
                                <div id="favEmptyState" style="grid-column: 1 / -1; text-align: center; padding: 48px 20px; background: #fff; border-radius: 18px; border: 1.5px dashed #f2d7de;">
                                    <div style="font-size: 40px; margin-bottom: 12px;">🥤</div>
                                    <h3 style="font-size: 18px; color: #2b0b14; margin: 0 0 8px 0;">No tienes sodas favoritas guardadas</h3>
                                    <p style="font-size: 13.5px; color: #734853; max-width: 420px; margin: 0 auto 18px auto;">
                                        Explora nuestro catálogo para marcar tus sabores preferidos con un corazón.
                                    </p>
                                    <a href="${getAppRoot()}/catalogo" class="btn-create-order" style="display: inline-flex; text-decoration: none;">
                                        <span>Explorar Catálogo</span>
                                    </a>
                                </div>
                            `;
                        }
                    }, 300);
                }
                if (typeof showToast === 'function') {
                    showToast(`🗑️ <strong>${prodNombre}</strong> removida de tus favoritos.`);
                }
            } else {
                alert(data.mensaje || 'Error al eliminar de favoritos');
                btn.disabled = false;
            }
        } catch (err) {
            alert('Error de conexión al actualizar favoritos');
            btn.disabled = false;
        }
    });
});
</script>

</body>
</html>

