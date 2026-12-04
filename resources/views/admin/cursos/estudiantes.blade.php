{{-- resources/views/admin/cursos/estudiantes.blade.php --}}
@extends('layouts.tutor')
@section('title', 'Estudiantes del curso')
@section('page-title', 'Estudiantes')
@section('content')

<style>
    .est-progress-track {
        position: relative;
        height: 8px;
        border-radius: 999px;
        background: #e2e8f0;
        overflow: hidden;
        flex-grow: 1;
    }

    .est-progress-fill {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #27667B 0%, #16a34a 100%);
        transition: width 0.3s ease;
    }

    .est-badge-estado {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.3rem 0.7rem;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #143D60;
    }

    .est-search-input:focus {
        border-color: #27667B;
        box-shadow: 0 0 0 0.2rem rgba(39, 102, 123, 0.15);
    }
</style>

<div class="container-fluid py-4">

    {{-- Banner superior con el estilo de UniLearning --}}
    <x-tarjetas
        :titulo="'Estudiantes · ' . $curso->titulo"
        descripcion="Consulta los alumnos matriculados, revisa su estado y sigue su avance dentro del curso."
        :items="[
            ['icono' => 'bi-people-fill', 'imagen' => null, 'texto' => 'Matriculados', 'destacado' => true],
            ['icono' => 'bi-graph-up-arrow', 'imagen' => null, 'texto' => 'Progreso', 'destacado' => false],
            ['icono' => 'bi-award-fill', 'imagen' => null, 'texto' => 'Seguimiento', 'destacado' => false],
        ]"
    />

    <div class="card border-0 rounded-4 shadow-sm">

        <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h4 class="fw-bold mb-0" style="color:#143D60;">
                    Estudiantes: <span style="color:#27667B;">{{ $curso->titulo }}</span>
                </h4>
                <small class="text-muted" id="totalEstudiantes">Cargando...</small>
            </div>

            <div class="input-group" style="max-width: 320px;">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="search" id="buscarEstudiante" class="form-control border-start-0 est-search-input" placeholder="Buscar por nombre o correo">
            </div>
        </div>

        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>Estudiante</th>
                            <th>Estado</th>
                            <th>Matrícula</th>
                            <th style="min-width: 210px;">Progreso</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyEstudiantes"></tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <small class="text-muted" id="paginaInfo"></small>
                <div class="btn-group">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-start-pill px-3" id="btnAnterior">Anterior</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-end-pill px-3" id="btnSiguiente">Siguiente</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const urlApi = @json(route('admin.cursos.estudiantes.data', $curso->id));

    const tbody = document.getElementById('tbodyEstudiantes');
    const total = document.getElementById('totalEstudiantes');
    const info = document.getElementById('paginaInfo');
    const buscar = document.getElementById('buscarEstudiante');
    const btnAnterior = document.getElementById('btnAnterior');
    const btnSiguiente = document.getElementById('btnSiguiente');

    let pagina = 1;
    let ultima = 1;
    let temporizador = null;
    let controlador = null;

    const esc = (t) => String(t ?? '').replace(/[&<>"']/g, (c) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    }[c]));

    const mensaje = (texto, clase = 'text-muted') =>
        `<tr><td colspan="4" class="text-center ${clase} py-5">${texto}</td></tr>`;

    function fila(m) {
        const e = m.estudiante ?? {};
        const nombre = e.nombre || 'Sin nombre';
        const iniciales = nombre.split(' ').filter(Boolean).slice(0, 2).map((p) => p[0].toUpperCase()).join('');
        const foto = e.fotografia
            ? (e.fotografia.startsWith('http') ? e.fotografia : `/storage/${e.fotografia}`)
            : null;

        const avatar = foto
            ? `<img src="${esc(foto)}" alt="" class="rounded-circle" style="width:38px;height:38px;object-fit:cover;border:2px solid #A0C878;">`
            : `<span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold"
                     style="width:38px;height:38px;background:#DDEB9D;color:#143D60;">${esc(iniciales)}</span>`;

        const progreso = Math.max(0, Math.min(100, Math.round(Number(m.progreso) || 0)));

        return `
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-3">
                        ${avatar}
                        <div>
                            <div class="fw-semibold" style="color:#143D60;">${esc(nombre)}</div>
                            <small class="text-muted">${esc(e.email)}</small>
                        </div>
                    </div>
                </td>
                <td><span class="est-badge-estado text-capitalize">${esc(m.estado ?? '—')}</span></td>
                <td class="text-muted">${esc(m.fecha_matricula ?? '—')}</td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div class="est-progress-track">
                            <div class="est-progress-fill" style="width:${progreso}%;"></div>
                        </div>
                        <small class="fw-bold text-end" style="width:42px;color:#143D60;">${progreso}%</small>
                    </div>
                </td>
            </tr>`;
    }

    async function cargar() {
        controlador?.abort();
        controlador = new AbortController();

        tbody.innerHTML = mensaje('Cargando...');

        const params = new URLSearchParams({ page: pagina });
        const termino = buscar.value.trim();
        if (termino) params.set('buscar', termino);

        try {
            const res = await fetch(`${urlApi}?${params}`, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                signal: controlador.signal,
            });

            if (!res.ok) throw new Error(res.status);

            const json = await res.json();
            const filas = json.data ?? [];
            const meta = json.meta ?? {};

            ultima = meta.last_page ?? 1;
            const cantidad = meta.total ?? filas.length;

            total.textContent = `${cantidad} estudiante${cantidad === 1 ? '' : 's'}`;
            info.textContent = `Página ${meta.current_page ?? 1} de ${ultima}`;
            btnAnterior.disabled = pagina <= 1;
            btnSiguiente.disabled = pagina >= ultima;

            tbody.innerHTML = filas.length
                ? filas.map(fila).join('')
                : mensaje('No hay estudiantes matriculados todavía.');
        } catch (err) {
            if (err.name === 'AbortError') return;
            total.textContent = '';
            tbody.innerHTML = mensaje('No se pudieron cargar los estudiantes.', 'text-danger');
        }
    }

    buscar.addEventListener('input', () => {
        clearTimeout(temporizador);
        temporizador = setTimeout(() => { pagina = 1; cargar(); }, 350);
    });

    btnAnterior.addEventListener('click', () => { if (pagina > 1) { pagina--; cargar(); } });
    btnSiguiente.addEventListener('click', () => { if (pagina < ultima) { pagina++; cargar(); } });

    cargar();
})();
</script>
@endsection