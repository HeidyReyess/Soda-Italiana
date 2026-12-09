<?php
/**
 * Fancy Italian Soda - Crear Cuenta (Registro - Vista)
 * Variables inyectadas por AuthController: $base_url, $base_path, $csrf_token
 */
$csrf_token = $csrf_token ?? (function_exists('obtenerCsrfToken') ? obtenerCsrfToken() : '');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
    <title>Fancy Italian Soda - Crear Cuenta</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">

    <!-- Modular CSS Stylesheets con Busteo de Caché asset() -->
    <link rel="stylesheet" href="<?= asset($base_path . 'css/variables.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/auth.css') ?>">

    <!-- Scripts con Busteo de Caché asset() -->
    <script src="<?= asset($base_path . 'js/auth.js') ?>" defer></script>
</head>
<body class="auth-body auth-body-register">

    <!-- Mancha rosada orgánica grande detrás de las sodas -->
    <svg class="auth-organic-blob-svg" viewBox="0 0 1586 992" fill="none" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <radialGradient id="authBlobPinkReg" cx="35%" cy="55%" r="55%">
                <stop offset="0%" stop-color="#f7b4d3" stop-opacity="0.58" />
                <stop offset="65%" stop-color="#f9cce1" stop-opacity="0.34" />
                <stop offset="100%" stop-color="#fde8f2" stop-opacity="0" />
            </radialGradient>
        </defs>
        <path d="M-40 310 C 120 150, 340 130, 560 190 C 760 245, 920 165, 1140 240 C 1320 302, 1340 760, 1080 860 C 780 970, 220 940, -40 860 Z" fill="url(#authBlobPinkReg)" />
    </svg>

    <!-- Decoraciones del Fondo: Hoja superior izquierda y cubos de hielo inferiores -->
    <img class="login-decor-leaf-tl" src="<?= asset($base_path . 'img/diseno/login-hoja-sup-izq.png') ?>" alt="" aria-hidden="true">
    <img class="login-decor-ice-bl" src="<?= asset($base_path . 'img/diseno/login-hielo-inf-izq.png') ?>" alt="" aria-hidden="true">
    <img class="login-decor-ice-br" src="<?= asset($base_path . 'img/diseno/login-hielo-inf-der.png') ?>" alt="" aria-hidden="true">

    <!-- Ondas Superiores -->
    <svg class="auth-top-waves-svg" viewBox="0 0 1586 140" fill="none" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <linearGradient id="waveGoldTopLeftReg" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#d49e2d" />
                <stop offset="45%" stop-color="#f2cd6d" />
                <stop offset="100%" stop-color="#e3be63" stop-opacity="0.2" />
            </linearGradient>
            <linearGradient id="waveGoldTopRightReg" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#c9952a" />
                <stop offset="50%" stop-color="#f7da84" />
                <stop offset="82%" stop-color="#e3b13f" />
                <stop offset="100%" stop-color="#c28b22" />
            </linearGradient>
            <linearGradient id="waveBurgundyTopReg" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#8b1443" />
                <stop offset="55%" stop-color="#690b2e" />
                <stop offset="100%" stop-color="#48061e" />
            </linearGradient>
        </defs>
        <path d="M0 10 C 165 56, 330 82, 575 0 L 588 0 C 335 90, 165 68, 0 22 Z" fill="url(#waveGoldTopLeftReg)" />
        <path d="M1040 0 C 1225 48, 1365 134, 1586 64 L 1586 46 C 1370 112, 1235 32, 1080 0 Z" fill="url(#waveGoldTopRightReg)" />
        <path d="M1050 0 C 1235 36, 1370 114, 1586 48 L 1586 0 Z" fill="url(#waveBurgundyTopReg)" />
    </svg>

    <!-- Ondas Inferiores -->
    <svg class="auth-bottom-waves-svg" viewBox="0 0 1586 126" fill="none" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <linearGradient id="waveGoldBottomReg" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#e8be59" />
                <stop offset="45%" stop-color="#f8dc88" />
                <stop offset="85%" stop-color="#d49f32" />
                <stop offset="100%" stop-color="#c9942a" stop-opacity="0" />
            </linearGradient>
            <linearGradient id="waveBurgundyBottomReg" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#630829" />
                <stop offset="38%" stop-color="#8b1442" />
                <stop offset="72%" stop-color="#6e0b31" />
                <stop offset="100%" stop-color="#96194a" />
            </linearGradient>
        </defs>
        <path d="M0 18 C 175 -6, 365 44, 595 92 L 595 104 C 360 60, 175 10, 0 36 Z" fill="url(#waveGoldBottomReg)" />
        <path d="M0 32 C 180 8, 375 62, 625 96 C 855 126, 1075 44, 1315 34 C 1435 29, 1515 56, 1586 78 L 1586 126 L 0 126 Z" fill="url(#waveBurgundyBottomReg)" />
    </svg>

    <!-- Burbujas de agua transparentes flotando a los lados -->
    <div class="auth-bubble auth-bubble-1" aria-hidden="true"></div>
    <div class="auth-bubble auth-bubble-2" aria-hidden="true"></div>
    <div class="auth-bubble auth-bubble-3" aria-hidden="true"></div>
    <div class="auth-bubble auth-bubble-4" aria-hidden="true"></div>
    <div class="auth-bubble auth-bubble-5" aria-hidden="true"></div>
    <div class="auth-bubble auth-bubble-6" aria-hidden="true"></div>
    <div class="auth-bubble auth-bubble-7" aria-hidden="true"></div>
    <div class="auth-bubble auth-bubble-8" aria-hidden="true"></div>

    <!-- ══════════ ENCABEZADO SUPERIOR DE MARCA (Sin bandera) ══════════ -->
    <header class="auth-header">
        <a href="<?= $base_url ?>/" class="auth-logo" title="Ir al Inicio">
            <div class="auth-brand-row">
                <div class="auth-logo-icon-svg" aria-hidden="true">
                <img class="brand-logo-img" src="<?= $base_url ?>/Public/img/diseno/logo-vaso.png" alt="">
                </div>
                <span class="auth-brand-name">Fancy Italian Soda</span>
            </div>
        </a>
    </header>

    <!-- ══════════ ESCENARIO CENTRAL (SODAS LIBRES + TARJETA DE VIDRIO) ══════════ -->
    <main class="auth-stage-container">

        <!-- Sodas libres sin tarjeta ni borde -->
        <div class="auth-drinks-panel">
            <picture>
                <source media="(max-width: 860px)" srcset="<?= asset($base_path . 'img/diseno/banner-sodas.png') ?>">
                <img class="login-drinks-full-img" src="<?= asset($base_path . 'img/diseno/login-sodas-libres.png') ?>" alt="Tres Sodas Italianas artesanales con frutas frescas y hielo">
            </picture>
        </div>

        <!-- Tarjeta Derecha (Glassmorphism translúcido de Registro) -->
        <div class="auth-card auth-card-register">
            <div class="auth-card-head">
                <h1 class="auth-card-title">
                    <span class="title-iniciar">Crear</span>
                    <span class="title-sesion">Cuenta</span>
                    <svg class="auth-title-leaf" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                        <path d="M24 4.5C16.2 4.8 9.8 8.4 7 14.4c-1.6 3.5-1.3 7.2-.2 9.4 2.4 1 6.2.8 9.7-1 5.7-2.9 8.5-9.2 7.5-18.3z" stroke="url(#leafGoldTitleReg)" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M6.4 24.2C10.8 19.2 15.6 14 21.8 8" stroke="url(#leafGoldTitleReg)" stroke-width="1.9" stroke-linecap="round"/>
                        <defs>
                            <linearGradient id="leafGoldTitleReg" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#e9c870"/>
                                <stop offset="100%" stop-color="#b88424"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </h1>
                <a href="<?= $base_url ?>/" class="auth-home-btn" title="Volver al inicio" aria-label="Volver al inicio">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 10.5L12 3l9 7.5"></path>
                        <path d="M5 9.5V20a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V9.5"></path>
                    </svg>
                </a>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div class="auth-alert-box alert-error">
                    <?php
                        $errMsg = 'Error al registrar la cuenta.';
                        if ($_GET['error'] === 'exists') $errMsg = 'Este correo electrónico ya está registrado. Intenta iniciar sesión.';
                        elseif ($_GET['error'] === 'password_length') $errMsg = 'La contraseña debe tener al menos 6 caracteres.';
                        elseif ($_GET['error'] === 'password_match') $errMsg = 'Las contraseñas no coinciden.';
                        elseif ($_GET['error'] === 'empty') $errMsg = 'Por favor completa todos los campos requeridos.';
                        elseif ($_GET['error'] === 'csrf') $errMsg = 'Sesión expirada o token inválido. Intenta de nuevo.';
                        echo htmlspecialchars($errMsg);
                    ?>
                </div>
            <?php endif; ?>

            <form class="auth-form auth-form-register" id="formRegister" method="POST" action="<?= ($base_url ?: '') ?>/Controllers/AuthController.php?action=register">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">

                <!-- Nombre completo -->
                <div class="auth-input-group">
                    <svg class="auth-input-icon" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <input class="auth-input" type="text" name="nombre" placeholder="Nombre completo" required autocomplete="name">
                </div>

                <!-- Correo electrónico -->
                <div class="auth-input-group">
                    <svg class="auth-input-icon" viewBox="0 0 24 24" aria-hidden="true">
                        <rect width="20" height="16" x="2" y="4" rx="3"></rect>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                    </svg>
                    <input class="auth-input" type="email" name="email" placeholder="Correo electrónico" required autocomplete="email">
                </div>

                <!-- Teléfono -->
                <div class="auth-input-group">
                    <svg class="auth-input-icon" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                    <input class="auth-input" type="tel" name="telefono" placeholder="Teléfono / WhatsApp" autocomplete="tel">
                </div>

                <!-- Contraseña con botón ojo -->
                <div class="auth-input-group">
                    <svg class="auth-input-icon" viewBox="0 0 24 24" aria-hidden="true">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <input class="auth-input" type="password" name="password" placeholder="Contraseña (mínimo 6 caracteres)" required autocomplete="new-password">
                    <button class="btn-toggle-password" type="button" aria-label="Mostrar u ocultar contraseña">
                        <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>

                <!-- Confirmar contraseña -->
                <div class="auth-input-group">
                    <svg class="auth-input-icon" viewBox="0 0 24 24" aria-hidden="true">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <input class="auth-input" type="password" name="confirm_password" placeholder="Confirmar contraseña" required autocomplete="new-password">
                    <button class="btn-toggle-password" type="button" aria-label="Mostrar u ocultar contraseña">
                        <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>

                <!-- Botón Principal "Crear Cuenta →" -->
                <button class="btn-auth-submit" type="submit">
                    <span>Crear Cuenta</span>
                    <span class="submit-arrow">→</span>
                </button>

                <!-- Enlace Inferior a Iniciar Sesión -->
                <p class="auth-switch-prompt">
                    ¿Ya tienes una cuenta? <a href="<?= $base_url ?>/login" class="auth-switch-link">Iniciar sesión</a>
                </p>

            </form>
        </div>

    </main>

</body>
</html>
