@extends('layouts.tutor')
@section('title', 'Gestión de Módulos')
@section('content')

<x-tarjetas
    titulo="Módulos"
    descripcion="Administra las unidades temáticas, lecciones y evaluaciones del curso."
    :items="[
        ['icono' => 'bi-collection-play', 'imagen' => null, 'texto' => 'Lecciones', 'destacado' => false],
        ['icono' => 'bi-layers-fill', 'imagen' => null, 'texto' => 'Módulos', 'destacado' => true],
        ['icono' => 'bi-ui-checks', 'imagen' => null, 'texto' => 'Exámenes', 'destacado' => false],
    ]"
/>

<div class="container-fluid py-4">

    <!-- SECCION DE KPIs -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <x-atomics.kpi-card
                titulo="TOTAL MÓDULOS"
                :valor="$modulos->total()"
                colorFondo="#143D60"
                textoInferior="Módulos en este curso"
            />
        </div>
        <div class="col-md-4">
            <x-atomics.kpi-card
                titulo="LECCIONES"
                :valor="$modulos->sum('lecciones_count')"
                colorFondo="#27667B"
                textoInferior="Lecciones totales"
            />
        </div>
        <div class="col-md-4">
            <x-atomics.kpi-card
                titulo="ESTUDIANTES"
                :valor="$totalEstudiantes"
                colorFondo="#3b8d82"
                :textoInferior="$cursoSeleccionado ? 'Matriculados en este curso' : 'Matriculados en total'"
            />
        </div>
    </div>

    <!-- TABLA -->
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="font-bold text-slate-900 mb-0 text-xl sm:text-2xl tracking-tight">
                    @if($cursoSeleccionado)
                        <span class="text-[#0f3d5e]">Módulos:</span>
                        <span class="text-[#3b8d82]">{{ $cursoSeleccionado->titulo }}</span>
                    @else
                        <span class="text-[#0f3d5e]">Lista de Módulos</span>
                    @endif
                </h4>
                <small class="text-muted">{{ $modulos->total() }} módulos</small>
            </div>

            <div class="d-flex gap-2">
                @if($cursoSeleccionado)
                <a href="{{ route('admin.aula.show', $cursoSeleccionado->id) }}"
                class="!no-underline inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-semibold !text-[#143D60] !bg-white border border-[#143D60]/30 hover:!bg-[#143D60] hover:!text-white hover:!border-[#143D60] shadow-sm hover:shadow-md hover:-translate-y-0.5 transition duration-200">
                    <i class="bi bi-play-circle-fill text-base"></i>
                    <span>Vista Previa del Curso</span>
                </a>

                <a href="{{ route('admin.cursos.estudiantes', $cursoSeleccionado->id) }}"
                class="!no-underline inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-semibold !text-[#143D60] !bg-white border border-[#143D60]/30 hover:!bg-[#27667B] hover:!text-white hover:!border-[#27667B] shadow-sm hover:shadow-md hover:-translate-y-0.5 transition duration-200">
                    <i class="bi bi-people-fill text-base"></i>
                    <span>Ver estudiantes</span>
                </a>
                @endif

                <!-- nuevo modulo -->
                <x-atomics.expand-button
                    texto="Nuevo Módulo  "
                    data-bs-toggle="modal"
                    data-bs-target="#modalCrearModulo"
                />
            </div>
        </div>

        <div class="card-body p-4">
            @php
                $columnas = [
                    [
                        'label' => 'Módulo', 'campo' => 'titulo', 'tipo' => 'avatar', 'icono' => 'bi-collection-play-fill',
                        'sub' => fn($m) => '#'.$m->id.' · '.Str::limit($m->descripcion ?? 'Sin descripción', 55),
                    ],
                    ['label' => 'Curso', 'campo' => 'curso.titulo', 'tipo' => 'badge'],
                    ['label' => 'Orden', 'campo' => 'orden', 'tipo' => 'numero', 'align' => 'center'],
                    [
                        'label' => 'Activo', 'campo' => 'activo', 'tipo' => 'switch', 'align' => 'center',
                        'url'   => fn($m) => route('admin.modulos.toggle', $m, false),
                    ],
                ];
            @endphp

            <x-tabla-dinamica
                :columnas="$columnas"
                :filas="$modulos"
                ruta="admin.modulos"
                :botones="['ver', 'editar', 'eliminar']"
                vacio="No hay módulos registrados todavía."
            />

            @if ($modulos->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $modulos->links() }}
                </div>
            @endif

            @if($cursoSeleccionado)
            <div class="mt-5">
                <h4 class="fw-bold mb-3" style="color:#0f3d5e;">Testimonios</h4>
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
                    <x-testimonio-card
                        nombre="Samantha Lusan"
                        correo="samantha@icloud.com"
                        fecha="2026-12-02 10:12"
                        texto="Excelente curso, los módulos están muy bien explicados."
                        :calificacion="5"
                    />
                    <x-testimonio-card
                        nombre="Samantha Lusan"
                        correo="samantha@icloud.com"
                        fecha="2026-12-02 10:12"
                        texto="Excelente curso, los módulos están muy bien explicados."
                        :calificacion="5"
                    />
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@if($cursoSeleccionado)
    <x-modales.create-modulo-modal :cursoId="$cursoSeleccionado->id" />
@else
    <x-modales.create-modulo-modal />
@endif

<x-modales.edit-modulo-modal :cursos="$cursos ?? collect()" />
<x-modales.create-leccion-modal />
<x-modales.create-recurso-modal />
<x-modales.edit-leccion-modal />
<x-modales.ejercicio-codigo-modal />

@php
    $modulosData = $modulos->getCollection()->mapWithKeys(fn($m) => [
        $m->id => [
            'id' => $m->id,
            'curso_id' => $m->curso_id,
            'titulo' => $m->titulo,
            'descripcion' => $m->descripcion,
            'orden' => $m->orden,
            'activo' => (bool) $m->activo,
            'url' => route('admin.modulos.update', $m),
        ],
    ]);
@endphp

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modulosMap = @json($modulosData);
    const modalEl = document.getElementById('modalEditarModulo');
    const formEl = document.getElementById('formEditarModulo');

    if (modalEl && formEl) {
        document.addEventListener('click', function (e) {
            const trigger = e.target.closest('[data-bs-target="#modalEditarModulo"], a[href*="/modulos/"][href$="/edit"]');
            if (!trigger) return;

            let moduloId = trigger.getAttribute('data-modulo-id');
            if (!moduloId && trigger.getAttribute('href')) {
                const match = trigger.getAttribute('href').match(/\/modulos\/(\d+)\/edit/);
                if (match) moduloId = match[1];
            }

            const data = modulosMap[moduloId];
            if (!data) return;

            if (trigger.tagName === 'A') {
                e.preventDefault();
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }

            formEl.action = data.url;

            const cursoSelect = document.getElementById('edit_modulo_curso_id');
            if (cursoSelect && data.curso_id) cursoSelect.value = data.curso_id;

            document.getElementById('edit_modulo_titulo').value = data.titulo ?? '';
            document.getElementById('edit_modulo_descripcion').value = data.descripcion ?? '';
            document.getElementById('edit_modulo_orden').value = data.orden ?? 1;
            document.getElementById('edit_modulo_activo').checked = Boolean(data.activo);
        });
    }

    @if ($errors->any())
        const crearModal = document.getElementById('modalCrearModulo');
        if (crearModal) {
            bootstrap.Modal.getOrCreateInstance(crearModal).show();
        }
    @endif
});
</script>
@endsection