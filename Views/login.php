<?php
/**
 * Fancy Italian Soda - Iniciar Sesión (Vista)
 * Variables inyectadas por AuthController: $base_url, $base_path, $saved_email, $csrf_token
 */
$saved_email = $saved_email ?? '';
$csrf_token = $csrf_token ?? (function_exists('obtenerCsrfToken') ? obtenerCsrfToken() : '');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
    <title>Fancy Italian Soda - Iniciar Sesión</title>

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
<body class="auth-body">

    <!-- Mancha rosada orgánica grande detrás de las sodas -->
    <svg class="auth-organic-blob-svg" viewBox="0 0 1586 992" fill="none" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <radialGradient id="authBlobPink" cx="35%" cy="55%" r="55%">
                <stop offset="0%" stop-color="#f7b4d3" stop-opacity="0.58" />
                <stop offset="65%" stop-color="#f9cce1" stop-opacity="0.34" />
                <stop offset="100%" stop-color="#fde8f2" stop-opacity="0" />
            </radialGradient>
        </defs>
        <path d="M-40 310 C 120 150, 340 130, 560 190 C 760 245, 920 165, 1140 240 C 1320 302, 1340 760, 1080 860 C 780 970, 220 940, -40 860 Z" fill="url(#authBlobPink)" />
    </svg>

    <!-- Decoraciones del Fondo: Hoja superior izquierda y cubos de hielo inferiores (sin modificar archivos) -->
    <img class="login-decor-leaf-tl" src="<?= asset($base_path . 'img/diseno/login-hoja-sup-izq.png') ?>" alt="" aria-hidden="true">
    <img class="login-decor-ice-bl" src="<?= asset($base_path . 'img/diseno/login-hielo-inf-izq.png') ?>" alt="" aria-hidden="true">
    <img class="login-decor-ice-br" src="<?= asset($base_path . 'img/diseno/login-hielo-inf-der.png') ?>" alt="" aria-hidden="true">

    <!-- Ondas Superiores: Línea dorada fina desde la izquierda + Onda burdeos gruesa con cinta dorada brillante a la derecha -->
    <svg class="auth-top-waves-svg" viewBox="0 0 1586 140" fill="none" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <linearGradient id="waveGoldTopLeft" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#d49e2d" />
                <stop offset="45%" stop-color="#f2cd6d" />
                <stop offset="100%" stop-color="#e3be63" stop-opacity="0.2" />
            </linearGradient>
            <linearGradient id="waveGoldTopRight" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#c9952a" />
                <stop offset="50%" stop-color="#f7da84" />
                <stop offset="82%" stop-color="#e3b13f" />
                <stop offset="100%" stop-color="#c28b22" />
            </linearGradient>
            <linearGradient id="waveBurgundyTop" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#8b1443" />
                <stop offset="55%" stop-color="#690b2e" />
                <stop offset="100%" stop-color="#48061e" />
            </linearGradient>
        </defs>
        <!-- Línea dorada fina superior izquierda -->
        <path d="M0 10 C 165 56, 330 82, 575 0 L 588 0 C 335 90, 165 68, 0 22 Z" fill="url(#waveGoldTopLeft)" />
        <!-- Cinta dorada ancha y brillante superior derecha -->
        <path d="M1040 0 C 1225 48, 1365 134, 1586 64 L 1586 46 C 1370 112, 1235 32, 1080 0 Z" fill="url(#waveGoldTopRight)" />
        <!-- Onda burdeos gruesa superior derecha -->
        <path d="M1050 0 C 1235 36, 1370 114, 1586 48 L 1586 0 Z" fill="url(#waveBurgundyTop)" />
    </svg>

    <!-- Ondas Inferiores: Onda burdeos degradada a todo lo ancho + cinta dorada brillante a la izquierda -->
    <svg class="auth-bottom-waves-svg" viewBox="0 0 1586 126" fill="none" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <linearGradient id="waveGoldBottom" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#e8be59" />
                <stop offset="45%" stop-color="#f8dc88" />
                <stop offset="85%" stop-color="#d49f32" />
                <stop offset="100%" stop-color="#c9942a" stop-opacity="0" />
            </linearGradient>
            <linearGradient id="waveBurgundyBottom" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#630829" />
                <stop offset="38%" stop-color="#8b1442" />
                <stop offset="72%" stop-color="#6e0b31" />
                <stop offset="100%" stop-color="#96194a" />
            </linearGradient>
        </defs>
        <!-- Cinta dorada izquierda -->
        <path d="M0 18 C 175 -6, 365 44, 595 92 L 595 104 C 360 60, 175 10, 0 36 Z" fill="url(#waveGoldBottom)" />
        <!-- Onda burdeos base a todo lo ancho -->
        <path d="M0 32 C 180 8, 375 62, 625 96 C 855 126, 1075 44, 1315 34 C 1435 29, 1515 56, 1586 78 L 1586 126 L 0 126 Z" fill="url(#waveBurgundyBottom)" />
    </svg>

    <!-- Burbujas de agua transparentes flotando a los lados (8 burbujas) -->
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

        <!-- Sodas libres sin tarjeta ni borde (lado izquierdo) -->
        <div class="auth-drinks-panel">
            <picture>
                <source media="(max-width: 860px)" srcset="<?= asset($base_path . 'img/diseno/banner-sodas.png') ?>">
                <img class="login-drinks-full-img" src="<?= asset($base_path . 'img/diseno/login-sodas-libres.png') ?>" alt="Tres Sodas Italianas artesanales con frutas frescas y hielo">
            </picture>
        </div>

        <!-- Tarjeta Derecha (Glassmorphism translúcido) -->
        <div class="auth-card">
            <div class="auth-card-head">
                <h1 class="auth-card-title">
                    <span class="title-iniciar">Iniciar</span>
                    <span class="title-sesion">Sesión</span>
                    <!-- Hojita dorada SVG -->
                    <svg class="auth-title-leaf" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                        <path d="M24 4.5C16.2 4.8 9.8 8.4 7 14.4c-1.6 3.5-1.3 7.2-.2 9.4 2.4 1 6.2.8 9.7-1 5.7-2.9 8.5-9.2 7.5-18.3z" stroke="url(#leafGoldTitle)" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M6.4 24.2C10.8 19.2 15.6 14 21.8 8" stroke="url(#leafGoldTitle)" stroke-width="1.9" stroke-linecap="round"/>
                        <defs>
                            <linearGradient id="leafGoldTitle" x1="0%" y1="0%" x2="100%" y2="100%">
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

            <?php if (isset($_GET['cambiar']) && $_GET['cambiar'] == '1'): ?>
                <div class="auth-alert-box alert-success">
                    Inicia sesión con otra cuenta
                </div>
            <?php elseif (isset($_GET['logout']) && $_GET['logout'] == '1'): ?>
                <div class="auth-alert-box alert-success">
                    ✓ Has cerrado sesión exitosamente.
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="auth-alert-box alert-error">
                    <?php
                        $errMsg = 'Error al iniciar sesión.';
                        if ($_GET['error'] === 'credentials') $errMsg = 'El correo electrónico o la contraseña son incorrectos.';
                        elseif ($_GET['error'] === 'inactive') $errMsg = 'Tu cuenta se encuentra inactiva. Contacta al administrador.';
                        elseif ($_GET['error'] === 'empty') $errMsg = 'Por favor completa todos los campos requeridos.';
                        elseif ($_GET['error'] === 'db') $errMsg = 'Error de conexión con la base de datos.';
                        elseif ($_GET['error'] === 'csrf') $errMsg = 'Sesión expirada o token inválido. Intenta de nuevo.';
                        echo htmlspecialchars($errMsg);
                    ?>
                </div>
            <?php endif; ?>

            <form class="auth-form" id="formLogin" method="POST" action="<?= ($base_url ?: '') ?>/Controllers/AuthController.php?action=login">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">

                <!-- Correo electrónico en píldora con icono sobre -->
                <div class="auth-input-group">
                    <svg class="auth-input-icon" viewBox="0 0 24 24" aria-hidden="true">
                        <rect width="20" height="16" x="2" y="4" rx="3"></rect>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                    </svg>
                    <input class="auth-input" type="email" name="email" placeholder="Correo electrónico" required autocomplete="email" value="<?= htmlspecialchars($saved_email) ?>">
                </div>

                <!-- Contraseña en píldora con candado y ojo toggle funcional -->
                <div class="auth-input-group">
                    <svg class="auth-input-icon" viewBox="0 0 24 24" aria-hidden="true">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <input class="auth-input" type="password" name="password" placeholder="Contraseña" required autocomplete="current-password">
                    <button class="btn-toggle-password" type="button" aria-label="Mostrar u ocultar contraseña">
                        <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>

                <!-- Recordarme y ¿Olvidaste tu contraseña? -->
                <div class="auth-options-row">
                    <label class="auth-checkbox-label">
                        <input class="auth-checkbox" type="checkbox" name="recordarme" value="1" <?= $saved_email ? 'checked' : '' ?>>
                        <span>Recordarme</span>
                    </label>
                    <a href="#recuperar" class="auth-forgot-link" id="linkForgotPassword">¿Olvidaste tu contraseña?</a>
                </div>

                <!-- Botón Principal "Iniciar Sesión →" -->
                <button class="btn-auth-submit" type="submit">
                    <span>Iniciar Sesión</span>
                    <span class="submit-arrow">→</span>
                </button>

                <!-- Separador con circulito "o" -->
                <div class="auth-divider">
                    <span>o</span>
                </div>

                <!-- Botón Continuar con Google -->
                <button class="btn-google-auth" id="btnGoogleLogin" type="button">
                    <svg class="google-icon-svg" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17Z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.36 24 12 24Z"/>
                        <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.14-1.55.38-2.27V6.58H1.25C.45 8.18 0 9.99 0 12s.45 3.82 1.25 5.42l4.03-3.15Z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.36 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98Z"/>
                    </svg>
                    <span>Continuar con Google</span>
                </button>

                <!-- Enlace Inferior a Crear Cuenta -->
                <p class="auth-switch-prompt">
                    ¿Aún no tienes una cuenta? <a href="<?= $base_url ?>/register" class="auth-switch-link">Crear cuenta</a>
                </p>

            </form>
        </div>

    </main>

    <!-- Modal Informativo para Recuperación de Contraseña -->
    <div class="auth-simple-modal" id="forgotModal">
        <div class="auth-simple-modal-content">
            <div style="font-size: 34px; margin-bottom: 8px;">🔐</div>
            <h3 style="font-family: var(--font-serif); font-size: 20px; color: var(--color-burgundy); margin: 0 0 10px 0;">Recuperación de Contraseña</h3>
            <p style="font-size: 13.5px; color: #633240; line-height: 1.5; margin-bottom: 20px;">
                Por motivos de seguridad, para restablecer tu contraseña por favor contacta al administrador del sistema:
                <br><strong style="color: var(--color-burgundy); font-size: 14px;">admin@soda.com</strong>
            </p>
            <button type="button" class="btn-auth-submit" id="btnCloseForgotModal" style="height: 46px; font-size: 14px;">Entendido</button>
        </div>
    </div>

    <!-- Script de Apoyo para Modales en Login -->
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const forgotLink = document.getElementById('linkForgotPassword');
        const forgotModal = document.getElementById('forgotModal');
        const closeForgotBtn = document.getElementById('btnCloseForgotModal');
        const googleBtn = document.getElementById('btnGoogleLogin');

        if (forgotLink && forgotModal && closeForgotBtn) {
            forgotLink.addEventListener('click', (e) => {
                e.preventDefault();
                forgotModal.classList.add('is-open');
            });
            closeForgotBtn.addEventListener('click', () => {
                forgotModal.classList.remove('is-open');
            });
            forgotModal.addEventListener('click', (e) => {
                if (e.target === forgotModal) forgotModal.classList.remove('is-open');
            });
        }

        if (googleBtn) {
            googleBtn.addEventListener('click', (e) => {
                e.preventDefault();
                if (typeof showToast === 'function') {
                    showToast('🔔 El inicio de sesión con Google estará disponible próximamente.');
                } else {
                    alert('El inicio de sesión con Google estará disponible próximamente.');
                }
            });
        }
    });
    </script>

</body>
</html>
