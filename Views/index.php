<?php
/**
 * Fancy Italian Soda - Tienda Pública & Landing Page (Index) - Vista
 * Variables inyectadas por HomeController:
 * $base_url, $base_path, $usuario_logueado, $usuario_id,
 * $categorias_bd, $prods_mostrar, $descripciones_mockup, $contacto, $ids_favoritos
 */

$usuario_logueado = $usuario_logueado ?? ($_SESSION['usuario'] ?? null);
$usuario_id = $usuario_id ?? (int)($usuario_logueado['id'] ?? 0);
$categorias_bd = $categorias_bd ?? [];
$prods_mostrar = $prods_mostrar ?? [];
$descripciones_mockup = $descripciones_mockup ?? [
    1 => 'Refrescante y dulce, con el auténtico sabor de la fresa.',
    2 => 'Un toque frutal y refrescante de mora azul.',
    3 => 'Exótica, cítrica y llena de frescura.',
    4 => 'Ligera, refrescante y con un sabor único.'
];
$contacto = $contacto ?? [];
$ids_favoritos = $ids_favoritos ?? [];

// Helper para resolver imagen segura (sin enlaces rotos)
if (!function_exists('resolverImagenSoda')) {
    function resolverImagenSoda($prod, $basePath) {
        $prodId = is_array($prod) ? (int)($prod['id'] ?? 0) : (int)$prod;
        $nombre = is_array($prod) ? ($prod['nombre'] ?? '') : '';
        $mapaDiseno = [
            1 => 'prod-fresa.png',
            2 => 'prod-mora.png',
            3 => 'prod-maracuya.png',
            4 => 'prod-manzana.png'
        ];
        if (isset($mapaDiseno[$prodId]) && file_exists(__DIR__ . '/../../Public/img/diseno/' . $mapaDiseno[$prodId])) {
            return $basePath . 'img/diseno/' . $mapaDiseno[$prodId];
        }
        $nombreLower = mb_strtolower($nombre);
        if (strpos($nombreLower, 'fresa') !== false) return $basePath . 'img/diseno/prod-fresa.png';
        if (strpos($nombreLower, 'mora') !== false) return $basePath . 'img/diseno/prod-mora.png';
        if (strpos($nombreLower, 'maracuya') !== false || strpos($nombreLower, 'maracuyá') !== false) return $basePath . 'img/diseno/prod-maracuya.png';
        if (strpos($nombreLower, 'manzana') !== false) return $basePath . 'img/diseno/prod-manzana.png';

        return $basePath . 'img/diseno/prod-fresa.png';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars(obtenerCsrfToken()) ?>">
    <meta name="user-logged" content="<?= $usuario_logueado ? '1' : '0' ?>">
    <title>Fancy Italian Soda - Refrescantes y Únicas</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700;800&family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">

    <!-- Modular CSS Stylesheets con Busteo de Caché asset() -->
    <link rel="stylesheet" href="<?= asset($base_path . 'css/variables.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/navbar.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/hero.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/categories.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/products.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/landing.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/nosotros.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/modal.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/responsive.css') ?>">

    <!-- Scripts con Busteo de Caché asset() -->
    <script src="<?= asset($base_path . 'js/main.js') ?>" defer></script>
    <script src="<?= asset($base_path . 'js/nav-scrollspy.js') ?>" defer></script>
</head>
<body style="background-color: var(--color-pink-bg);">

    <!-- ══════════ 1. NAVBAR SUPERIOR ══════════ -->
    <nav class="main-nav">
        <!-- Logo con Vaso y Bandera Italiana Oficial -->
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
            <li><a href="<?= $base_url ?>/" class="nav-item-active">Inicio</a></li>
            <li><a href="#categorias">Categorías</a></li>
            <li><a href="#productos">Productos</a></li>
            <li><a href="<?= $base_url ?>/nosotros">Nosotros</a></li>
            <li><a href="#contacto">Contacto</a></li>
        </ul>
        <script>
            // Si se llega con "#seccion" (p. ej. desde Nosotros a "/#productos"), marcar esa
            // sección antes de que se dibuje la página, para que no aparezca "Inicio" un momento
            (function () {
                var id = location.hash.slice(1);
                var links = document.querySelectorAll('.nav-links a');
                var destino = null;
                for (var i = 0; i < links.length; i++) {
                    var href = links[i].getAttribute('href') || '';
                    if (id && (href === '#' + id || href.slice(-(id.length + 1)) === '/' + id)) destino = links[i];
                }
                if (!destino) return;
                for (var j = 0; j < links.length; j++) links[j].classList.toggle('nav-item-active', links[j] === destino);
            })();
        </script>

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
                <!-- Iniciar Sesión (Píldora con Contorno) -->
                <a href="<?= $base_url ?>/login" class="btn-nav-login">
                    <svg viewBox="0 0 24 24">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span>Iniciar Sesión</span>
                </a>

                <!-- Crear Cuenta (Píldora Rellena Burdeos) -->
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

    <!-- ══════════ 2. HERO SECTION ══════════ -->
    <header class="hero-section">
        <!-- Hojas verdes frescas en los bordes sin tapar texto -->
        <img class="hero-leaf-left" src="<?= asset($base_path . 'img/diseno/hoja-izq.png') ?>" alt="Frescura natural">
        <img class="hero-leaf-right" src="<?= asset($base_path . 'img/diseno/hoja-der.png') ?>" alt="Frescura natural">

        <div class="hero-content">
            <!-- Tagline con Líneas -->
            <div class="hero-tagline-wrap">
                <span class="hero-tagline-line"></span>
                <span class="hero-tagline-text">Refrescantes y Únicas</span>
                <span class="hero-tagline-line"></span>
            </div>

            <!-- Título Grande en Playfair Itálica + Hoja Dorada (en una sola línea) -->
            <h1 class="hero-title">
                Fancy Italian <span class="hero-title-soda">Soda</span>
                <svg class="hero-title-leaf-svg" viewBox="0 0 24 24">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                </svg>
            </h1>

            <p class="hero-subtitle">
                Bebidas frutales, burbujeantes y personalizables<br>para todos los gustos.
            </p>

            <!-- 3 Beneficios con Íconos en Línea y Divisores Verticales -->
            <div class="hero-features-row">
                <div class="hero-feature-item">
                    <svg class="hero-feature-icon-svg" viewBox="0 0 24 24">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                    </svg>
                    <span>Ingredientes<br>Naturales</span>
                </div>
                <div class="hero-feature-divider"></div>
                <div class="hero-feature-item">
                    <svg class="hero-feature-icon-svg" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="8"></circle>
                        <circle cx="9" cy="9" r="2" fill="currentColor"></circle>
                        <circle cx="15" cy="15" r="1.5" fill="currentColor"></circle>
                    </svg>
                    <span>Refrescantes<br>y Ligeras</span>
                </div>
                <div class="hero-feature-divider"></div>
                <div class="hero-feature-item">
                    <svg class="hero-feature-icon-svg" viewBox="0 0 24 24">
                        <path d="M6 9 L7.5 20 C7.7 21.1 8.6 22 9.8 22 L14.2 22 C15.4 22 16.3 21.1 16.5 20 L18 9"></path>
                        <path d="M5 9 C5 5.5 8.1 4 12 4 C15.9 4 19 5.5 19 9 Z"></path>
                        <line x1="12" y1="4" x2="14" y2="1"></line>
                    </svg>
                    <span>Personaliza<br>tu Soda</span>
                </div>
            </div>

            <!-- Botón "Explorar Productos →" -->
            <a href="#productos" class="btn-hero-explore">
                <svg viewBox="0 0 24 24">
                    <circle cx="8" cy="21" r="1.5"></circle>
                    <circle cx="19" cy="21" r="1.5"></circle>
                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                </svg>
                <span>Explorar Productos</span>
                <span class="explore-arrow">→</span>
            </a>
        </div>

        <!-- Columna Derecha con las 3 Sodas (hero-sodas.png fundido con fondo) -->
        <div class="hero-image-wrap">
            <svg class="hero-drinks-sparks-left" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#7a1238" stroke-width="2.5" stroke-linecap="round" style="position: absolute; top: 12px; left: 110px; z-index: 6;">
                <line x1="12" y1="3" x2="12" y2="7"></line>
                <line x1="5" y1="7" x2="8" y2="10"></line>
                <line x1="19" y1="7" x2="16" y2="10"></line>
            </svg>
            <svg class="hero-drinks-sparks-right" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#7a1238" stroke-width="2.5" stroke-linecap="round" style="position: absolute; top: 35px; right: 65px; z-index: 6;">
                <line x1="12" y1="3" x2="12" y2="7"></line>
                <line x1="5" y1="7" x2="8" y2="10"></line>
                <line x1="19" y1="7" x2="16" y2="10"></line>
            </svg>
            <img class="hero-drinks-img" src="<?= asset($base_path . 'img/diseno/hero-sodas.png') ?>" alt="Sodas Italianas con frutas frescas, menta y hielo">
        </div>

        <!-- Onda Divisoria Inferior: Delgada, solo línea dorada a la izquierda y franja burdeos fina (~30px) subiendo hacia la derecha -->
        <svg class="hero-waves-divider-svg" viewBox="0 0 1440 66" fill="none" preserveAspectRatio="none">
            <defs>
                <linearGradient id="heroGoldRibbon" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#e3c575" />
                    <stop offset="45%" stop-color="#d2ad56" />
                    <stop offset="80%" stop-color="#c9a14a" />
                    <stop offset="100%" stop-color="#b58931" />
                </linearGradient>
                <linearGradient id="heroBurgundyWave" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#7a1238" stop-opacity="0" />
                    <stop offset="35%" stop-color="#7a1238" stop-opacity="0" />
                    <stop offset="49%" stop-color="#7a1238" stop-opacity="0.9" />
                    <stop offset="76%" stop-color="#7a1238" stop-opacity="1" />
                    <stop offset="100%" stop-color="#5d0b29" stop-opacity="1" />
                </linearGradient>
            </defs>
            <!-- Relleno inferior del color de Categorías (#fbe9f0) -->
            <path d="M0 41 C 190 48, 360 36, 560 37 C 760 38, 920 49, 1140 46 C 1275 44, 1368 29, 1440 16 L 1440 66 L 0 66 Z" fill="#fbe9f0" />
            <!-- Franja burdeos delgada (nace hacia la mitad y llega a ~30px en el borde derecho) -->
            <path d="M490 37 C 710 38, 910 49, 1140 46 C 1275 44, 1368 29, 1440 16 L 1440 46 C 1365 53, 1265 62, 1130 62 C 920 63, 725 48, 490 38 Z" fill="url(#heroBurgundyWave)" />
            <!-- Cinta dorada fina superior a todo lo ancho -->
            <path d="M0 39 C 190 46, 360 34, 560 35 C 760 36, 920 47, 1140 44 C 1275 42, 1368 27, 1440 14 L 1440 18.5 C 1368 31.5, 1275 46.5, 1140 48.5 C 920 51.5, 760 40.5, 560 39.5 C 360 38.5, 190 50.5, 0 43.5 Z" fill="url(#heroGoldRibbon)" />
        </svg>
    </header>

    <!-- ══════════ 3. SECCIÓN CATEGORÍAS (5 TARJETAS PASTEL) ══════════ -->
    <section class="categories-section" id="categorias">
        <div class="section-header">
            <h2 class="section-title">
                <span class="section-icon-svg">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                        <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                        <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                    </svg>
                </span>
                Categorías
            </h2>
            <a href="<?= $base_url ?>/catalogo" class="section-link">Ver todas →</a>
        </div>

        <div class="categories-grid">
            <!-- 1. Clásicas (Rosa Pastel) -->
            <a href="<?= $base_url ?>/catalogo?categoria=clasicas" class="category-card cat-card-clasicas">
                <div class="category-circle-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M8 8 L22 8 L19 21 L11 21 Z"></path>
                        <path d="M18 4 L16 8"></path>
                        <circle cx="15" cy="13" r="1.5"></circle>
                    </svg>
                </div>
                <span class="category-name">Fancy Italian Soda<br>Clásicas</span>
            </a>

            <!-- 2. Frutales (Verde Pastel) -->
            <a href="<?= $base_url ?>/catalogo?categoria=frutales" class="category-card cat-card-frutales">
                <div class="category-circle-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 21 C7 17 5 12 5 8.5 C5 6 7 4.5 9 5 C10 5.2 11.2 6.5 12 7 C12.8 6.5 14 5.2 15 5 C17 4.5 19 6 19 8.5 C19 12 17 17 12 21 Z"/>
                        <circle cx="10" cy="11" r="0.7" fill="currentColor"/>
                        <circle cx="14" cy="11" r="0.7" fill="currentColor"/>
                        <circle cx="12" cy="15" r="0.7" fill="currentColor"/>
                    </svg>
                </div>
                <span class="category-name">Fancy Italian Soda<br>Frutales</span>
            </a>

            <!-- 3. Tropicales (Amarillo Pastel) -->
            <a href="<?= $base_url ?>/catalogo?categoria=tropicales" class="category-card cat-card-tropicales">
                <div class="category-circle-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M13 8c0-2.76-2.24-5-5-5-1.07 0-2.07.34-2.88.92L12 12"></path>
                        <path d="M13 8c0-2.76 2.24-5 5-5 1.07 0 2.07.34 2.88.92L14 12"></path>
                        <path d="M12 12v10"></path>
                        <path d="M9 22h6"></path>
                    </svg>
                </div>
                <span class="category-name">Fancy Italian Soda<br>Tropicales</span>
            </a>

            <!-- 4. Especiales (Lila Pastel) -->
            <a href="<?= $base_url ?>/catalogo?categoria=especiales" class="category-card cat-card-especiales">
                <div class="category-circle-icon">
                    <svg viewBox="0 0 24 24">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                    </svg>
                </div>
                <span class="category-name">Fancy Italian Soda<br>Especiales</span>
            </a>

            <!-- 5. Personaliza tu Soda (Durazno Pastel -> pedidos.php) -->
            <a href="<?= $base_url ?>/pedidos" class="category-card cat-card-personaliza">
                <div class="category-circle-icon">
                    <svg viewBox="0 0 24 24">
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
                </div>
                <span class="category-name">Personaliza<br>tu Soda</span>
            </a>
        </div>
    </section>

    <!-- ══════════ 4. PRODUCTOS DESTACADOS (TARJETAS HORIZONTALES) ══════════ -->
    <section class="products-section" id="productos">
        <div class="section-header">
            <h2 class="section-title">
                <span class="section-icon-svg">
                    <svg viewBox="0 0 24 24">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                    </svg>
                </span>
                Productos Destacados
            </h2>
            <a href="<?= $base_url ?>/catalogo" class="section-link">Ver todos los productos →</a>
        </div>

        <div class="products-grid">
            <?php 
            foreach ($prods_mostrar as $prod): 
                $img_src = resolverImagenSoda($prod, $base_path);
                $es_fav = in_array((int)$prod['id'], $ids_favoritos);
                $descripcion_corta = $descripciones_mockup[(int)$prod['id']] ?? (!empty($prod['descripcion']) ? $prod['descripcion'] : 'Refrescante, frutal y burbujeante.');
                $sabor_solo = trim(preg_replace('/^Soda\s+Italiana\s+/i', '', $prod['nombre']));
                if (empty($sabor_solo)) $sabor_solo = $prod['nombre'];
            ?>
            <article class="product-card" 
                     data-id="<?= $prod['id'] ?>" 
                     data-nombre="<?= htmlspecialchars($prod['nombre']) ?>" 
                     data-precio="<?= $prod['precio'] ?>" 
                     data-stock="<?= $prod['stock'] ?>">
                
                <!-- Corazón Favorito en Esquina Superior Derecha -->
                <button type="button" 
                        class="btn-card-fav <?= $es_fav ? 'is-favorite' : '' ?>" 
                        data-id="<?= $prod['id'] ?>" 
                        data-nombre="<?= htmlspecialchars($prod['nombre']) ?>"
                        aria-label="<?= $es_fav ? 'Quitar de favoritos' : 'Agregar a favoritos' ?>"
                        title="<?= $es_fav ? 'Quitar de favoritos' : 'Guardar en favoritos' ?>">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"></path>
                    </svg>
                </button>

                <!-- Miniatura de la Soda (Izquierda) -->
                <div class="product-thumb-wrap">
                    <img class="product-thumb" src="<?= asset($img_src) ?>" alt="<?= htmlspecialchars($prod['nombre']) ?>" loading="lazy">
                </div>

                <!-- Detalles (Derecha) -->
                <div class="product-details">
                    <div>
                        <h3 class="product-name">
                            <span class="prod-brand">Soda Italiana</span>
                            <span class="prod-flavor"><?= htmlspecialchars($sabor_solo, ENT_QUOTES, 'UTF-8') ?></span>
                        </h3>
                        <p class="product-desc"><?= htmlspecialchars($descripcion_corta) ?></p>
                    </div>

                    <div class="product-bottom-row">
                        <!-- Precio en Píldora Rosada -->
                        <span class="product-price-pill"><?= $prod['precio_formateado'] ?></span>

                        <!-- Botón de Carrito Burdeos -->
                        <?php if ($prod['stock'] > 0): ?>
                        <button class="btn-add-cart" 
                                type="button"
                                data-id="<?= $prod['id'] ?>" 
                                data-nombre="<?= htmlspecialchars($prod['nombre']) ?>" 
                                data-precio="<?= $prod['precio'] ?>" 
                                data-stock="<?= $prod['stock'] ?>" 
                                aria-label="Agregar al carrito" 
                                title="Pedir esta soda">
                            <svg viewBox="0 0 24 24">
                                <circle cx="8" cy="21" r="1.5"></circle>
                                <circle cx="19" cy="21" r="1.5"></circle>
                                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                            </svg>
                        </button>
                        <?php else: ?>
                        <span style="font-size: 11px; color: #dc2626; font-weight: 700;">Agotado</span>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ══════════ 5. SECCIÓN NOSOTROS ══════════ -->
    <?php
    // Misma sección que la página Nosotros (archivo compartido), con el texto técnico de ingredientes del inicio
    $nos_en_inicio = true;
    $nos_ingredientes_texto = 'Jarabes elaborados por reducción de pulpa de fruta natural, sin colorantes ni saborizantes artificiales.';
    require __DIR__ . '/partials/nosotros_secciones.php';
    ?>

    <!-- ══════════ 6. SECCIÓN CONTACTO ══════════ -->
    <section class="contact-section" id="contacto">
        <!-- Ondas rosadas suaves y hojas verdes decorativas en las esquinas superiores -->
        <svg class="contact-bg-waves-svg" viewBox="0 0 1440 240" fill="none" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 78 C 340 16, 680 132, 1040 62 C 1220 26, 1340 44, 1440 64 L 1440 240 L 0 240 Z" fill="#f7dae6" fill-opacity="0.45" />
            <path d="M0 148 C 420 92, 860 198, 1440 118 L 1440 240 L 0 240 Z" fill="#f5d1e0" fill-opacity="0.32" />
        </svg>
        <img class="contact-leaf-left" src="<?= asset($base_path . 'img/diseno/hoja-completa.png') ?>" alt="" aria-hidden="true">
        <img class="contact-leaf-right" src="<?= asset($base_path . 'img/diseno/hoja-completa.png') ?>" alt="" aria-hidden="true">

        <div class="contact-inner">
            <!-- Título grande con sobre burdeos + Contacto + hojita dorada + subrayado curvo burdeos -->
            <div class="contact-section-header">
                <h2 class="contact-main-title">
                    <span class="contact-title-envelope" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <rect width="20" height="16" x="2" y="4" rx="3"></rect>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                        </svg>
                    </span>
                    <span class="contact-title-word">
                        Contacto
                        <svg class="contact-title-underline" viewBox="0 0 220 18" fill="none" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M4 13 C 58 3, 152 3, 216 11" stroke="#7a1238" stroke-width="4" stroke-linecap="round" />
                        </svg>
                    </span>
                    <svg class="contact-title-leaf" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                    </svg>
                </h2>
            </div>

            <div class="contact-grid">
                <!-- Columna Izquierda: Información de contacto, soda de fresa y redes -->
                <div class="contact-info-card">
                    <div class="contact-info-top">
                        <div class="contact-info-head-row">
                            <h3 class="contact-info-title">
                                Hablemos de tu <span class="contact-italic">próxima soda</span>
                            </h3>
                            <svg class="contact-title-sparks" viewBox="0 0 38 38" fill="none" stroke="#7a1238" stroke-width="2.6" stroke-linecap="round" aria-hidden="true">
                                <line x1="12" y1="15" x2="18" y2="5"></line>
                                <line x1="18" y1="21" x2="31" y2="14"></line>
                                <line x1="20" y1="28" x2="32" y2="29"></line>
                            </svg>
                        </div>
                        <p class="contact-info-subtitle">
                            ¿Tienes preguntas sobre sabores, pedidos para eventos o domicilios? Escríbenos o contáctanos directamente por WhatsApp.
                        </p>

                        <div class="contact-info-body">
                            <ul class="contact-details-list">
                                <li class="contact-detail-item">
                                    <span class="contact-icon-badge" aria-hidden="true">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                            <circle cx="12" cy="10" r="3"></circle>
                                        </svg>
                                    </span>
                                    <div class="contact-detail-text">
                                        <span class="contact-detail-label">Dirección</span>
                                        <span class="contact-detail-value"><?= htmlspecialchars($contacto['direccion'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </li>

                                <li class="contact-detail-item">
                                    <span class="contact-icon-badge" aria-hidden="true">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                        </svg>
                                    </span>
                                    <div class="contact-detail-text">
                                        <span class="contact-detail-label">Teléfono / WhatsApp</span>
                                        <a class="contact-detail-value" href="<?= htmlspecialchars($contacto['whatsapp_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
                                            <?= htmlspecialchars($contacto['telefono'], ENT_QUOTES, 'UTF-8') ?> (WhatsApp)
                                        </a>
                                    </div>
                                </li>

                                <li class="contact-detail-item">
                                    <span class="contact-icon-badge" aria-hidden="true">
                                        <svg viewBox="0 0 24 24">
                                            <rect width="20" height="16" x="2" y="4" rx="3"></rect>
                                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                        </svg>
                                    </span>
                                    <div class="contact-detail-text">
                                        <span class="contact-detail-label">Correo electrónico</span>
                                        <a class="contact-detail-value" href="mailto:<?= htmlspecialchars($contacto['correo'], ENT_QUOTES, 'UTF-8') ?>">
                                            <?= htmlspecialchars($contacto['correo'], ENT_QUOTES, 'UTF-8') ?>
                                        </a>
                                    </div>
                                </li>

                                <li class="contact-detail-item">
                                    <span class="contact-icon-badge" aria-hidden="true">
                                        <svg viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <polyline points="12 6 12 12 16 14"></polyline>
                                        </svg>
                                    </span>
                                    <div class="contact-detail-text">
                                        <span class="contact-detail-label">Horario de atención</span>
                                        <span class="contact-detail-value"><?= htmlspecialchars($contacto['horario'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </li>
                            </ul>

                            <!-- Soda de fresa sobre mancha rosada orgánica con rayitas burdeos -->
                            <div class="contact-soda-visual" aria-hidden="true">
                                <svg class="contact-soda-blob" viewBox="0 0 280 280" fill="none">
                                    <defs>
                                        <radialGradient id="contactBlobGrad" cx="50%" cy="48%" r="54%">
                                            <stop offset="0%" stop-color="#f8bfd8" stop-opacity="0.82" />
                                            <stop offset="70%" stop-color="#f4d0e2" stop-opacity="0.58" />
                                            <stop offset="100%" stop-color="#fce5ef" stop-opacity="0.2" />
                                        </radialGradient>
                                    </defs>
                                    <path d="M138 18 C196 12, 250 48, 264 106 C278 164, 256 232, 200 256 C144 280, 66 266, 30 218 C-6 170, 2 98, 44 54 C76 22, 102 22, 138 18 Z" fill="url(#contactBlobGrad)" />
                                </svg>
                                <svg class="contact-soda-sparks" viewBox="0 0 34 34" fill="none" stroke="#7a1238" stroke-width="2.4" stroke-linecap="round">
                                    <line x1="8" y1="11" x2="15" y2="5"></line>
                                    <line x1="12" y1="18" x2="25" y2="14"></line>
                                    <line x1="13" y1="25" x2="23" y2="27"></line>
                                </svg>
                                <img class="contact-soda-img" src="<?= asset($base_path . 'img/diseno/contacto-fresa.png') ?>" alt="">
                            </div>
                        </div>
                    </div>

                    <div class="contact-socials-wrap">
                        <span class="contact-socials-label">Síguenos en redes</span>
                        <div class="contact-social-links">
                            <a class="contact-social-pill" href="<?= htmlspecialchars($contacto['instagram'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram de Fancy Italian Soda">
                                <svg viewBox="0 0 24 24">
                                    <rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect>
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                </svg>
                                <span>Instagram</span>
                            </a>
                            <a class="contact-social-pill" href="<?= htmlspecialchars($contacto['facebook'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook de Fancy Italian Soda">
                                <svg viewBox="0 0 24 24">
                                    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                                </svg>
                                <span>Facebook</span>
                            </a>
                            <a class="contact-social-pill" href="<?= htmlspecialchars($contacto['tiktok'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="TikTok de Fancy Italian Soda">
                                <svg viewBox="0 0 24 24">
                                    <path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path>
                                </svg>
                                <span>TikTok</span>
                            </a>
                        </div>
                    </div>

                    <!-- Onda burdeos con línea dorada interior en la base -->
                    <svg class="contact-card-wave" viewBox="0 0 600 38" fill="none" preserveAspectRatio="none" aria-hidden="true">
                        <defs>
                            <linearGradient id="contactWaveGoldL" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#dfbe6c" stop-opacity="0.45" />
                                <stop offset="55%" stop-color="#c9a14a" />
                                <stop offset="100%" stop-color="#a8812f" />
                            </linearGradient>
                            <linearGradient id="contactWaveBurgL" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#7a1238" stop-opacity="0.22" />
                                <stop offset="40%" stop-color="#7a1238" />
                                <stop offset="100%" stop-color="#580a26" />
                            </linearGradient>
                        </defs>
                        <path d="M0 30 C 180 32, 390 22, 600 6 L 600 38 L 0 38 Z" fill="url(#contactWaveBurgL)" />
                        <path d="M0 28 C 180 30, 390 20, 600 4 L 600 8 C 390 24, 180 33, 0 31 Z" fill="url(#contactWaveGoldL)" />
                    </svg>
                </div>

                <!-- Columna Derecha: Formulario en Tarjeta Blanca Redondeada -->
                <div class="contact-form-card">
                    <!-- Avión de papel burdeos con estela punteada dorada en rizo -->
                    <svg class="contact-plane-svg" viewBox="0 0 132 76" fill="none" aria-hidden="true">
                        <path d="M8 62 C 30 68, 48 56, 44 42 C 41 31, 27 32, 29 44 C 31 55, 58 52, 78 38" stroke="#c9a14a" stroke-width="2.2" stroke-linecap="round" stroke-dasharray="4 5" />
                        <path d="M77 27 L 122 10 L 106 49 L 94 37 L 85 45 L 86 33 L 77 27 Z" fill="#7a1238" />
                        <path d="M122 10 L 86 33 L 94 37" stroke="#fbe9f0" stroke-width="1.6" stroke-linejoin="round" />
                    </svg>

                    <div class="contact-form-head">
                        <h3 class="contact-form-title">Envíanos un <span class="contact-italic">Mensaje</span></h3>
                        <p class="contact-form-subtitle">Completa el formulario y te responderemos muy pronto.</p>
                    </div>

                    <div class="contact-feedback" id="contactoFeedback" role="alert" aria-live="polite"></div>

                    <form class="contact-form" id="formContacto" method="POST" action="<?= ($base_url ?: '') ?>/Controllers/ContactoController.php?action=enviar">
                        <div class="contact-form-row">
                            <div class="contact-input-group">
                                <svg class="contact-input-icon" viewBox="0 0 24 24">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <input class="contact-input" type="text" name="nombre" id="contactoNombre" placeholder="Tu nombre completo *" required maxlength="120" autocomplete="name">
                            </div>

                            <div class="contact-input-group">
                                <svg class="contact-input-icon" viewBox="0 0 24 24">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                </svg>
                                <input class="contact-input" type="tel" name="telefono" id="contactoTelefono" placeholder="Teléfono / WhatsApp (opcional)" maxlength="30" autocomplete="tel">
                            </div>
                        </div>

                        <div class="contact-input-group">
                            <svg class="contact-input-icon" viewBox="0 0 24 24">
                                <rect width="20" height="16" x="2" y="4" rx="3"></rect>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                            </svg>
                            <input class="contact-input" type="email" name="email" id="contactoEmail" placeholder="Correo electrónico *" required maxlength="150" autocomplete="email">
                        </div>

                        <div class="contact-input-group is-textarea">
                            <svg class="contact-input-icon" viewBox="0 0 24 24">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            </svg>
                            <textarea class="contact-textarea" name="mensaje" id="contactoMensaje" placeholder="Escribe tu mensaje, consulta o pedido especial... *" required maxlength="1000"></textarea>
                        </div>
                        <div class="contact-char-counter"><span id="contactoCharCount">0</span> / 1000 caracteres</div>

                        <button class="btn-contact-submit" id="btnEnviarContacto" type="submit">
                            <span>Enviar mensaje</span>
                            <span>→</span>
                        </button>
                    </form>

                    <!-- Onda burdeos con línea dorada interior en la base -->
                    <svg class="contact-card-wave" viewBox="0 0 600 38" fill="none" preserveAspectRatio="none" aria-hidden="true">
                        <defs>
                            <linearGradient id="contactWaveGoldR" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#dfbe6c" stop-opacity="0.45" />
                                <stop offset="55%" stop-color="#c9a14a" />
                                <stop offset="100%" stop-color="#a8812f" />
                            </linearGradient>
                            <linearGradient id="contactWaveBurgR" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#7a1238" stop-opacity="0.22" />
                                <stop offset="40%" stop-color="#7a1238" />
                                <stop offset="100%" stop-color="#580a26" />
                            </linearGradient>
                        </defs>
                        <path d="M0 30 C 180 32, 390 22, 600 6 L 600 38 L 0 38 Z" fill="url(#contactWaveBurgR)" />
                        <path d="M0 28 C 180 30, 390 20, 600 4 L 600 8 C 390 24, 180 33, 0 31 Z" fill="url(#contactWaveGoldR)" />
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════ MODAL: PEDIDO RÁPIDO DESDE INICIO ══════════ -->
    <div class="modal-backdrop" id="newOrderModal" role="dialog" aria-modal="true" aria-labelledby="modalOrderTitle">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="modal-title" id="modalOrderTitle">
                    <span>🥤</span> Confirmar Pedido de Sodas
                </h3>
                <button class="modal-close-btn js-close-modal" aria-label="Cerrar">&times;</button>
            </div>

            <form id="formNewOrder" onsubmit="return false;">
                <div class="order-form-group">
                    <label class="order-label">Selecciona Sodas y Cantidades:</label>
                    <div class="order-sodas-selector">
                        <?php foreach ($prods_mostrar as $prod): ?>
                        <div class="soda-select-item" data-id="<?= $prod['id'] ?>" data-precio="<?= $prod['precio'] ?>" data-stock="<?= $prod['stock'] ?>">
                            <div>
                                <span class="soda-item-title"><?= htmlspecialchars($prod['nombre']) ?></span>
                                <span style="display:block; font-size:11px; color:#734853;"><?= $prod['precio_formateado'] ?> | Stock: <b class="item-stock-limit"><?= $prod['stock'] ?></b></span>
                            </div>
                            <div class="soda-item-qty">
                                <button type="button" class="qty-btn qty-minus">-</button>
                                <span class="qty-value">0</span>
                                <button type="button" class="qty-btn qty-plus">+</button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="order-form-group">
                    <label class="order-label" for="selectPayment">Método de Pago:</label>
                    <select class="order-select" id="selectPayment">
                        <option value="Efectivo">Efectivo</option>
                        <option value="Nequi">Nequi</option>
                        <option value="Daviplata">Daviplata</option>
                        <option value="Tarjeta">Tarjeta Débito / Crédito</option>
                        <option value="Transferencia">Transferencia Bancaria</option>
                    </select>
                </div>

                <div class="order-summary-box">
                    <span class="order-total-label">Total del Pedido:</span>
                    <span class="order-total-price">$ 0</span>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn-cancel js-close-modal">Cancelar</button>
                    <button type="submit" class="btn-submit-order">Confirmar Pedido ✓</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ══════════ 7. PIE DE PÁGINA COMPARTIDO ══════════ -->
    <?php
    $footer_is_home = true;
    require __DIR__ . '/partials/footer.php';
    ?>

</body>
</html>
