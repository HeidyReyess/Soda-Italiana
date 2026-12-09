<?php
/**
 * Fancy Italian Soda - Etiqueta de usuario compartida (Views/partials/user_menu.php)
 * Usado en todas las vistas con panel (admin y cliente).
 * Solo muestra el rol (Administrador / Cliente). Sin menú desplegable:
 * para salir se usa "Cerrar sesión" del menú lateral.
 * Requiere: $usuario_rol (o la sesión)
 */
$um_rol = $usuario_rol ?? ($_SESSION['usuario']['rol'] ?? '');
?>
                <!-- Etiqueta de rol (Compartido) -->
                <div class="user-profile-pill" style="cursor: default;">
                    <div class="user-avatar-circle">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <div class="user-info">
                        <span class="user-name"><?= htmlspecialchars($um_rol, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </div>
