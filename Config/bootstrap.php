<?php
/**
 * Fancy Italian Soda - Bootstrap & Autoloader (Fase 29)
 * Inicializa seguridad, base de datos y autocarga de Modelos y Controladores
 */

require_once __DIR__ . '/Security.php';
require_once __DIR__ . '/Database.php';

spl_autoload_register(function (string $clase) {
    $claseLimpia = str_replace('\\', '/', $clase);

    $carpetas = [
        __DIR__ . '/../Models',
        __DIR__ . '/../Controllers',
        __DIR__ . '/../Controllers/Pages'
    ];

    foreach ($carpetas as $carpeta) {
        $archivo = $carpeta . '/' . $claseLimpia . '.php';
        if (is_file($archivo)) {
            require_once $archivo;
            return;
        }
    }
});

/**
 * Retorna la URL base de la aplicación (ej. "" en bebidas.test o "/bebidas" en localhost/bebidas)
 */
function obtenerBaseUrl(): string
{
    static $baseUrl = null;
    if ($baseUrl !== null) {
        return $baseUrl;
    }
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $baseUrl = rtrim(preg_replace('/(\/(Views|views|Controllers))?\/[^\/]+$/i', '', $script), '/');
    return $baseUrl;
}

/**
 * Retorna la ruta relativa a la carpeta de assets públicos
 */
function obtenerBasePath(): string
{
    static $basePath = null;
    if ($basePath !== null) {
        return $basePath;
    }
    $basePath = (file_exists(__DIR__ . '/../Public/css/style.css')) ? 'Public/' : '../Public/';
    return $basePath;
}
