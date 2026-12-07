{{-- resources/views/components/modales/certificado-modal.blade.php --}}
@props([
    'plantilla' => asset('images/certificado-base.png'),
])

<style>
    .cert-modal-stage {
        background: #f4f6f9;
        padding: 28px 16px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .cert-sheet {
        position: relative;
        width: 100%;
        max-width: 860px;
        aspect-ratio: 16 / 11;
        background: #ffffff;
        box-shadow: 0 12px 32px rgba(15, 43, 60, 0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 48px;
        text-align: center;
        font-family: Georgia, 'Times New Roman', serif;
        overflow: hidden;
    }

    .cert-sheet-bg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: 0;
    }

    .cert-sheet-inner {
        position: relative;
        z-index: 1;
        width: 100%;
    }

    .cert-kicker {
        font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: #27667B;
        margin-bottom: 14px;
    }

    .cert-student {
        font-size: clamp(28px, 4vw, 44px);
        font-weight: 700;
        color: #143D60;
        line-height: 1.2;
        margin: 0 0 16px;
    }

    .cert-subtitle {
        font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        font-size: 14px;
        color: #64748b;
        margin: 0 0 10px;
    }

    .cert-course {
        font-size: clamp(20px, 2.6vw, 28px);
        font-weight: 700;
        color: #0f2b3c;
        line-height: 1.3;
        margin: 0 0 26px;
    }

    .cert-meta {
        font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        font-size: 13px;
        color: #475569;
    }

    .cert-meta strong {
        color: #0f2b3c;
    }

    @media print {
        body * {
            visibility: hidden !important;
        }

        #modalCertificado,
        #modalCertificado *,
        #certSheetPrint,
        #certSheetPrint * {
            visibility: visible !important;
        }

        #modalCertificado {
            position: static !important;
        }

        .modal-header,
        .modal-footer,
        .btn-close {
            display: none !important;
        }

        .cert-modal-stage {
            background: #ffffff !important;
            padding: 0 !important;
        }

        .cert-sheet {
            box-shadow: none !important;
            max-width: 100% !important;
            width: 100% !important;
        }
    }

    @media (max-width: 768px) {
        .cert-sheet {
            padding: 24px 18px;
        }
    }
</style>

<div class="modal fade" id="modalCertificado" tabindex="-1" aria-labelledby="modalCertificadoLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">

            <div class="modal-header border-0 px-4 py-3 text-white" style="background: linear-gradient(135deg, #143D60, #27667B);">
                <h5 class="modal-title fw-bold mb-0" id="modalCertificadoLabel">
                    <i class="bi bi-award me-2"></i>Certificado de finalización
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body p-0">
                <div class="cert-modal-stage">
                    <div class="cert-sheet" id="certSheetPrint">
                        @if ($plantilla)
                            <img src="{{ $plantilla }}"
                                 alt="Plantilla de certificado"
                                 class="cert-sheet-bg"
                                 onerror="this.style.display='none';">
                        @endif

                        <div class="cert-sheet-inner">
                            <div class="cert-kicker">Certificado de finalización</div>
                            <h2 class="cert-student" id="modalCertEstudiante"></h2>
                            <p class="cert-subtitle">Por haber completado satisfactoriamente el curso</p>
                            <h3 class="cert-course" id="modalCertCurso"></h3>
                            <div class="cert-meta">
                                Código: <strong id="modalCertCodigo"></strong>
                                &nbsp;|&nbsp;
                                Fecha: <strong id="modalCertFecha"></strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-0 bg-white px-4 py-3 d-flex justify-content-between align-items-center">
                <button type="button" class="btn btn-light border rounded-3 px-4 fw-semibold" data-bs-dismiss="modal">
                    Cerrar
                </button>

                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-certificate-outline rounded-3 px-3 fw-semibold" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i> Imprimir / PDF
                    </button>
                    <a id="modalBtnDescargarCertificado" href="#" class="btn btn-certificate-primary rounded-3 px-4 fw-semibold">
                        <i class="bi bi-download me-1"></i> Descargar
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>