<?php
/**
 * Fancy Italian Soda - Modelo Usuario
 * Gestión de usuarios y administradores con consultas preparadas
 */

require_once __DIR__ . '/../Config/Database.php';

class Usuario {
    private $conn;

    public function __construct($conn = null) {
        $this->conn = $conn ?: getDBConnection();
    }

    /**
     * Busca un usuario por correo electrónico
     */
    public function buscarPorEmail($email) {
        if (!$this->conn) return null;
        $stmt = $this->conn->prepare("SELECT id, nombre, email, telefono, password, rol, avatar, estado, created_at FROM usuarios WHERE email = ? LIMIT 1");
        if (!$stmt) return null;

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        $usuario = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        return $usuario;
    }

    /**
     * Busca un usuario por ID
     */
    public function buscarPorId($id) {
        if (!$this->conn) return null;
        $id = (int)$id;
        $stmt = $this->conn->prepare("SELECT id, nombre, email, telefono, password, rol, avatar, estado, created_at FROM usuarios WHERE id = ? LIMIT 1");
        if (!$stmt) return null;

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $usuario = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        return $usuario;
    }

    /**
     * Comprueba si un correo electrónico ya está registrado
     */
    public function emailExiste($email, $excludeId = null) {
        if (!$this->conn) return false;
        if ($excludeId) {
            $stmt = $this->conn->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ? LIMIT 1");
            $stmt->bind_param("si", $email, $excludeId);
        } else {
            $stmt = $this->conn->prepare("SELECT id FROM usuarios WHERE email = ? LIMIT 1");
            $stmt->bind_param("s", $email);
        }
        if (!$stmt) return false;

        $stmt->execute();
        $res = $stmt->get_result();
        $existe = ($res && $res->num_rows > 0);
        $stmt->close();
        return $existe;
    }

    /**
     * Registra un nuevo usuario en la base de datos
     */
    public function crear($nombre, $email, $telefono, $passwordHash, $rol = 'Cliente', $avatar = null) {
        if (!$this->conn) return false;
        $stmt = $this->conn->prepare("INSERT INTO usuarios (nombre, email, telefono, password, rol, avatar, estado) VALUES (?, ?, ?, ?, ?, ?, 'activo')");
        if (!$stmt) return false;

        $avatar = $avatar ?: 'avatar-default.png';
        $stmt->bind_param("ssssss", $nombre, $email, $telefono, $passwordHash, $rol, $avatar);
        $exito = $stmt->execute();
        $id = $exito ? $this->conn->insert_id : false;
        $stmt->close();

        // Si es cliente, registrar o enlazar en la tabla clientes
        if ($id && $rol === 'Cliente') {
            $this->sincronizarCliente($id, $nombre, $telefono, $email);
        }

        return $id;
    }

    /**
     * Sincroniza un usuario con la tabla clientes
     */
    private function sincronizarCliente($usuarioId, $nombre, $telefono, $email) {
        if (!$this->conn) return;
        $stmt = $this->conn->prepare("SELECT id FROM clientes WHERE usuario_id = ? OR (email = ? AND email IS NOT NULL AND email != '') LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("is", $usuarioId, $email);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($row = $res->fetch_assoc()) {
                $stmt->close();
                $up = $this->conn->prepare("UPDATE clientes SET usuario_id = ?, nombre = ?, telefono = ?, email = ? WHERE id = ?");
                if ($up) {
                    $cid = (int)$row['id'];
                    $up->bind_param("isssi", $usuarioId, $nombre, $telefono, $email, $cid);
                    $up->execute();
                    $up->close();
                }
                return;
            }
            $stmt->close();
        }
        $ins = $this->conn->prepare("INSERT INTO clientes (usuario_id, nombre, telefono, email, total_compras, pedidos_count, estado) VALUES (?, ?, ?, ?, 0.00, 0, 'activo')");
        if ($ins) {
            $ins->bind_param("isss", $usuarioId, $nombre, $telefono, $email);
            $ins->execute();
            $ins->close();
        }
    }

    /**
     * Lista todos los usuarios registrados
     */
    public function listarTodos() {
        if (!$this->conn) return [];
        $res = $this->conn->query("SELECT id, nombre, email, telefono, rol, estado, created_at FROM usuarios ORDER BY id DESC");
        $lista = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $lista[] = $row;
            }
        }
        return $lista;
    }

    /**
     * Retorna el conteo total de usuarios/clientes
     */
    public function contarClientes() {
        if (!$this->conn) return 0;
        $stmt = $this->conn->prepare("SELECT COUNT(id) AS total FROM clientes WHERE estado = 'activo'");
        if (!$stmt) return 0;
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        return $row ? (int)$row['total'] : 0;
    }

    /**
     * Obtiene los datos completos del perfil de un usuario incluyendo datos de cliente
     */
    public function obtenerPerfilCompleto(int $usuarioId): ?array {
        if (!$this->conn || $usuarioId <= 0) return null;

        $stmt = $this->conn->prepare("SELECT u.nombre, u.email, u.telefono, u.avatar, u.rol, u.notif_pedidos, u.notif_promos, u.created_at,
                                             c.telefono AS telefono_cliente
                                      FROM usuarios u
                                      LEFT JOIN clientes c ON c.usuario_id = u.id
                                      WHERE u.id = ? LIMIT 1");
        if (!$stmt) return null;

        $stmt->bind_param('i', $usuarioId);
        $stmt->execute();
        $res = $stmt->get_result();
        $fila = $res ? $res->fetch_assoc() : null;
        $stmt->close();

        return $fila;
    }

    /**
     * Actualiza el nombre y teléfono del usuario y sincroniza con clientes
     */
    public function actualizarPerfil(int $usuarioId, string $nombre, ?string $telefono): bool {
        if (!$this->conn || $usuarioId <= 0) return false;

        $stmt = $this->conn->prepare("UPDATE usuarios SET nombre = ?, telefono = ? WHERE id = ?");
        if (!$stmt) return false;

        $stmt->bind_param('ssi', $nombre, $telefono, $usuarioId);
        $ok = $stmt->execute();
        $stmt->close();

        if ($ok) {
            $stmtCli = $this->conn->prepare("UPDATE clientes SET nombre = ?, telefono = ? WHERE usuario_id = ?");
            if ($stmtCli) {
                $stmtCli->bind_param('ssi', $nombre, $telefono, $usuarioId);
                $stmtCli->execute();
                $stmtCli->close();
            }
        }

        return (bool)$ok;
    }

    /**
     * Obtiene el hash de contraseña de un usuario
     */
    public function obtenerPasswordHash(int $usuarioId): ?string {
        if (!$this->conn || $usuarioId <= 0) return null;

        $stmt = $this->conn->prepare("SELECT password FROM usuarios WHERE id = ? LIMIT 1");
        if (!$stmt) return null;

        $stmt->bind_param('i', $usuarioId);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();

        return $row['password'] ?? null;
    }

    /**
     * Actualiza la contraseña hasheada del usuario
     */
    public function actualizarPassword(int $usuarioId, string $passwordHash): bool {
        if (!$this->conn || $usuarioId <= 0) return false;

        $stmt = $this->conn->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
        if (!$stmt) return false;

        $stmt->bind_param('si', $passwordHash, $usuarioId);
        $ok = $stmt->execute();
        $stmt->close();

        return (bool)$ok;
    }

    /**
     * Obtiene la ruta del avatar actual
     */
    public function obtenerAvatar(int $usuarioId): string {
        if (!$this->conn || $usuarioId <= 0) return '';

        $stmt = $this->conn->prepare("SELECT avatar FROM usuarios WHERE id = ? LIMIT 1");
        if (!$stmt) return '';

        $stmt->bind_param('i', $usuarioId);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();

        return (string)($row['avatar'] ?? '');
    }

    /**
     * Actualiza el avatar de un usuario
     */
    public function actualizarAvatar(int $usuarioId, string $avatar): bool {
        if (!$this->conn || $usuarioId <= 0) return false;

        $stmt = $this->conn->prepare("UPDATE usuarios SET avatar = ? WHERE id = ?");
        if (!$stmt) return false;

        $stmt->bind_param('si', $avatar, $usuarioId);
        $ok = $stmt->execute();
        $stmt->close();

        return (bool)$ok;
    }

    /**
     * Actualiza las preferencias de notificaciones
     */
    public function actualizarPreferencias(int $usuarioId, int $notifPedidos, int $notifPromos): bool {
        if (!$this->conn || $usuarioId <= 0) return false;

        $stmt = $this->conn->prepare("UPDATE usuarios SET notif_pedidos = ?, notif_promos = ? WHERE id = ?");
        if (!$stmt) return false;

        $stmt->bind_param('iii', $notifPedidos, $notifPromos, $usuarioId);
        $ok = $stmt->execute();
        $stmt->close();

        return (bool)$ok;
    }
}

