<?php
/**
 * Fancy Italian Soda - Layout Head Común (Fase 29 MVC)
 * Metadatos, fuentes tipográficas y hojas de estilo compartidas
 */
$titulo_pagina = $titulo_pagina ?? 'Fancy Italian Soda';
$base_path = $base_path ?? 'Public/';
$css_extra = $css_extra ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars(obtenerCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
    <title><?= htmlspecialchars($titulo_pagina, ENT_QUOTES, 'UTF-8') ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">

    <!-- CSS Base Común con Busteo de Caché asset() -->
    <link rel="stylesheet" href="<?= asset($base_path . 'css/variables.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/base.css') ?>">

    <!-- CSS Específicos de la Vista -->
    <?php foreach ($css_extra as $archivoCss): ?>
        <link rel="stylesheet" href="<?= asset($base_path . 'css/' . $archivoCss) ?>">
    <?php endforeach; ?>
