
<div class="modal fade" id="modalPostulacionInstructor" tabindex="-1"
     aria-labelledby="modalPostulacionInstructorLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-postulacion">
        <div class="modal-content border-0 shadow rounded-4">

            {{-- ENCABEZADO --}}
            <div class="modal-header text-white border-0"
                 style="background: linear-gradient(135deg, #143D60, #27667B);">

                <div>
                    <h5 class="modal-title fw-bold" id="modalPostulacionInstructorLabel">
                        <i class="bi bi-mortarboard-fill me-2"></i>
                        Postulación como instructor
                    </h5>
                    <small class="opacity-75">
                        Comparte tu experiencia y forma parte de UniLearning
                    </small>
                </div>

                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            {{-- FORMULARIO --}}
            <form action="{{ route('student.postulacion.store') }}"
                  method="POST" enctype="multipart/form-data">

                @csrf

                <div class="modal-body p-4">

                    <div class="alert alert-info border-0 rounded-3">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Completa la información para que el equipo administrativo
                        pueda evaluar tu postulación.
                    </div>

                    {{-- INFORMACIÓN PERSONAL --}}
                    <h6 class="fw-bold mb-3">Información personal</h6>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Nombre completo</label>
                            <input type="text" class="form-control"
                                   value="{{ auth()->user()->primer_nombre }} {{ auth()->user()->segundo_nombre }} {{ auth()->user()->primer_apellido }} {{ auth()->user()->segundo_apellido }}"
                                   disabled>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Correo electrónico</label>
                            <input type="email" class="form-control"
                                   value="{{ auth()->user()->email }}"
                                   disabled>
                        </div>

                        <div class="col-12">
                            <label for="telefono" class="form-label">Teléfono</label>

                            <input type="text" name="telefono" id="telefono"
                                   class="form-control @error('telefono') is-invalid @enderror"
                                   value="{{ old('telefono', auth()->user()->telefono) }}"
                                   maxlength="20" required>

                            @error('telefono')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <hr class="my-4">

                    {{-- INFORMACIÓN PROFESIONAL --}}
                    <h6 class="fw-bold mb-3">Información profesional</h6>

                    <div class="mb-3">
                        <label for="especialidad" class="form-label">
                            Especialidad
                        </label>

                        <input type="text" name="especialidad" id="especialidad"
                               class="form-control @error('especialidad') is-invalid @enderror"
                               value="{{ old('especialidad') }}"
                               maxlength="100"
                               placeholder="Ej. Desarrollo web, Diseño gráfico..."
                               required>

                        @error('especialidad')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="biografia" class="form-label">
                            Biografía y experiencia
                        </label>

                        <textarea name="biografia" id="biografia" rows="5"
                                  class="form-control @error('biografia') is-invalid @enderror"
                                  placeholder="Cuéntanos sobre tu formación, experiencia profesional y conocimientos..."
                                  required>{{ old('biografia') }}</textarea>

                        @error('biografia')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- CURRÍCULUM --}}
                    <div class="mb-3">
                        <label for="curriculum" class="form-label">
                            Currículum vitae (PDF)
                        </label>

                        <input type="file" name="curriculum" id="curriculum"
                               class="form-control @error('curriculum') is-invalid @enderror"
                               accept=".pdf,application/pdf" required>

                        <div class="form-text">
                            Formato PDF. Tamaño máximo: 4 MB.
                        </div>

                        @error('curriculum')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="alert alert-warning border-0 rounded-3 mb-0">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Solo puedes presentar una postulación. No podrás enviar
                        otra incluso si tu solicitud es rechazada.
                    </div>

                </div>

                {{-- BOTONES --}}
                <div class="modal-footer border-0 px-4 pb-4">

                    <button type="button" class="btn btn-light rounded-3"
                            data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit" class="btn text-white rounded-3 px-4"
                            style="background-color: #143D60;">
                        <i class="bi bi-send-fill me-2"></i>
                        Enviar postulación
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

<style>
    #modalPostulacionInstructor .modal-dialog {
        height: calc(100% - 1rem);
        display: flex;
        align-items: center;
    }

    #modalPostulacionInstructor .modal-content {
        max-height: calc(100vh - 2rem);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    #modalPostulacionInstructor form {
        display: flex;
        flex-direction: column;
        min-height: 0;
        overflow: hidden;
    }

    #modalPostulacionInstructor .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
    }

    #modalPostulacionInstructor .modal-footer {
        flex-shrink: 0;
    }
</style>
