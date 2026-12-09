/**
 * Fancy Italian Soda - Módulo Interactivo del Ticket de Compra (ticket.js)
 * Fase 28 — Consulta de datos en tiempo real, renderizado de recibo de papel y exportación a impresión/PDF
 */

(function () {
    'use strict';

    // Helper para detectar la ruta base de la aplicación
    function getAppRoot() {
        const path = window.location.pathname;
        const match = path.match(/^(.*?\/bebidas[\w-]*)/i);
        return match ? match[1] : '';
    }

    // Helper de escape para prevenir XSS
    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // Formateador de moneda colombiana: $ 12.000
    function formatCurrency(val) {
        return '$ ' + Number(val || 0).toLocaleString('es-CO');
    }

    // Formateador de fecha en español: "25 de noviembre de 2026, 3:40 p. m."
    function formatSpanishDateTime(dateStr) {
        if (!dateStr) return '';
        // Normalizar guiones y espacios para Safari/Chrome compatibilidad
        const cleanStr = String(dateStr).trim().replace(/-/g, '/');
        const d = new Date(cleanStr);
        if (isNaN(d.getTime())) {
            return String(dateStr);
        }

        const meses = [
            'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio',
            'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'
        ];

        const dia = d.getDate();
        const mes = meses[d.getMonth()];
        const anio = d.getFullYear();

        let horas = d.getHours();
        const minutos = String(d.getMinutes()).padStart(2, '0');
        const ampm = horas >= 12 ? 'p. m.' : 'a. m.';
        horas = horas % 12;
        horas = horas ? horas : 12; // 0 se convierte en 12

        return `${dia} de ${mes} de ${anio}, ${horas}:${minutos} ${ampm}`;
    }

    // SVG del vaso dorado para la cabecera del recibo
    function buildGoldenCupSvg() {
        return `
            <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <!-- Pajilla dorada brillante -->
                <path d="M28 6L25 18" stroke="#c9a14a" stroke-width="2.5" stroke-linecap="round"/>
                <path d="M28 6L33 4.5" stroke="#c9a14a" stroke-width="2.5" stroke-linecap="round"/>
                <!-- Tapa domo -->
                <path d="M14 18C14 12.5 18.5 8 24 8C29.5 8 34 12.5 34 18" stroke="#c9a14a" stroke-width="2" fill="#fffdf5"/>
                <!-- Borde del vaso -->
                <rect x="12" y="17" width="24" height="3.5" rx="1.75" fill="#f8e7b9" stroke="#b3882f" stroke-width="1.4"/>
                <!-- Cuerpo del vaso -->
                <path d="M14 20.5H34L31.2 41C31 42.4 29.8 43.5 28.4 43.5H19.6C18.2 43.5 17 42.4 16.8 41L14 20.5Z" fill="#fffbf0" stroke="#b3882f" stroke-width="1.6" stroke-linejoin="round"/>
                <!-- Líquido con destellos -->
                <path d="M15.5 28H32.5L30.5 40.5C30.4 41.3 29.7 42 28.8 42H19.2C18.3 42 17.6 41.3 17.5 40.5L15.5 28Z" fill="#f5dc95"/>
                <!-- Rodaja de fruta / burbujas -->
                <circle cx="21" cy="33" r="1.8" fill="#c9a14a"/>
                <circle cx="27" cy="35" r="1.5" fill="#c9a14a"/>
                <circle cx="24" cy="38" r="1.2" fill="#c9a14a"/>
            </svg>
        `;
    }

    // SVG del borde en zigzag para corte de papel
    function buildZigzagEdgeSvg() {
        return `
            <svg class="ticket-zigzag-edge" viewBox="0 0 380 14" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0,0 
                    L5,12 L10,0 L15,12 L20,0 L25,12 L30,0 L35,12 L40,0 L45,12 L50,0
                    L55,12 L60,0 L65,12 L70,0 L75,12 L80,0 L85,12 L90,0 L95,12 L100,0
                    L105,12 L110,0 L115,12 L120,0 L125,12 L130,0 L135,12 L140,0 L145,12 L150,0
                    L155,12 L160,0 L165,12 L170,0 L175,12 L180,0 L185,12 L190,0 L195,12 L200,0
                    L205,12 L210,0 L215,12 L220,0 L225,12 L230,0 L235,12 L240,0 L245,12 L250,0
                    L255,12 L260,0 L265,12 L270,0 L275,12 L280,0 L285,12 L290,0 L295,12 L300,0
                    L305,12 L310,0 L315,12 L320,0 L325,12 L330,0 L335,12 L340,0 L345,12 L350,0
                    L355,12 L360,0 L365,12 L370,0 L375,12 L380,0 Z" fill="#ffffff"/>
            </svg>
        `;
    }

    // Inyectar o asegurar el contenedor del modal en el DOM
    function ensureModalContainer() {
        let overlay = document.getElementById('ticketModalOverlay');
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.id = 'ticketModalOverlay';
            overlay.className = 'ticket-modal-overlay';
            overlay.setAttribute('role', 'dialog');
            overlay.setAttribute('aria-modal', 'true');
            overlay.setAttribute('aria-label', 'Ticket de compra');
            overlay.innerHTML = `
                <div class="ticket-modal-wrapper" id="ticketModalWrapper">
                    <div class="ticket-receipt-card" id="ticketReceiptContent">
                        <!-- El contenido del ticket se inyecta aquí dinámicamente -->
                    </div>
                    <div class="ticket-modal-actions no-print">
                        <button type="button" class="btn-ticket-print" id="btnTicketImprimir">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                                <rect x="6" y="14" width="12" height="8"></rect>
                            </svg>
                            <span>Imprimir / Guardar PDF</span>
                        </button>
                        <button type="button" class="btn-ticket-close" id="btnTicketCerrar">
                            Cerrar
                        </button>
                    </div>
                </div>
            `;
            document.body.appendChild(overlay);

            // Cerrar al hacer clic en el botón de cerrar
            const btnClose = overlay.querySelector('#btnTicketCerrar');
            if (btnClose) {
                btnClose.addEventListener('click', cerrarTicket);
            }

            // Botón de imprimir
            const btnPrint = overlay.querySelector('#btnTicketImprimir');
            if (btnPrint) {
                btnPrint.addEventListener('click', () => {
                    window.print();
                });
            }

            // Cerrar al hacer clic en el backdrop (afuera de la tarjeta y acciones)
            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) {
                    cerrarTicket();
                }
            });

            // Cerrar con tecla Escape
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && overlay.classList.contains('is-open')) {
                    cerrarTicket();
                }
            });
        }
        return overlay;
    }

    // Cerrar el modal del ticket
    function cerrarTicket() {
        const overlay = document.getElementById('ticketModalOverlay');
        if (overlay) {
            overlay.classList.remove('is-open');
            document.body.style.overflow = '';
        }
    }

    // Renderizar los datos del ticket dentro de la tarjeta
    function renderTicketHtml(t) {
        const tienda = t.tienda || {};
        const tiendaNombre = tienda.nombre || 'Fancy Italian Soda';
        const tiendaEslogan = tienda.eslogan || 'Refrescantes y Únicas';
        const tiendaDir = tienda.direccion || 'Carrera 15 # 82-40, Zona Rosa, Bogotá';
        const tiendaTel = tienda.telefono || '+57 310 555 0199';

        const codigo = t.codigo || t.codigo_pedido || ('PED-' + String(t.id).padStart(6, '0'));
        const fechaFormateada = formatSpanishDateTime(t.fecha_hora || t.fecha);
        const clienteNombre = t.cliente || t.cliente_nombre || 'Cliente';
        const metodoPago = t.metodo_pago || 'Efectivo';
        const estadoLabel = t.estado_label || t.estado || 'Pendiente';
        const estadoClass = t.estado_class || ('badge-' + (t.estado || 'pendiente'));

        // Tabla de bebidas
        const bebidas = Array.isArray(t.bebidas) ? t.bebidas : (Array.isArray(t.items) ? t.items : []);
        const bebidasHtml = bebidas.map(b => {
            const cant = b.cantidad || 1;
            const nombre = b.nombre || 'Soda Italiana';
            const tamano = b.tamano || b.notas || '16 oz';
            const subtotal = b.subtotal || ((b.precio_unitario || 0) * cant);
            return `
                <div class="ticket-item-row">
                    <div class="ticket-item-col-left">
                        <span class="ticket-item-qty">${cant}×</span>
                        <div class="ticket-item-desc">
                            <span class="ticket-item-name">${escapeHtml(nombre)}</span>
                            <span class="ticket-item-size">${escapeHtml(tamano)}</span>
                        </div>
                    </div>
                    <span class="ticket-item-price">${formatCurrency(subtotal)}</span>
                </div>
            `;
        }).join('');

        // Totales
        const subtotalVal = parseFloat(t.subtotal || 0);
        const extrasVal = parseFloat(t.extras || 0);
        const descuentoVal = parseFloat(t.descuento || 0);
        const totalVal = parseFloat(t.total || 0);

        return `
            <button type="button" class="btn-ticket-corner-close no-print" id="btnTicketCornerClose" aria-label="Cerrar ticket" title="Cerrar">&times;</button>
            
            <!-- 1. Cabecera de la Marca -->
            <div class="ticket-header">
                <div class="ticket-cup-icon">
                    ${buildGoldenCupSvg()}
                </div>
                <h2 class="ticket-brand-title">${escapeHtml(tiendaNombre)}</h2>
                <p class="ticket-brand-tagline">${escapeHtml(tiendaEslogan)}</p>
                <p class="ticket-store-meta">
                    ${escapeHtml(tiendaDir)}<br>
                    Tel: ${escapeHtml(tiendaTel)}
                </p>
            </div>

            <hr class="ticket-divider-dashed">

            <!-- 2. Información del Pedido -->
            <div class="ticket-order-badge-row">
                <span class="ticket-section-tag">Ticket de Compra</span>
                <span class="ticket-code">${escapeHtml(codigo)}</span>
            </div>

            <div class="ticket-meta-grid">
                <div class="ticket-meta-row">
                    <span class="ticket-meta-label">Fecha y hora:</span>
                    <span class="ticket-meta-val">${escapeHtml(fechaFormateada)}</span>
                </div>
                <div class="ticket-meta-row">
                    <span class="ticket-meta-label">Cliente:</span>
                    <span class="ticket-meta-val">${escapeHtml(clienteNombre)}</span>
                </div>
                <div class="ticket-meta-row">
                    <span class="ticket-meta-label">Método de pago:</span>
                    <span class="ticket-meta-val">${escapeHtml(metodoPago)}</span>
                </div>
                <div class="ticket-meta-row">
                    <span class="ticket-meta-label">Estado:</span>
                    <span class="ticket-meta-val">
                        <span class="ticket-status-pill ${escapeHtml(estadoClass)}">
                            ${escapeHtml(estadoLabel)}
                        </span>
                    </span>
                </div>
            </div>

            <hr class="ticket-divider-dashed">

            <!-- 3. Lista de Bebidas -->
            <div class="ticket-items-table">
                ${bebidasHtml || '<div style="text-align:center;color:#8c737c;font-size:12px;">Sin artículos registrados</div>'}
            </div>

            <hr class="ticket-divider-dashed">

            <!-- 4. Desglose de Totales -->
            <div class="ticket-totals-list">
                <div class="ticket-totals-row">
                    <span>Subtotal</span>
                    <span>${formatCurrency(subtotalVal)}</span>
                </div>
                ${extrasVal > 0 ? `
                    <div class="ticket-totals-row">
                        <span>Personalizaciones / Extras</span>
                        <span>+ ${formatCurrency(extrasVal)}</span>
                    </div>
                ` : ''}
                ${descuentoVal > 0 ? `
                    <div class="ticket-totals-row is-discount">
                        <span>Descuento aplicado</span>
                        <span>- ${formatCurrency(descuentoVal)}</span>
                    </div>
                ` : ''}
                <div class="ticket-total-final-row">
                    <span class="ticket-total-final-label">Total a pagar</span>
                    <span class="ticket-total-final-val">${formatCurrency(totalVal)}</span>
                </div>
            </div>

            <!-- 5. Mensaje de agradecimiento y código de barras decorativo -->
            <div class="ticket-footer">
                <p class="ticket-thanks-msg">¡Gracias por tu compra! 🥤</p>
                <div class="ticket-barcode-wrap" title="Código de Pedido: ${escapeHtml(codigo)}">
                    <div class="ticket-barcode-lines" aria-hidden="true"></div>
                    <span class="ticket-barcode-text">${escapeHtml(codigo)}</span>
                </div>
            </div>

            <!-- Borde inferior en Zigzag -->
            ${buildZigzagEdgeSvg()}
        `;
    }

    // Función principal expuesta globalmente
    async function mostrarTicket(pedidoIdOrData) {
        if (!pedidoIdOrData) return;

        const overlay = ensureModalContainer();
        const card = document.getElementById('ticketReceiptContent');

        // Si se pasa directamente el objeto con los datos del ticket
        if (typeof pedidoIdOrData === 'object' && pedidoIdOrData !== null) {
            const ticket = pedidoIdOrData.data || pedidoIdOrData.ticket || pedidoIdOrData;
            card.innerHTML = renderTicketHtml(ticket);
            const cornerClose = card.querySelector('#btnTicketCornerClose');
            if (cornerClose) {
                cornerClose.addEventListener('click', cerrarTicket);
            }
            overlay.classList.add('is-open');
            document.body.style.overflow = 'hidden';
            return;
        }

        const pedidoId = pedidoIdOrData;

        // Mostrar indicador de carga preliminar
        card.innerHTML = `
            <div style="text-align:center; padding: 40px 20px; color: #7a1238;">
                <div style="font-size: 28px; margin-bottom: 8px;">🥤</div>
                <div style="font-size: 15px; font-weight: 700;">Cargando ticket de compra...</div>
                <div style="font-size: 12px; color: #8c737c; margin-top: 4px;">Generando recibo digital</div>
            </div>
            ${buildZigzagEdgeSvg()}
        `;

        overlay.classList.add('is-open');
        document.body.style.overflow = 'hidden';

        try {
            const endpoint = `${getAppRoot()}/Controllers/PedidoController.php?action=ticket&id=${encodeURIComponent(pedidoId)}`;
            const res = await fetch(endpoint, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await res.json();

            if (data.ok || data.success) {
                const ticket = data.data || data.ticket || {};
                card.innerHTML = renderTicketHtml(ticket);

                // Conectar botón de cerrar en la esquina
                const cornerClose = card.querySelector('#btnTicketCornerClose');
                if (cornerClose) {
                    cornerClose.addEventListener('click', cerrarTicket);
                }
            } else {
                card.innerHTML = `
                    <div style="text-align:center; padding: 36px 16px; color: #7a1238;">
                        <div style="font-size: 28px; margin-bottom: 8px;">⚠️</div>
                        <div style="font-size: 15px; font-weight: 700; margin-bottom: 6px;">No se pudo cargar el ticket</div>
                        <p style="font-size: 12.5px; color: #5d464f; margin: 0 0 16px 0;">${escapeHtml(data.mensaje || data.message || 'Error al obtener los datos del pedido.')}</p>
                        <button type="button" class="btn-ticket-close" onclick="window.cerrarTicket()">Entendido</button>
                    </div>
                    ${buildZigzagEdgeSvg()}
                `;
            }
        } catch (err) {
            card.innerHTML = `
                <div style="text-align:center; padding: 36px 16px; color: #7a1238;">
                    <div style="font-size: 28px; margin-bottom: 8px;">⚠️</div>
                    <div style="font-size: 15px; font-weight: 700; margin-bottom: 6px;">Error de comunicación</div>
                    <p style="font-size: 12.5px; color: #5d464f; margin: 0 0 16px 0;">No fue posible conectar con el servidor.</p>
                    <button type="button" class="btn-ticket-close" onclick="window.cerrarTicket()">Cerrar</button>
                </div>
                ${buildZigzagEdgeSvg()}
            `;
        }
    }

    // Delegación de eventos global para cualquier botón con .js-ver-ticket
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.js-ver-ticket');
        if (btn) {
            e.preventDefault();
            const id = btn.dataset.id || btn.getAttribute('data-pedido-id');
            if (id) {
                mostrarTicket(id);
            }
        }
    });

    // Exponer en el objeto global window
    window.mostrarTicket = mostrarTicket;
    window.cerrarTicket = cerrarTicket;

})();
