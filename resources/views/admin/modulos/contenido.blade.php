<div id="lecciones-modulo-{{ $modulo->id }}" class="card border-0 shadow-sm mt-2" style="background-color: #f8fafc;">
    <div class="card-body p-3">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold text-dark mb-0">
                <i class="bi bi-journal-text text-primary me-2"></i>Lecciones del Módulo
            </h6>
            <div class="d-flex gap-2">
                <x-atomics.expand-button
                    texto="Nueva Lección"
                    class="btn-sm btn-abrir-leccion"
                    data-modulo-id="{{ $modulo->id }}"
                    data-modulo-titulo="{{ ($modulo->curso->titulo ?? 'Curso') . ' - ' . $modulo->titulo }}"
                />
            </div>
        </div>

        <div class="table-responsive bg-white rounded border">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase fs-7 text-muted">
                    <tr>
                        <th class="fw-semibold border-0 ps-3" style="width: 40px;"></th>
                        <th class="fw-semibold border-0">Título</th>
                        <th class="fw-semibold border-0">Tipo</th>
                        <th class="fw-semibold border-0 text-end pe-3">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lecciones as $leccion)
                        @php
                            $esExamen = strtolower($leccion->tipo) === 'examen';
                            $esExamenFinal = strtolower($leccion->tipo) === 'taller';
                            $esEvaluacion = $esExamen || $esExamenFinal;
                            $esCodigo = strtolower($leccion->tipo) === 'codigo';
                            $ejercicio = $leccion->ejercicioCodigo;
                        @endphp
                        <tr data-orden="{{ $leccion->orden }}">
                            <td class="ps-3">
                                @unless($esEvaluacion || $esCodigo)
                                    <button type="button" class="btn btn-sm btn-light toggle-recursos" data-leccion-id="{{ $leccion->id }}">
                                        <i class="bi bi-chevron-down"></i>
                                    </button>
                                @endunless
                            </td>
                            <td class="fw-medium text-dark">
                                <div>{{ $leccion->titulo }}</div>
                                @if($esCodigo)
                                    @if($ejercicio)
                                        <small class="text-success d-block mt-1">
                                            <i class="bi bi-check-circle-fill me-1"></i>
                                            <span class="fw-semibold">{{ strtoupper($ejercicio->lenguaje) }}:</span>
                                            {{ \Illuminate\Support\Str::limit($ejercicio->enunciado, 80) }}
                                        </small>
                                    @else
                                        <small class="text-muted d-block mt-1">
                                            <i class="bi bi-info-circle me-1"></i>Sin enunciado configurado aún
                                        </small>
                                    @endif
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-2 py-1">
                                    {{ $esExamenFinal ? 'Examen Final' : ucfirst($leccion->tipo) }}
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <div class="btn-group shadow-sm">
                                    @if($esEvaluacion)
                                        <a href="{{ route('admin.examenes.crear', $leccion->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="{{ $esExamenFinal ? 'Crear examen final' : 'Crear examen' }}">
                                            <i class="bi bi-ui-checks"></i>
                                        </a>
                                        <!-- Botón Eliminar -->
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar-leccion"
                                                data-id="{{ $leccion->id }}"
                                                title="Eliminar lección">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @elseif($esCodigo)
                                        <!-- Boton Crear | Editar Enunciado  -->
                                        <button type="button"
                                                class="btn btn-sm {{ $ejercicio ? 'btn-outline-primary' : 'btn-outline-success' }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEjercicioCodigo"
                                                data-leccion-id="{{ $leccion->id }}"
                                                data-leccion-titulo="{{ $leccion->titulo }}"
                                                data-ejercicio='@json($ejercicio)'
                                                title="{{ $ejercicio ? 'Editar enunciado de código' : 'Crear enunciado de código' }}">
                                            <i class="bi bi-code-slash"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-success btn-abrir-recurso"
                                                data-leccion-id="{{ $leccion->id }}"
                                                data-leccion-titulo="{{ $leccion->titulo }}"
                                                title="Añadir Recurso">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                        <!-- Boton Eliminar -->
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar-leccion"
                                                data-id="{{ $leccion->id }}"
                                                title="Eliminar lección">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @else
                                        <!-- Boton agregar recurso -->
                                        <button type="button" class="btn btn-sm btn-outline-success btn-abrir-recurso"
                                                data-leccion-id="{{ $leccion->id }}"
                                                data-leccion-titulo="{{ $leccion->titulo }}"
                                                title="Añadir Recurso">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                        <!-- Boton Editar -->
                                        <button type="button" class="btn btn-sm btn-outline-primary btn-editar-leccion"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditarLeccion"
                                                data-modulo-titulo="{{ ($modulo->curso->titulo ?? 'Curso') . ' - ' . $modulo->titulo }}"
                                                data-leccion="{{ json_encode($leccion) }}"
                                                title="Editar lección">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <!-- Boton Eliminar -->
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar-leccion"
                                                data-id="{{ $leccion->id }}"
                                                title="Eliminar lección">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        <!-- sub lista de recursos no aplica a exámenes ni código -->
                        @unless($esEvaluacion || $esCodigo)
                            <tr class="d-none fila-recursos" id="recursos-leccion-{{ $leccion->id }}">
                                <td></td>
                                <td colspan="3">
                                    <div class="p-3 bg-light rounded border">
                                        <table class="table table-sm bg-white mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Archivo</th>
                                                    <th>Tipo</th>
                                                    <th>Peso</th>
                                                    <th class="text-end">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody class="tbody-recursos">
                                                <!-- Se llena vía JS -->
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                        @endunless
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                No hay lecciones registradas en este módulo.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>