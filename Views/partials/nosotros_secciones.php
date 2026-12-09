<?php
/**
 * Fancy Italian Soda - Secciones de "Nosotros" compartidas (página nosotros.php y sección del inicio).
 * Variables opcionales antes de incluir:
 *   $nos_en_inicio (bool)        -> true en index.php (usa <section id="nosotros"> y <h2>, agrega enlace "Conoce más")
 *   $nos_ingredientes_texto      -> texto de la tarjeta "Ingredientes naturales"
 * Requiere $base_path y $base_url.
 */
$nos_en_inicio = $nos_en_inicio ?? false;
$nos_tag_hero = $nos_en_inicio ? 'section' : 'header';
$nos_tag_titulo = $nos_en_inicio ? 'h2' : 'h1';
$nos_ingredientes_texto = $nos_ingredientes_texto ?? 'Jarabes elaborados con fruta real, sin colorantes ni saborizantes artificiales.';
?>
    <!-- ══════════ 2. HERO "NOSOTROS" ══════════ -->
    <<?= $nos_tag_hero ?> class="nosotros-hero<?= $nos_en_inicio ? ' nosotros-hero--inicio' : '' ?>"<?= $nos_en_inicio ? ' id="nosotros"' : '' ?>>
        <img class="hero-leaf-left" src="<?= asset($base_path . 'img/diseno/' . ($nos_en_inicio ? 'hoja-completa.png' : 'hoja-izq.png')) ?>" alt="" aria-hidden="true">
        <img class="hero-leaf-right" src="<?= asset($base_path . 'img/diseno/' . ($nos_en_inicio ? 'hoja-completa.png' : 'hoja-der.png')) ?>" alt="" aria-hidden="true">

        <!-- Columna Izquierda -->
        <div class="nosotros-hero-content">
            <div class="hero-tagline-wrap">
                <span class="hero-tagline-line"></span>
                <span class="hero-tagline-text">Conoce nuestra historia</span>
                <span class="hero-tagline-line"></span>
            </div>

            <<?= $nos_tag_titulo ?> class="nosotros-hero-title">
                Nosotros
                <svg class="hero-title-leaf-svg" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                </svg>
            </<?= $nos_tag_titulo ?>>

            <p class="nosotros-hero-desc">
                En Fancy Italian Soda preparamos bebidas artesanales inspiradas en la tradición italiana, combinando jarabes naturales de fruta fresca, agua finamente gasificada y hielo cristalino.
            </p>
        </div>

        <!-- Columna Derecha: Mancha rosada orgánica + Soda de fresa + Rayitas burdeos -->
        <div class="nosotros-hero-visual">
            <svg class="nosotros-hero-blob" viewBox="0 0 460 390" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <radialGradient id="nosotrosBlobGrad" cx="52%" cy="48%" r="55%">
                        <stop offset="0%" stop-color="#f9c6de" stop-opacity="0.72" />
                        <stop offset="68%" stop-color="#f4b1d1" stop-opacity="0.46" />
                        <stop offset="100%" stop-color="#f1a3c8" stop-opacity="0.22" />
                    </radialGradient>
                </defs>
                <path d="M225 22 C305 14, 392 52, 424 128 C456 204, 434 304, 360 350 C286 396, 152 390, 82 338 C12 286, -6 188, 34 114 C74 40, 145 30, 225 22 Z" fill="url(#nosotrosBlobGrad)" />
            </svg>

            <div class="nosotros-fresa-stage">
                <svg class="nosotros-sparks-right" viewBox="0 0 36 36" fill="none" stroke="#7a1238" stroke-width="2.6" stroke-linecap="round" aria-hidden="true">
                    <line x1="8" y1="11" x2="15" y2="5"></line>
                    <line x1="12" y1="18" x2="25" y2="14"></line>
                    <line x1="13" y1="25" x2="23" y2="27"></line>
                </svg>
                <svg class="nosotros-sparks-left-low" viewBox="0 0 32 32" fill="none" stroke="#7a1238" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
                    <line x1="22" y1="8" x2="13" y2="5"></line>
                    <line x1="20" y1="16" x2="8" y2="16"></line>
                    <line x1="22" y1="24" x2="14" y2="27"></line>
                </svg>
                <img class="nosotros-fresa-img" src="<?= asset($base_path . 'img/diseno/contacto-fresa.png') ?>" alt="Soda artesanal de fresa Fancy Italian Soda con fresas frescas, menta y hielo">
            </div>
        </div>

        <!-- Onda Divisoria Inferior: Burdeos más gruesa (~10px izq → ~45px der) con línea dorada encima, cubriendo la base de la soda -->
        <svg class="nosotros-hero-wave" viewBox="0 0 1440 68" fill="none" preserveAspectRatio="none" aria-hidden="true">
            <defs>
                <linearGradient id="nosotrosGoldRibbon" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#ebd080" />
                    <stop offset="40%" stop-color="#d4b058" />
                    <stop offset="78%" stop-color="#c9a14a" />
                    <stop offset="100%" stop-color="#b58931" />
                </linearGradient>
                <linearGradient id="nosotrosBurgundyWave" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#7a1238" stop-opacity="0.18" />
                    <stop offset="18%" stop-color="#7a1238" stop-opacity="0.88" />
                    <stop offset="55%" stop-color="#7a1238" stop-opacity="1" />
                    <stop offset="100%" stop-color="#580a26" stop-opacity="1" />
                </linearGradient>
            </defs>
            <!-- Relleno inferior del color de la página (#fbe9f0) -->
            <path d="M0 44 C 240 56, 510 53, 790 45 C 1040 37, 1265 25, 1440 19 L 1440 68 L 0 68 Z" fill="#fbe9f0" />
            <!-- Franja burdeos gruesa: ~10px izquierda creciendo suavemente hasta ~45px en la derecha -->
            <path d="M0 44 C 240 56, 510 53, 790 45 C 1040 37, 1265 25, 1440 19 L 1440 64 C 1255 64, 1025 65, 780 64 C 505 64, 240 62, 0 53 Z" fill="url(#nosotrosBurgundyWave)" />
            <!-- Cinta dorada superior a todo lo ancho -->
            <path d="M0 41.5 C 240 53.5, 510 50.5, 790 42.5 C 1040 34.5, 1265 22.5, 1440 16.5 L 1440 21.5 C 1265 27.5, 1040 39.5, 790 47.5 C 510 55.5, 240 58.5, 0 46 Z" fill="url(#nosotrosGoldRibbon)" />
        </svg>
    </<?= $nos_tag_hero ?>>

        <!-- ══════════ 3. ¿POR QUÉ ELEGIR SODA ITALIANA? ══════════ -->
        <section class="nosotros-why-section">
            <div class="nosotros-why-inner">
                <div class="section-header">
                    <h2 class="section-title">
                        <span class="section-icon-svg" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </span>
                        ¿Por qué elegir Fancy Italian Soda?
                    </h2>
                </div>

                <div class="nosotros-values-grid">
                    <!-- 1. Ingredientes naturales (Rosado) -->
                    <article class="value-card val-rose">
                        <span class="value-sparks" aria-hidden="true"></span>
                        <div class="value-circle-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                            </svg>
                        </div>
                        <div class="value-card-body">
                            <h3>Ingredientes naturales</h3>
                            <p><?= htmlspecialchars($nos_ingredientes_texto, ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                    </article>

                    <!-- 2. Hechas al momento (Verde) -->
                    <article class="value-card val-mint">
                        <span class="value-sparks" aria-hidden="true"></span>
                        <div class="value-circle-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"></circle>
                                <polyline points="12 7 12 12 15.5 14"></polyline>
                            </svg>
                        </div>
                        <div class="value-card-body">
                            <h3>Hechas al momento</h3>
                            <p>Burbujeantes y refrescantes, preparadas justo cuando realizas tu pedido.</p>
                        </div>
                    </article>

                    <!-- 3. Personalízala a tu gusto (Amarillo) -->
                    <article class="value-card val-butter">
                        <span class="value-sparks" aria-hidden="true"></span>
                        <div class="value-circle-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                            </svg>
                        </div>
                        <div class="value-card-body">
                            <h3>Personalízala a tu gusto</h3>
                            <p>Elige tu combinación de sabores, perlas explosivas, frutas y nivel de dulzor.</p>
                        </div>
                    </article>

                    <!-- 4. Entrega rápida (Lila) -->
                    <article class="value-card val-lilac">
                        <span class="value-sparks" aria-hidden="true"></span>
                        <div class="value-circle-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <rect x="1" y="3" width="15" height="13" rx="2"></rect>
                                <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                                <circle cx="5.5" cy="18.5" r="2.5"></circle>
                                <circle cx="18.5" cy="18.5" r="2.5"></circle>
                            </svg>
                        </div>
                        <div class="value-card-body">
                            <h3>Entrega rápida</h3>
                            <p>Empaque seguro y térmico para que tu soda llegue fría y perfecta a tu puerta.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- ══════════ 4. NUESTRA ESENCIA ══════════ -->
        <section class="nosotros-essence-section">
            <div class="essence-grid">
                <!-- Izquierda: Tarjeta muy redondeada con las 3 sodas + rayitas burdeos arriba-izquierda -->
                <div class="essence-media-wrap">
                    <svg class="essence-sparks-svg" viewBox="0 0 44 44" fill="none" stroke="#7a1238" stroke-width="2.8" stroke-linecap="round" aria-hidden="true">
                        <line x1="26" y1="16" x2="22" y2="5"></line>
                        <line x1="16" y1="21" x2="6" y2="13"></line>
                        <line x1="14" y1="30" x2="4" y2="29"></line>
                    </svg>
                    <div class="essence-photo-card">
                        <img class="essence-photo-img" src="<?= asset($base_path . 'img/diseno/nosotros-esencia.png') ?>" alt="Tres Sodas Italianas artesanales de fresa, mora azul y maracuyá">
                    </div>
                </div>

                <!-- Derecha: Corazón burdeos de contorno + Título + Texto con barra vertical dorada degradada -->
                <div class="essence-copy">
                    <div class="essence-heading">
                        <span class="essence-heart-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                            </svg>
                        </span>
                        <h2 class="essence-title">Nuestra esencia</h2>
                    </div>

                    <blockquote class="essence-quote-box">
                        <p class="essence-quote-text">
                            Somos una marca que busca refrescar tus momentos con bebidas únicas, coloridas y llenas de sabor, ofreciendo una experiencia artesanal, moderna y 100% personalizable.
                        </p>
                    </blockquote>
                </div>
            </div>

            <!-- Onda dorada decorativa abajo a la derecha (curva dorada que sube) -->
            <svg class="essence-gold-wave-svg" viewBox="0 0 680 96" fill="none" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <linearGradient id="essenceGoldSoft" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#e4c26b" stop-opacity="0" />
                        <stop offset="35%" stop-color="#d7ae4e" stop-opacity="0.72" />
                        <stop offset="100%" stop-color="#c9a14a" stop-opacity="0.95" />
                    </linearGradient>
                    <linearGradient id="essenceGoldRibbon" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#f0d58c" stop-opacity="0" />
                        <stop offset="45%" stop-color="#e3be62" stop-opacity="0.32" />
                        <stop offset="100%" stop-color="#d4aa48" stop-opacity="0.58" />
                    </linearGradient>
                </defs>
                <path d="M0 84 C 190 82, 410 72, 680 18 L 680 42 C 425 84, 210 92, 0 92 Z" fill="url(#essenceGoldRibbon)" />
                <path d="M18 82 C 215 80, 425 68, 680 12" stroke="url(#essenceGoldSoft)" stroke-width="4" stroke-linecap="round" />
            </svg>
        </section>
