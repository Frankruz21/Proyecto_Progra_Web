
@extends('layouts.admin')

@section('title', 'Asignar cupón')

@section('content')
<div class="container-fluid py-4">

    {{-- ENCABEZADO --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Asignar cupón</h1>
            <p class="text-muted mb-0">
                Selecciona los usuarios que recibirán este descuento.
            </p>
        </div>

        <a href="{{ route('manager.cupones.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>
            Volver a cupones
        </a>
    </div>

    {{-- INFORMACIÓN DEL CUPÓN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-4">
                    <div class="text-muted small">Código</div>
                    <h4 class="fw-bold mb-0">{{ $cupones->codigo }}</h4>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">Descuento</div>
                    <h5 class="fw-bold mb-0">
                        @if ($cupones->tipo_descuento === 'porcentaje')
                            {{ number_format($cupones->valor, 2) }}%
                        @else
                            L {{ number_format($cupones->valor, 2) }}
                        @endif
                    </h5>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">Estado</div>
                    @if ($cupones->activo)
                        <span class="badge bg-success">Activo</span>
                    @else
                        <span class="badge bg-secondary">Inactivo</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- FORMULARIO --}}
    <form action="{{ route('manager.cupones.guardarAsignacion', $cupones) }}"
          method="POST">
        @csrf

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Seleccionar usuarios</h5>
                <small class="text-muted">
                    Puedes seleccionar uno o varios usuarios.
                </small>
            </div>

            <div class="card-body">

                {{-- ERRORES --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($usuarios->isEmpty())
                    <div class="text-center py-5">
                        <i class="bi bi-people fs-1 text-muted"></i>
                        <p class="text-muted mt-2 mb-0">
                            No hay usuarios activos disponibles para asignar.
                        </p>
                    </div>
                @else

                    {{-- BUSCADOR --}}
                    <div class="mb-3">
                        <label for="buscarUsuario" class="form-label fw-semibold">
                            Buscar usuario
                        </label>
                        <input type="text"
                               id="buscarUsuario"
                               class="form-control"
                               placeholder="Buscar por nombre o correo...">
                    </div>

                    {{-- SELECCIONAR TODOS --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   id="seleccionarTodos">
                            <label class="form-check-label fw-semibold"
                                   for="seleccionarTodos">
                                Seleccionar todos
                            </label>
                        </div>

                        <span class="text-muted small">
                            Usuarios disponibles: {{ $usuarios->count() }}
                        </span>
                    </div>

                    <hr>

                    {{-- LISTA DE USUARIOS --}}
                    <div class="row g-3" id="listaUsuarios">

                        @foreach ($usuarios as $usuario)
                            <div class="col-md-6 usuario-item"
                                 data-busqueda="{{ strtolower($usuario->nombre_completo . ' ' . $usuario->email) }}">

                                <div class="border rounded p-3 h-100">
                                    <div class="form-check">
                                        <input class="form-check-input usuario-checkbox"
                                               type="checkbox"
                                               name="usuarios[]"
                                               value="{{ $usuario->id }}"
                                               id="usuario_{{ $usuario->id }}"
                                               {{ in_array($usuario->id, old('usuarios', [])) ? 'checked' : '' }}>

                                        <label class="form-check-label w-100"
                                               for="usuario_{{ $usuario->id }}">
                                            <div class="fw-semibold">
                                                {{ $usuario->nombre_completo }}
                                            </div>
                                            <small class="text-muted">
                                                {{ $usuario->email }}
                                            </small>
                                        </label>
                                    </div>
                                </div>

                            </div>
                        @endforeach

                    </div>

                    <div class="mt-4 text-muted small">
                        <i class="bi bi-info-circle me-1"></i>
                        El cupón se asociará al carrito abierto de cada usuario seleccionado.
                    </div>

                @endif
            </div>

            @if ($usuarios->isNotEmpty())
                <div class="card-footer bg-white d-flex justify-content-end gap-2 py-3">
                    <a href="{{ route('manager.cupones.index') }}"
                       class="btn btn-outline-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-ticket-perforated me-2"></i>
                        Asignar cupón
                    </button>
                </div>
            @endif

        </div>
    </form>

</div>

{{-- BUSCADOR Y SELECCIÓN --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const buscador = document.getElementById('buscarUsuario');
    const seleccionarTodos = document.getElementById('seleccionarTodos');
    const usuarios = document.querySelectorAll('.usuario-item');

    if (!buscador || !seleccionarTodos) return;

    buscador.addEventListener('input', function () {
        const texto = this.value.toLowerCase().trim();

        usuarios.forEach(function (item) {
            item.style.display = item.dataset.busqueda.includes(texto)
                ? ''
                : 'none';
        });
    });

    seleccionarTodos.addEventListener('change', function () {
        usuarios.forEach(function (item) {
            if (item.style.display !== 'none') {
                item.querySelector('.usuario-checkbox').checked = this.checked;
            }
        }, this);
    });
});
</script>
@endsection
