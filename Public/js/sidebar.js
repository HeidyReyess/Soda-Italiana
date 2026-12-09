/**
 * Fancy Italian Soda - Control de Barra Lateral Móvil (sidebar.js)
 * Abre y cierra el menú lateral en celulares con el botón ☰.
 * Se toca ☰ para abrir/cerrar; también se cierra tocando fuera, con Escape o al elegir una opción.
 */
(function () {
    if (window.__sodaSidebarBound) return;
    window.__sodaSidebarBound = true;

    function init() {
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggle = document.getElementById('btnSidebarToggle');
        if (!sidebar || !toggle) return;

        const abrir = () => {
            sidebar.classList.add('is-open');
            if (overlay) overlay.classList.add('is-open');
            document.body.classList.add('sidebar-abierto');
        };
        const cerrar = () => {
            sidebar.classList.remove('is-open');
            if (overlay) overlay.classList.remove('is-open');
            document.body.classList.remove('sidebar-abierto');
        };

        toggle.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopImmediatePropagation();
            sidebar.classList.contains('is-open') ? cerrar() : abrir();
        }, true);

        if (overlay) overlay.addEventListener('click', cerrar);
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') cerrar(); });
        sidebar.querySelectorAll('a').forEach((a) => a.addEventListener('click', cerrar));
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
