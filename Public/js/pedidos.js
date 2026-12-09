/**
 * Fancy Italian Soda - Módulo Interactivo de Pedidos (pedidos.js)
 * Rediseño Fase 22 — Selección de sodas, personalizaciones, método de pago y guardado en MySQL
 */

document.addEventListener('DOMContentLoaded', () => {

    // Helper para obtener la raíz de la app web
    function getAppRoot() {
        const path = window.location.pathname;
        const match = path.match(/^(.*?\/bebidas[\w-]*)/i);
        return match ? match[1] : '';
    }

    // Helper para obtener el token CSRF
    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta && meta.getAttribute('content')) {
            return meta.getAttribute('content');
        }
        const input = document.querySelector('input[name="csrf_token"]');
        return input ? input.value : '';
    }

    // Escapar HTML para renderizado seguro
    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // Estado reactivo del pedido (inicia vacío y sincronizado con la vista)
    const orderState = {
        items: [],
        tamano: '16 oz',
        metodoPago: 'Efectivo',
        extras: {
            perlas: { nombre: 'Perlas explosivas', precio: 2000, activo: false },
            chantilly: { nombre: 'Crema chantilly', precio: 2000, activo: false },
            fruta: { nombre: 'Fruta natural', precio: 1500, activo: false }
        }
    };

    // Referencias al DOM
    const itemsListContainer = document.getElementById('summaryItemsList');
    const subtotalEl = document.getElementById('summarySubtotal');
    const extrasEl = document.getElementById('summaryExtras');
    const totalPagarEl = document.getElementById('summaryTotalPagar');
    const drinkCards = document.querySelectorAll('.ped-drink-card');
    const categoryPills = document.querySelectorAll('.ped-cat-pill');
    const sizePills = document.querySelectorAll('.size-pill');
    const paymentPills = document.querySelectorAll('.payment-pill');
    const extraCheckboxes = document.querySelectorAll('.extra-item-line');
    const btnConfirmar = document.getElementById('btnConfirmarPedido');
    const btnCancelar = document.getElementById('btnCancelarPedido');
    const cancelConfirmInline = document.getElementById('cancelConfirmInline');
    const btnCancelInlineNo = document.getElementById('btnCancelInlineNo');
    const btnCancelInlineYes = document.getElementById('btnCancelInlineYes');
    const subnavBtns = document.querySelectorAll('.subnav-btn');
    const btnGoNuevoPedido = document.getElementById('btnGoNuevoPedido');

    // Banner de confirmación exitosa
    const successBanner = document.getElementById('orderSuccessBanner');
    const successCodeEl = document.getElementById('orderSuccessCode');
    const successDetailEl = document.getElementById('orderSuccessDetail');
    const btnVerPedidosProceso = document.getElementById('btnVerPedidosProceso');
    const btnCerrarSuccessBanner = document.getElementById('btnCerrarSuccessBanner');

    // Botón flotante móvil
    const mobileCartFab = document.getElementById('mobileCartFab');
    const mobileCartFabText = document.getElementById('mobileCartFabText');
    const summaryPanel = document.getElementById('pedSummaryPanel');

    let currentTab = 'nuevo';

    // ─── 1. Formateador de moneda colombiana ───
    function formatCurrency(val) {
        return '$ ' + Number(val || 0).toLocaleString('es-CO');
    }

    // ─── SVG del estado vacío (vaso de soda rosado con destellos burdeos) ───
    function buildEmptyCartSvg() {
        return `
            <svg class="summary-empty-cup" viewBox="0 0 88 88" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <!-- Destellos burdeos decorativos -->
                <path d="M18 22L20 16L22 22L28 24L22 26L20 32L18 26L12 24L18 22Z" fill="#7a1238" opacity="0.85"/>
                <path d="M71 18L72.4 14L73.8 18L77.8 19.4L73.8 20.8L72.4 24.8L71 20.8L67 19.4L71 18Z" fill="#c9a14a"/>
                <circle cx="72" cy="48" r="2.6" fill="#7a1238" opacity="0.45"/>
                <circle cx="15" cy="54" r="2.2" fill="#c9a14a" opacity="0.7"/>
                <!-- Pajilla dorada -->
                <path d="M50 11L46 31" stroke="#c9a14a" stroke-width="3.6" stroke-linecap="round"/>
                <path d="M50 11L56 9.5" stroke="#c9a14a" stroke-width="3.6" stroke-linecap="round"/>
                <!-- Tapa domo -->
                <path d="M27 32C27 22.6 34.6 15 44 15C53.4 15 61 22.6 61 32" fill="#ffeaf0" stroke="#e8a4b8" stroke-width="2"/>
                <!-- Borde del vaso -->
                <rect x="24" y="30" width="40" height="5.5" rx="2.75" fill="#ffd8e4" stroke="#7a1238" stroke-width="1.8"/>
                <!-- Cuerpo del vaso -->
                <path d="M27.5 35.5H60.5L56.2 73.5C55.9 76.1 53.7 78 51.1 78H36.9C34.3 78 32.1 76.1 31.8 73.5L27.5 35.5Z" fill="#fff5f8" stroke="#7a1238" stroke-width="1.8" stroke-linejoin="round"/>
                <!-- Líquido rosado degradado -->
                <path d="M29.8 47H58.2L55.1 72.8C54.9 74.6 53.3 76 51.5 76H36.5C34.7 76 33.1 74.6 32.9 72.8L29.8 47Z" fill="#f7b3c8"/>
                <!-- Hielos y burbujas -->
                <rect x="35" y="49" width="9" height="9" rx="2.5" transform="rotate(-12 35 49)" fill="#ffffff" fill-opacity="0.72"/>
                <rect x="46" y="52" width="8.5" height="8.5" rx="2.5" transform="rotate(14 46 52)" fill="#ffffff" fill-opacity="0.65"/>
                <circle cx="40" cy="67" r="2.2" fill="#7a1238" opacity="0.35"/>
                <circle cx="48" cy="64" r="1.8" fill="#ffffff" opacity="0.85"/>
                <circle cx="44" cy="71" r="1.5" fill="#7a1238" opacity="0.3"/>
            </svg>
        `;
    }

    // ─── 2. Recalcular y Renderizar Totales y Carrito ───
    function renderOrder() {
        let subtotal = 0;
        let totalUnits = 0;
        orderState.items.forEach(item => {
            subtotal += (item.precio * item.cantidad);
            totalUnits += item.cantidad;
        });

        let extrasTotal = 0;
        Object.values(orderState.extras).forEach(extra => {
            if (extra.activo) {
                extrasTotal += extra.precio;
            }
        });

        const totalFinal = subtotal + extrasTotal;

        if (subtotalEl) subtotalEl.textContent = formatCurrency(subtotal);
        if (extrasEl) extrasEl.textContent = formatCurrency(extrasTotal);
        if (totalPagarEl) totalPagarEl.textContent = formatCurrency(totalFinal);

        // Actualizar botón flotante móvil
        if (mobileCartFab && mobileCartFabText) {
            mobileCartFabText.textContent = `Ver pedido (${totalUnits})`;
            mobileCartFab.hidden = !(totalUnits > 0 && currentTab === 'nuevo');
        }

        // Ocultar confirmación inline si el carrito quedó vacío
        if (orderState.items.length === 0 && cancelConfirmInline) {
            cancelConfirmInline.hidden = true;
        }

        // Renderizar lista de artículos en el panel derecho
        if (itemsListContainer) {
            if (orderState.items.length === 0) {
                itemsListContainer.innerHTML = `
                    <div class="summary-empty-state">
                        ${buildEmptyCartSvg()}
                        <p class="summary-empty-text">
                            No has seleccionado ninguna bebida aún.<br>
                            Haz clic en el botón <strong>+</strong> de cualquier soda.
                        </p>
                    </div>
                `;
            } else {
                itemsListContainer.innerHTML = orderState.items.map(item => `
                    <div class="summary-item-row" data-id="${item.id}">
                        <img class="summary-item-img" src="${escapeHtml(item.imagen)}" alt="${escapeHtml(item.nombre)}">
                        <div class="summary-item-info">
                            <span class="summary-item-name" title="${escapeHtml(item.nombre)}">${escapeHtml(item.nombre)}</span>
                            <span class="summary-item-size">Tamaño: ${escapeHtml(orderState.tamano)}</span>
                        </div>
                        <div class="summary-item-right">
                            <span class="summary-item-price">${formatCurrency(item.precio * item.cantidad)}</span>
                            <div class="summary-item-controls">
                                <div class="summary-qty-box">
                                    <button type="button" class="summary-qty-btn js-item-minus" data-id="${item.id}" aria-label="Restar uno">−</button>
                                    <span class="summary-qty-val">${item.cantidad}</span>
                                    <button type="button" class="summary-qty-btn js-item-plus" data-id="${item.id}" aria-label="Sumar uno">+</button>
                                </div>
                                <button type="button" class="btn-remove-item js-item-remove" data-id="${item.id}" title="Eliminar del pedido" aria-label="Eliminar ${escapeHtml(item.nombre)}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                `).join('');

                itemsListContainer.querySelectorAll('.js-item-minus').forEach(btn => {
                    btn.addEventListener('click', () => {
                        changeQuantity(parseInt(btn.dataset.id, 10), -1);
                    });
                });

                itemsListContainer.querySelectorAll('.js-item-plus').forEach(btn => {
                    btn.addEventListener('click', () => {
                        changeQuantity(parseInt(btn.dataset.id, 10), 1);
                    });
                });

                itemsListContainer.querySelectorAll('.js-item-remove').forEach(btn => {
                    btn.addEventListener('click', () => {
                        removeItem(parseInt(btn.dataset.id, 10));
                    });
                });
            }
        }

        syncCardsState();
    }

    // ─── 3. Sincronizar Tarjetas del Catálogo con el Carrito y Stock ───
    function syncCardsState() {
        drinkCards.forEach(card => {
            const id = parseInt(card.dataset.id, 10);
            const stock = parseInt(card.dataset.stock || 0, 10);
            const precio = parseFloat(card.dataset.precio || 12000);
            const nombre = card.dataset.nombre || 'Soda Italiana';
            const found = orderState.items.find(i => i.id === id);

            const cornerBadge = card.querySelector('.ped-qty-corner-badge');
            const footer = card.querySelector('.ped-drink-card-footer');

            card.classList.toggle('is-out-of-stock', stock <= 0);

            if (found && found.cantidad > 0) {
                card.classList.add('is-selected');
                if (!cornerBadge) {
                    const b = document.createElement('span');
                    b.className = 'ped-qty-corner-badge';
                    b.textContent = `×${found.cantidad}`;
                    card.appendChild(b);
                } else {
                    cornerBadge.textContent = `×${found.cantidad}`;
                }
            } else {
                card.classList.remove('is-selected');
                if (cornerBadge) cornerBadge.remove();
            }

            if (footer) {
                if (stock <= 0) {
                    footer.innerHTML = `
                        <span class="ped-drink-price">${formatCurrency(precio)}</span>
                        <div class="ped-agotado-wrap">
                            <span class="badge-agotado">Agotado</span>
                            <button class="btn-round-add is-disabled" type="button" disabled aria-label="Producto agotado">+</button>
                        </div>
                    `;
                } else {
                    const existingBtn = footer.querySelector('.js-card-add');
                    if (!existingBtn) {
                        footer.innerHTML = `
                            <span class="ped-drink-price">${formatCurrency(precio)}</span>
                            <button class="btn-round-add js-card-add" data-id="${id}" type="button" title="Agregar ${escapeHtml(nombre)}" aria-label="Agregar ${escapeHtml(nombre)}">+</button>
                        `;
                        bindCardAddButton(card);
                    }
                }
            }
        });
    }

    function bindCardAddButton(card) {
        const addBtn = card.querySelector('.js-card-add');
        if (addBtn && !addBtn.dataset.bound) {
            addBtn.dataset.bound = '1';
            addBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                addItemFromCard(card);
            });
        }
    }

    // Destello de borde dorado breve al agregar una bebida
    function flashCardGoldenBorder(card) {
        card.classList.remove('is-just-added');
        void card.offsetWidth; // Reiniciar animación CSS
        card.classList.add('is-just-added');
        clearTimeout(card._goldTimer);
        card._goldTimer = setTimeout(() => {
            card.classList.remove('is-just-added');
        }, 720);
    }

    // ─── 4. Operaciones con Ítems del Pedido ───
    function addItemFromCard(card) {
        const id = parseInt(card.dataset.id, 10);
        const stock = parseInt(card.dataset.stock || 0, 10);
        const nombre = card.dataset.nombre || 'Soda Italiana';
        const precio = parseFloat(card.dataset.precio || 12000);
        const imagen = card.dataset.imagen || '';

        if (stock <= 0) {
            showToast(`Lo sentimos, <strong>${escapeHtml(nombre)}</strong> se encuentra agotada.`);
            return;
        }

        const existing = orderState.items.find(i => i.id === id);
        if (existing) {
            if (existing.cantidad >= stock) {
                showToast(`Stock máximo alcanzado para <strong>${escapeHtml(nombre)}</strong> (${stock} disponibles).`);
                return;
            }
            existing.cantidad += 1;
        } else {
            orderState.items.push({ id, nombre, precio, cantidad: 1, imagen });
        }

        flashCardGoldenBorder(card);
        renderOrder();
    }

    function changeQuantity(id, delta) {
        const index = orderState.items.findIndex(i => i.id === id);
        if (index !== -1) {
            const card = document.querySelector(`.ped-drink-card[data-id="${id}"]`);
            const stock = card ? parseInt(card.dataset.stock || 0, 10) : 999;

            if (delta > 0 && orderState.items[index].cantidad >= stock) {
                showToast(`Stock máximo alcanzado (${stock} disponibles de <strong>${escapeHtml(orderState.items[index].nombre)}</strong>).`);
                return;
            }

            orderState.items[index].cantidad += delta;
            if (orderState.items[index].cantidad <= 0) {
                orderState.items.splice(index, 1);
            }
            renderOrder();
        }
    }

    function removeItem(id) {
        const index = orderState.items.findIndex(i => i.id === id);
        if (index !== -1) {
            orderState.items.splice(index, 1);
            renderOrder();
        }
    }

    // ─── 5. Eventos de Tarjetas (botón + y clic en tarjeta) ───
    drinkCards.forEach(card => {
        bindCardAddButton(card);
        card.addEventListener('click', (e) => {
            if (e.target.closest('button')) return;
            addItemFromCard(card);
        });
    });

    // ─── 6. Filtros de Categorías ("Todas" activa por defecto) ───
    categoryPills.forEach(pill => {
        pill.addEventListener('click', () => {
            categoryPills.forEach(p => {
                p.classList.remove('is-active');
                p.setAttribute('aria-selected', 'false');
            });
            pill.classList.add('is-active');
            pill.setAttribute('aria-selected', 'true');

            const selectedCat = pill.dataset.cat || 'todas';

            drinkCards.forEach(card => {
                const cardCat = (card.dataset.categoria || '').toLowerCase();
                if (selectedCat === 'todas' || cardCat.includes(selectedCat)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    // ─── 7. Selector de Tamaño (12 oz, 16 oz, 22 oz) ───
    sizePills.forEach(pill => {
        pill.addEventListener('click', () => {
            sizePills.forEach(p => {
                p.classList.remove('is-active');
                p.setAttribute('aria-pressed', 'false');
            });
            pill.classList.add('is-active');
            pill.setAttribute('aria-pressed', 'true');
            orderState.tamano = pill.dataset.size || '16 oz';
            renderOrder();
        });
    });

    // ─── 8. Selector de Extras ───
    function toggleExtraRow(row) {
        const extraKey = row.dataset.extra;
        if (orderState.extras[extraKey]) {
            orderState.extras[extraKey].activo = !orderState.extras[extraKey].activo;
            const isChecked = orderState.extras[extraKey].activo;

            const checkbox = row.querySelector('.custom-checkbox');
            if (checkbox) {
                checkbox.classList.toggle('checked', isChecked);
            }
            row.setAttribute('aria-checked', isChecked ? 'true' : 'false');
            renderOrder();
        }
    }

    extraCheckboxes.forEach(row => {
        row.addEventListener('click', () => toggleExtraRow(row));
        row.addEventListener('keydown', (e) => {
            if (e.key === ' ' || e.key === 'Enter') {
                e.preventDefault();
                toggleExtraRow(row);
            }
        });
    });

    // ─── 9. Selector de Método de Pago (Efectivo, Nequi, Tarjeta) ───
    paymentPills.forEach(pill => {
        pill.addEventListener('click', () => {
            paymentPills.forEach(p => {
                p.classList.remove('is-active');
                p.setAttribute('aria-pressed', 'false');
            });
            pill.classList.add('is-active');
            pill.setAttribute('aria-pressed', 'true');
            orderState.metodoPago = pill.dataset.method || 'Efectivo';
        });
    });

    // ─── 10. Botón Cancelar Pedido (confirmación inline limpia) ───
    function limpiarPedidoActual() {
        orderState.items = [];
        Object.keys(orderState.extras).forEach(k => {
            orderState.extras[k].activo = false;
        });
        extraCheckboxes.forEach(row => {
            const cb = row.querySelector('.custom-checkbox');
            if (cb) cb.classList.remove('checked');
            row.setAttribute('aria-checked', 'false');
        });
        if (cancelConfirmInline) cancelConfirmInline.hidden = true;
        renderOrder();
    }

    if (btnCancelar) {
        btnCancelar.addEventListener('click', () => {
            if (orderState.items.length === 0) {
                showToast('El pedido ya se encuentra vacío.');
                return;
            }
            if (cancelConfirmInline) {
                cancelConfirmInline.hidden = !cancelConfirmInline.hidden;
            }
        });
    }

    if (btnCancelInlineNo && cancelConfirmInline) {
        btnCancelInlineNo.addEventListener('click', () => {
            cancelConfirmInline.hidden = true;
        });
    }

    if (btnCancelInlineYes) {
        btnCancelInlineYes.addEventListener('click', () => {
            limpiarPedidoActual();
            showToast('Pedido vaciado correctamente.');
        });
    }

    // ─── 11. Botón Confirmar Pedido (Envío a Base de Datos con CSRF) ───
    const confirmBtnDefaultHtml = `
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="9 12 11.5 14.5 16 9.5"></polyline>
        </svg>
        <span>Confirmar Pedido</span>
    `;

    if (btnConfirmar) {
        btnConfirmar.addEventListener('click', async () => {
            if (orderState.items.length === 0) {
                showToast('Agrega al menos una soda antes de confirmar.');
                return;
            }

            if (cancelConfirmInline) cancelConfirmInline.hidden = true;

            btnConfirmar.disabled = true;
            btnConfirmar.innerHTML = '<span>Guardando pedido...</span>';

            let extrasTotal = 0;
            Object.values(orderState.extras).forEach(e => {
                if (e.activo) extrasTotal += e.precio;
            });

            const metodoSeleccionado = orderState.metodoPago || 'Efectivo';

            const formData = new FormData();
            formData.append('action', 'crear');
            formData.append('csrf_token', getCsrfToken());
            formData.append('metodo_pago', metodoSeleccionado);
            formData.append('tamano', orderState.tamano);
            Object.entries(orderState.extras).forEach(([key, extra]) => {
                if (extra.activo) {
                    formData.append('extras[]', key);
                }
            });
            formData.append('items', JSON.stringify(orderState.items.map(i => ({
                producto_id: i.id,
                cantidad: i.cantidad,
                precio: i.precio,
                notas: orderState.tamano
            }))));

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
                    const codigo = data.codigo_pedido || (data.data && data.data.codigo_pedido) || 'PED-000000';
                    const totalFmt = data.total_formateado || (data.data && data.data.total_formateado) || '';

                    // 1. Actualizar stock en vivo en las tarjetas
                    orderState.items.forEach(purchased => {
                        const card = document.querySelector(`.ped-drink-card[data-id="${purchased.id}"]`);
                        if (card) {
                            const curStock = parseInt(card.dataset.stock || 0, 10);
                            const newStock = Math.max(0, curStock - purchased.cantidad);
                            card.dataset.stock = newStock;
                            const stockSpan = card.querySelector('.js-card-stock-val');
                            if (stockSpan) stockSpan.textContent = newStock;
                        }
                    });

                    // 2. Vaciar carrito y resetear extras
                    limpiarPedidoActual();

                    // 3. Mostrar banner inline bonito con código PED-XXXXXX (sin alert())
                    const pedidoId = (data.data && data.data.pedido_id) || data.pedido_id || null;
                    const btnSuccessTicket = document.getElementById('btnSuccessVerTicket');
                    if (btnSuccessTicket) {
                        btnSuccessTicket.dataset.id = pedidoId || '';
                    }

                    if (successBanner && successCodeEl && successDetailEl) {
                        successCodeEl.textContent = codigo;
                        successDetailEl.textContent = `Total: ${totalFmt} · Pago con ${metodoSeleccionado} · Estado: Pendiente.`;
                        successBanner.hidden = false;
                        successBanner.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }

                    // 4. Abrir automáticamente el ticket del pedido recién creado (Fase 28)
                    if (pedidoId && typeof window.mostrarTicket === 'function') {
                        setTimeout(() => {
                            window.mostrarTicket(pedidoId);
                        }, 300);
                    }
                } else {
                    showToast(escapeHtml(data.mensaje || data.message || 'No se pudo guardar el pedido.'));
                }
            } catch (err) {
                showToast('Error de comunicación con el servidor.');
            } finally {
                btnConfirmar.disabled = false;
                btnConfirmar.innerHTML = confirmBtnDefaultHtml;
            }
        });
    }

    if (btnCerrarSuccessBanner && successBanner) {
        btnCerrarSuccessBanner.addEventListener('click', () => {
            successBanner.hidden = true;
        });
    }

    if (btnVerPedidosProceso) {
        btnVerPedidosProceso.addEventListener('click', () => {
            const tabProceso = document.querySelector('.subnav-btn[data-tab="proceso"]');
            if (tabProceso) tabProceso.click();
        });
    }

    // ─── 12. Botón Flotante Móvil ───
    if (mobileCartFab && summaryPanel) {
        mobileCartFab.addEventListener('click', () => {
            summaryPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    }

    // ─── 13. Subnav Tabs (+ Nuevo Pedido, Pedidos en Proceso, Completados, Historial) ───
    function switchTab(tabKey) {
        currentTab = tabKey;
        subnavBtns.forEach(b => b.classList.toggle('is-active', b.dataset.tab === tabKey));

        const nuevoPedidoView = document.getElementById('tabNuevoPedido');
        const listaPedidosView = document.getElementById('tabListaPedidos');

        if (tabKey === 'nuevo') {
            if (nuevoPedidoView) nuevoPedidoView.style.display = 'grid';
            if (listaPedidosView) {
                listaPedidosView.style.display = 'none';
                listaPedidosView.classList.remove('is-active');
            }
        } else {
            if (nuevoPedidoView) nuevoPedidoView.style.display = 'none';
            if (listaPedidosView) {
                listaPedidosView.style.display = 'block';
                listaPedidosView.classList.add('is-active');
                cargarListaPedidos(tabKey);
            }
        }

        // Actualizar visibilidad del botón flotante móvil
        if (mobileCartFab) {
            const totalUnits = orderState.items.reduce((acc, i) => acc + i.cantidad, 0);
            mobileCartFab.hidden = !(totalUnits > 0 && currentTab === 'nuevo');
        }
    }

    subnavBtns.forEach(btn => {
        btn.addEventListener('click', () => switchTab(btn.dataset.tab));
    });

    if (btnGoNuevoPedido) {
        btnGoNuevoPedido.addEventListener('click', () => switchTab('nuevo'));
    }

    // Abrir directamente una pestaña desde la URL (ej. pedidos.php?tab=proceso, usado por la campana)
    const tabDesdeUrl = new URLSearchParams(window.location.search).get('tab');
    if (tabDesdeUrl && ['nuevo', 'proceso', 'completados', 'historial'].includes(tabDesdeUrl)) {
        switchTab(tabDesdeUrl);
    }

    // Helpers de presentación estilo Dashboard Admin Fase 19
    function renderPaymentCell(metodoRaw) {
        const metodo = metodoRaw || 'Efectivo';
        const lower = metodo.toLowerCase();
        if (lower.includes('nequi')) {
            return `
                <span class="payment-method-cell">
                    <span class="pay-icon pay-nequi" aria-hidden="true">N</span>
                    <span>${escapeHtml(metodo)}</span>
                </span>
            `;
        }
        if (lower.includes('tarjeta')) {
            return `
                <span class="payment-method-cell">
                    <span class="pay-icon pay-tarjeta" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                    </span>
                    <span>${escapeHtml(metodo)}</span>
                </span>
            `;
        }
        if (lower.includes('efectivo')) {
            return `
                <span class="payment-method-cell">
                    <span class="pay-icon pay-efectivo" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2.5"></circle></svg>
                    </span>
                    <span>${escapeHtml(metodo)}</span>
                </span>
            `;
        }
        return `
            <span class="payment-method-cell">
                <span class="pay-icon pay-otro" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle></svg>
                </span>
                <span>${escapeHtml(metodo)}</span>
            </span>
        `;
    }

    function renderStatusBadge(estadoRaw) {
        const estado = String(estadoRaw || 'pendiente').toLowerCase().trim();
        const map = {
            pendiente: { label: 'Pendiente', cls: 'badge-pendiente' },
            preparando: { label: 'Preparando', cls: 'badge-preparando' },
            proceso: { label: 'Preparando', cls: 'badge-preparando' },
            entregado: { label: 'Entregado', cls: 'badge-entregado' },
            completado: { label: 'Completado', cls: 'badge-completado' },
            cancelado: { label: 'Cancelado', cls: 'badge-cancelado' }
        };
        const info = map[estado] || { label: estado.charAt(0).toUpperCase() + estado.slice(1), cls: 'badge-pendiente' };
        return `<span class="pedidos-badge ${info.cls}">${escapeHtml(info.label)}</span>`;
    }

    // Cargar pedidos desde la BD para las pestañas de listado
    async function cargarListaPedidos(tabKey) {
        const tableBody = document.getElementById('pedidosTableBody');
        const tabTitle = document.getElementById('pedidosTabTitle');
        if (!tableBody) return;

        const titles = {
            proceso: 'Pedidos en Proceso',
            completados: 'Pedidos Completados',
            historial: 'Historial General de Pedidos'
        };
        if (tabTitle) tabTitle.textContent = titles[tabKey] || 'Pedidos';

        tableBody.innerHTML = `<tr><td colspan="7" class="table-empty-row">Cargando pedidos desde la base de datos...</td></tr>`;

        try {
            const endpoint = `${getAppRoot()}/Controllers/PedidoController.php?action=listar`;
            const res = await fetch(endpoint, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await res.json();
            const lista = (data && Array.isArray(data.pedidos)) ? data.pedidos : [];

            let filtered = lista;
            if (tabKey === 'proceso') {
                filtered = lista.filter(p => {
                    const st = String(p.estado || '').toLowerCase().trim();
                    return st === 'pendiente' || st === 'preparando' || st === 'proceso';
                });
            } else if (tabKey === 'completados') {
                filtered = lista.filter(p => {
                    const st = String(p.estado || '').toLowerCase().trim();
                    return st === 'entregado' || st === 'completado';
                });
            }

            if (filtered.length > 0) {
                tableBody.innerHTML = filtered.map(p => {
                    const codigo = p.codigo_pedido || ('PED-' + String(p.id).padStart(6, '0'));
                    const cliente = p.cliente_nombre || p.usuario_nombre || 'Cliente';
                    const fecha = p.fecha_formateada || p.fecha_pedido || '';
                    return `
                        <tr>
                            <td>
                                <button type="button" class="order-code-pill order-code-btn js-ver-ticket" data-id="${p.id}" title="Ver ticket de compra">
                                    ${escapeHtml(codigo)}
                                </button>
                            </td>
                            <td>
                                <div class="order-client-cell">
                                    <span class="order-client-avatar" aria-hidden="true">
                                        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                    </span>
                                    <span>${escapeHtml(cliente)}</span>
                                </div>
                            </td>
                            <td>${escapeHtml(fecha)}</td>
                            <td>${renderPaymentCell(p.metodo_pago)}</td>
                            <td><span class="order-total-text">${escapeHtml(p.total_formateado || formatCurrency(p.total))}</span></td>
                            <td>${renderStatusBadge(p.estado)}</td>
                            <td>
                                <button type="button" class="btn-ticket-pill js-ver-ticket" data-id="${p.id}" title="Ver ticket de compra">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"></path>
                                        <line x1="8" y1="8" x2="16" y2="8"></line>
                                        <line x1="8" y1="12" x2="16" y2="12"></line>
                                    </svg>
                                    <span>Ver ticket</span>
                                </button>
                            </td>
                        </tr>
                    `;
                }).join('');
            } else {
                tableBody.innerHTML = `<tr><td colspan="7" class="table-empty-row">No hay pedidos registrados en esta sección.</td></tr>`;
            }
        } catch (err) {
            tableBody.innerHTML = `<tr><td colspan="7" class="table-empty-row">No se pudo conectar a la base de datos de pedidos.</td></tr>`;
        }
    }

    // ─── 14. Toast Notification ───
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
            <button class="toast-close" type="button" aria-label="Cerrar">&times;</button>
        `;

        container.appendChild(toast);

        requestAnimationFrame(() => {
            toast.classList.add('show');
        });

        const closeBtn = toast.querySelector('.toast-close');
        closeBtn.addEventListener('click', () => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 200);
        });

        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 200);
        }, 3200);
    }

    // Inicializar renderizado
    renderOrder();
});
