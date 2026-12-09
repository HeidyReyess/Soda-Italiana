/**
 * Fancy Italian Soda - Módulo Catálogo de Productos (catalogo.js)
 * Maneja búsqueda en vivo, filtros por categoría, ordenamiento, y operaciones CRUD
 */

document.addEventListener('DOMContentLoaded', () => {

    function getAppRoot() {
        const path = window.location.pathname;
        const match = path.match(/^(.*?\/bebidas[\w-]*)/i);
        return match ? match[1] : '';
    }

    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta && meta.getAttribute('content')) {
            return meta.getAttribute('content');
        }
        const input = document.querySelector('input[name="csrf_token"]');
        return input ? input.value : '';
    }

    const searchInput = document.getElementById('inputSearchProduct');
    const categorySelect = document.getElementById('selectCategoryFilter');
    const sortSelect = document.getElementById('selectSortFilter');
    const sidebarItems = document.querySelectorAll('.cat-sidebar-item');
    const productsGrid = document.getElementById('catProductsGrid');
    const productCards = document.querySelectorAll('.cat-product-card');
    const btnNewProduct = document.getElementById('btnNewProduct');

    // Modales
    const modalView = document.getElementById('modalViewProduct');
    const modalEdit = document.getElementById('modalEditProduct');
    const modalCreate = document.getElementById('modalCreateProduct');

    let currentCategory = 'todas';
    let currentSearch = '';
    let currentSort = 'nombre';

    // ─── 1. Filtro Combinado (Búsqueda + Categoría + Orden) ───
    function filterAndSortProducts() {
        const cardsArray = Array.from(document.querySelectorAll('.cat-product-card'));

        cardsArray.forEach(card => {
            const name = (card.dataset.nombre || '').toLowerCase();
            const cat = (card.dataset.categoriaSlug || '').toLowerCase();

            const matchesSearch = name.includes(currentSearch.toLowerCase());
            const matchesCat = (currentCategory === 'todas') || (cat === currentCategory);

            if (matchesSearch && matchesCat) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });

        // Ordenamiento
        cardsArray.sort((a, b) => {
            if (currentSort === 'nombre') {
                return a.dataset.nombre.localeCompare(b.dataset.nombre);
            } else if (currentSort === 'precio_asc') {
                return parseFloat(a.dataset.precio) - parseFloat(b.dataset.precio);
            } else if (currentSort === 'precio_desc') {
                return parseFloat(b.dataset.precio) - parseFloat(a.dataset.precio);
            }
            return 0;
        });

        cardsArray.forEach(card => productsGrid.appendChild(card));
    }

    // ─── 2. Búsqueda en Vivo ───
    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            currentSearch = e.target.value.trim();
            filterAndSortProducts();
        });
    }

    // ─── 3. Filtro por Categorías desde el Sidebar ───
    sidebarItems.forEach(item => {
        item.addEventListener('click', () => {
            sidebarItems.forEach(i => i.classList.remove('is-active'));
            item.classList.add('is-active');

            currentCategory = item.dataset.cat || 'todas';
            if (categorySelect) categorySelect.value = currentCategory;

            filterAndSortProducts();
            const catName = item.querySelector('.cat-sidebar-item-left span')?.textContent || 'Categoría';
            showToast(`📂 Categoría: <strong>${catName}</strong>`);
        });
    });

    // ─── 4. Dropdown de Categoría ───
    if (categorySelect) {
        categorySelect.addEventListener('change', (e) => {
            currentCategory = e.target.value;
            sidebarItems.forEach(i => {
                i.classList.toggle('is-active', i.dataset.cat === currentCategory);
            });
            filterAndSortProducts();
        });
    }

    // ─── 5. Dropdown de Ordenamiento ───
    if (sortSelect) {
        sortSelect.addEventListener('change', (e) => {
            currentSort = e.target.value;
            filterAndSortProducts();
        });
    }

    // Inicializar filtros desde la URL si existen (?q=... o ?categoria=...)
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('q')) {
        currentSearch = urlParams.get('q').trim();
        if (searchInput) searchInput.value = currentSearch;
    }
    if (urlParams.get('categoria')) {
        currentCategory = urlParams.get('categoria').trim();
        if (categorySelect) categorySelect.value = currentCategory;
        sidebarItems.forEach(i => {
            i.classList.toggle('is-active', i.dataset.cat === currentCategory);
        });
    }
    if (currentSearch || currentCategory !== 'todas') {
        filterAndSortProducts();
    }

    // ─── 6. Ver Detalles (Modal) ───
    document.querySelectorAll('.btn-action-view').forEach(btn => {
        btn.addEventListener('click', () => {
            const card = btn.closest('.cat-product-card');
            if (!card || !modalView) return;

            document.getElementById('viewProdName').textContent = card.dataset.nombre;
            document.getElementById('viewProdPrice').textContent = '$ ' + Number(card.dataset.precio).toLocaleString('es-CO');
            document.getElementById('viewProdCategory').textContent = card.dataset.categoriaNombre || 'Fancy Italian Soda';
            document.getElementById('viewProdDesc').textContent = card.dataset.descripcion || 'Refrescante Soda Italiana artesanal elaborada con frutas frescas maceradas y agua gasificada.';
            document.getElementById('viewProdImg').src = card.dataset.imagen;

            modalView.classList.add('is-open');
        });
    });

    // ─── 7. Editar Producto (Modal) ───
    document.querySelectorAll('.btn-action-edit').forEach(btn => {
        btn.addEventListener('click', () => {
            const card = btn.closest('.cat-product-card');
            if (!card || !modalEdit) return;

            document.getElementById('editProdId').value = card.dataset.id;
            document.getElementById('editProdNombre').value = card.dataset.nombre;
            document.getElementById('editProdPrecio').value = card.dataset.precio;
            document.getElementById('editProdCat').value = card.dataset.categoriaId || '1';
            document.getElementById('editProdEstado').value = card.dataset.estado || 'activo';

            modalEdit.classList.add('is-open');
        });
    });

    const formEdit = document.getElementById('formEditProduct');
    if (formEdit) {
        formEdit.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = formEdit.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Guardando...';

            const formData = new FormData(formEdit);
            formData.append('action', 'editar');
            if (!formData.has('csrf_token') || !formData.get('csrf_token')) {
                formData.append('csrf_token', getCsrfToken());
            }

            try {
                const res = await fetch(`${getAppRoot()}/Controllers/ProductoController.php?action=editar`, {
                    method: 'POST',
                    headers: { 
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-Token': getCsrfToken()
                    },
                    body: formData
                });
                const data = await res.json();

                if (data.ok || data.success) {
                    showToast(`✅ ${data.mensaje || data.message}`);
                    modalEdit.classList.remove('is-open');

                    // Actualizar tarjeta en vivo
                    const id = formData.get('id');
                    const card = document.querySelector(`.cat-product-card[data-id="${id}"]`);
                    if (card) {
                        const newName = formData.get('nombre');
                        const newPrice = formData.get('precio');
                        card.dataset.nombre = newName;
                        card.dataset.precio = newPrice;
                        card.querySelector('.cat-card-name').textContent = newName;
                        card.querySelector('.cat-card-price').textContent = '$ ' + Number(newPrice).toLocaleString('es-CO');
                    }
                } else {
                    showToast(`❌ Error: ${data.mensaje || data.message || 'No se pudo actualizar'}`);
                }
            } catch (err) {
                showToast('❌ Error de comunicación con el servidor.');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Guardar Cambios';
            }
        });
    }

    // ─── 8. Eliminar Producto ───
    document.querySelectorAll('.btn-action-delete').forEach(btn => {
        btn.addEventListener('click', async () => {
            const card = btn.closest('.cat-product-card');
            if (!card) return;

            const id = card.dataset.id;
            const name = card.dataset.nombre;

            if (confirm(`¿Estás seguro de eliminar "${name}" del catálogo?`)) {
                try {
                    const formData = new FormData();
                    formData.append('action', 'eliminar');
                    formData.append('id', id);
                    formData.append('csrf_token', getCsrfToken());

                    const res = await fetch(`${getAppRoot()}/Controllers/ProductoController.php?action=eliminar`, {
                        method: 'POST',
                        headers: { 
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-Token': getCsrfToken()
                        },
                        body: formData
                    });
                    const data = await res.json();

                    if (data.ok || data.success) {
                        showToast(`🗑️ ${data.mensaje || data.message}`);
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.8)';
                        setTimeout(() => {
                            card.remove();
                            updateCounts();
                        }, 250);
                    } else {
                        showToast(`❌ ${data.mensaje || data.message || 'Error al eliminar'}`);
                    }
                } catch (err) {
                    showToast('❌ Error de comunicación con el servidor.');
                }
            }
        });
    });

    // ─── 9. Crear Nuevo Producto (Modal) ───
    if (btnNewProduct && modalCreate) {
        btnNewProduct.addEventListener('click', () => {
            modalCreate.classList.add('is-open');
        });
    }

    const formCreate = document.getElementById('formCreateProduct');
    if (formCreate) {
        formCreate.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = formCreate.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Creando...';

            const formData = new FormData(formCreate);
            formData.append('action', 'crear');
            if (!formData.has('csrf_token') || !formData.get('csrf_token')) {
                formData.append('csrf_token', getCsrfToken());
            }

            try {
                const res = await fetch(`${getAppRoot()}/Controllers/ProductoController.php?action=crear`, {
                    method: 'POST',
                    headers: { 
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-Token': getCsrfToken()
                    },
                    body: formData
                });
                const data = await res.json();

                if (data.ok || data.success) {
                    showToast(`🎉 ${data.mensaje || data.message}`);
                    modalCreate.classList.remove('is-open');
                    formCreate.reset();
                    setTimeout(() => window.location.reload(), 900);
                } else {
                    showToast(`❌ Error: ${data.mensaje || data.message || 'Error al crear producto'}`);
                }
            } catch (err) {
                showToast('❌ Error de comunicación con el servidor.');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Crear Producto';
            }
        });
    }

    // ─── 10. Cerrar Modales ───
    document.querySelectorAll('.js-close-cat-modal').forEach(btn => {
        btn.addEventListener('click', () => {
            if (modalView) modalView.classList.remove('is-open');
            if (modalEdit) modalEdit.classList.remove('is-open');
            if (modalCreate) modalCreate.classList.remove('is-open');
        });
    });

    // ─── 11. Actualizar Contadores del Sidebar ───
    function updateCounts() {
        const remainingCards = document.querySelectorAll('.cat-product-card');
        const countAll = remainingCards.length;
        const totalCountEl = document.querySelector('.cat-sidebar-item[data-cat="todas"] .cat-sidebar-count');
        if (totalCountEl) totalCountEl.textContent = `(${countAll})`;
    }

    // ─── 12. Toast Feedback ───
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

        requestAnimationFrame(() => toast.classList.add('show'));

        const closeBtn = toast.querySelector('.toast-close');
        closeBtn.addEventListener('click', () => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 200);
        });

        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 200);
        }, 3000);
    }
});

