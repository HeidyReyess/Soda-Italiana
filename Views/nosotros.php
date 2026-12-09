<?php
/**
 * Fancy Italian Soda - Página Pública "Nosotros" (Vista)
 * Variables inyectadas por HomeController: $base_url, $base_path, $usuario_logueado, $contacto
 */
$usuario_logueado = $usuario_logueado ?? ($_SESSION['usuario'] ?? null);
$contacto = $contacto ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars(obtenerCsrfToken()) ?>">
    <meta name="user-logged" content="<?= $usuario_logueado ? '1' : '0' ?>">
    <title>Nosotros - Fancy Italian Soda</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700;800&family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">

    <!-- Modular CSS Stylesheets con Busteo de Caché asset() -->
    <link rel="stylesheet" href="<?= asset($base_path . 'css/variables.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/navbar.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/categories.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/landing.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/nosotros.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/responsive.css') ?>">

    <!-- Scripts con Busteo de Caché asset() -->
    <script src="<?= asset($base_path . 'js/main.js') ?>" defer></script>
</head>
<body style="background-color: var(--color-pink-bg);">

    <!-- ══════════ 1. NAVBAR SUPERIOR (Misma barra del inicio, "Nosotros" activo) ══════════ -->
    <nav class="main-nav">
        <a href="<?= $base_url ?>/" class="nav-logo" title="Fancy Italian Soda">
            <div class="logo-icon-svg">
                <img class="brand-logo-img" src="<?= $base_url ?>/Public/img/diseno/logo-vaso.png" alt="">
            </div>
            <div class="logo-text">
                <span class="brand-name">Fancy Italian <span class="brand-soda">Soda</span></span>
            </div>
        </a>

        <!-- Botón Hamburguesa para Móvil -->
        <button class="btn-nav-hamburger" type="button" aria-label="Abrir menú de navegación">
            <svg viewBox="0 0 24 24"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>

        <!-- Menú de Enlaces de Navegación -->
        <ul class="nav-links">
            <li><a href="<?= $base_url ?>/">Inicio</a></li>
            <li><a href="<?= $base_url ?>/#categorias">Categorías</a></li>
            <li><a href="<?= $base_url ?>/#productos">Productos</a></li>
            <li><a href="<?= $base_url ?>/nosotros" class="nav-item-active">Nosotros</a></li>
            <li><a href="<?= $base_url ?>/#contacto">Contacto</a></li>
        </ul>

        <!-- Buscador en Forma de Píldora con Lupa -->
        <form class="nav-search-form" action="<?= $base_url ?>/catalogo" method="GET">
            <svg class="nav-search-icon" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <input class="nav-search-input" type="text" name="q" placeholder="Buscar productos..." autocomplete="off">
        </form>

        <!-- Botones de Acción / Sesión -->
        <div class="nav-actions">
            <?php if ($usuario_logueado): ?>
                <a href="<?= $base_url ?>/dashboard" class="btn-nav-register" title="Ir a Mi Panel">
                    <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                    <span><?= htmlspecialchars(explode(' ', $usuario_logueado['nombre'])[0]) ?></span>
                </a>
                <a href="<?= $base_url ?>/logout" class="btn-nav-login" title="Cerrar Sesión">
                    <span>Salir</span>
                </a>
            <?php else: ?>
                <a href="<?= $base_url ?>/login" class="btn-nav-login">
                    <svg viewBox="0 0 24 24">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span>Iniciar Sesión</span>
                </a>

                <a href="<?= $base_url ?>/register" class="btn-nav-register">
                    <svg viewBox="0 0 24 24">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <line x1="19" y1="8" x2="19" y2="14"></line>
                        <line x1="22" y1="11" x2="16" y2="11"></line>
                    </svg>
                    <span>Crear Cuenta</span>
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <main>
    <?php
    $nos_en_inicio = false;
    require __DIR__ . '/partials/nosotros_secciones.php';
    ?>
    </main>

    <!-- ══════════ 5. PIE DE PÁGINA COMPARTIDO ══════════ -->
    <?php
    $footer_is_home = false;
    require __DIR__ . '/partials/footer.php';
    ?>

</body>
</html>
