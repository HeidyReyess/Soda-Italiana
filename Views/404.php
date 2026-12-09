<?php
/**
 * Fancy Italian Soda - Página de Error 404 (Vista MVC)
 * Estilizada con la paleta y tipografía del sitio
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fancy Italian Soda - Página no encontrada</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">

    <!-- Modular CSS Stylesheets con Busteo de Caché asset() -->
    <link rel="stylesheet" href="<?= asset($base_path . 'css/variables.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/navbar.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/responsive.css') ?>">

    <style>
        .error-404-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background-color: var(--color-pink-bg, #fbe9f0);
            padding: 2rem 1rem;
            text-align: center;
        }

        .error-404-icon {
            margin-bottom: 1.5rem;
        }

        .error-404-icon svg {
            width: 80px;
            height: 80px;
            stroke: var(--color-burgundy, #7a1238);
        }

        .error-404-code {
            font-family: var(--font-serif, 'Playfair Display', serif);
            font-size: clamp(4rem, 12vw, 7rem);
            font-weight: 700;
            font-style: italic;
            color: var(--color-burgundy, #7a1238);
            line-height: 1;
            margin: 0;
        }

        .error-404-title {
            font-family: var(--font-serif, 'Playfair Display', serif);
            font-size: clamp(1.5rem, 4vw, 2rem);
            font-weight: 600;
            color: var(--color-burgundy, #7a1238);
            margin: 1rem 0 0.5rem;
        }

        .error-404-message {
            font-family: var(--font-body, 'Inter', sans-serif);
            font-size: 1rem;
            color: #633240;
            line-height: 1.6;
            max-width: 480px;
            margin: 0 0 2rem;
        }

        .error-404-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 12px 32px;
            background: linear-gradient(135deg, #7a1238, #580a26);
            color: #fff;
            font-family: var(--font-body, 'Inter', sans-serif);
            font-weight: 600;
            font-size: 0.95rem;
            border: none;
            border-radius: 50px;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .error-404-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(122, 18, 56, 0.3);
        }

        .error-404-btn svg {
            width: 18px;
            height: 18px;
            stroke: #fff;
        }

        .error-404-leaf {
            position: absolute;
            opacity: 0.08;
            pointer-events: none;
        }

        .error-404-leaf-left {
            top: 10%;
            left: 5%;
            transform: rotate(-15deg);
        }

        .error-404-leaf-right {
            bottom: 10%;
            right: 5%;
            transform: rotate(15deg);
        }

        .error-404-leaf svg {
            width: 120px;
            height: 120px;
            fill: var(--color-burgundy, #7a1238);
        }
    </style>
</head>
<body style="background-color: var(--color-pink-bg, #fbe9f0);">

    <!-- Hojas decorativas de fondo -->
    <div class="error-404-leaf error-404-leaf-left">
        <svg viewBox="0 0 24 24"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path></svg>
    </div>
    <div class="error-404-leaf error-404-leaf-right">
        <svg viewBox="0 0 24 24"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path></svg>
    </div>

    <main class="error-404-page">
        <!-- Ícono de vaso de soda derramado -->
        <div class="error-404-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M8 8 L22 8 L19 21 L11 21 Z"></path>
                <path d="M18 4 L16 8"></path>
                <circle cx="15" cy="13" r="1.5"></circle>
                <line x1="2" y1="12" x2="6" y2="12"></line>
                <line x1="3" y1="16" x2="7" y2="16"></line>
                <line x1="4" y1="20" x2="8" y2="20"></line>
            </svg>
        </div>

        <h1 class="error-404-code">404</h1>
        <h2 class="error-404-title">¡Ups! Esta página no existe</h2>
        <p class="error-404-message">
            La soda que buscabas se enfrió. La página que intentas visitar no está disponible o ha sido movida a otra ubicación.
        </p>

        <a href="<?= $base_url ?>/" class="error-404-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                <polyline points="9 22 9 12 15 12 15 22"></polyline>
            </svg>
            <span>Volver al Inicio</span>
        </a>
    </main>

</body>
</html>
