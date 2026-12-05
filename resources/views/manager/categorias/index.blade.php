
@extends('layouts.admin')

@section('title', 'Categorías | UniLearning')
@section('page-title', 'Gestión de categorías')
@section('page-subtitle', 'Organiza y administra las categorías de los cursos de UniLearning')

@section('content')

{{-- MENSAJES --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show manager-alert" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show manager-alert" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show manager-alert" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- ENCABEZADO --}}
<div class="categories-welcome mb-4">
    <div class="categories-welcome-content">
        <span class="categories-welcome-label">
            <i class="bi bi-grid-fill me-1"></i>
            Administración de categorías
        </span>

        <h2>Organización de cursos</h2>

        <p>
            Mantén organizados los contenidos de UniLearning.
            Crea categorías y administra su disponibilidad en la plataforma.
        </p>

        <button type="button"
                class="categories-create-button"
                data-bs-toggle="modal"
                data-bs-target="#modalCrearCategoria">
            <i class="bi bi-plus-lg me-2"></i>
            Nueva categoría
        </button>
    </div>

    <div class="categories-welcome-icon">
        <i class="bi bi-grid-1x2-fill"></i>
    </div>
</div>

{{-- FILTROS --}}
<div class="manager-categories-card mb-4">

    <div class="manager-categories-header">
        <div>
            <h3>
                <i class="bi bi-funnel-fill me-2"></i>
                Buscar y filtrar categorías
            </h3>

            <p>Encuentra categorías según su nombre o estado.</p>
        </div>
    </div>

    <div class="manager-categories-filter-body">
        <form action="{{ route('manager.categorias.index') }}" method="GET">

            <div class="row g-3 align-items-end">

                {{-- BUSCADOR --}}
                <div class="col-lg-7">
                    <label class="manager-filter-label">
                        Buscar categoría
                    </label>

                    <div class="manager-input-group">
                        <i class="bi bi-search"></i>

                        <input
                            type="text"
                            name="buscar"
                            class="form-control"
                            placeholder="Nombre o descripción..."
                            value="{{ request('buscar') }}"
                        >
                    </div>
                </div>

                {{-- ESTADO --}}
                <div class="col-lg-3">
                    <label class="manager-filter-label">
                        Estado
                    </label>

                    <select name="estado" class="form-select manager-filter-control">
                        <option value="">Todos</option>

                        <option value="1" @selected(request('estado') === '1')>
                            Activas
                        </option>

                        <option value="0" @selected(request('estado') === '0')>
                            Inactivas
                        </option>
                    </select>
                </div>

                {{-- BOTONES --}}
                <div class="col-lg-2">
                    <div class="d-flex gap-2">
                        <button type="submit" class="manager-filter-button">
                            <i class="bi bi-search"></i>
                            Filtrar
                        </button>

                        <a href="{{ route('manager.categorias.index') }}"
                           class="manager-clear-button"
                           title="Limpiar filtros">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- TABLA DE CATEGORÍAS --}}
<div class="manager-categories-card">

    <div class="manager-categories-header">
        <div>
            <h3>
                <i class="bi bi-grid-fill me-2"></i>
                Categorías registradas
            </h3>

            <p>Consulta y administra las categorías de la plataforma.</p>
        </div>

        <div class="categories-count">
            <i class="bi bi-collection-fill me-2"></i>
            {{ $categorias->total() }} categorías
        </div>
    </div>

    <div class="table-responsive">
        <table class="table manager-categories-table align-middle mb-0">

            <thead>
                <tr>
                    <th class="ps-4">Categoría</th>
                    <th>Slug</th>
                    <th>Descripción</th>
                    <th class="text-center">Cursos</th>
                    <th>Estado</th>
                    <th class="text-center pe-4">Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse($categorias as $categoria)

                    <tr>

                        {{-- CATEGORÍA --}}
                        <td class="ps-4 category-information-cell">
                            <div class="category-information">
                                <div class="category-avatar">
                                    <i class="bi bi-grid-fill"></i>
                                </div>

                                <div class="category-information-text">
                                    <span class="category-name">
                                        {{ $categoria->nombre }}
                                    </span>

                                    <small>
                                        ID #{{ $categoria->id }}
                                    </small>
                                </div>
                            </div>
                        </td>

                        {{-- SLUG --}}
                        <td>
                            <span class="category-slug">
                                {{ $categoria->slug }}
                            </span>
                        </td>

                        {{-- DESCRIPCIÓN --}}
                        <td class="category-description">
                            {{ $categoria->descripcion ?: 'Sin descripción' }}
                        </td>

                        {{-- CURSOS --}}
                        <td class="text-center">
                            <span class="category-course-count">
                                <i class="bi bi-journal-bookmark me-1"></i>
                                {{ $categoria->total_cursos }}
                            </span>
                        </td>

                        {{-- ESTADO --}}
                        <td>
                            @if($categoria->activo)
                                <span class="category-status status-active">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Activa
                                </span>
                            @else
                                <span class="category-status status-inactive">
                                    <i class="bi bi-x-circle-fill"></i>
                                    Inactiva
                                </span>
                            @endif
                        </td>

                        {{-- ACCIONES --}}
                        <td class="text-center pe-4">
                            <div class="category-actions">

                                {{-- EDITAR --}}
                                <button
                                    type="button"
                                    class="category-action-btn action-edit"
                                    title="Editar categoría"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditarCategoria"
                                    data-id="{{ $categoria->id }}"
                                    data-nombre="{{ $categoria->nombre }}"
                                    data-descripcion="{{ $categoria->descripcion }}"
                                    data-update-url="{{ route('manager.categorias.update', $categoria->id) }}"
                                >
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                {{-- ACTIVAR / DESACTIVAR --}}
                                <form
                                    action="{{ route('manager.categorias.cambiarEstado', $categoria->id) }}"
                                    method="POST"
                                    onsubmit="return confirm(this.dataset.mensaje)"
                                    data-mensaje="{{ $categoria->activo
                                        ? '¿Deseas desactivar esta categoría?'
                                        : '¿Deseas activar esta categoría?' }}"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="category-action-btn {{ $categoria->activo ? 'action-disable' : 'action-enable' }}"
                                        title="{{ $categoria->activo ? 'Desactivar' : 'Activar' }}"
                                    >
                                        <i class="bi {{ $categoria->activo ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                    </button>
                                </form>

                                {{-- ELIMINAR --}}
                                <form
                                    action="{{ route('manager.categorias.destroy', $categoria->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta categoría?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="category-action-btn action-delete"
                                        title="Eliminar categoría"
                                        {{ $categoria->total_cursos > 0 ? 'disabled' : '' }}
                                    >
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6">
                            <div class="categories-empty-state">
                                <div class="categories-empty-icon">
                                    <i class="bi bi-grid"></i>
                                </div>

                                <h5>No se encontraron categorías</h5>

                                <p>
                                    Prueba modificando los filtros o registra una nueva categoría.
                                </p>
                            </div>
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>

    {{-- PAGINACIÓN --}}
    @if($categorias->hasPages())
        <div class="manager-categories-footer">
            <small>
                Mostrando {{ $categorias->firstItem() }} a {{ $categorias->lastItem() }}
                de {{ $categorias->total() }} categorías
            </small>

            {{ $categorias->links() }}
        </div>
    @endif

</div>


{{-- MODAL CREAR CATEGORÍA --}}
<div class="modal fade manager-category-modal"
     id="modalCrearCategoria"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">

            <form action="{{ route('manager.categorias.store') }}" method="POST">
                @csrf

                <input type="hidden" name="modal" value="crear">

                <div class="modal-header">
                    <div class="modal-title-container">
                        <div class="modal-title-icon">
                            <i class="bi bi-plus-lg"></i>
                        </div>

                        <div>
                            <h5 class="modal-title">Nueva categoría</h5>
                            <small>Registra una categoría para los cursos.</small>
                        </div>
                    </div>

                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label for="nombreCategoria" class="manager-filter-label">
                            Nombre de la categoría
                        </label>

                        <input
                            type="text"
                            name="nombre"
                            id="nombreCategoria"
                            class="form-control manager-filter-control"
                            value="{{ old('modal') === 'crear' ? old('nombre') : '' }}"
                            maxlength="100"
                            placeholder="Ej. Desarrollo web"
                            required
                        >
                    </div>

                    <div>
                        <label for="descripcionCategoria" class="manager-filter-label">
                            Descripción
                        </label>

                        <textarea
                            name="descripcion"
                            id="descripcionCategoria"
                            class="form-control manager-filter-control"
                            rows="4"
                            placeholder="Describe brevemente esta categoría..."
                        >{{ old('modal') === 'crear' ? old('descripcion') : '' }}</textarea>
                    </div>

                    <small class="category-modal-help">
                        <i class="bi bi-info-circle me-1"></i>
                        El slug se generará automáticamente a partir del nombre.
                    </small>

                </div>

                <div class="modal-footer">
                    <button type="button" class="modal-cancel-button"
                            data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit" class="modal-save-button">
                        <i class="bi bi-check-lg me-1"></i>
                        Crear categoría
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


{{-- MODAL EDITAR CATEGORÍA --}}
<div class="modal fade manager-category-modal"
     id="modalEditarCategoria"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">

            <form id="formEditarCategoria" method="POST">
                @csrf
                @method('PUT')

                <input type="hidden" name="modal" value="editar">
                <input type="hidden" name="categoria_id"
                       id="editarCategoriaId"
                       value="{{ old('modal') === 'editar' ? old('categoria_id') : '' }}">

                <div class="modal-header">
                    <div class="modal-title-container">
                        <div class="modal-title-icon">
                            <i class="bi bi-pencil-square"></i>
                        </div>

                        <div>
                            <h5 class="modal-title">Editar categoría</h5>
                            <small>Actualiza la información de esta categoría.</small>
                        </div>
                    </div>

                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label for="editarNombreCategoria" class="manager-filter-label">
                            Nombre de la categoría
                        </label>

                        <input
                            type="text"
                            name="nombre"
                            id="editarNombreCategoria"
                            class="form-control manager-filter-control"
                            value="{{ old('modal') === 'editar' ? old('nombre') : '' }}"
                            maxlength="100"
                            required
                        >
                    </div>

                    <div>
                        <label for="editarDescripcionCategoria" class="manager-filter-label">
                            Descripción
                        </label>

                        <textarea
                            name="descripcion"
                            id="editarDescripcionCategoria"
                            class="form-control manager-filter-control"
                            rows="4"
                        >{{ old('modal') === 'editar' ? old('descripcion') : '' }}</textarea>
                    </div>

                    <small class="category-modal-help">
                        <i class="bi bi-info-circle me-1"></i>
                        El slug se actualizará automáticamente al guardar.
                    </small>

                </div>

                <div class="modal-footer">
                    <button type="button" class="modal-cancel-button"
                            data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit" class="modal-save-button">
                        <i class="bi bi-check-lg me-1"></i>
                        Guardar cambios
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


{{-- SCRIPT MODALES --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const modalEditar = document.getElementById('modalEditarCategoria');
        const formEditar = document.getElementById('formEditarCategoria');

        modalEditar.addEventListener('show.bs.modal', function (event) {

            const boton = event.relatedTarget;

            // Si se abre por un error de validación, conservar los datos.
            if (!boton) return;

            document.getElementById('editarCategoriaId').value =
                boton.dataset.id;

            document.getElementById('editarNombreCategoria').value =
                boton.dataset.nombre;

            document.getElementById('editarDescripcionCategoria').value =
                boton.dataset.descripcion || '';

            formEditar.action = boton.dataset.updateUrl;
        });

    });
</script>

@endsection

// Reabrir el modal correspondiente si hubo errores de validación.
@if($errors->any() && old('modal') === 'crear')
    bootstrap.Modal.getOrCreateInstance(
        document.getElementById('modalCrearCategoria')
    ).show();
@elseif($errors->any() && old('modal') === 'editar')
    formEditar.action =
        "{{ url('/manager/categorias') }}/" +
        document.getElementById('editarCategoriaId').value;

    bootstrap.Modal.getOrCreateInstance(modalEditar).show();
@endif

@push('styles')
<style>

/* ENCABEZADO */
.categories-welcome {
    background: linear-gradient(120deg, #143D60, #27667B);
    border-radius: 18px;
    padding: 28px 32px;
    color: white;
    min-height: 195px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    overflow: hidden;
}

.categories-welcome-content {
    max-width: 650px;
}

.categories-welcome-label {
    display: inline-block;
    background: rgba(221,235,157,.12);
    color: #DDEB9D;
    padding: 6px 12px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 600;
    margin-bottom: 12px;
}

.categories-welcome h2 {
    font-size: 25px;
    font-weight: 700;
    margin-bottom: 8px;
}

.categories-welcome p {
    color: rgba(255,255,255,.75);
    font-size: 13px;
    line-height: 1.6;
    margin-bottom: 15px;
}

.categories-welcome-icon {
    width: 145px;
    height: 145px;
    border-radius: 50%;
    background: rgba(255,255,255,.09);
    color: #DDEB9D;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 25px;
    flex-shrink: 0;
}

.categories-welcome-icon i {
    font-size: 70px;
}

.categories-create-button {
    background: #DDEB9D;
    color: #143D60;
    border: none;
    border-radius: 9px;
    padding: 10px 16px;
    font-size: 12px;
    font-weight: 700;
    transition: all .2s ease;
}

.categories-create-button:hover {
    background: #A0C878;
    transform: translateY(-2px);
}

/* ALERTAS */
.manager-alert {
    border: none;
    border-radius: 12px;
    font-size: 13px;
}

/* TARJETAS */
.manager-categories-card {
    background: white;
    border: 1px solid #edf0f3;
    border-radius: 15px;
    overflow: hidden;
}

.manager-categories-header {
    padding: 21px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    border-bottom: 1px solid #f0f2f4;
}

.manager-categories-header h3 {
    color: #143D60;
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 5px;
}

.manager-categories-header h3 i {
    color: #27667B;
}

.manager-categories-header p {
    color: #84919e;
    font-size: 11px;
    margin-bottom: 0;
}

.categories-count {
    background: #eaf1f8;
    color: #143D60;
    border-radius: 10px;
    padding: 9px 13px;
    font-size: 11px;
    font-weight: 700;
}

/* FILTROS */
.manager-categories-filter-body {
    padding: 22px 24px;
}

.manager-filter-label {
    display: block;
    color: #27667B;
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 8px;
}

.manager-filter-control {
    border: 1px solid #e4e9ee;
    border-radius: 9px;
    color: #566575;
    font-size: 12px;
    padding: 10px 12px;
    min-height: 40px;
    box-shadow: none !important;
}

.manager-filter-control:focus {
    border-color: #27667B;
}

.manager-input-group {
    position: relative;
}

.manager-input-group > i {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: #9ba8b5;
    font-size: 13px;
    z-index: 2;
}

.manager-input-group .form-control {
    padding-left: 36px;
    min-height: 40px;
    border: 1px solid #e4e9ee;
    border-radius: 9px;
    font-size: 12px;
    box-shadow: none;
}

.manager-input-group .form-control:focus {
    border-color: #27667B;
}

.manager-filter-button {
    background: #143D60;
    color: white;
    border: none;
    border-radius: 9px;
    min-height: 40px;
    padding: 0 13px;
    font-size: 11px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    flex: 1;
}

.manager-filter-button:hover {
    background: #27667B;
    color: white;
}

.manager-clear-button {
    width: 40px;
    min-height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f0f2f4;
    color: #778391;
    border-radius: 9px;
    text-decoration: none;
}

.manager-clear-button:hover {
    background: #e2e8ee;
    color: #143D60;
}

/* TABLA */
.manager-categories-table {
    min-width: 900px;
}

.manager-categories-table thead th {
    background: #f7f9fb;
    color: #748392;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .4px;
    padding: 15px 12px;
    border-bottom: 1px solid #edf0f3;
    white-space: nowrap;
}

.manager-categories-table tbody td {
    padding: 14px 12px;
    border-bottom: 1px solid #f0f2f4;
    color: #566575;
    font-size: 12px;
    vertical-align: middle;
}

.manager-categories-table tbody tr:last-child td {
    border-bottom: none;
}

.manager-categories-table tbody tr:hover {
    background: #fafcfd;
}

/* INFORMACIÓN DE CATEGORÍA */
.category-information-cell {
    min-width: 190px;
}

.category-information {
    display: flex;
    align-items: center;
    gap: 11px;
}

.category-avatar {
    width: 38px;
    height: 38px;
    border-radius: 11px;
    background: #eaf1f8;
    color: #143D60;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
}

.category-information-text {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.category-name {
    color: #143D60;
    font-size: 12px;
    font-weight: 700;
}

.category-information-text small {
    color: #8995a1;
    font-size: 10px;
}

.category-slug {
    display: inline-block;
    background: #f3f6f8;
    color: #647585;
    padding: 5px 8px;
    border-radius: 6px;
    font-size: 10px;
    white-space: nowrap;
}

.category-description {
    max-width: 240px;
    color: #84919e !important;
    font-size: 11px !important;
}

.category-course-count {
    background: #eaf1f8;
    color: #143D60;
    border-radius: 8px;
    padding: 7px 10px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

/* ESTADOS */
.category-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.status-active {
    background: #edf6e8;
    color: #649346;
}

.status-inactive {
    background: #f0f2f4;
    color: #778391;
}

/* ACCIONES */
.category-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
}

.category-action-btn {
    width: 33px;
    height: 33px;
    border: none;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    cursor: pointer;
    transition: all .2s ease;
}

.category-action-btn:hover:not(:disabled) {
    transform: translateY(-2px);
}

.action-edit {
    background: #eaf1f8;
    color: #143D60;
}

.action-edit:hover {
    background: #143D60;
    color: white;
}

.action-disable {
    background: #fcebea;
    color: #bd5555;
}

.action-disable:hover {
    background: #bd5555;
    color: white;
}

.action-enable {
    background: #edf6e8;
    color: #649346;
}

.action-enable:hover {
    background: #649346;
    color: white;
}

.action-delete {
    background: #fcebea;
    color: #bd5555;
}

.action-delete:hover {
    background: #bd5555;
    color: white;
}

.category-action-btn:disabled {
    opacity: .35;
    cursor: not-allowed;
}

/* ESTADO VACÍO */
.categories-empty-state {
    text-align: center;
    padding: 55px 20px;
}

.categories-empty-icon {
    width: 65px;
    height: 65px;
    margin: 0 auto 15px;
    border-radius: 18px;
    background: #eaf1f8;
    color: #27667B;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 27px;
}

.categories-empty-state h5 {
    color: #143D60;
    font-size: 14px;
    font-weight: 700;
}

.categories-empty-state p {
    color: #8995a1;
    font-size: 12px;
    margin-bottom: 0;
}

/* PAGINACIÓN */
.manager-categories-footer {
    padding: 17px 24px;
    border-top: 1px solid #f0f2f4;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.manager-categories-footer small {
    color: #84919e;
    font-size: 11px;
}

/* MODALES */
.manager-category-modal .modal-content {
    border-radius: 16px;
    overflow: hidden;
}

.manager-category-modal .modal-header {
    padding: 20px 23px;
    border-bottom: 1px solid #edf0f3;
}

.modal-title-container {
    display: flex;
    align-items: center;
    gap: 12px;
}

.modal-title-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: #eaf1f8;
    color: #143D60;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
}

.modal-title-container .modal-title {
    color: #143D60;
    font-size: 15px;
    font-weight: 700;
}

.modal-title-container small {
    color: #8995a1;
    font-size: 10px;
}

.manager-category-modal .modal-body {
    padding: 23px;
}

.category-modal-help {
    display: block;
    margin-top: 14px;
    color: #8995a1;
    font-size: 10px;
}

.manager-category-modal .modal-footer {
    padding: 16px 23px;
    border-top: 1px solid #edf0f3;
}

.modal-cancel-button,
.modal-save-button {
    border: none;
    border-radius: 9px;
    padding: 9px 14px;
    font-size: 11px;
    font-weight: 600;
    transition: all .2s ease;
}

.modal-cancel-button {
    background: #f0f2f4;
    color: #657382;
}

.modal-cancel-button:hover {
    background: #e2e8ee;
}

.modal-save-button {
    background: #143D60;
    color: white;
}

.modal-save-button:hover {
    background: #27667B;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .categories-welcome {
        padding: 23px;
    }

    .categories-welcome h2 {
        font-size: 21px;
    }

    .categories-welcome-icon {
        display: none;
    }

    .manager-categories-header,
    .manager-categories-filter-body {
        padding: 18px;
    }

    .manager-categories-footer {
        padding: 15px 18px;
    }
}

</style>
@endpush
