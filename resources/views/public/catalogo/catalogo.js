document.addEventListener('DOMContentLoaded', () => {
    const pageEl = document.getElementById('catalog-page');
    const apiUrl = pageEl?.dataset.apiUrl || '/api/catalogo/cursos';

    const searchForm = document.getElementById('catalog-search-form');
    const inputBuscar = document.getElementById('filtro-buscar');
    const selectCategoria = document.getElementById('filtro-categoria');
    const selectNivel = document.getElementById('filtro-nivel');
    const selectPrecio = document.getElementById('filtro-precio');
    const selectOrden = document.getElementById('filtro-orden');
    const btnLimpiar = document.getElementById('btn-limpiar-filtros');

    const resultsCountEl = document.getElementById('catalog-results-count');
    const loadingEl = document.getElementById('catalog-loading');
    const gridEl = document.getElementById('catalog-grid');
    const emptyEl = document.getElementById('catalog-empty');
    const paginationWrapperEl = document.getElementById('catalog-pagination-wrapper');
    const paginationEl = document.getElementById('catalog-pagination');
    const cardTemplate = document.getElementById('curso-card-template');

    if (!gridEl || !cardTemplate) return;

    let currentPage = Number(new URLSearchParams(window.location.search).get('page')) || 1;
    let debounceTimer = null;

    function obtenerIniciales(nombre) {
        if (!nombre) return 'IN';
        const partes = nombre.trim().split(/\s+/).filter(Boolean).slice(0, 2);
        return partes.map((p) => p.charAt(0).toUpperCase()).join('') || 'IN';
    }

    function construirParametros(page = 1) {
        const params = new URLSearchParams();

        if (inputBuscar?.value.trim()) params.set('buscar', inputBuscar.value.trim());
        if (selectCategoria?.value) params.set('categoria', selectCategoria.value);
        if (selectNivel?.value) params.set('nivel', selectNivel.value);
        if (selectPrecio?.value) params.set('precio', selectPrecio.value);
        if (selectOrden?.value && selectOrden.value !== 'Más relevantes') {
            params.set('orden', selectOrden.value);
        }
        if (page > 1) params.set('page', String(page));

        return params;
    }

    function renderizarTarjeta(curso) {
        const fragment = cardTemplate.content.cloneNode(true);

        const imgEl = fragment.querySelector('[data-card-portada]');
        const overlayEl = fragment.querySelector('[data-card-overlay]');
        const fallbackIconEl = fragment.querySelector('[data-card-fallback-icon]');
        const nivelEl = fragment.querySelector('[data-card-nivel]');
        const categoriaEl = fragment.querySelector('[data-card-categoria]');
        const tituloEl = fragment.querySelector('[data-card-titulo]');
        const descripcionEl = fragment.querySelector('[data-card-descripcion]');
        const inicialesEl = fragment.querySelector('[data-card-iniciales]');
        const instructorEl = fragment.querySelector('[data-card-instructor]');
        const duracionEl = fragment.querySelector('[data-card-duracion]');
        const modalidadEl = fragment.querySelector('[data-card-modalidad]');
        const precioEl = fragment.querySelector('[data-card-precio]');
        const urlEl = fragment.querySelector('[data-card-url]');

        if (curso.portada) {
            imgEl.src = curso.portada;
            imgEl.alt = `Portada de ${curso.titulo}`;
            imgEl.classList.remove('d-none');
            overlayEl.classList.remove('d-none');
            fallbackIconEl.classList.add('d-none');
        } else {
            imgEl.classList.add('d-none');
            overlayEl.classList.add('d-none');
            fallbackIconEl.classList.remove('d-none');
        }

        const instructorNombre = curso.instructor?.nombre || 'Instructor';

        nivelEl.textContent = curso.nivel?.nombre || 'Principiante';
        categoriaEl.textContent = (curso.categoria?.nombre || 'GENERAL').toUpperCase();
        tituloEl.textContent = curso.titulo || '';
        descripcionEl.textContent = curso.descripcion_corta || '';
        inicialesEl.textContent = obtenerIniciales(instructorNombre);
        instructorEl.textContent = instructorNombre;
        duracionEl.textContent = `${curso.duracion_horas ?? 0} horas`;
        modalidadEl.textContent = curso.modalidad || 'Online';
        precioEl.textContent = curso.precio_formateado || 'L 0';
        urlEl.href = curso.url_detalle || '#';

        return fragment;
    }

    function renderizarPaginacion(meta) {
        paginationEl.innerHTML = '';

        if (!meta || meta.last_page <= 1) {
            paginationWrapperEl.classList.add('d-none');
            return;
        }

        paginationWrapperEl.classList.remove('d-none');

        const crearItem = (texto, page, disabled = false, active = false) => {
            const li = document.createElement('li');
            li.className = `page-item${disabled ? ' disabled' : ''}${active ? ' active' : ''}`;

            const a = document.createElement('a');
            a.className = 'page-link';
            a.href = '#';
            a.textContent = texto;

            if (!disabled && !active) {
                a.addEventListener('click', (e) => {
                    e.preventDefault();
                    cargarCursos(page);
                    document.querySelector('.catalog-container')?.scrollIntoView({ behavior: 'smooth' });
                });
            }

            li.appendChild(a);
            return li;
        };

        paginationEl.appendChild(
            crearItem('Anterior', meta.current_page - 1, meta.current_page <= 1)
        );

        for (let p = 1; p <= meta.last_page; p++) {
            paginationEl.appendChild(
                crearItem(String(p), p, false, p === meta.current_page)
            );
        }

        paginationEl.appendChild(
            crearItem('Siguiente', meta.current_page + 1, meta.current_page >= meta.last_page)
        );
    }

    async function cargarCursos(page = 1) {
        currentPage = page;
        const params = construirParametros(page);

        const nuevaUrl = `${window.location.pathname}${params.toString() ? '?' + params.toString() : ''}`;
        window.history.replaceState({}, '', nuevaUrl);

        loadingEl.classList.remove('d-none');
        gridEl.classList.add('d-none');
        emptyEl.classList.add('d-none');
        paginationWrapperEl.classList.add('d-none');

        try {
            const response = await fetch(`${apiUrl}?${params.toString()}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                throw new Error(`Error HTTP ${response.status}`);
            }

            const payload = await response.json();
            const cursos = payload.data || [];
            const meta = payload.meta || { total: cursos.length, current_page: 1, last_page: 1 };

            const total = meta.total ?? cursos.length;
            resultsCountEl.innerHTML = `Mostrando <strong>${total} ${total === 1 ? 'curso' : 'cursos'}</strong>`;

            gridEl.innerHTML = '';

            if (cursos.length === 0) {
                emptyEl.classList.remove('d-none');
            } else {
                cursos.forEach((curso) => {
                    gridEl.appendChild(renderizarTarjeta(curso));
                });
                gridEl.classList.remove('d-none');
                renderizarPaginacion(meta);
            }
        } catch (error) {
            console.error('Error cargando catálogo:', error);
            resultsCountEl.innerHTML = 'Mostrando <strong>0 cursos</strong>';
            emptyEl.classList.remove('d-none');
        } finally {
            loadingEl.classList.add('d-none');
        }
    }

    searchForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        cargarCursos(1);
    });

    inputBuscar?.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => cargarCursos(1), 350);
    });

    [selectCategoria, selectNivel, selectPrecio, selectOrden].forEach((select) => {
        select?.addEventListener('change', () => cargarCursos(1));
    });

    btnLimpiar?.addEventListener('click', () => {
        if (inputBuscar) inputBuscar.value = '';
        if (selectCategoria) selectCategoria.value = '';
        if (selectNivel) selectNivel.value = '';
        if (selectPrecio) selectPrecio.value = '';
        if (selectOrden) selectOrden.value = 'Más relevantes';
        cargarCursos(1);
    });

    cargarCursos(currentPage);
});