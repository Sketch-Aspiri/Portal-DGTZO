// Widget de Temayin IA: panel flotante con campo de texto. Sin eval y sin HTML dinamico (todo con textContent).
// La conversacion vive solo en el navegador y se descarta al cerrar el panel.
function enlaceSeguro(url) {
    return typeof url === 'string' && /^https:\/\//i.test(url) ? url : '';
}

function crearEnlace(url, texto, clases) {
    const a = document.createElement('a');
    a.href = url;
    a.target = '_blank';
    a.rel = 'noopener noreferrer';
    a.className = clases;
    a.textContent = texto;
    return a;
}

export function iniciarTemayin() {
    const raiz = document.querySelector('[data-temayin]');
    if (!raiz) return;

    const panel = raiz.querySelector('[data-temayin-panel]');
    const lista = raiz.querySelector('[data-temayin-lista]');
    const form = raiz.querySelector('[data-temayin-form]');
    const campo = form.querySelector('textarea');
    const enviar = form.querySelector('button[type="submit"]');
    const abrir = raiz.querySelector('[data-temayin-abrir]');
    const espera = raiz.querySelector('[data-temayin-espera]');
    const saludo = lista.firstElementChild;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    let historial = [];
    let ocupado = false;

    const mostrar = (abierto) => {
        panel.classList.toggle('hidden', !abierto);
        panel.classList.toggle('flex', abierto);
        abrir.setAttribute('aria-expanded', abierto ? 'true' : 'false');
        if (abierto) {
            campo.focus();
        } else {
            // La conversacion no se guarda: al cerrar el panel se descarta.
            historial = [];
            lista.replaceChildren(saludo);
            abrir.focus();
        }
    };

    const agregar = (rol, texto, extra = {}) => {
        const bloque = document.createElement('div');
        bloque.className = 'space-y-1';

        const p = document.createElement('p');
        p.className = rol === 'user'
            ? 'ml-auto max-w-[90%] whitespace-pre-wrap rounded-lg bg-brand-green px-3 py-2 text-white'
            : 'max-w-[95%] whitespace-pre-wrap rounded-lg bg-brand-mist px-3 py-2 text-gray-800';
        p.textContent = texto;
        bloque.appendChild(p);

        for (const f of extra.fuentes ?? []) {
            if (typeof f?.titulo !== 'string') continue;
            const fila = document.createElement('p');
            fila.className = 'px-1 text-xs text-gray-600';
            fila.append('Fuente: ');
            const url = enlaceSeguro(f.url);
            if (url) {
                fila.appendChild(crearEnlace(url, f.titulo, 'font-semibold text-brand-teal hover:underline'));
            } else {
                fila.append(f.titulo);
            }
            bloque.appendChild(fila);
        }

        const configurar = enlaceSeguro(extra.configurar);
        if (configurar) {
            bloque.appendChild(crearEnlace(configurar, 'Configurar mi IA →', 'inline-flex min-h-[44px] items-center gap-1 font-semibold text-brand-teal hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal'));
        }

        lista.appendChild(bloque);
        lista.scrollTop = lista.scrollHeight;
    };

    abrir.addEventListener('click', () => mostrar(panel.classList.contains('hidden')));
    raiz.querySelector('[data-temayin-cerrar]').addEventListener('click', () => mostrar(false));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !panel.classList.contains('hidden')) mostrar(false);
    });
    campo.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            form.requestSubmit();
        }
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const pregunta = campo.value.trim();
        if (!pregunta || ocupado) return;

        agregar('user', pregunta);
        campo.value = '';
        ocupado = true;
        enviar.disabled = true;
        espera.classList.remove('hidden');

        try {
            const r = await fetch(raiz.dataset.url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ pregunta, historial: historial.slice(-6) }),
            });
            const d = await r.json().catch(() => ({}));

            if (r.ok && typeof d.respuesta === 'string') {
                agregar('assistant', d.respuesta || 'No recibí respuesta del proveedor.', { fuentes: Array.isArray(d.fuentes) ? d.fuentes : [] });
                historial.push({ role: 'user', content: pregunta }, { role: 'assistant', content: d.respuesta });
            } else {
                const sinClave = ['sin_clave', 'sin_cuenta', 'clave_invalida'].includes(d.codigo);
                agregar('error', d.mensaje || 'No se pudo responder. Intenta de nuevo.', { configurar: sinClave ? (d.configurar ?? raiz.dataset.configurar) : '' });
            }
        } catch {
            agregar('error', 'No se pudo conectar. Revisa tu conexión e intenta de nuevo.');
        } finally {
            ocupado = false;
            enviar.disabled = false;
            espera.classList.add('hidden');
            campo.focus();
        }
    });
}
