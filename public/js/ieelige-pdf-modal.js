/* Visor compartido para los PDF de IEElige. No requiere Bootstrap ni jQuery. */
(() => {
    'use strict';

    const modal = document.getElementById('ieelige-pdf-modal');
    if (!modal || modal.dataset.inicializado === '1') return;
    modal.dataset.inicializado = '1';

    const visor = document.getElementById('ieelige-pdf-visor');
    const titulo = document.getElementById('ieelige-pdf-titulo');
    const estado = document.getElementById('ieelige-pdf-estado');
    const error = document.getElementById('ieelige-pdf-error');
    const textoError = document.getElementById('ieelige-pdf-error-texto');
    const descargar = document.getElementById('ieelige-pdf-descargar');
    const cerrar = document.getElementById('ieelige-pdf-cerrar');
    const reintentar = document.getElementById('ieelige-pdf-reintentar');

    let peticion = null;
    let version = 0;
    let archivoURL = null;
    let ultimaRuta = null;
    let ultimoTitulo = 'Vista previa del PDF';

    const escapar = (valor) => valor.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    const prefijo = (modal.dataset.basePath || '').replace(/\/$/, '');
    let rutas = [];

    try {
        rutas = JSON.parse(modal.dataset.rutasPdf || '[]').map((ruta) => {
            // Los parámetros se obtienen del router real de Laravel.
            let patron = '^' + escapar(prefijo);
            for (const segmento of ruta.uri.split('/').filter(Boolean)) {
                if (/^\{[^}]+\?\}$/.test(segmento)) {
                    patron += '(?:/[^/]+)?';
                } else {
                    patron += '/' + segmento.split(/(\{[^}]+\})/g).map((parte) => (
                        /^\{[^}]+\}$/.test(parte) ? '[^/]+' : escapar(parte)
                    )).join('');
                }
            }
            return { patron: new RegExp(patron + '/?$'), titulo: ruta.titulo };
        });
    } catch (_) {
        // Los enlaces marcados data-pdf-modal siguen funcionando.
        rutas = [];
    }

    function liberarArchivo() {
        visor.removeAttribute('src');
        visor.hidden = true;
        descargar.hidden = true;
        descargar.removeAttribute('href');
        if (archivoURL) URL.revokeObjectURL(archivoURL);
        archivoURL = null;
    }

    function cancelarCarga() {
        version += 1;
        if (peticion) peticion.abort();
        peticion = null;
        liberarArchivo();
    }

    function nombreArchivo(disposicion) {
        let nombre = 'documento.pdf';
        const extendido = /filename\*=UTF-8''([^;]+)/i.exec(disposicion);
        const normal = /filename=(?:"([^"]+)"|([^;]+))/i.exec(disposicion);
        if (extendido) {
            try { nombre = decodeURIComponent(extendido[1].trim()); } catch (_) { /* Usar nombre predeterminado. */ }
        } else if (normal) {
            nombre = (normal[1] || normal[2]).trim();
        }
        nombre = nombre.replace(/[\\/\u0000-\u001f\u007f]/g, '_');
        return /\.pdf$/i.test(nombre) ? nombre : nombre + '.pdf';
    }

    async function abrir(ruta, nombre = 'Vista previa del PDF') {
        cancelarCarga();
        const actual = version;
        ultimoTitulo = String(nombre || 'Vista previa del PDF');
        ultimaRuta = ruta;
        titulo.textContent = ultimoTitulo;
        visor.title = ultimoTitulo;
        error.hidden = true;
        estado.hidden = false;

        if (!modal.open) modal.showModal();
        document.documentElement.classList.add('ieelige-pdf-abierto');

        let controlador = null;
        let temporizador = null;
        let tiempoAgotado = false;

        try {
            const url = new URL(ruta, document.baseURI);
            if (!['http:', 'https:'].includes(url.protocol) || url.origin !== location.origin) {
                throw new Error('Selecciona un PDF de este sistema.');
            }

            controlador = new AbortController();
            peticion = controlador;
            temporizador = setTimeout(() => {
                tiempoAgotado = true;
                controlador.abort();
            }, 90000);

            const respuesta = await fetch(url.href, {
                method: 'GET',
                credentials: 'same-origin',
                headers: { 'Accept': 'application/pdf' },
                cache: 'no-store',
                signal: controlador.signal,
            });

            if (actual !== version) return false;
            if (respuesta.status === 401 || respuesta.status === 419) {
                throw new Error('La sesión venció. Inicia sesión nuevamente para ver el PDF.');
            }
            if (respuesta.status === 403) {
                throw new Error('Tu cuenta no tiene permiso para consultar este documento o la casilla no está en el estado requerido.');
            }
            if (respuesta.status === 404) {
                throw new Error('No se encontró el documento solicitado.');
            }
            if (!respuesta.ok) {
                throw new Error('No se pudo generar el PDF. Inténtalo nuevamente.');
            }
            if (!(respuesta.headers.get('Content-Type') || '').toLowerCase().includes('application/pdf')) {
                throw new Error('El sistema no devolvió un PDF. Verifica tu sesión y que el documento esté disponible para el estado actual de la casilla.');
            }

            const archivo = await respuesta.blob();
            if (actual !== version) return false;
            if (archivo.size === 0) throw new Error('El documento está vacío. Inténtalo nuevamente.');

            archivoURL = URL.createObjectURL(archivo);
            descargar.href = archivoURL;
            descargar.download = nombreArchivo(respuesta.headers.get('Content-Disposition') || '');
            descargar.hidden = false;
            visor.src = archivoURL;
            visor.hidden = false;
            estado.hidden = true;
            return true;
        } catch (fallo) {
            if (actual !== version) return false;
            textoError.textContent = tiempoAgotado
                ? 'La generación del PDF tardó demasiado. Inténtalo nuevamente.'
                : (fallo instanceof TypeError
                    ? 'No se pudo cargar el PDF. Revisa la conexión y vuelve a intentarlo.'
                    : fallo.message);
            estado.hidden = true;
            error.hidden = false;
            return false;
        } finally {
            clearTimeout(temporizador);
            if (actual === version) peticion = null;
        }
    }

    cerrar.addEventListener('click', () => modal.close());
    reintentar.addEventListener('click', () => abrir(ultimaRuta, ultimoTitulo));
    modal.addEventListener('close', () => {
        // Un cierre anterior puede despacharse después de una reapertura inmediata.
        if (modal.open) return;
        cancelarCarga();
        estado.hidden = true;
        error.hidden = true;
        document.documentElement.classList.remove('ieelige-pdf-abierto');
    });
    modal.addEventListener('click', (evento) => {
        if (evento.target !== modal) return;
        const caja = modal.getBoundingClientRect();
        if (evento.clientX < caja.left || evento.clientX > caja.right
            || evento.clientY < caja.top || evento.clientY > caja.bottom) modal.close();
    });

    document.addEventListener('click', (evento) => {
        if (evento.defaultPrevented || evento.button !== 0
            || evento.ctrlKey || evento.metaKey || evento.shiftKey || evento.altKey) return;
        if (!(evento.target instanceof Element)) return;
        const enlace = evento.target.closest('a[href], button[data-pdf-url]');
        if (!enlace || enlace.closest('[data-pdf-skip]') || enlace.hasAttribute('download')) return;

        const direccion = enlace.dataset.pdfUrl || enlace.getAttribute('href');
        if (!direccion) return;
        let url;
        try { url = new URL(direccion, document.baseURI); } catch (_) { return; }
        if (url.origin !== location.origin || !['http:', 'https:'].includes(url.protocol)) return;

        const rutaRegistrada = rutas.find((ruta) => ruta.patron.test(url.pathname));
        if (!enlace.hasAttribute('data-pdf-modal') && !enlace.hasAttribute('data-pdf-url')
            && !rutaRegistrada && !/\.pdf$/i.test(url.pathname)) return;

        // Captura el clic antes de target="_blank" y de los onclick del enlace.
        evento.preventDefault();
        evento.stopImmediatePropagation();
        abrir(url.href, enlace.dataset.pdfTitle || (rutaRegistrada && rutaRegistrada.titulo)
            || enlace.getAttribute('title') || enlace.textContent.trim() || 'Vista previa del PDF');
    }, true);

    window.IEEligePDF = Object.freeze({ abrir, cerrar: () => modal.close() });
})();
