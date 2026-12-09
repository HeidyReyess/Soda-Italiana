<?php
/**
 * Fancy Italian Soda - Layout Scripts Común (Fase 29 MVC)
 * Scripts globales y scripts específicos cargados con defer y asset()
 */
$base_path = $base_path ?? 'Public/';
$js_extra = $js_extra ?? [];
?>
    <!-- Scripts Base -->
    <script src="<?= asset($base_path . 'js/main.js') ?>" defer></script>
    <script src="<?= asset($base_path . 'js/sidebar.js') ?>" defer></script>

    <!-- Scripts Específicos de la Vista -->
    <?php foreach ($js_extra as $archivoJs): ?>
        <script src="<?= asset($base_path . 'js/' . $archivoJs) ?>" defer></script>
    <?php endforeach; ?>
