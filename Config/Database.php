<?php
/**
 * Fancy Italian Soda - Configuración de Base de Datos
 *
 * Local (Laragon): usa root sin contraseña y la base soda_italiana.
 * Producción (InfinityFree): si existe Config/database.prod.php, se usan los datos
 * de ese archivo (host, usuario, contraseña y base que da el panel de InfinityFree).
 */
$host = "127.0.0.1";
$user = "root";
$password = "";
$bd = "soda_italiana";
$port = 3306;

// Datos de producción (Config/ está bloqueada al navegador). En el computador local
// (localhost, 127.0.0.1, *.test o consola) se ignoran aunque el archivo exista.
$hostActual = strtolower($_SERVER['HTTP_HOST'] ?? '');
$esLocal = $hostActual === ''
    || preg_match('/^(localhost|127\.0\.0\.1)(:\d+)?$/', $hostActual)
    || str_ends_with(preg_replace('/:\d+$/', '', $hostActual), '.test');

if (!$esLocal && is_file(__DIR__ . '/database.prod.php')) {
    $prod = require __DIR__ . '/database.prod.php';
    $host = $prod['host'] ?? $host;
    $user = $prod['user'] ?? $user;
    $password = $prod['password'] ?? $password;
    $bd = $prod['database'] ?? $bd;
    $port = (int)($prod['port'] ?? $port);
}

$conn = null;
$db_error = null;

try {
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = @new mysqli($host, $user, $password, $bd, $port);
    if ($conn->connect_error && $password === "") {
        // Fallback local por si la instalación de MySQL tiene contraseña 'root'
        $conn = @new mysqli($host, $user, "root", $bd, $port);
    }

    if ($conn->connect_error) {
        $db_error = "Error de conexión a la base de datos: " . $conn->connect_error;
    } else {
        $conn->set_charset("utf8mb4");
    }
} catch (Exception $e) {
    $db_error = "Excepción de conexión a la base de datos: " . $e->getMessage();
}

/**
 * Función para obtener la conexión activa
 */
function getDBConnection() {
    global $conn;
    return $conn;
}
