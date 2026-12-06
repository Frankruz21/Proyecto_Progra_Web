{{-- resources/views/components/modales/create-curso-modal.blade.php --}}
@include('components.modales.modal-styles')

@php
    $categoriasLista = $categorias ?? \App\Models\Categoria::where('activo', true)->orderBy('nombre')->get();
    $nivelesLista = $niveles ?? \App\Models\Nivel::orderBy('id')->get();
    $idiomasLista = $idiomas ?? \App\Models\Idioma::orderBy('nombre')->get();
@endphp

<div class="modal fade ui-curso-modal" id="modalCrearCurso" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form id="formCrearCurso" action="{{ route('admin.cursos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Header -->
                <div class="ui-modal-header d-flex align-items-start justify-content-between position-relative">
                    <div class="position-relative" style="z-index: 1;">
                        <span class="ui-code-badge mb-2">
                            <span>&lt;/&gt;</span>
                            <span>NUEVO</span>
                        </span>
                        <h5 class="modal-title fw-bold fs-4 mb-1 text-white">Crear Nuevo Curso</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white position-relative" style="z-index: 1;" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Body -->
                <div class="modal-body p-4 bg-white">
                    <div class="row g-3">

                        <div class="col-md-12">
                            <label class="form-label ui-label">Título del Curso</label>
                            <input type="text" name="titulo" value="{{ old('titulo') }}" class="form-control ui-field" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label ui-label">Descripción Corta</label>
                            <textarea name="descripcion_corta" class="form-control ui-field" rows="2" required>{{ old('descripcion_corta') }}</textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label ui-label">Descripción Completa</label>
                            <textarea name="descripcion" class="form-control ui-field" rows="3" required>{{ old('descripcion') }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label ui-label">Requisitos</label>
                            <textarea name="requisitos" class="form-control ui-field" rows="2" required>{{ old('requisitos') }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label ui-label">Objetivos</label>
                            <textarea name="objetivos" class="form-control ui-field" rows="2" required>{{ old('objetivos') }}</textarea>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label ui-label">Categoría</label>
                            <select name="categoria_id" class="form-select ui-field" required>
                                <option value="">Seleccione...</option>
                                @foreach($categoriasLista as $categoria)
                                    <option value="{{ $categoria->id }}" @selected(old('categoria_id') == $categoria->id)>
                                        {{ $categoria->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label ui-label">Nivel</label>
                            <select name="nivel_id" class="form-select ui-field" required>
                                <option value="">Seleccione...</option>
                                @foreach($nivelesLista as $nivel)
                                    <option value="{{ $nivel->id }}" @selected(old('nivel_id') == $nivel->id)>
                                        {{ $nivel->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label ui-label">Idioma</label>
                            <select name="idioma_id" class="form-select ui-field" required>
                                <option value="">Seleccione...</option>
                                @foreach($idiomasLista as $idioma)
                                    <option value="{{ $idioma->id }}" @selected(old('idioma_id') == $idioma->id)>
                                        {{ $idioma->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label ui-label">Precio (L.) (La plataforma se queda con el 20%)</label>
                            <input type="number" name="precio" value="{{ old('precio') }}" class="form-control ui-field" step="0.01" min="0" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label ui-label">Duración (Horas)</label>
                            <input type="number" name="duracion_horas" value="{{ old('duracion_horas') }}" class="form-control ui-field" step="0.1" min="0" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label ui-label">Imagen de Portada</label>
                            <input type="file" name="portada" class="form-control ui-field" accept="image/jpeg,image/png,image/webp" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label ui-label">URL Video Intro (Opcional)</label>
                            <input type="url" name="video_intro_url" value="{{ old('video_intro_url') }}" class="form-control ui-field">
                        </div>

                        <div class="col-md-12 mt-3">
                            <div class="form-check form-switch p-3 rounded-3 d-flex align-items-center"
                                 style="background: rgba(13, 43, 78, 0.06); border: 1px solid rgba(13, 43, 78, 0.14);">
                                <input class="form-check-input ms-0 me-2" type="checkbox" name="es_programacion" id="es_programacion" value="1"
                                       @checked(old('es_programacion', true))
                                       style="background-color:#0d2b4e; border-color:#0d2b4e;">
                                <label class="form-check-label fw-semibold" for="es_programacion" style="color:#0d2b4e;">
                                    ¿Es un curso de programación?
                                </label>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Footer -->
                <div class="ui-modal-footer d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light border px-4 rounded-3 fw-semibold" data-bs-dismiss="modal">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-ui-submit" id="btnGuardarCurso">
                        <i class="bi bi-save me-1"></i> Guardar Curso
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('formCrearCurso');
    const btnSubmit = document.getElementById('btnGuardarCurso');
    if (!form || !btnSubmit) return;
    let enviando = false;
    form.addEventListener('submit', (e) => {
        if (enviando) {
            e.preventDefault();
            return;
        }
        if (!form.checkValidity()) {
            return;
        }
        enviando = true;
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Guardando...';
    });
});
</script>