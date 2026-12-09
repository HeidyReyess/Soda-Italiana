/**
 * Fancy Italian Soda - Menú activo según la sección visible (solo página de inicio)
 * Marca en la barra superior el enlace de la sección que se está viendo
 * (Inicio, Productos, Categorías, Nosotros, Contacto) al hacer scroll o clic.
 */
document.addEventListener('DOMContentLoaded', () => {
    const links = Array.from(document.querySelectorAll('.nav-links a'));
    if (!links.length) return;

    // Enlace del menú que corresponde a cada sección (por id)
    const porSeccion = {
        inicio: links[0],
        productos: links.find(a => a.getAttribute('href') === '#productos'),
        categorias: links.find(a => a.getAttribute('href') === '#categorias'),
        nosotros: links.find(a => /(^#|\/)nosotros(\.php)?$/.test(a.getAttribute('href') || '')),
        contacto: links.find(a => a.getAttribute('href') === '#contacto'),
    };

    const secciones = ['productos', 'categorias', 'nosotros', 'contacto']
        .map(id => document.getElementById(id))
        .filter(Boolean)
        // En el orden real en que aparecen en la página (no el del menú)
        .sort((a, b) => (a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING) ? -1 : 1);
    if (!secciones.length) return;

    const nav = document.querySelector('.main-nav');

    const marcar = (id) => {
        const activo = porSeccion[id] || porSeccion.inicio;
        links.forEach(a => a.classList.toggle('nav-item-active', a === activo));
    };

    // Tras un clic hacia una sección (o al llegar desde otra página con "#seccion"),
    // solo se marca esa sección hasta llegar a ella: las secciones intermedias del
    // scroll suave no se marcan. No depende del tiempo (la página puede tardar en
    // cargar imágenes antes de bajar); se libera al llegar o si el usuario mueve la
    // página por su cuenta (rueda, toque, teclado o clic).
    let destino = null;

    const seccionVisible = () => {
        // Línea de referencia: justo debajo de la barra fija, con un pequeño margen
        const referencia = (nav ? nav.offsetHeight : 70) + 120;

        // Al llegar al final de la página, la última sección queda activa
        if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4) {
            return secciones[secciones.length - 1].id;
        }

        let actual = 'inicio';
        secciones.forEach(sec => {
            if (sec.getBoundingClientRect().top <= referencia) {
                actual = sec.id;
            }
        });
        return actual;
    };

    const actualizar = () => {
        const visible = seccionVisible();
        if (destino) {
            if (visible !== destino) return;
            // Ya llegó a la sección pedida
            destino = null;
        }
        marcar(visible);
    };

    // Marca la sección destino y la mantiene durante todo el scroll suave
    const irA = (id) => {
        if (!porSeccion[id]) return;
        marcar(id);
        destino = id;
    };

    // Si el usuario mueve la página por su cuenta, vuelve el seguimiento normal
    const soltar = () => {
        if (!destino) return;
        destino = null;
        actualizar();
    };
    ['wheel', 'touchstart', 'keydown', 'mousedown'].forEach(evento =>
        window.addEventListener(evento, soltar, { passive: true })
    );

    // Clic en CUALQUIER enlace a una sección de esta página
    // (menú, pie de página, botones: "#contacto" o "/bebidas/#contacto")
    document.addEventListener('click', (e) => {
        const a = e.target.closest('a[href*="#"]');
        if (!a) return;
        const url = new URL(a.href, location.href);
        if (url.pathname !== location.pathname) return;
        irA(url.hash.slice(1));
    });

    // Llegada desde otra página con ancla (p. ej. desde Nosotros a "/#contacto")
    if (location.hash) {
        irA(location.hash.slice(1));
    }

    window.addEventListener('scroll', actualizar, { passive: true });
    window.addEventListener('resize', actualizar);
    window.addEventListener('load', actualizar);
    actualizar();
});
