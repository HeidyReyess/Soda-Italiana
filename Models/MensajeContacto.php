<?php
/**
 * Fancy Italian Soda - Modelo MensajeContacto
 * Manejo de mensajes de contacto y consultas preparadas
 */

require_once __DIR__ . '/../Config/Database.php';

class MensajeContacto {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: getDBConnection();
    }

    /**
     * Registra un nuevo mensaje de contacto
     */
    public function crear(string $nombre, string $email, string $telefono, string $mensaje): int|false {
        if (!$this->conn) return false;

        // Solo columnas existentes en la tabla mensajes_contacto (sql/schema.sql)
        $stmt = $this->conn->prepare(
            "INSERT INTO mensajes_contacto (nombre, email, telefono, mensaje, leido, created_at)
             VALUES (?, ?, ?, ?, 0, NOW())"
        );
        if (!$stmt) return false;

        $stmt->bind_param('ssss', $nombre, $email, $telefono, $mensaje);
        $ejecutado = $stmt->execute();
        $id = $ejecutado ? (int)$stmt->insert_id : false;
        $stmt->close();

        return $id;
    }

    /**
     * Lista los mensajes más recientes
     */
    public function listarRecientes(int $limite = 10): array {
        if (!$this->conn) return [];

        $mensajes = [];
        $stmt = $this->conn->prepare(
            "SELECT id, nombre, email, telefono, mensaje, leido, created_at
             FROM mensajes_contacto
             ORDER BY created_at DESC, id DESC
             LIMIT ?"
        );
        if ($stmt) {
            $stmt->bind_param('i', $limite);
            $stmt->execute();
            $res = $stmt->get_result();
            while ($row = $res->fetch_assoc()) {
                $row['id'] = (int)$row['id'];
                $row['leido'] = (int)$row['leido'];
                $row['fecha_formateada'] = date('d/m/Y H:i', strtotime($row['created_at']));
                $mensajes[] = $row;
            }
            $stmt->close();
        }

        return $mensajes;
    }

    /**
     * Cuenta los mensajes no leídos
     */
    public function contarNoLeidos(): int {
        if (!$this->conn) return 0;

        $stmt = $this->conn->prepare("SELECT COUNT(id) AS sin_leer FROM mensajes_contacto WHERE leido = 0");
        if (!$stmt) return 0;

        $stmt->execute();
        $res = $stmt->get_result();
        $total = 0;
        if ($res && ($row = $res->fetch_assoc())) {
            $total = (int)$row['sin_leer'];
        }
        $stmt->close();

        return $total;
    }

    /**
     * Marca un mensaje como leído
     */
    public function marcarLeido(int $id): bool {
        if (!$this->conn || $id <= 0) return false;

        $stmt = $this->conn->prepare("UPDATE mensajes_contacto SET leido = 1 WHERE id = ?");
        if (!$stmt) return false;

        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();

        return (bool)$ok;
    }
}
