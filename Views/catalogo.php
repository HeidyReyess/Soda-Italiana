<?php
/**
 * Fancy Italian Soda - Módulo Catálogo de Productos (Vista)
 */
$pagina_activa = 'catalogo';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars(obtenerCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
    <title>Fancy Italian Soda - Catálogo de Productos</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">

    <!-- Modular CSS Stylesheets con Busteo de Caché asset() -->
    <link rel="stylesheet" href="<?= asset($base_path . 'css/variables.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/sidebar.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/dashboard.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/catalogo.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/modal.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/responsive.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/style.css') ?>">

    <!-- Scripts con Busteo de Caché asset() -->
    <script src="<?= asset($base_path . 'js/main.js') ?>" defer></script>
    <script src="<?= asset($base_path . 'js/catalogo.js') ?>" defer></script>
</head>
<body>

<div class="dashboard-layout">

    <?php
    $es_admin = (strtolower(trim($usuario_rol ?? '')) === 'administrador' || strtolower(trim($usuario_rol ?? '')) === 'admin');
    $pagina_activa = 'catalogo';
    require __DIR__ . ($es_admin ? '/partials/sidebar_admin.php' : '/partials/sidebar_cliente.php');
    ?>

    <!-- ══════════ MAIN WORKSPACE ══════════ -->
    <main class="dashboard-main">

        <!-- 1. Topbar Header -->
        <header class="dashboard-topbar">
            <div class="cat-topbar-title">
                <div class="cat-header-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="cat-page-title">Catálogo de Productos</h1>
                    <p class="cat-page-subtitle">Gestiona las sodas italianas, sus categorías y precios</p>
                </div>
            </div>

            <div class="topbar-actions">
                <?php require __DIR__ . '/partials/notificaciones.php'; ?>
                <?php require __DIR__ . '/partials/user_menu.php'; ?>
            </div>
        </header>

        <!-- 2. Subnav Header (Pills + Botón Nuevo Producto) -->
        <div class="cat-subnav-row">
            <div class="cat-subnav-left">
                <button type="button" class="cat-subnav-btn is-active">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                        <path d="M8 8 L22 8 L19 21 L11 21 Z"></path>
                        <path d="M18 4 L16 8"></path>
                        <circle cx="15" cy="13" r="1.5"></circle>
                    </svg>
                    <span>Productos</span>
                </button>
                <button type="button" class="cat-subnav-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                        <path d="m16 6 4 14H4L8 6Z"></path>
                        <path d="M12 2v4"></path>
                    </svg>
                    <span>Categorías</span>
                </button>
                <button type="button" class="cat-subnav-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="16"></line>
                        <line x1="8" y1="12" x2="16" y2="12"></line>
                    </svg>
                    <span>Extras / Adicionales</span>
                </button>
            </div>

            <?php if ($es_admin): ?>
            <button type="button" class="btn-new-product" id="btnNewProduct">
                <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                <span>Nuevo Producto</span>
            </button>
            <?php endif; ?>
        </div>

        <!-- 3. Barra de Búsqueda y Filtros Dropdown -->
        <div class="cat-filters-bar">
            <!-- Buscar producto... -->
            <div class="cat-search-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input class="cat-search-input" id="inputSearchProduct" type="text" placeholder="Buscar producto..." autocomplete="off">
            </div>

            <!-- Todas las categorías Dropdown -->
            <div class="cat-dropdown-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                    <line x1="7" y1="7" x2="7.01" y2="7"></line>
                </svg>
                <select class="cat-select" id="selectCategoryFilter">
                    <option value="todas">Todas las categorías</option>
                    <option value="clasicas">Clásicas</option>
                    <option value="frutales">Frutales</option>
                    <option value="tropicales">Tropicales</option>
                    <option value="especiales">Especiales</option>
                </select>
                <svg class="cat-dropdown-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </div>

            <!-- Ordenar por Dropdown -->
            <div class="cat-dropdown-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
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
                <select class="cat-select" id="selectSortFilter">
                    <option value="nombre">Ordenar por: Nombre</option>
                    <option value="precio_asc">Precio: Menor a Mayor</option>
                    <option value="precio_desc">Precio: Mayor a Menor</option>
                </select>
                <svg class="cat-dropdown-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </div>
        </div>

        <!-- 4. Estructura Principal del Catálogo (Sidebar + Grid) -->
        <section class="cat-workspace-grid">
            
            <!-- Sidebar de Categorías (Izquierda) -->
            <aside class="cat-category-sidebar">
                <h2 class="cat-sidebar-title">Categorías</h2>
                <ul class="cat-sidebar-list">
                    <li>
                        <button type="button" class="cat-sidebar-item is-active" data-cat="todas">
                            <div class="cat-sidebar-item-left">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                    <rect x="3" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="3" width="7" height="7"></rect>
                                    <rect x="14" y="14" width="7" height="7"></rect>
                                    <rect x="3" y="14" width="7" height="7"></rect>
                                </svg>
                                <span>Todas</span>
                            </div>
                            <span class="cat-sidebar-count">(<?= $conteo_todas ?>)</span>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="cat-sidebar-item" data-cat="clasicas">
                            <div class="cat-sidebar-item-left">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                    <path d="M8 8 L22 8 L19 21 L11 21 Z"></path>
                                    <path d="M18 4 L16 8"></path>
                                </svg>
                                <span>Clásicas</span>
                            </div>
                            <span class="cat-sidebar-count">(<?= $conteo_clasicas ?>)</span>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="cat-sidebar-item" data-cat="frutales">
                            <div class="cat-sidebar-item-left">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                    <path d="M12 2a4 4 0 0 0-4 4c0 3 4 8 4 8s4-5 4-8a4 4 0 0 0-4-4z"></path>
                                    <circle cx="12" cy="7" r="1"></circle>
                                </svg>
                                <span>Frutales</span>
                            </div>
                            <span class="cat-sidebar-count">(<?= $conteo_frutales ?>)</span>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="cat-sidebar-item" data-cat="tropicales">
                            <div class="cat-sidebar-item-left">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                                </svg>
                                <span>Tropicales</span>
                            </div>
                            <span class="cat-sidebar-count">(<?= $conteo_tropicales ?>)</span>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="cat-sidebar-item" data-cat="especiales">
                            <div class="cat-sidebar-item-left">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                </svg>
                                <span>Especiales</span>
                            </div>
                            <span class="cat-sidebar-count">(<?= $conteo_especiales ?>)</span>
                        </button>
                    </li>
                </ul>
            </aside>

            <!-- Grid de Productos (Derecha) -->
            <div class="cat-products-grid" id="catProductsGrid">
                <?php foreach ($productos_catalogo as $prod): ?>
                <article class="cat-product-card" 
                         data-id="<?= $prod['id'] ?>"
                         data-categoria-id="<?= $prod['categoria_id'] ?>"
                         data-categoria-slug="<?= $prod['categoria_slug'] ?>"
                         data-categoria-nombre="<?= htmlspecialchars($prod['categoria_nombre']) ?>"
                         data-nombre="<?= htmlspecialchars($prod['nombre']) ?>"
                         data-precio="<?= $prod['precio'] ?>"
                         data-imagen="<?= $prod['imagen_url'] ?>"
                         data-descripcion="<?= htmlspecialchars($prod['descripcion'] ?? '') ?>"
                         data-estado="<?= $prod['estado'] ?>">
                    
                    <!-- Tag de Categoría en la Esquina Superior Derecha -->
                    <span class="cat-badge-tag <?= $prod['tag_class'] ?>">
                        <?= htmlspecialchars($prod['tag_label']) ?>
                    </span>

                    <!-- Imagen de la Soda -->
                    <div class="cat-thumb-wrap">
                        <img class="cat-thumb-img" src="<?= $prod['imagen_url'] ?>" alt="<?= htmlspecialchars($prod['nombre']) ?>" loading="lazy">
                    </div>

                    <!-- Nombre del Producto -->
                    <h3 class="cat-card-name"><?= htmlspecialchars($prod['nombre']) ?></h3>

                    <!-- Precio en Dorado -->
                    <div class="cat-card-price">$ <?= number_format($prod['precio'], 0, ',', '.') ?></div>

                    <!-- Estado Disponible -->
                    <div class="cat-status-badge <?= ($prod['estado'] === 'activo') ? '' : 'status-inactivo' ?>">
                        ✓ <?= ($prod['estado'] === 'activo') ? 'Disponible' : 'Agotado' ?>
                    </div>

                    <!-- Botones de Acción (Ver, Editar, Eliminar) -->
                    <div class="cat-card-actions">
                        <!-- Ver -->
                        <button type="button" class="btn-card-action btn-action-view" title="Ver detalles">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                        <?php if ($es_admin): ?>
                        <!-- Editar -->
                        <button type="button" class="btn-card-action btn-action-edit" title="Editar producto">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                            </svg>
                        </button>
                        <!-- Eliminar -->
                        <button type="button" class="btn-card-action btn-action-delete" title="Eliminar del catálogo">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            </svg>
                        </button>
                        <?php endif; ?>
                    </div>

                </article>
                <?php endforeach; ?>
            </div>

        </section>

    </main>

</div>

<!-- ══════════ MODAL: VER DETALLES DE SODA ══════════ -->
<div class="modal-backdrop" id="modalViewProduct" role="dialog" aria-modal="true">
    <div class="modal-card" style="max-width: 420px; text-align: center;">
        <div class="modal-header">
            <h3 class="modal-title" style="margin: 0 auto;">Detalles del Producto</h3>
            <button class="modal-close-btn js-close-cat-modal" aria-label="Cerrar">&times;</button>
        </div>
        <div style="padding: 15px 0;">
            <img id="viewProdImg" src="" alt="Soda" style="max-height: 140px; margin-bottom: 12px; filter: drop-shadow(0 6px 12px rgba(0,0,0,0.25));">
            <h3 id="viewProdName" style="color: var(--color-burgundy); font-size: 18px; margin: 4px 0;"></h3>
            <div id="viewProdCategory" style="color: var(--color-gold); font-size: 13px; font-weight: 600; margin-bottom: 8px;"></div>
            <p id="viewProdDesc" style="color: var(--text-muted); font-size: 13px; line-height: 1.5; padding: 0 10px;"></p>
            <div id="viewProdPrice" style="color: var(--color-burgundy); font-size: 22px; font-weight: 800; margin: 14px 0;"></div>
        </div>
        <div class="modal-actions" style="justify-content: center;">
            <button type="button" class="btn-cancel js-close-cat-modal" style="width: 100%;">Cerrar</button>
        </div>
    </div>
</div>

<!-- ══════════ MODAL: EDITAR PRODUCTO ══════════ -->
<div class="modal-backdrop" id="modalEditProduct" role="dialog" aria-modal="true">
    <div class="modal-card" style="max-width: 460px;">
        <div class="modal-header">
            <h3 class="modal-title">✏️ Editar Producto</h3>
            <button class="modal-close-btn js-close-cat-modal" aria-label="Cerrar">&times;</button>
        </div>
        <form id="formEditProduct" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(obtenerCsrfToken()) ?>">
            <input type="hidden" name="id" id="editProdId">
            <div class="order-form-group">
                <label class="order-label">Nombre del producto:</label>
                <input type="text" name="nombre" id="editProdNombre" required class="order-select">
            </div>
            <div class="order-form-group">
                <label class="order-label">Categoría:</label>
                <select name="categoria_id" id="editProdCat" class="order-select">
                    <?php foreach ($categorias_db as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="order-form-group">
                <label class="order-label">Precio ($):</label>
                <input type="number" name="precio" id="editProdPrecio" required step="500" class="order-select">
            </div>
            <div class="order-form-group">
                <label class="order-label">Estado:</label>
                <select name="estado" id="editProdEstado" class="order-select">
                    <option value="activo">Disponible</option>
                    <option value="inactivo">Agotado</option>
                </select>
            </div>
            <div class="order-form-group">
                <label class="order-label">Cambiar imagen (Opcional, JPG/PNG/WEBP, máx 2MB):</label>
                <input type="file" name="imagen_archivo" accept="image/png,image/jpeg,image/webp" class="order-select">
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel js-close-cat-modal">Cancelar</button>
                <button type="submit" class="btn-submit-order">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<!-- ══════════ MODAL: NUEVO PRODUCTO ══════════ -->
<div class="modal-backdrop" id="modalCreateProduct" role="dialog" aria-modal="true">
    <div class="modal-card" style="max-width: 460px;">
        <div class="modal-header">
            <h3 class="modal-title">➕ Nuevo Producto</h3>
            <button class="modal-close-btn js-close-cat-modal" aria-label="Cerrar">&times;</button>
        </div>
        <form id="formCreateProduct" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(obtenerCsrfToken()) ?>">
            <div class="order-form-group">
                <label class="order-label">Nombre del producto:</label>
                <input type="text" name="nombre" placeholder="Ej: Soda Italiana Frutas del Bosque" required class="order-select">
            </div>
            <div class="order-form-group">
                <label class="order-label">Categoría:</label>
                <select name="categoria_id" class="order-select">
                    <?php foreach ($categorias_db as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="order-form-group">
                <label class="order-label">Precio ($):</label>
                <input type="number" name="precio" value="12000" step="500" required class="order-select">
            </div>
            <div class="order-form-group">
                <label class="order-label">Descripción:</label>
                <input type="text" name="descripcion" placeholder="Descripción de la soda..." class="order-select">
            </div>
            <div class="order-form-group">
                <label class="order-label">Imagen predeterminada:</label>
                <select name="imagen" class="order-select">
                    <option value="dash-soda-fresa.png">Soda Roja (Fresa)</option>
                    <option value="dash-soda-mora.png">Soda Azul (Mora)</option>
                    <option value="dash-soda-maracuya.png">Soda Amarilla (Maracuyá)</option>
                    <option value="dash-soda-manzana.png">Soda Verde (Manzana)</option>
                    <option value="soda-cereza.png">Soda Cereza</option>
                    <option value="soda-durazno.png">Soda Durazno</option>
                    <option value="soda-frutos-rojos.png">Soda Frutos Rojos</option>
                    <option value="soda-limon-menta.png">Soda Limón Menta</option>
                </select>
            </div>
            <div class="order-form-group">
                <label class="order-label">O subir imagen personalizada (JPG/PNG/WEBP, máx 2MB):</label>
                <input type="file" name="imagen_archivo" accept="image/png,image/jpeg,image/webp" class="order-select">
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel js-close-cat-modal">Cancelar</button>
                <button type="submit" class="btn-submit-order">Crear Producto</button>
            </div>
        </form>
    </div>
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

