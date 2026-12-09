/**
 * Fancy Italian Soda - Dashboard & Software Interactions
 */
document.addEventListener('DOMContentLoaded', () => {

    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta && meta.getAttribute('content')) {
            return meta.getAttribute('content');
        }
        const input = document.querySelector('input[name="csrf_token"]');
        return input ? input.value : '';
    }

    function getAppRoot() {
        const path = window.location.pathname;
        const match = path.match(/^(.*?\/bebidas[\w-]*)/i);
        return match ? match[1] : '';
    }

    // ─── 1. Sidebar Menu Navigation & Tab Switching ───
    const menuItems = document.querySelectorAll('.sidebar-menu-item');
    const tabPanels = document.querySelectorAll('.dashboard-tab-panel');

    function switchDashboardTab(tabId) {
        const cleanId = tabId.replace('#', '');
        const targetPanel = document.getElementById(`panel-${cleanId}`);

        if (targetPanel) {
            tabPanels.forEach(p => p.classList.remove('is-active'));
            targetPanel.classList.add('is-active');

            menuItems.forEach(item => {
                const itemHref = item.getAttribute('href');
                if (itemHref === `#${cleanId}` || (cleanId === 'inicio' && itemHref === 'dashboard')) {
                    item.classList.add('is-active');
                } else {
                    item.classList.remove('is-active');
                }
            });
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }

    menuItems.forEach(item => {
        item.addEventListener('click', (e) => {
            const href = item.getAttribute('href');
            if (href && href.startsWith('#')) {
                e.preventDefault();
                switchDashboardTab(href);
                const sectionName = item.querySelector('span')?.textContent.trim() || 'Sección';
                showToast(`Navegando a: <strong>${sectionName}</strong>`);
            }
        });
    });

    // Enlace "Ver todo →" en Catálogo
    const catalogLink = document.querySelector('.panel-link[href="#catalogo"]');
    if (catalogLink) {
        catalogLink.addEventListener('click', (e) => {
            e.preventDefault();
            switchDashboardTab('catalogo');
        });
    }

    // Clic en tarjeta de Inventario bajo para ver insumos
    const kpiInvCard = document.querySelector('.kpi-card:nth-child(4)');
    if (kpiInvCard) {
        kpiInvCard.style.cursor = 'pointer';
        kpiInvCard.addEventListener('click', () => {
            switchDashboardTab('inventario');
            showToast('📦 Mostrando insumos con alerta de stock bajo.');
        });
    }

    // ─── 2. Quick Add Soda Buttons (+) ───
    const quickAddBtns = document.querySelectorAll('.btn-quick-add');
    quickAddBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const card = btn.closest('.catalog-drink-card');
            const name = card?.querySelector('.drink-name')?.textContent.replace('\n', ' ').trim() || 'Soda Italiana';
            const price = card?.querySelector('.drink-price')?.textContent.trim() || '$ 12.000';

            // Micro-animation
            btn.style.transform = 'scale(1.25)';
            setTimeout(() => {
                btn.style.transform = '';
            }, 180);

            showToast(`🥤 <strong>${name}</strong> seleccionada (${price})`);
        });
    });

    // ─── 3. Modal "Crear nuevo pedido +" y Carrito Rápido ───
    const btnCreateOrder = document.querySelector('.btn-create-order');
    const modal = document.getElementById('newOrderModal');
    const modalClose = document.querySelectorAll('.js-close-modal');

    // Botones "Agregar al carrito" en la tienda (index.php)
    const btnAddCartList = document.querySelectorAll('.btn-add-cart');
    btnAddCartList.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const userMeta = document.querySelector('meta[name="user-logged"]');
            const userLogged = userMeta && userMeta.getAttribute('content') === '1';

            if (!userLogged) {
                showToast('🔒 Debes iniciar sesión para realizar pedidos.');
                setTimeout(() => {
                    window.location.href = `${getAppRoot()}/login`;
                }, 1200);
                return;
            }

            const id = btn.dataset.id;
            const stock = parseInt(btn.dataset.stock || 0, 10);
            const nombre = btn.dataset.nombre || 'Soda Italiana';

            if (stock <= 0) {
                showToast(`⚠️ Lo sentimos, <strong>${nombre}</strong> está agotada temporalmente.`);
                return;
            }

            if (modal) {
                modal.classList.add('is-open');
                const row = modal.querySelector(`.soda-select-item[data-id="${id}"]`);
                if (row) {
                    const qtySpan = row.querySelector('.qty-value');
                    let qty = parseInt(qtySpan.textContent, 10);
                    if (qty < stock) {
                        qtySpan.textContent = (qty + 1).toString();
                        recalculateOrderTotal();
                        showToast(`🥤 <strong>${nombre}</strong> agregada al pedido.`);
                    } else {
                        showToast(`⚠️ Has alcanzado el stock máximo disponible (${stock}) para esta soda.`);
                    }
                }
            }
        });
    });

    if (modal) {
        if (btnCreateOrder) {
            btnCreateOrder.addEventListener('click', (e) => {
                e.preventDefault();
                modal.classList.add('is-open');
            });
        }

        modalClose.forEach(btn => {
            btn.addEventListener('click', () => {
                modal.classList.remove('is-open');
            });
        });

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.remove('is-open');
            }
        });

        // Controles de cantidad dentro del modal (+ / -)
        const qtyButtons = modal.querySelectorAll('.qty-btn');
        qtyButtons.forEach(button => {
            button.addEventListener('click', () => {
                const isPlus = button.classList.contains('qty-plus');
                const row = button.closest('.soda-select-item');
                const qtySpan = row.querySelector('.qty-value');
                const stock = parseInt(row.dataset.stock || 99, 10);
                let qty = parseInt(qtySpan.textContent, 10);

                if (isPlus) {
                    if (qty >= stock) {
                        showToast(`⚠️ Stock máximo alcanzado (${stock} unidades disponibles)`);
                        return;
                    }
                    qty++;
                } else if (qty > 0) {
                    qty--;
                }
                qtySpan.textContent = qty.toString();
                recalculateOrderTotal();
            });
        });

        function recalculateOrderTotal() {
            let total = 0;
            const items = modal.querySelectorAll('.soda-select-item');
            items.forEach(item => {
                const qty = parseInt(item.querySelector('.qty-value')?.textContent || '0', 10);
                const precio = parseFloat(item.dataset.precio || 12000);
                total += qty * precio;
            });
            const totalSpan = modal.querySelector('.order-total-price');
            if (totalSpan) {
                totalSpan.textContent = '$ ' + total.toLocaleString('es-CO');
            }
        }

        // Enviar pedido a PedidoController (sin cliente_id y sin descuento del cliente)
        const submitOrderBtn = modal.querySelector('.btn-submit-order');
        if (submitOrderBtn) {
            submitOrderBtn.addEventListener('click', async (e) => {
                e.preventDefault();
                const items = [];
                let totalQty = 0;

                modal.querySelectorAll('.soda-select-item').forEach(row => {
                    const qty = parseInt(row.querySelector('.qty-value')?.textContent || '0', 10);
                    const prodId = parseInt(row.dataset.id || 0, 10);
                    const precio = parseFloat(row.dataset.precio || 12000);

                    if (qty > 0 && prodId > 0) {
                        totalQty += qty;
                        items.push({
                            producto_id: prodId,
                            cantidad: qty,
                            precio: precio
                        });
                    }
                });

                if (totalQty === 0) {
                    showToast('⚠️ Por favor selecciona al menos una soda con cantidad mayor a cero.');
                    return;
                }

                submitOrderBtn.disabled = true;
                submitOrderBtn.textContent = 'Guardando pedido...';

                const metodoPago = modal.querySelector('#selectPayment')?.value || 'Efectivo';

                const formData = new FormData();
                formData.append('action', 'crear');
                formData.append('csrf_token', getCsrfToken());
                formData.append('metodo_pago', metodoPago);
                formData.append('items', JSON.stringify(items));

                try {
                    const endpoint = `${getAppRoot()}/Controllers/PedidoController.php?action=crear`;
                    const response = await fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-Token': getCsrfToken()
                        },
                        body: formData
                    });
                    const data = await response.json();

                    if (data.ok || data.success) {
                        modal.classList.remove('is-open');
                        showToast(`🎉 ¡${data.mensaje || data.message}! Total: ${data.total_formateado}`);

                        // 1. Descontar en vivo el stock en las tarjetas mostradas en index.php
                        items.forEach(it => {
                            const card = document.querySelector(`.product-card[data-id="${it.producto_id}"]`);
                            if (card) {
                                const curStock = parseInt(card.dataset.stock || 0, 10);
                                const newStock = Math.max(0, curStock - it.cantidad);
                                card.dataset.stock = newStock;
                                const stockSpan = card.querySelector('.stock-num');
                                if (stockSpan) stockSpan.textContent = newStock;
                                const btnAdd = card.querySelector('.btn-add-cart');
                                if (btnAdd) btnAdd.dataset.stock = newStock;
                                if (newStock <= 0 && btnAdd) {
                                    btnAdd.outerHTML = '<span style="font-size: 11px; color: #dc2626; font-weight: 700;">Agotado</span>';
                                }
                            }

                            // Descontar también en la fila correspondiente del modal
                            const modalItem = modal.querySelector(`.soda-select-item[data-id="${it.producto_id}"]`);
                            if (modalItem) {
                                const curStock = parseInt(modalItem.dataset.stock || 0, 10);
                                const newStock = Math.max(0, curStock - it.cantidad);
                                modalItem.dataset.stock = newStock;
                                const limitSpan = modalItem.querySelector('.item-stock-limit');
                                if (limitSpan) limitSpan.textContent = newStock;
                            }
                        });

                        // 2. Vaciar el carrito del modal
                        modal.querySelectorAll('.qty-value').forEach(q => q.textContent = '0');
                        recalculateOrderTotal();

                        // 3. Actualizar contadores del dashboard en vivo si están visibles
                        const ventasValEl = document.querySelector('.kpi-card:nth-child(1) .kpi-value');
                        const pedidosValEl = document.querySelector('.kpi-card:nth-child(2) .kpi-value');

                        if (ventasValEl && data.total) {
                            let currVentas = parseInt(ventasValEl.textContent.replace(/[^0-9]/g, ''), 10) || 285000;
                            currVentas += data.total;
                            ventasValEl.textContent = '$ ' + currVentas.toLocaleString('es-CO');
                        }

                        if (pedidosValEl) {
                            let currPedidos = parseInt(pedidosValEl.textContent.trim(), 10) || 18;
                            currPedidos++;
                            pedidosValEl.textContent = currPedidos.toString();
                        }
                    } else {
                        showToast(`❌ ${data.mensaje || data.message || 'Error al guardar pedido'}`);
                    }
                } catch (err) {
                    showToast('❌ Error de conexión al registrar el pedido.');
                } finally {
                    submitOrderBtn.disabled = false;
                    submitOrderBtn.textContent = 'Confirmar Pedido ✓';
                }
            });
        }
    }

    // ─── 4. Chart Tooltips (Ventas de la semana) ───
    const chartPoints = document.querySelectorAll('.chart-point');
    const tooltip = document.getElementById('chartTooltip');

    if (tooltip) {
        chartPoints.forEach(point => {
            point.addEventListener('mouseenter', (e) => {
                const day = point.getAttribute('data-day');
                const val = point.getAttribute('data-val');
                tooltip.innerHTML = `<strong>${day}:</strong> $ ${val}`;
                tooltip.classList.add('visible');

                const rect = point.getBoundingClientRect();
                const parentRect = tooltip.parentElement.getBoundingClientRect();
                tooltip.style.left = `${rect.left - parentRect.left + 5}px`;
                tooltip.style.top = `${rect.top - parentRect.top - 10}px`;
            });

            point.addEventListener('mouseleave', () => {
                tooltip.classList.remove('visible');
            });
        });
    }

    // ─── 5. User Profile Dropdown (clic, clic afuera y tecla Esc) ───
    const userProfileBtn = document.getElementById('userProfileBtn');
    const userDropdownMenu = document.getElementById('userDropdownMenu');

    if (userProfileBtn && userDropdownMenu && !window.__sodaUserMenuBound) {
        window.__sodaUserMenuBound = true;
        userProfileBtn.addEventListener('click', (e) => {
            if (e.target.closest('.user-dropdown-menu')) return;
            e.stopPropagation();
            const isOpen = userDropdownMenu.classList.toggle('show');
            if (isOpen) {
                const notifPanel = document.getElementById('notifDropdownPanel');
                const notifBtn = document.getElementById('notifBellBtn');
                if (notifPanel) notifPanel.classList.remove('show');
                if (notifBtn) notifBtn.setAttribute('aria-expanded', 'false');
            }
            userProfileBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        document.addEventListener('click', (e) => {
            if (!userProfileBtn.contains(e.target)) {
                userDropdownMenu.classList.remove('show');
                userProfileBtn.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && userDropdownMenu.classList.contains('show')) {
                userDropdownMenu.classList.remove('show');
                userProfileBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // ─── 7. Toast Notification System ───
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

    // ─── 8. Sidebar Menu Navigation Feedback ───
    const sidebarMenuItems = document.querySelectorAll('.sidebar-menu-item');
    sidebarMenuItems.forEach(item => {
        item.addEventListener('click', (e) => {
            const href = item.getAttribute('href');
            if (href && href.startsWith('#')) {
                e.preventDefault();
                sidebarMenuItems.forEach(i => i.classList.remove('is-active'));
                item.classList.add('is-active');
                const sectionName = item.querySelector('span')?.textContent.trim() || 'Sección';
                showToast(`📂 Visualizando módulo: <strong>${sectionName}</strong>`);
            }
        });
    });

    // ─── 9. Cambio de Estado de Pedidos en Tiempo Real (Admin Dashboard) ───
    const statusSelects = document.querySelectorAll('.js-select-estado');
    statusSelects.forEach(select => {
        select.addEventListener('change', async (e) => {
            const pedidoId = select.dataset.id;
            const nuevoEstado = select.value;
            const originalVal = select.getAttribute('data-prev') || select.value;

            select.disabled = true;
            select.style.opacity = '0.6';

            const formData = new FormData();
            formData.append('action', 'cambiar_estado');
            formData.append('id', pedidoId);
            formData.append('estado', nuevoEstado);
            formData.append('csrf_token', getCsrfToken());

            try {
                const endpoint = `${getAppRoot()}/Controllers/PedidoController.php?action=cambiar_estado`;
                const response = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-Token': getCsrfToken()
                    },
                    body: formData
                });
                const data = await response.json();

                if (data.ok || data.success) {
                    select.setAttribute('data-prev', nuevoEstado);

                    // Actualizar el badge en la fila correspondiente
                    const badge = document.getElementById(`badge-estado-${pedidoId}`);
                    if (badge) {
                        badge.className = `pedidos-badge js-status-badge badge-${nuevoEstado}`;
                        badge.textContent = nuevoEstado.charAt(0).toUpperCase() + nuevoEstado.slice(1);
                    }

                    // Reconfigurar opciones según la máquina de estados
                    if (nuevoEstado === 'preparando') {
                        select.innerHTML = `
                            <option value="preparando" selected>Preparando 🍓</option>
                            <option value="entregado">Entregado ✓</option>
                            <option value="cancelado">Cancelado ✕</option>
                        `;
                        select.disabled = false;
                        select.style.opacity = '1';
                        select.style.cursor = 'default';
                    } else if (nuevoEstado === 'entregado' || nuevoEstado === 'cancelado' || nuevoEstado === 'completado') {
                        const labelText = nuevoEstado === 'cancelado' ? 'Cancelado ✕' : 'Entregado ✓';
                        select.innerHTML = `<option value="${nuevoEstado}" selected>${labelText}</option>`;
                        select.disabled = true;
                        select.style.opacity = '0.65';
                        select.style.cursor = 'not-allowed';
                        select.setAttribute('title', 'Estado final (no modificable)');
                    } else {
                        select.disabled = false;
                        select.style.opacity = '1';
                    }

                    showToast(`✅ ${data.mensaje || 'Estado de pedido actualizado.'}`);
                } else {
                    showToast(`❌ ${data.mensaje || 'No se pudo actualizar el estado.'}`);
                    select.value = originalVal;
                    select.disabled = false;
                    select.style.opacity = '1';
                }
            } catch (err) {
                showToast('❌ Error de conexión al actualizar el pedido.');
                select.value = originalVal;
                select.disabled = false;
                select.style.opacity = '1';
            }
        });

        // Guardar valor inicial para restaurar en caso de error
        select.setAttribute('data-prev', select.value);
    });

    // ─── 10. Alternar Favoritos desde Tarjetas (index.php) ───
    const favButtons = document.querySelectorAll('.btn-card-fav');
    favButtons.forEach(btn => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            e.stopPropagation();

            const userMeta = document.querySelector('meta[name="user-logged"]');
            const userLogged = userMeta && userMeta.getAttribute('content') === '1';

            if (!userLogged) {
                showToast('🔒 Inicia sesión para guardar tus sodas favoritas.');
                setTimeout(() => {
                    window.location.href = `${getAppRoot()}/login`;
                }, 1000);
                return;
            }

            const prodId = btn.dataset.id;
            const prodNombre = btn.dataset.nombre || 'Soda';
            btn.disabled = true;

            const formData = new FormData();
            formData.append('action', 'toggle');
            formData.append('producto_id', prodId);
            formData.append('csrf_token', getCsrfToken());

            try {
                const response = await fetch(`${getAppRoot()}/Controllers/FavoritoController.php?action=toggle`, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-Token': getCsrfToken()
                    },
                    body: formData
                });
                const data = await response.json();

                if (data.ok || data.success) {
                    const isFav = !!data.es_favorito;
                    btn.classList.toggle('is-favorite', isFav);
                    btn.setAttribute('aria-label', isFav ? 'Quitar de favoritos' : 'Agregar a favoritos');
                    btn.setAttribute('title', isFav ? 'Quitar de favoritos' : 'Agregar a favoritos');
                    btn.style.transform = 'scale(1.25)';
                    setTimeout(() => { btn.style.transform = ''; }, 200);

                    showToast(isFav ? `❤️ <strong>${prodNombre}</strong> guardada en tus favoritos.` : `🤍 <strong>${prodNombre}</strong> removida de favoritos.`);
                } else {
                    showToast(`⚠️ ${data.mensaje || 'Error al actualizar favoritos.'}`);
                }
            } catch (err) {
                showToast('❌ Error de conexión al actualizar favoritos.');
            } finally {
                btn.disabled = false;
            }
        });
    });

    // ─── 11. Menú Móvil Hamburguesa ───
    const hamburgerBtn = document.querySelector('.btn-nav-hamburger');
    const navLinks = document.querySelector('.nav-links');
    if (hamburgerBtn && navLinks) {
        hamburgerBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            navLinks.classList.toggle('is-open');
        });

        document.addEventListener('click', (e) => {
            if (!navLinks.contains(e.target) && !hamburgerBtn.contains(e.target)) {
                navLinks.classList.remove('is-open');
            }
        });
    }

    // ─── 12. Buscador en Navbar (En Vivo en index.php o Redirección a catalogo.php) ───
    const navSearchForm = document.querySelector('.nav-search-form');
    const navSearchInput = document.querySelector('.nav-search-input');
    if (navSearchInput) {
        navSearchInput.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase().trim();
            const productCards = document.querySelectorAll('.product-card');
            if (productCards.length > 0) {
                productCards.forEach(card => {
                    const nombre = (card.dataset.nombre || '').toLowerCase();
                    const desc = (card.querySelector('.product-desc')?.textContent || '').toLowerCase();
                    const matches = nombre.includes(query) || desc.includes(query);
                    card.style.display = matches ? 'flex' : 'none';
                });
            }
        });

        if (navSearchForm) {
            navSearchForm.addEventListener('submit', (e) => {
                const userMeta = document.querySelector('meta[name="user-logged"]');
                const userLogged = userMeta && userMeta.getAttribute('content') === '1';
                const query = navSearchInput.value.trim();

                // Si no está logueado y estamos en index.php, filtrar localmente y hacer scroll a productos
                if (!userLogged && document.querySelector('.products-section')) {
                    e.preventDefault();
                    const target = document.getElementById('productos');
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth' });
                    }
                    if (typeof showToast === 'function' && query) {
                        showToast(`🔍 Filtrando productos por: <strong>${query}</strong>`);
                    }
                }
            });
        }
    }

    // ─── 13. Formulario Público de Contacto (Fetch + CSRF sin recargar) ───
    const formContacto = document.getElementById('formContacto');
    const contactoMensaje = document.getElementById('contactoMensaje');
    const contactoCharCount = document.getElementById('contactoCharCount');
    const contactoFeedback = document.getElementById('contactoFeedback');
    const btnEnviarContacto = document.getElementById('btnEnviarContacto');

    if (contactoMensaje && contactoCharCount) {
        contactoMensaje.addEventListener('input', () => {
            contactoCharCount.textContent = String(contactoMensaje.value.length);
        });
    }

    if (formContacto) {
        formContacto.addEventListener('submit', async (e) => {
            e.preventDefault();

            const showFeedback = (msg, isSuccess) => {
                if (!contactoFeedback) return;
                contactoFeedback.textContent = msg;
                contactoFeedback.classList.remove('is-success', 'is-error');
                contactoFeedback.classList.add('is-visible', isSuccess ? 'is-success' : 'is-error');
            };

            const csrf = getCsrfToken();
            const formData = new FormData(formContacto);
            formData.set('csrf_token', csrf);

            if (btnEnviarContacto) {
                btnEnviarContacto.disabled = true;
                btnEnviarContacto.dataset.originalHtml = btnEnviarContacto.innerHTML;
                btnEnviarContacto.innerHTML = '<span>Enviando...</span>';
            }

            try {
                const response = await fetch(`${getAppRoot()}/Controllers/ContactoController.php?action=enviar`, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-Token': csrf
                    },
                    body: formData
                });
                const data = await response.json();

                if (response.ok && (data.ok || data.success)) {
                    showFeedback(data.mensaje || '¡Mensaje enviado correctamente!', true);
                    formContacto.reset();
                    if (contactoCharCount) contactoCharCount.textContent = '0';
                } else {
                    showFeedback(data.mensaje || 'No se pudo enviar tu mensaje. Verifica los campos.', false);
                }
            } catch (err) {
                showFeedback('Error de conexión al enviar el mensaje. Intenta de nuevo.', false);
            } finally {
                if (btnEnviarContacto) {
                    btnEnviarContacto.disabled = false;
                    if (btnEnviarContacto.dataset.originalHtml) {
                        btnEnviarContacto.innerHTML = btnEnviarContacto.dataset.originalHtml;
                    }
                }
            }
        });
    }

    // ─── 14. Admin: Marcar Mensajes de Contacto como Leídos (Fetch + CSRF) ───
    const btnsMarcarLeido = document.querySelectorAll('.js-marcar-leido');
    btnsMarcarLeido.forEach(btn => {
        btn.addEventListener('click', async () => {
            const msgId = btn.dataset.id;
            if (!msgId) return;

            btn.disabled = true;
            const csrf = getCsrfToken();
            const formData = new FormData();
            formData.append('id', msgId);
            formData.append('csrf_token', csrf);

            try {
                const response = await fetch(`${getAppRoot()}/Controllers/ContactoController.php?action=marcar_leido`, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-Token': csrf
                    },
                    body: formData
                });
                const data = await response.json();

                if (response.ok && (data.ok || data.success)) {
                    const row = btn.closest('tr');
                    const badge = row?.querySelector('.js-contacto-badge');
                    if (badge) {
                        badge.textContent = 'Leído';
                        badge.classList.remove('badge-pendiente');
                        badge.classList.add('badge-entregado');
                    }
                    btn.textContent = 'Leído ✓';
                    btn.style.opacity = '0.55';
                    btn.style.cursor = 'default';

                    const unreadCounter = document.getElementById('contactoUnreadCount');
                    if (unreadCounter) {
                        const curr = Math.max(0, parseInt(unreadCounter.textContent || '0', 10) - 1);
                        unreadCounter.textContent = String(curr);
                    }
                    if (typeof showToast === 'function') {
                        showToast('✓ Mensaje marcado como leído.');
                    }
                } else {
                    btn.disabled = false;
                    if (typeof showToast === 'function') {
                        showToast(`⚠️ ${data.mensaje || 'No se pudo marcar como leído.'}`);
                    }
                }
            } catch (err) {
                btn.disabled = false;
                if (typeof showToast === 'function') {
                    showToast('❌ Error de conexión al actualizar el mensaje.');
                }
            }
        });
    });
});
