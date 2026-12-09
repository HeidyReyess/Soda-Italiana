/**
 * Fancy Italian Soda - Authentication Interactions & Form Handlers
 */
document.addEventListener('DOMContentLoaded', () => {

    // ─── 1. Password Visibility Toggle ───
    const toggleBtns = document.querySelectorAll('.btn-toggle-password');
    toggleBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const input = btn.closest('.auth-input-group').querySelector('.auth-input');
            if (!input) return;

            const isPassword = input.getAttribute('type') === 'password';
            input.setAttribute('type', isPassword ? 'text' : 'password');

            // Toggle icon SVG
            if (isPassword) {
                btn.innerHTML = `
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                        <line x1="1" y1="1" x2="23" y2="23"></line>
                    </svg>
                `;
            } else {
                btn.innerHTML = `
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                `;
            }
        });
    });

    // ─── 2. Login Form AJAX Submission ───
    const loginForm = document.getElementById('formLogin');
    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = loginForm.querySelector('.btn-auth-submit');
            const emailInput = loginForm.querySelector('input[name="email"]');
            const passwordInput = loginForm.querySelector('input[name="password"]');
            const rememberInput = loginForm.querySelector('input[name="recordarme"]');

            const email = emailInput?.value.trim() || '';
            const password = passwordInput?.value.trim() || '';

            if (!email || !password) {
                showToast('⚠️ Por favor ingresa tu correo y contraseña.');
                return;
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span>Iniciando sesión...</span>';

            const formData = new FormData();
            formData.append('action', 'login');
            formData.append('email', email);
            formData.append('password', password);
            if (rememberInput && rememberInput.checked) {
                formData.append('recordarme', '1');
            }
            const csrfInput = loginForm.querySelector('input[name="csrf_token"]');
            if (csrfInput && csrfInput.value) {
                formData.append('csrf_token', csrfInput.value);
            }
            formData.append('is_ajax', '1');

            try {
                const actionUrl = loginForm.getAttribute('action') || 'Controllers/AuthController.php?action=login';
                const response = await fetch(actionUrl, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                });
                const data = await response.json();

                if (data.ok || data.success) {
                    showToast(`✅ ${data.mensaje || data.message}`);
                    setTimeout(() => {
                        window.location.href = data.redirect_url || data.redirect || 'dashboard';
                    }, 800);
                } else {
                    showToast(`❌ ${data.mensaje || data.message || 'Error al iniciar sesión'}`);
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<span>Iniciar Sesión</span> <span class="submit-arrow">→</span>';
                }
            } catch (err) {
                // Fallback directo
                loginForm.submit();
            }
        });
    }

    // ─── 3. Register Form AJAX Submission ───
    const registerForm = document.getElementById('formRegister');
    if (registerForm) {
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = registerForm.querySelector('.btn-auth-submit');
            const nombre = registerForm.querySelector('input[name="nombre"]')?.value.trim() || '';
            const email = registerForm.querySelector('input[name="email"]')?.value.trim() || '';
            const telefono = registerForm.querySelector('input[name="telefono"]')?.value.trim() || '';
            const password = registerForm.querySelector('input[name="password"]')?.value.trim() || '';
            const confirm_password = registerForm.querySelector('input[name="confirm_password"]')?.value.trim() || '';

            if (!nombre || !email || !password || !confirm_password) {
                showToast('⚠️ Por favor completa todos los campos.');
                return;
            }

            if (password !== confirm_password) {
                showToast('⚠️ Las contraseñas no coinciden. Por favor verifícalas.');
                return;
            }

            if (password.length < 6) {
                showToast('⚠️ La contraseña debe tener al menos 6 caracteres.');
                return;
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span>Creando cuenta...</span>';

            const formData = new FormData();
            formData.append('action', 'register');
            formData.append('nombre', nombre);
            formData.append('email', email);
            formData.append('telefono', telefono);
            formData.append('password', password);
            formData.append('confirm_password', confirm_password);
            const csrfInput = registerForm.querySelector('input[name="csrf_token"]');
            if (csrfInput && csrfInput.value) {
                formData.append('csrf_token', csrfInput.value);
            }
            formData.append('is_ajax', '1');

            try {
                const basePath = /\/views\//i.test(window.location.pathname) ? '../' : '';
                const actionUrl = registerForm.getAttribute('action') || `${basePath}Controllers/AuthController.php?action=register`;
                const response = await fetch(actionUrl, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                });
                const data = await response.json();

                if (data.ok || data.success) {
                    showToast(`🎉 ${data.mensaje || data.message}`);
                    setTimeout(() => {
                        window.location.href = data.redirect_url || data.redirect || 'dashboard';
                    }, 1000);
                } else {
                    showToast(`❌ ${data.mensaje || data.message || 'Error al registrarse'}`);
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = `
                        <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" stroke-width="2.2" fill="none">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="8.5" cy="7" r="4"></circle>
                            <line x1="20" y1="8" x2="20" y2="14"></line>
                            <line x1="23" y1="11" x2="17" y2="11"></line>
                        </svg>
                        <span>Registrarme</span>
                    `;
                }
            } catch (err) {
                registerForm.submit();
            }
        });
    }

    // ─── 4. Google Auth Button ───
    const googleBtns = document.querySelectorAll('.btn-google-auth');
    googleBtns.forEach(btn => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            if (btn.disabled || btn.getAttribute('disabled') !== null) {
                showToast('ℹ️ El inicio de sesión con Google estará disponible próximamente.');
                return;
            }

            btn.style.opacity = '0.7';
            showToast('🔄 Conectando con Google...');

            try {
                const basePath = /\/views\//i.test(window.location.pathname) ? '../' : '';
                const res = await fetch(`${basePath}Controllers/AuthController.php?action=google&is_ajax=1`);
                const data = await res.json();
                if (data.ok || data.success) {
                    showToast(`✅ ${data.mensaje || data.message}`);
                    setTimeout(() => {
                        window.location.href = data.redirect_url || data.redirect || 'dashboard';
                    }, 800);
                } else {
                    showToast(`ℹ️ ${data.mensaje || data.message || 'Google Auth no disponible.'}`);
                    btn.style.opacity = '0.65';
                }
            } catch (err) {
                showToast('ℹ️ El servicio de Google no se encuentra disponible.');
                btn.style.opacity = '0.65';
            }
        });
    });

    // ─── 5. Toast Notification System ───
    function showToast(message) {
        let container = document.querySelector('.toast-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'toast-container';
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        toast.className = 'toast-item';
        toast.innerHTML = `
            <div class="toast-content">${message}</div>
            <button class="toast-close" aria-label="Cerrar">&times;</button>
        `;

        container.appendChild(toast);

        requestAnimationFrame(() => {
            toast.classList.add('show');
        });

        const closeBtn = toast.querySelector('.toast-close');
        closeBtn.addEventListener('click', () => removeToast(toast));

        setTimeout(() => {
            removeToast(toast);
        }, 3600);
    }

    function removeToast(toast) {
        toast.classList.remove('show');
        toast.addEventListener('transitionend', () => {
            toast.remove();
        });
    }
});

