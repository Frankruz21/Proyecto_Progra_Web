
@extends('layouts.admin')

@section('title', 'Usuarios | UniLearning')

@section('page-title', 'Gestión de usuarios')
@section('page-subtitle', 'Administra las cuentas, roles y estados de los usuarios de UniLearning')

@section('content')

{{-- MENSAJES --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- FILTROS --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('manager.usuarios.index') }}" method="GET">

            <div class="row g-3 align-items-end">

                {{-- BUSCADOR --}}
                <div class="col-lg-5">
                    <label class="form-label fw-semibold">Buscar usuario</label>
                    <input
                        type="text"
                        name="buscar"
                        class="form-control"
                        placeholder="Nombre o correo electrónico..."
                        value="{{ request('buscar') }}"
                    >
                </div>

                {{-- FILTRO ROL --}}
                <div class="col-lg-3">
                    <label class="form-label fw-semibold">Rol</label>
                    <select name="rol" class="form-select">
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

                {{-- FILTRO ESTADO --}}
                <div class="col-lg-2">
                    <label class="form-label fw-semibold">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="" @selected(request('estado', '1') === '')>
                            Todos los estados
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
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search"></i>
                            Filtrar
                        </button>

                        <a
                            href="{{ route('manager.usuarios.index') }}"
                            class="btn btn-outline-secondary"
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

{{-- TABLA --}}
<div class="card border-0 shadow-sm">

    <div class="card-header bg-white border-0 py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="mb-1 fw-bold">Usuarios registrados</h5>
                <p class="text-muted small mb-0">
                    Consulta y administra las cuentas de la plataforma.
                </p>
            </div>

            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                {{ $usuarios->total() }} usuarios
            </span>
        </div>
    </div>

    <div class="card-body p-0">

        <div class="table-responsive">
            <table class="table align-middle mb-0">

                <thead class="table-light">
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
                        @endphp

                        <tr>

                            {{-- USUARIO --}}
                            <td class="ps-4" style="min-width: 220px;">
                                <div>
                                    <span class="fw-semibold d-block">
                                        {{ $nombreCompleto }}
                                    </span>
                                    <small class="text-muted">
                                        {{ $usuario->email }}
                                    </small>
                                </div>
                            </td>

                            {{-- TELÉFONO --}}
                            <td>
                                {{ $usuario->telefono ?? 'No registrado' }}
                            </td>

                            {{-- ROL --}}
                            <td>
                                @php
                                    $colorRol = match($usuario->rol?->nombre) {
                                        'Administrador' => 'danger',
                                        'Instructor' => 'primary',
                                        default => 'secondary',
                                    };
                                @endphp

                                <span class="badge bg-{{ $colorRol }}-subtle text-{{ $colorRol }}">
                                    {{ $usuario->rol?->nombre ?? 'Sin rol' }}
                                </span>
                            </td>

                            {{-- ESTADO --}}
                            <td>
                                @if($usuario->activo)
                                    <span class="badge bg-success-subtle text-success">
                                        Habilitado
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">
                                        Inhabilitado
                                    </span>
                                @endif
                            </td>

                            {{-- FECHA --}}
                            <td class="text-nowrap">
                                {{ $usuario->created_at?->format('d/m/Y') }}
                            </td>

                            {{-- ACCIONES --}}
                            <td class="text-center pe-4">
                                <div class="d-flex justify-content-center gap-2">

                                    {{-- CAMBIAR ROL --}}
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary"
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
                                            class="btn btn-sm {{ $usuario->activo ? 'btn-outline-danger' : 'btn-outline-success' }}"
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
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-people fs-1 text-muted"></i>

                                <h6 class="mt-3 fw-semibold">
                                    No se encontraron usuarios
                                </h6>

                                <p class="text-muted small mb-0">
                                    Prueba modificando los filtros de búsqueda.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    {{-- PAGINACIÓN --}}
    @if($usuarios->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <small class="text-muted">
                    Mostrando {{ $usuarios->firstItem() }} a {{ $usuarios->lastItem() }}
                    de {{ $usuarios->total() }} usuarios
                </small>

                {{ $usuarios->links() }}

            </div>
        </div>
    @endif

</div>

{{-- MODAL CAMBIAR ROL --}}
<div
    class="modal fade"
    id="modalRol"
    tabindex="-1"
    aria-labelledby="modalRolLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <form id="formCambiarRol" method="POST">
                @csrf
                @method('PATCH')

                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalRolLabel">
                        <i class="bi bi-person-gear me-2"></i>
                        Cambiar rol de usuario
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar"
                    ></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label text-muted small">
                            Usuario
                        </label>

                        <p class="fw-semibold mb-1" id="modalUsuarioNombre"></p>
                        <small class="text-muted" id="modalUsuarioEmail"></small>
                    </div>

                    <hr>

                    <div>
                        <label for="nuevoRol" class="form-label fw-semibold">
                            Seleccionar nuevo rol
                        </label>

                        <select
                            name="rol_id"
                            id="nuevoRol"
                            class="form-select"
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
                        class="btn btn-outline-secondary"
                        data-bs-dismiss="modal"
                    >
                        Cancelar
                    </button>

                    <button type="submit" class="btn btn-primary">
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
