<?php
/**
 * Fancy Italian Soda - Prueba de Humo de Rutas, Permisos y Endpoints (CLI)
 * Ejecución: php tests/smoke.php [URL_BASE]
 * Configuración: SMOKE_ADMIN_EMAIL y SMOKE_ADMIN_PASS en variables de entorno
 */

// 1. Configuración de URL base
$baseUrl = getenv('BASE_URL') ?: ($argv[1] ?? 'http://localhost/bebidas');
$baseUrl = rtrim($baseUrl, '/');

$cookieJar = tempnam(sys_get_temp_dir(), 'fizzy_smoke_');

$totalTests = 0;
$passed = 0;
$failed = 0;

function imprimirResultado(string $descripcion, bool $ok, string $detalle = ''): void {
    global $totalTests, $passed, $failed;
    $totalTests++;
    if ($ok) {
        $passed++;
        echo " [OK]    {$descripcion}\n";
    } else {
        $failed++;
        echo " [FALLO] {$descripcion}" . ($detalle ? " -> {$detalle}" : '') . "\n";
    }
}

function peticionHttp(string $url, string $metodo = 'GET', array $datos = [], ?string $cookieFile = null, bool $followRedirects = false, array $headers = []): array {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $metodo);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, $followRedirects);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    if ($cookieFile) {
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    }

    if (!empty($datos)) {
        if ($metodo === 'POST' && is_array($datos)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($datos));
        }
    }

    if (!empty($headers)) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    }

    $response = curl_exec($ch);
    $error = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);

    curl_close($ch);

    if ($response === false) {
        return [
            'ok' => false,
            'code' => 0,
            'headers' => '',
            'body' => '',
            'error' => $error
        ];
    }

    $respHeaders = substr($response, 0, $headerSize);
    $respBody = substr($response, $headerSize);

    return [
        'ok' => true,
        'code' => $httpCode,
        'headers' => $respHeaders,
        'body' => $respBody,
        'error' => ''
    ];
}

function verificarSinErroresPhp(string $html): bool {
    $patrones = ['Fatal error', 'Warning:', 'Notice:', 'Parse error', 'Deprecated:'];
    foreach ($patrones as $p) {
        if (stripos($html, $p) !== false) {
            return false;
        }
    }
    return true;
}

function extraerCsrfToken(string $html): string {
    if (preg_match('/<meta\s+name=["\']csrf-token["\']\s+content=["\']([^"\']+)["\']/i', $html, $m)) {
        return $m[1];
    }
    if (preg_match('/<input[^>]+name=["\']csrf_token["\'][^>]+value=["\']([^"\']+)["\']/i', $html, $m)) {
        return $m[1];
    }
    return '';
}

echo "========================================================\n";
echo " FANCY ITALIAN SODA - SUITE DE PRUEBAS DE HUMO (MVC)\n";
echo " Base URL: {$baseUrl}\n";
echo "========================================================\n\n";

// A. Verificar conectividad con el servidor web
$testConexion = peticionHttp($baseUrl . '/');
if (!$testConexion['ok'] || $testConexion['code'] === 0) {
    echo " [ERROR CRITICO] El servidor web no responde en {$baseUrl}.\n";
    echo " Error cURL: {$testConexion['error']}\n";
    echo " Asegúrate de que el servidor web (Apache/Laragon) esté iniciado.\n";
    @unlink($cookieJar);
    exit(1);
}

// B. Rutas Públicas y Alias
echo "--- 1. Rutas Públicas y Alias ---\n";
$rutasPublicas = [
    '/'                => 200,
    '/index.php'       => 200,
    '/nosotros'        => 200,
    '/nosotros.php'    => 200,
    '/login'           => 200,
    '/login.php'       => 200,
    '/register'        => 200,
    '/register.php'    => 200,
    '/404'             => 404,
    '/ruta_inexistente_xyz' => 404
];

foreach ($rutasPublicas as $ruta => $codigoEsperado) {
    $res = peticionHttp($baseUrl . $ruta);
    $codigoOk = ($res['code'] === $codigoEsperado);
    $sinErrores = verificarSinErroresPhp($res['body']);
    $exito = $codigoOk && $sinErrores;
    $detalle = !$codigoOk ? "Código HTTP {$res['code']} (esperado {$codigoEsperado})" : "Contiene advertencias/errores PHP";
    imprimirResultado("Ruta pública {$ruta} responde {$codigoEsperado} y sin errores PHP", $exito, $detalle);
}

// C. Rutas Protegidas sin Sesión (Deben redirigir a login: 302 o cabecera Location hacia login)
echo "\n--- 2. Rutas Protegidas sin Sesión (Redirección a Login) ---\n";
$rutasProtegidas = [
    '/catalogo'          => '/login',
    '/catalogo.php'      => '/login',
    '/pedidos'           => '/login',
    '/pedidos.php'       => '/login',
    '/inventario'        => '/login',
    '/inventario.php'    => '/login',
    '/perfil'            => '/login',
    '/perfil.php'        => '/login',
    '/favoritos'         => '/login',
    '/favoritos.php'     => '/login',
    '/clientes'          => '/login',
    '/clientes.php'      => '/login',
    '/reportes'          => '/login',
    '/reportes.php'      => '/login',
    '/dashboard'         => '/login',
    '/dashboard_admin'   => '/login',
    '/dashboard_cliente' => '/login',
];

foreach ($rutasProtegidas as $ruta => $destinoEsperado) {
    $res = peticionHttp($baseUrl . $ruta, 'GET', [], null, false);
    $esRedir = in_array($res['code'], [301, 302, 303, 307, 308]);
    $tieneLocation = false;
    if ($esRedir && preg_match('/Location:\s*([^\r\n]+)/i', $res['headers'], $m)) {
        $tieneLocation = (stripos($m[1], 'login') !== false);
    }
    $exito = $esRedir && $tieneLocation;
    $detalle = !$esRedir ? "Código HTTP {$res['code']} (no redirigió)" : "Location no apunta a login";
    imprimirResultado("Ruta protegida {$ruta} redirige a login sin sesión", $exito, $detalle);
}

// D. Seguridad de Directorios (Deben responder 403 Forbidden por .htaccess)
echo "\n--- 3. Protección de Carpetas Internas (403 Forbidden) ---\n";
$carpetasBloqueadas = [
    '/Config/',
    '/Models/',
    '/Views/',
    '/sql/',
    '/tests/'
];

foreach ($carpetasBloqueadas as $carpeta) {
    $res = peticionHttp($baseUrl . $carpeta);
    $exito = ($res['code'] === 403);
    $detalle = "Código HTTP recibido: {$res['code']} (esperado 403)";
    imprimirResultado("Acceso directo a {$carpeta} bloqueado con 403 Forbidden", $exito, $detalle);
}

// E. Endpoints de Compatibilidad Fetch JSON
echo "\n--- 4. Endpoints Directos Fetch JSON ---\n";
$endpointListar = $baseUrl . '/Controllers/ProductoController.php?action=listar';
$resProd = peticionHttp($endpointListar);
$jsonProd = json_decode($resProd['body'], true);
$prodOk = ($resProd['code'] === 200 && is_array($jsonProd) && ($jsonProd['ok'] ?? false) === true && isset($jsonProd['productos']));
$detalleProd = !$prodOk ? "Código {$resProd['code']} o JSON inválido: " . substr($resProd['body'], 0, 100) : '';
imprimirResultado("Controllers/ProductoController.php?action=listar responde JSON válido", $prodOk, $detalleProd);

// F. Validación de Métodos HTTP en Enrutador (405 Method Not Allowed)
echo "\n--- 5. Validación de Métodos HTTP en Enrutador (405) ---\n";
$resPostInvalido = peticionHttp($baseUrl . '/catalogo', 'POST');
$es405 = ($resPostInvalido['code'] === 405);
imprimirResultado("POST /catalogo responde 405 Method Not Allowed", $es405, "Código: {$resPostInvalido['code']}");

// G. Autenticación y Rutas Administrativas
echo "\n--- 6. Autenticación y Navegación de Administrador ---\n";
$adminEmail = getenv('SMOKE_ADMIN_EMAIL');
$adminPass = getenv('SMOKE_ADMIN_PASS');

if (empty($adminEmail) || empty($adminPass)) {
    echo " [AVISO] Variables SMOKE_ADMIN_EMAIL y SMOKE_ADMIN_PASS no definidas en el entorno.\n";
    echo "         Omitiendo recorrido autenticado de páginas de administrador.\n";
} else {
    // 1. Obtener token CSRF de la página de login
    $resLoginPage = peticionHttp($baseUrl . '/login', 'GET', [], $cookieJar);
    $csrfToken = extraerCsrfToken($resLoginPage['body']);

    if (empty($csrfToken)) {
        imprimirResultado("Extracción de token CSRF para login", false, "No se encontró meta o input csrf-token");
    } else {
        imprimirResultado("Extracción de token CSRF para login", true);

        // 2. Realizar POST de login
        $datosLogin = [
            'email' => $adminEmail,
            'password' => $adminPass,
            'csrf_token' => $csrfToken
        ];
        $resLogin = peticionHttp($baseUrl . '/login/post', 'POST', $datosLogin, $cookieJar, false);
        $loginOk = in_array($resLogin['code'], [200, 302, 303]);

        imprimirResultado("Intento de login con credenciales de administrador", $loginOk, "Código HTTP: {$resLogin['code']}");

        if ($loginOk) {
            $rutasAdmin = [
                '/dashboard_admin',
                '/inventario',
                '/clientes',
                '/reportes'
            ];

            foreach ($rutasAdmin as $rutaAdmin) {
                $resAdmin = peticionHttp($baseUrl . $rutaAdmin, 'GET', [], $cookieJar, false);
                $okAdmin = ($resAdmin['code'] === 200 && verificarSinErroresPhp($resAdmin['body']));
                $detAdmin = "Código HTTP: {$resAdmin['code']}";
                imprimirResultado("Admin accede a {$rutaAdmin} (200 OK y sin errores)", $okAdmin, $detAdmin);
            }
        }
    }
}

// Limpiar cookie temporal
@unlink($cookieJar);

echo "\n========================================================\n";
echo " RESUMEN DE PRUEBAS DE HUMO\n";
echo " Total: {$totalTests} | Aprobadas: {$passed} | Fallidas: {$failed}\n";
echo "========================================================\n";

exit($failed === 0 ? 0 : 1);
