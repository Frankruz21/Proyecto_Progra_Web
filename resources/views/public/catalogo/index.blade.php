@extends(
    auth()->user()?->tieneRol('Instructor') ? 'layouts.tutor' : 'layouts.public'
)


@section('title', 'Catálogo de Cursos | UniLearning')

@section('content')

<style>
    .catalog-page {
        background: #F5F7FA;
        min-height: 100vh;
        padding-bottom: 60px;
    }

    .catalog-hero {
        background: linear-gradient(135deg, #143D60 0%, #27667B 100%);
        color: white;
        padding: 65px 20px 85px;
        position: relative;
        overflow: hidden;
    }

    .catalog-hero::before {
        content: "";
        position: absolute;
        width: 350px;
        height: 350px;
        border-radius: 50%;
        background: rgba(160, 200, 120, .12);
        top: -150px;
        right: -80px;
    }

    .catalog-hero::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(221, 235, 157, .08);
        bottom: -120px;
        left: -50px;
    }

    .catalog-hero-content {
        position: relative;
        z-index: 2;
        max-width: 1100px;
        margin: auto;
    }

    .catalog-eyebrow {
        color: #DDEB9D;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-size: .85rem;
        margin-bottom: 15px;
    }

    .catalog-title {
        font-size: clamp(2rem, 5vw, 3.5rem);
        font-weight: 800;
        line-height: 1.15;
        margin-bottom: 20px;
    }

    .catalog-description {
        color: rgba(255,255,255,.85);
        max-width: 650px;
        font-size: 1.1rem;
        line-height: 1.7;
    }

    .catalog-search-wrapper {
        max-width: 800px;
        margin: -35px auto 0;
        position: relative;
        z-index: 5;
        padding: 0 20px;
    }

    .catalog-search-box {
        background: white;
        padding: 12px;
        border-radius: 18px;
        box-shadow: 0 12px 35px rgba(20,61,96,.12);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .catalog-search-box .search-icon {
        color: #27667B;
        font-size: 1.3rem;
        padding-left: 10px;
    }

    .catalog-search-box input {
        border: none;
        box-shadow: none !important;
        flex: 1;
        padding: 13px 5px;
        font-size: 1rem;
    }

    .catalog-search-box input:focus {
        outline: none;
    }

    .catalog-search-box button {
        background: #143D60;
        color: white;
        border: none;
        border-radius: 12px;
        padding: 13px 25px;
        font-weight: 600;
        transition: .2s;
    }

    .catalog-search-box button:hover {
        background: #27667B;
    }

    .catalog-container {
        max-width: 1250px;
        margin: auto;
        padding: 45px 20px 0;
    }

    .catalog-heading {
        margin-bottom: 30px;
    }

    .catalog-heading h2 {
        color: #17324D;
        font-weight: 800;
        font-size: 1.8rem;
        margin-bottom: 8px;
    }

    .catalog-heading p {
        color: #667085;
        margin: 0;
    }

    .catalog-filter-panel {
        background: white;
        border: 1px solid #E8EDF2;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 30px;
        box-shadow: 0 4px 15px rgba(20,61,96,.04);
    }

    .catalog-filter-label {
        display: block;
        color: #17324D;
        font-weight: 700;
        font-size: .85rem;
        margin-bottom: 9px;
    }

    .catalog-filter-panel .form-select {
        border: 1px solid #E0E6ED;
        border-radius: 10px;
        padding: 11px 13px;
        color: #667085;
        font-size: .92rem;
    }

    .catalog-filter-panel .form-select:focus {
        border-color: #27667B;
        box-shadow: 0 0 0 .2rem rgba(39,102,123,.12);
    }

    .catalog-results-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .catalog-results-count {
        color: #667085;
        font-size: .95rem;
    }

    .catalog-results-count strong {
        color: #143D60;
    }

    .catalog-empty-state {
        background: white;
        padding: 60px 25px;
        text-align: center;
        border-radius: 18px;
        border: 1px dashed #CBD5E1;
    }

    .catalog-empty-state i {
        font-size: 3rem;
        color: #A0C878;
        margin-bottom: 15px;
    }

    .catalog-empty-state h3 {
        color: #17324D;
        font-weight: 800;
    }

    .catalog-empty-state p {
        color: #667085;
    }

    @media (max-width: 768px) {
        .catalog-hero {
            padding: 50px 20px 70px;
        }

        .catalog-search-box {
            flex-wrap: wrap;
        }

        .catalog-search-box button {
            width: 100%;
        }
    }
</style>

<div class="catalog-page">

    {{-- HERO DEL CATÁLOGO --}}
    <section class="catalog-hero">
        <div class="catalog-hero-content">
            <div class="catalog-eyebrow">
                <i class="bi bi-mortarboard-fill me-2"></i>
                Aprende. Crece. Avanza.
            </div>

            <h1 class="catalog-title">
                Encuentra el curso<br>
                que impulsa tu futuro
            </h1>

            <p class="catalog-description">
                Explora nuestros cursos, aprende nuevas habilidades y construye
                el futuro profesional que deseas. Tu próximo aprendizaje comienza aquí.
            </p>
        </div>
    </section>

    {{-- BUSCADOR --}}
    <div class="catalog-search-wrapper">
        <form id="catalog-search-form" class="catalog-search-box">
            <i class="bi bi-search search-icon"></i>

            <input
                type="text"
                id="filtro-buscar"
                name="buscar"
                class="form-control"
                placeholder="¿Qué quieres aprender hoy?"
                aria-label="Buscar cursos"
                value="{{ request('buscar') }}"
            >

            <button type="submit">
                Buscar cursos
            </button>
        </form>
    </div>

    {{-- CONTENIDO DEL CATÁLOGO --}}
    <div class="catalog-container">

        <div class="catalog-heading">
            <h2>Explora nuestro catálogo</h2>
            <p>Descubre cursos diseñados para desarrollar tus habilidades.</p>
        </div>

        {{-- FILTROS --}}
        <div class="catalog-filter-panel">
            <div class="row g-3">

                <div class="col-md-3">
                    <label for="filtro-categoria" class="catalog-filter-label">
                        <i class="bi bi-grid me-1"></i>
                        Categoría
                    </label>

                    <select
                        id="filtro-categoria"
                        class="form-select"
                        name="categoria"
                        data-selected="{{ request('categoria') }}"
                        data-filtros-url="{{ route('api.catalogo.filtros.index') }}"
                    >
                        <option value="">Todas las categorías</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="filtro-nivel" class="catalog-filter-label">
                        <i class="bi bi-bar-chart me-1"></i>
                        Nivel
                    </label>

                    <select id="filtro-nivel" class="form-select" name="nivel">
                        <option value="">Todos los niveles</option>
                        <option value="Principiante" @selected(request('nivel') === 'Principiante')>Principiante</option>
                        <option value="Intermedio" @selected(request('nivel') === 'Intermedio')>Intermedio</option>
                        <option value="Avanzado" @selected(request('nivel') === 'Avanzado')>Avanzado</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="filtro-precio" class="catalog-filter-label">
                        <i class="bi bi-currency-dollar me-1"></i>
                        Precio
                    </label>

                    <select id="filtro-precio" class="form-select" name="precio">
                        <option value="">Todos los precios</option>
                        <option value="Gratis" @selected(request('precio') === 'Gratis')>Gratis</option>
                        <option value="Menos de L 500" @selected(request('precio') === 'Menos de L 500')>Menos de L 500</option>
                        <option value="L 500 - L 1,000" @selected(request('precio') === 'L 500 - L 1,000')>L 500 - L 1,000</option>
                        <option value="Más de L 1,000" @selected(request('precio') === 'Más de L 1,000')>Más de L 1,000</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="filtro-orden" class="catalog-filter-label">
                        <i class="bi bi-sort-down me-1"></i>
                        Ordenar por
                    </label>

                    <select id="filtro-orden" class="form-select" name="orden">
                        <option value="Más relevantes" @selected(request('orden', 'Más relevantes') === 'Más relevantes')>Más relevantes</option>
                        <option value="Más recientes" @selected(request('orden') === 'Más recientes')>Más recientes</option>
                        <option value="Precio: menor a mayor" @selected(request('orden') === 'Precio: menor a mayor')>Precio: menor a mayor</option>
                        <option value="Precio: mayor a menor" @selected(request('orden') === 'Precio: mayor a menor')>Precio: mayor a menor</option>
                    </select>
                </div>

            </div>
        </div>

        {{-- RESULTADOS --}}
        <div class="catalog-results-info">
            <div id="catalog-results-count" class="catalog-results-count">
                Cargando cursos...
            </div>
        </div>

        {{-- ESTADO DE CARGA --}}
        <div id="catalog-loading" class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Cargando...</span>
            </div>
            <p class="mt-2 text-muted mb-0">Consultando catálogo...</p>
        </div>

        {{-- GRID DE TARJETAS DE CURSOS --}}
        <div id="catalog-grid" class="row g-4 d-none"></div>

        {{-- ESTADO VACÍO --}}
        <div id="catalog-empty" class="catalog-empty-state d-none">
            <i class="bi bi-journal-x"></i>
            <h3>No se encontraron cursos</h3>
            <p class="mb-3">Intenta ajustar los filtros o realizar otra búsqueda.</p>
            <button type="button" id="btn-limpiar-filtros" class="btn btn-outline-secondary btn-sm">
                Limpiar filtros
            </button>
        </div>

        {{-- PAGINACIÓN DINÁMICA --}}
        <div id="catalog-pagination-wrapper" class="d-flex justify-content-center mt-5 d-none">
            <nav aria-label="Paginación del catálogo">
                <ul id="catalog-pagination" class="pagination mb-0"></ul>
            </nav>
        </div>

    </div>
</div>

{{-- PLANTILLA REUTILIZANDO EL COMPONENTE BLADE --}}
<template id="curso-card-template">
    <div class="col-lg-4 col-md-6">
        <x-catalogo-card />
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    const apiUrl = @json(route('api.catalogo.cursos.index'));
    const filtrosUrl = @json(route('api.catalogo.filtros.index'));
    const urlBaseDetalle = @json(route('catalogo.show', ['slug' => '__SLUG__']));

    // Cursos que el usuario logueado ya tiene o tiene en el carrito (vacío para visitantes).
    const estadosCursos = @json($estadosCursos);
    const textosEstado = { activo: 'Ya lo tienes', finalizado: 'Completado', en_carrito: 'En tu carrito' };

    function estadoDelCurso(curso) {
        return estadosCursos.porId?.[curso.id] ?? estadosCursos.porSlug?.[curso.slug] ?? null;
    }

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

    let currentPage = Number(new URLSearchParams(window.location.search).get('page')) || 1;
    let debounceTimer = null;

    function obtenerIniciales(nombre) {
        if (!nombre) return 'IN';
        const partes = nombre.trim().split(/\s+/).filter(Boolean).slice(0, 2);
        return partes.map(p => p.charAt(0).toUpperCase()).join('') || 'IN';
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
        const identificador = curso.slug || curso.id;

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
            imgEl.onerror = () => {
                imgEl.classList.add('d-none');
                overlayEl.classList.add('d-none');
                fallbackIconEl.classList.remove('d-none');
            };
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
        urlEl.href = curso.url_detalle
            || (identificador ? urlBaseDetalle.replace('__SLUG__', encodeURIComponent(identificador)) : '#');

        const estado = estadoDelCurso(curso);
        const estadoEl = fragment.querySelector('[data-card-estado]');

        if (estado && textosEstado[estado] && estadoEl) {
            estadoEl.textContent = textosEstado[estado];
            estadoEl.dataset.estado = estado;
            estadoEl.classList.remove('d-none');
        }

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

    async function cargarCategorias() {
        if (!selectCategoria) return;

        const seleccionadoInicial =
            selectCategoria.dataset.selected ||
            new URLSearchParams(window.location.search).get('categoria') ||
            '';

        try {
            const response = await fetch(filtrosUrl, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) return;

            const payload = await response.json();
            const categorias = payload.data?.categorias || [];

            categorias.forEach((cat) => {
                const option = document.createElement('option');
                option.value = cat.nombre;
                option.textContent = cat.nombre;
                if (seleccionadoInicial && seleccionadoInicial === cat.nombre) {
                    option.selected = true;
                }
                selectCategoria.appendChild(option);
            });
        } catch (error) {
            console.error('Error cargando categorías:', error);
        }
    }

    async function cargarCursos(page = 1) {
        currentPage = page;
        const params = construirParametros(page);

        // Actualizar query string en la barra de direcciones sin recargar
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
                cursos.forEach(curso => {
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

    [selectCategoria, selectNivel, selectPrecio, selectOrden].forEach(select => {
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

    await cargarCategorias();
    await cargarCursos(currentPage);
});
</script>

@endsection