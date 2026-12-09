<?php
/**
 * Fancy Italian Soda - Mi Perfil (Vista MVC)
 */
$pagina_activa = 'perfil';
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $e(obtenerCsrfToken()) ?>">
    <title>Fancy Italian Soda - Mi Perfil</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= asset($base_path . 'css/variables.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/sidebar.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/dashboard.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/responsive.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/style.css') ?>">
    <link rel="stylesheet" href="<?= asset($base_path . 'css/perfil.css') ?>">

    <script src="<?= asset($base_path . 'js/main.js') ?>" defer></script>
</head>
<body>

<div class="dashboard-layout">

    <?php
    $pagina_activa = 'perfil';
    require __DIR__ . ($es_admin ? '/partials/sidebar_admin.php' : '/partials/sidebar_cliente.php');
    ?>

    <main class="dashboard-main perfil-main">

        <!-- Encabezado -->
        <header class="dashboard-topbar">
            <div class="perfil-heading">
                <div class="perfil-heading-row">
                    <svg class="perfil-heading-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <h1 class="perfil-title">Mi Perfil</h1>
                </div>
                <p class="perfil-subtitle">Gestiona tu información personal y la configuración de tu cuenta.</p>
            </div>

            <div class="topbar-actions">
                <?php require __DIR__ . '/partials/notificaciones.php'; ?>
                <?php require __DIR__ . '/partials/user_menu.php'; ?>
            </div>
        </header>

        <!-- Mensajes -->
        <div class="perfil-toast" id="perfilToast" role="status" aria-live="polite" hidden></div>

        <!-- Portada -->
        <section class="perfil-cover-card">
            <div class="perfil-banner">
                <div class="perfil-banner-brand">
                    <img class="perfil-banner-cup" src="<?= $base_url ?>/Public/img/diseno/logo-vaso.png" alt="">
                    <span class="perfil-banner-name">Fancy Italian <span class="perfil-banner-soda">Soda</span></span>
                </div>
                <svg class="perfil-banner-swoosh" viewBox="0 0 1200 260" preserveAspectRatio="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="perfilGold" x1="0" y1="0" x2="1" y2="0">
                            <stop offset="0%" stop-color="#b8862f"/><stop offset="50%" stop-color="#f2cf73"/><stop offset="100%" stop-color="#c9a14a"/>
                        </linearGradient>
                    </defs>
                    <path d="M0 250 C 260 235, 470 190, 600 110 C 690 55, 760 15, 840 0 L 870 0 C 780 22, 700 70, 620 130 C 490 220, 280 255, 0 260 Z" fill="url(#perfilGold)"/>
                </svg>
                <img class="perfil-banner-sodas" src="<?= asset($base_path . 'img/diseno/banner-sodas.png') ?>" alt="">
            </div>

            <div class="perfil-identity">
                <div class="perfil-avatar-wrap">
                    <div class="perfil-avatar" id="perfilAvatar">
                        <?php if ($avatar_url): ?>
                            <img src="<?= $avatar_url ?>" alt="Foto de perfil de <?= $e($perfil['nombre']) ?>" id="perfilAvatarImg">
                        <?php else: ?>
                            <span class="perfil-avatar-initials" id="perfilAvatarInitials"><?= $e($iniciales) ?></span>
                        <?php endif; ?>
                    </div>
                    <label class="perfil-avatar-btn" title="Cambiar foto de perfil">
                        <input type="file" id="perfilAvatarInput" accept="image/jpeg,image/png,image/webp" hidden>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                        <span class="sr-only">Cambiar foto de perfil</span>
                    </label>
                </div>

                <div class="perfil-identity-info">
                    <h2 class="perfil-name" id="perfilNombreTitulo"><?= $e($perfil['nombre']) ?></h2>
                    <span class="perfil-level-pill">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 8l4 10h12l4-10-6 4-4-7-4 7z"/></svg>
                        <?= $es_admin ? 'Administrador' : 'Cliente ' . $e($nivel['nivel']) ?>
                    </span>
                    <div class="perfil-contact">
                        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/></svg><?= $e($perfil['email']) ?></span>
                        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg><span id="perfilTelefonoTop"><?= $e($telefono_mostrar) ?></span></span>
                    </div>
                </div>

                <button type="button" class="perfil-edit-btn" data-open-modal="modalEditar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                    Editar perfil
                </button>
            </div>
        </section>

        <!-- Información + Nivel/Configuración -->
        <section class="perfil-grid">
            <article class="perfil-card">
                <header class="perfil-card-head">
                    <span class="perfil-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 3h6v3H9z"/><path d="M9 11h6M9 15h4"/></svg></span>
                    <h3>Información Personal</h3>
                </header>
                <ul class="perfil-info-list">
                    <li>
                        <span class="perfil-info-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
                        <span class="perfil-info-label">Nombre completo</span>
                        <span class="perfil-info-value" id="perfilNombreValor"><?= $e($perfil['nombre']) ?></span>
                    </li>
                    <li>
                        <span class="perfil-info-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/></svg></span>
                        <span class="perfil-info-label">Correo electrónico</span>
                        <span class="perfil-info-value"><?= $e($perfil['email']) ?></span>
                    </li>
                    <li>
                        <span class="perfil-info-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span>
                        <span class="perfil-info-label">Teléfono</span>
                        <span class="perfil-info-value" id="perfilTelefonoValor"><?= $e($telefono_mostrar) ?></span>
                    </li>
                    <li>
                        <span class="perfil-info-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></span>
                        <span class="perfil-info-label">Fecha de registro</span>
                        <span class="perfil-info-value"><?= $e($fecha_registro) ?></span>
                    </li>
                </ul>
            </article>

            <div class="perfil-side">
                <?php if (!$es_admin): ?>
                <article class="perfil-card perfil-level-card">
                    <div class="perfil-level-text">
                        <header class="perfil-card-head">
                            <span class="perfil-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 8l4 10h12l4-10-6 4-4-7-4 7z"/></svg></span>
                            <h3>Mi Nivel</h3>
                        </header>
                        <span class="perfil-level-badge">Nivel <?= $e($nivel['nivel']) ?></span>
                        <p class="perfil-level-desc">
                            Acumula puntos con tus compras y obtén beneficios exclusivos.
                            <?php if ($nivel['siguiente']): ?>
                                Te faltan <strong><?= max(0, $nivel['meta'] - $nivel['puntos']) ?> pts</strong> para el nivel <?= $e($nivel['siguiente']) ?>.
                            <?php else: ?>
                                ¡Tienes el nivel más alto!
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="perfil-ring" role="img" aria-label="<?= (int) $nivel['puntos'] ?> de <?= (int) $nivel['meta'] ?> puntos">
                        <svg viewBox="0 0 128 128" aria-hidden="true">
                            <circle cx="64" cy="64" r="54" class="perfil-ring-track"/>
                            <circle cx="64" cy="64" r="54" class="perfil-ring-bar"
                                    stroke-dasharray="<?= round($circ, 2) ?>" stroke-dashoffset="<?= round($offset, 2) ?>"/>
                        </svg>
                        <div class="perfil-ring-center">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg>
                            <strong><?= (int) $nivel['puntos'] ?> pts</strong>
                            <small>de <?= (int) $nivel['meta'] ?> pts</small>
                        </div>
                    </div>
                </article>
                <?php endif; ?>

                <article class="perfil-card">
                    <header class="perfil-card-head">
                        <span class="perfil-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/></svg></span>
                        <h3>Configuración de Cuenta</h3>
                    </header>
                    <button type="button" class="perfil-setting" data-open-modal="modalPassword">
                        <span class="perfil-info-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
                        <span>Cambiar contraseña</span>
                        <svg class="perfil-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                    <button type="button" class="perfil-setting" data-open-modal="modalPreferencias">
                        <span class="perfil-info-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg></span>
                        <span>Preferencias de notificaciones</span>
                        <svg class="perfil-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </article>
            </div>
        </section>
    </main>
</div>

<!-- ══════════ MODALES ══════════ -->
<div class="perfil-modal" id="modalEditar" hidden>
    <div class="perfil-modal-card" role="dialog" aria-modal="true" aria-labelledby="modalEditarTitulo">
        <h3 id="modalEditarTitulo">Editar perfil</h3>
        <form id="formEditar" novalidate>
            <label>Nombre completo
                <input type="text" name="nombre" value="<?= $e($perfil['nombre']) ?>" maxlength="100" required>
            </label>
            <label>Teléfono / WhatsApp
                <input type="tel" name="telefono" value="<?= $e($perfil['telefono']) ?>" maxlength="20" placeholder="+57 300 000 0000">
            </label>
            <label>Correo electrónico
                <input type="email" value="<?= $e($perfil['email']) ?>" disabled>
            </label>
            <p class="perfil-form-msg" data-msg></p>
            <div class="perfil-modal-actions">
                <button type="button" class="perfil-btn-ghost" data-close-modal>Cancelar</button>
                <button type="submit" class="perfil-btn-primary">Guardar cambios</button>
            </div>
        </form>
    </div>
</div>

<div class="perfil-modal" id="modalPassword" hidden>
    <div class="perfil-modal-card" role="dialog" aria-modal="true" aria-labelledby="modalPasswordTitulo">
        <h3 id="modalPasswordTitulo">Cambiar contraseña</h3>
        <form id="formPassword" novalidate>
            <label>Contraseña actual
                <input type="password" name="password_actual" autocomplete="current-password" required>
            </label>
            <label>Nueva contraseña (mínimo 6 caracteres)
                <input type="password" name="password_nueva" autocomplete="new-password" minlength="6" required>
            </label>
            <label>Confirmar nueva contraseña
                <input type="password" name="password_confirmar" autocomplete="new-password" minlength="6" required>
            </label>
            <p class="perfil-form-msg" data-msg></p>
            <div class="perfil-modal-actions">
                <button type="button" class="perfil-btn-ghost" data-close-modal>Cancelar</button>
                <button type="submit" class="perfil-btn-primary">Cambiar contraseña</button>
            </div>
        </form>
    </div>
</div>

<div class="perfil-modal" id="modalPreferencias" hidden>
    <div class="perfil-modal-card" role="dialog" aria-modal="true" aria-labelledby="modalPreferenciasTitulo">
        <h3 id="modalPreferenciasTitulo">Preferencias de notificaciones</h3>
        <form id="formPreferencias" novalidate>
            <label class="perfil-switch">
                <span><strong>Avisos de mis pedidos</strong><small>Cuando tu pedido cambie de estado.</small></span>
                <input type="checkbox" name="notif_pedidos" value="1" <?= !empty($perfil['notif_pedidos']) ? 'checked' : '' ?>>
                <i aria-hidden="true"></i>
            </label>
            <label class="perfil-switch">
                <span><strong>Promociones</strong><small>Nuevos sabores y descuentos especiales.</small></span>
                <input type="checkbox" name="notif_promos" value="1" <?= !empty($perfil['notif_promos']) ? 'checked' : '' ?>>
                <i aria-hidden="true"></i>
            </label>
            <p class="perfil-form-msg" data-msg></p>
            <div class="perfil-modal-actions">
                <button type="button" class="perfil-btn-ghost" data-close-modal>Cancelar</button>
                <button type="submit" class="perfil-btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const ENDPOINT = <?= json_encode(($base_url ?: '') . '/Controllers/PerfilController.php') ?>;
    const csrf = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const toast = document.getElementById('perfilToast');

    // Menú lateral en celular (igual que las demás páginas)
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle = document.getElementById('btnSidebarToggle');
    if (sidebar && overlay && toggle) {
        toggle.addEventListener('click', () => { sidebar.classList.add('is-open'); overlay.classList.add('is-open'); });
        overlay.addEventListener('click', () => { sidebar.classList.remove('is-open'); overlay.classList.remove('is-open'); });
    }

    function mostrarToast(texto, ok = true) {
        toast.textContent = texto;
        toast.classList.toggle('is-error', !ok);
        toast.hidden = false;
        clearTimeout(mostrarToast._t);
        mostrarToast._t = setTimeout(() => { toast.hidden = true; }, 4200);
    }

    async function enviar(accion, datos) {
        datos.append('csrf_token', csrf());
        const res = await fetch(`${ENDPOINT}?action=${accion}`, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-Token': csrf() },
            body: datos
        });
        let json = {};
        try { json = await res.json(); } catch (_) { json = { ok: false, mensaje: 'Respuesta inesperada del servidor.' }; }
        return json;
    }

    // Abrir / cerrar modales
    let ultimoFoco = null;
    const abrir = (id) => {
        const m = document.getElementById(id);
        if (!m) return;
        ultimoFoco = document.activeElement;
        m.hidden = false;
        const msg = m.querySelector('[data-msg]');
        if (msg) { msg.textContent = ''; msg.classList.remove('is-error'); }
        m.querySelector('input:not([disabled])')?.focus();
    };
    const cerrar = (m) => { m.hidden = true; ultimoFoco?.focus?.(); };
    document.querySelectorAll('[data-open-modal]').forEach(b => b.addEventListener('click', () => abrir(b.dataset.openModal)));
    document.querySelectorAll('.perfil-modal').forEach(m => {
        m.addEventListener('click', (e) => { if (e.target === m || e.target.closest('[data-close-modal]')) cerrar(m); });
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') document.querySelectorAll('.perfil-modal:not([hidden])').forEach(cerrar);
    });

    function conFormulario(idForm, accion, alExito) {
        const form = document.getElementById(idForm);
        const msg = form.querySelector('[data-msg]');
        const btn = form.querySelector('button[type="submit"]');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            btn.disabled = true;
            msg.textContent = 'Guardando…';
            msg.classList.remove('is-error');
            try {
                const json = await enviar(accion, new FormData(form));
                if (json.ok) {
                    cerrar(form.closest('.perfil-modal'));
                    mostrarToast(json.mensaje || 'Listo.');
                    alExito && alExito(json, form);
                } else {
                    msg.textContent = json.mensaje || 'No se pudo guardar.';
                    msg.classList.add('is-error');
                }
            } catch (_) {
                msg.textContent = 'Error de conexión. Intenta de nuevo.';
                msg.classList.add('is-error');
            } finally {
                btn.disabled = false;
            }
        });
    }

    conFormulario('formEditar', 'actualizar', (json) => {
        const nombre = json.data?.nombre || '';
        const tel = json.data?.telefono || 'Sin teléfono registrado';
        document.getElementById('perfilNombreTitulo').textContent = nombre;
        document.getElementById('perfilNombreValor').textContent = nombre;
        document.getElementById('perfilTelefonoValor').textContent = tel;
        document.getElementById('perfilTelefonoTop').textContent = tel;
        document.querySelectorAll('.user-profile-pill .user-name').forEach(el => el.textContent = nombre);
    });
    conFormulario('formPassword', 'cambiar_password', (json, form) => form.reset());
    conFormulario('formPreferencias', 'preferencias');

    // Subir foto de perfil
    const inputAvatar = document.getElementById('perfilAvatarInput');
    inputAvatar.addEventListener('change', async () => {
        const archivo = inputAvatar.files[0];
        if (!archivo) return;
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(archivo.type)) {
            mostrarToast('Usa una imagen JPG, PNG o WEBP.', false); inputAvatar.value = ''; return;
        }
        if (archivo.size > 2 * 1024 * 1024) {
            mostrarToast('La imagen supera los 2 MB.', false); inputAvatar.value = ''; return;
        }
        const datos = new FormData();
        datos.append('avatar', archivo);
        try {
            const json = await enviar('subir_avatar', datos);
            if (json.ok) {
                const cont = document.getElementById('perfilAvatar');
                cont.innerHTML = '';
                const img = document.createElement('img');
                img.alt = 'Foto de perfil';
                img.src = URL.createObjectURL(archivo);
                cont.appendChild(img);
                mostrarToast(json.mensaje || 'Foto actualizada.');
            } else {
                mostrarToast(json.mensaje || 'No se pudo subir la foto.', false);
            }
        } catch (_) {
            mostrarToast('Error de conexión al subir la foto.', false);
        }
        inputAvatar.value = '';
    });
});
</script>
</body>
</html>
