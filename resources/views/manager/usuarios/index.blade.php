

@extends('layouts.admin')

@section('title', 'Usuarios | UniLearning')

@section('page-title', 'Gestión de usuarios')
@section('page-subtitle', 'Administra las cuentas, roles y estados de los usuarios de UniLearning')

@section('content')

{{-- MENSAJES --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show manager-alert" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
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
<div class="users-welcome mb-4">
    <div class="users-welcome-content">
        <span class="users-welcome-label">
            <i class="bi bi-people-fill me-1"></i>
            Administración de usuarios
        </span>

        <h2>Comunidad UniLearning</h2>

        <p>
            Gestiona las cuentas de estudiantes, instructores y administradores.
            Controla sus permisos y mantén organizada la comunidad.
        </p>
    </div>

    <div class="users-welcome-icon">
        <i class="bi bi-person-lines-fill"></i>
    </div>
</div>

{{-- FILTROS --}}
<div class="manager-users-card mb-4">

    <div class="manager-users-header">
        <div>
            <h3>
                <i class="bi bi-funnel-fill me-2"></i>
                Buscar y filtrar usuarios
            </h3>

            <p>Encuentra cuentas según su nombre, rol o estado.</p>
        </div>
    </div>

    <div class="manager-users-filter-body">
        <form action="{{ route('manager.usuarios.index') }}" method="GET">

            <div class="row g-3 align-items-end">

                {{-- BUSCADOR --}}
                <div class="col-lg-5">
                    <label class="manager-filter-label">
                        Buscar usuario
                    </label>

                    <div class="manager-input-group">
                        <i class="bi bi-search"></i>

                        <input
                            type="text"
                            name="buscar"
                            class="form-control"
                            placeholder="Nombre o correo electrónico..."
                            value="{{ request('buscar') }}"
                        >
                    </div>
                </div>

                {{-- ROL --}}
                <div class="col-lg-3">
                    <label class="manager-filter-label">
                        Rol
                    </label>

                    <select name="rol" class="form-select manager-filter-control">
                        <option value="">Todos los roles</option>

                        @foreach($roles as $rol)
                            <option
                                value="{{ $rol->id }}"
                                @selected(request('rol') == $rol->id)
                            >
                                {{ $rol->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- ESTADO --}}
                <div class="col-lg-2">
                    <label class="manager-filter-label">
                        Estado
                    </label>

                    <select name="estado" class="form-select manager-filter-control">
                        <option value="" @selected(request('estado', '1') === '')>
                            Todos
                        </option>

                        <option value="1" @selected(request('estado', '1') === '1')>
                            Habilitados
                        </option>

                        <option value="0" @selected(request('estado') === '0')>
                            Inhabilitados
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

                        <a
                            href="{{ route('manager.usuarios.index') }}"
                            class="manager-clear-button"
                            title="Limpiar filtros"
                        >
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- TABLA DE USUARIOS --}}
<div class="manager-users-card">

    <div class="manager-users-header">
        <div>
            <h3>
                <i class="bi bi-people-fill me-2"></i>
                Usuarios registrados
            </h3>

            <p>Consulta y administra las cuentas de la plataforma.</p>
        </div>

        <div class="users-count">
            <i class="bi bi-person-lines-fill me-2"></i>
            {{ $usuarios->total() }} usuarios
        </div>
    </div>

    <div class="table-responsive">
        <table class="table manager-users-table align-middle mb-0">

            <thead>
                <tr>
                    <th class="ps-4">Usuario</th>
                    <th>Teléfono</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Registro</th>
                    <th class="text-center pe-4">Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse($usuarios as $usuario)

                    @php
                        $nombreCompleto = trim(implode(' ', array_filter([
                            $usuario->primer_nombre,
                            $usuario->segundo_nombre,
                            $usuario->primer_apellido,
                            $usuario->segundo_apellido,
                        ])));

                        $colorRol = match($usuario->rol?->nombre) {
                            'Administrador' => 'role-admin',
                            'Instructor' => 'role-instructor',
                            default => 'role-user',
                        };
                    @endphp

                    <tr>

                        {{-- USUARIO --}}
                        <td class="ps-4 user-information-cell">
                            <div class="user-information">
                                <div class="user-avatar">
                                    <i class="bi bi-person-fill"></i>
                                </div>

                                <div class="user-information-text">
                                    <span class="user-full-name">
                                        {{ $nombreCompleto }}
                                    </span>

                                    <small>{{ $usuario->email }}</small>
                                </div>
                            </div>
                        </td>

                        {{-- TELÉFONO --}}
                        <td>
                            <span class="user-phone">
                                <i class="bi bi-telephone me-1"></i>
                                {{ $usuario->telefono ?? 'No registrado' }}
                            </span>
                        </td>

                        {{-- ROL --}}
                        <td>
                            <span class="user-role-badge {{ $colorRol }}">
                                @if($usuario->rol?->nombre === 'Administrador')
                                    <i class="bi bi-shield-check"></i>
                                @elseif($usuario->rol?->nombre === 'Instructor')
                                    <i class="bi bi-person-video3"></i>
                                @else
                                    <i class="bi bi-person"></i>
                                @endif

                                {{ $usuario->rol?->nombre ?? 'Sin rol' }}
                            </span>
                        </td>

                        {{-- ESTADO --}}
                        <td>
                            @if($usuario->activo)
                                <span class="user-status status-enabled">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Habilitado
                                </span>
                            @else
                                <span class="user-status status-disabled">
                                    <i class="bi bi-x-circle-fill"></i>
                                    Inhabilitado
                                </span>
                            @endif
                        </td>

                        {{-- FECHA --}}
                        <td class="user-date">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $usuario->created_at?->format('d/m/Y') }}
                        </td>

                        {{-- ACCIONES --}}
                        <td class="text-center pe-4">
                            <div class="user-actions">

                                {{-- CAMBIAR ROL --}}
                                <button
                                    type="button"
                                    class="user-action-btn action-change-role"
                                    title="Cambiar rol"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalRol"
                                    data-usuario-id="{{ $usuario->id }}"
                                    data-usuario-nombre="{{ $nombreCompleto }}"
                                    data-usuario-email="{{ $usuario->email }}"
                                    data-usuario-rol="{{ $usuario->rol_id }}"
                                >
                                    <i class="bi bi-person-gear"></i>
                                </button>

                                {{-- HABILITAR / INHABILITAR --}}
                                <form
                                    action="{{ route('manager.usuarios.cambiarEstado', $usuario->id) }}"
                                    method="POST"
                                    onsubmit="return confirm(this.dataset.mensaje)"
                                    data-mensaje="{{ $usuario->activo ? '¿Estás seguro de que deseas inhabilitar esta cuenta?' : '¿Estás seguro de que deseas habilitar esta cuenta?' }}"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="user-action-btn {{ $usuario->activo ? 'action-disable' : 'action-enable' }}"
                                        title="{{ $usuario->activo ? 'Inhabilitar cuenta' : 'Habilitar cuenta' }}"
                                    >
                                        <i class="bi {{ $usuario->activo ? 'bi-person-x' : 'bi-person-check' }}"></i>
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6">
                            <div class="users-empty-state">
                                <div class="users-empty-icon">
                                    <i class="bi bi-people"></i>
                                </div>

                                <h5>No se encontraron usuarios</h5>

                                <p>
                                    Prueba modificando los filtros de búsqueda.
                                </p>
                            </div>
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>
    </div>

    {{-- PAGINACIÓN --}}
    @if($usuarios->hasPages())
        <div class="manager-users-footer">
            <small>
                Mostrando {{ $usuarios->firstItem() }} a {{ $usuarios->lastItem() }}
                de {{ $usuarios->total() }} usuarios
            </small>

            {{ $usuarios->links() }}
        </div>
    @endif

</div>

{{-- MODAL CAMBIAR ROL --}}
<div
    class="modal fade manager-role-modal"
    id="modalRol"
    tabindex="-1"
    aria-labelledby="modalRolLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">

            <form id="formCambiarRol" method="POST">
                @csrf
                @method('PATCH')

                <div class="modal-header">
                    <div class="modal-title-container">
                        <div class="modal-title-icon">
                            <i class="bi bi-person-gear"></i>
                        </div>

                        <div>
                            <h5 class="modal-title" id="modalRolLabel">
                                Cambiar rol de usuario
                            </h5>

                            <small>Modifica los permisos de esta cuenta.</small>
                        </div>
                    </div>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar"
                    ></button>
                </div>

                <div class="modal-body">

                    <div class="modal-user-information">
                        <span>Usuario seleccionado</span>

                        <h6 id="modalUsuarioNombre"></h6>

                        <p id="modalUsuarioEmail"></p>
                    </div>

                    <div class="mt-4">
                        <label for="nuevoRol" class="manager-filter-label">
                            Seleccionar nuevo rol
                        </label>

                        <select
                            name="rol_id"
                            id="nuevoRol"
                            class="form-select manager-filter-control"
                            required
                        >
                            @foreach($roles as $rol)
                                <option value="{{ $rol->id }}">
                                    {{ $rol->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button
                        type="button"
                        class="modal-cancel-button"
                        data-bs-dismiss="modal"
                    >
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

{{-- SCRIPT MODAL --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalRol = document.getElementById('modalRol');

        modalRol.addEventListener('show.bs.modal', function (event) {
            const boton = event.relatedTarget;

            const id = boton.getAttribute('data-usuario-id');
            const nombre = boton.getAttribute('data-usuario-nombre');
            const email = boton.getAttribute('data-usuario-email');
            const rol = boton.getAttribute('data-usuario-rol');

            document.getElementById('modalUsuarioNombre').textContent = nombre;
            document.getElementById('modalUsuarioEmail').textContent = email;
            document.getElementById('nuevoRol').value = rol;

            document.getElementById('formCambiarRol').action =
                "{{ url('/manager/usuarios') }}/" + id + "/rol";
        });
    });
</script>

@endsection

@push('styles')
<style>

/* ENCABEZADO */
.users-welcome {
    background: linear-gradient(120deg, #143D60, #27667B);
    border-radius: 18px;
    padding: 28px 32px;
    color: white;
    min-height: 175px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    overflow: hidden;
}

.users-welcome-content {
    max-width: 650px;
}

.users-welcome-label {
    display: inline-block;
    background: rgba(221,235,157,.12);
    color: #DDEB9D;
    padding: 6px 12px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 600;
    margin-bottom: 12px;
}

.users-welcome h2 {
    font-size: 25px;
    font-weight: 700;
    margin-bottom: 8px;
}

.users-welcome p {
    color: rgba(255,255,255,.75);
    font-size: 13px;
    line-height: 1.6;
    margin-bottom: 0;
}

.users-welcome-icon {
    width: 145px;
    height: 145px;
    border-radius: 50%;
    background: rgba(255,255,255,.09);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 25px;
    flex-shrink: 0;
}

.users-welcome-icon i {
    font-size: 75px;
    color: #DDEB9D;
}

/* ALERTAS */
.manager-alert {
    border: none;
    border-radius: 12px;
    font-size: 13px;
}

/* TARJETAS */
.manager-users-card {
    background: white;
    border: 1px solid #edf0f3;
    border-radius: 15px;
    overflow: hidden;
}

.manager-users-header {
    padding: 21px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    border-bottom: 1px solid #f0f2f4;
}

.manager-users-header h3 {
    color: #143D60;
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 5px;
}

.manager-users-header h3 i {
    color: #27667B;
}

.manager-users-header p {
    color: #84919e;
    font-size: 11px;
    margin-bottom: 0;
}

.users-count {
    background: #eaf1f8;
    color: #143D60;
    border-radius: 10px;
    padding: 9px 13px;
    font-size: 11px;
    font-weight: 700;
}

/* FILTROS */
.manager-users-filter-body {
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
    transition: background .2s ease;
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
    transition: all .2s ease;
}

.manager-clear-button:hover {
    background: #e2e8ee;
    color: #143D60;
}

/* TABLA */
.manager-users-table {
    min-width: 900px;
}

.manager-users-table thead th {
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

.manager-users-table tbody td {
    padding: 14px 12px;
    border-bottom: 1px solid #f0f2f4;
    color: #566575;
    font-size: 12px;
    vertical-align: middle;
}

.manager-users-table tbody tr:last-child td {
    border-bottom: none;
}

.manager-users-table tbody tr {
    transition: background .2s ease;
}

.manager-users-table tbody tr:hover {
    background: #fafcfd;
}

/* INFORMACIÓN DE USUARIO */
.user-information-cell {
    min-width: 235px;
}

.user-information {
    display: flex;
    align-items: center;
    gap: 11px;
}

.user-avatar {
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

.user-information-text {
    display: flex;
    flex-direction: column;
    gap: 3px;
    min-width: 0;
}

.user-full-name {
    color: #143D60;
    font-size: 12px;
    font-weight: 700;
}

.user-information-text small {
    color: #8995a1;
    font-size: 10px;
    overflow-wrap: anywhere;
}

.user-phone {
    font-size: 11px;
    white-space: nowrap;
}

.user-phone i {
    color: #9ba8b5;
}

/* ROLES */
.user-role-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.role-admin {
    background: #fcebea;
    color: #bd5555;
}

.role-instructor {
    background: #e9f4f5;
    color: #27667B;
}

.role-user {
    background: #eaf1f8;
    color: #143D60;
}

/* ESTADOS */
.user-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.status-enabled {
    background: #edf6e8;
    color: #649346;
}

.status-disabled {
    background: #f0f2f4;
    color: #778391;
}

.user-date {
    color: #84919e !important;
    font-size: 11px !important;
    white-space: nowrap;
}

/* ACCIONES */
.user-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
}

.user-action-btn {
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

.user-action-btn:hover {
    transform: translateY(-2px);
}

.action-change-role {
    background: #eaf1f8;
    color: #143D60;
}

.action-change-role:hover {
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

/* ESTADO VACÍO */
.users-empty-state {
    text-align: center;
    padding: 55px 20px;
}

.users-empty-icon {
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

.users-empty-state h5 {
    color: #143D60;
    font-size: 14px;
    font-weight: 700;
}

.users-empty-state p {
    color: #8995a1;
    font-size: 12px;
    margin-bottom: 0;
}

/* PAGINACIÓN */
.manager-users-footer {
    padding: 17px 24px;
    border-top: 1px solid #f0f2f4;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.manager-users-footer small {
    color: #84919e;
    font-size: 11px;
}

/* MODAL */
.manager-role-modal .modal-content {
    border-radius: 16px;
    overflow: hidden;
}

.manager-role-modal .modal-header {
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

.manager-role-modal .modal-body {
    padding: 23px;
}

.modal-user-information {
    background: #f7f9fb;
    padding: 15px;
    border-radius: 11px;
}

.modal-user-information span {
    display: block;
    color: #84919e;
    font-size: 10px;
    margin-bottom: 6px;
}

.modal-user-information h6 {
    color: #143D60;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 4px;
}

.modal-user-information p {
    color: #8995a1;
    font-size: 11px;
    margin-bottom: 0;
}

.manager-role-modal .modal-footer {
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
    .users-welcome {
        padding: 23px;
    }

    .users-welcome h2 {
        font-size: 21px;
    }

    .users-welcome-icon {
        display: none;
    }

    .manager-users-header,
    .manager-users-filter-body {
        padding: 18px;
    }

    .manager-users-footer {
        padding: 15px 18px;
    }
}

</style>
@endpush

