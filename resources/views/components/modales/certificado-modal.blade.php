<style>
    .cert-modal-stage {
        background: #eef2f6;
        padding: 28px 16px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .cert-card-canvas {
        position: relative;
        width: 100%;
        max-width: 860px;
        aspect-ratio: 16 / 10.5;
        background: linear-gradient(125deg, #d7e9f7 0%, #eef5fc 36%, #ffffff 68%, #ffffff 100%);
        border-radius: 6px;
        box-shadow: 0 14px 36px rgba(20, 61, 96, 0.14);
        overflow: hidden;
        padding: 40px 48px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
    }

    .cert-shape-top-right {
        position: absolute;
        top: -55px;
        right: -45px;
        width: 280px;
        height: 210px;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.22), rgba(29, 78, 216, 0.38));
        border-radius: 36px;
        transform: rotate(-22deg);
        pointer-events: none;
    }

    .cert-shape-top-right-inner {
        position: absolute;
        top: -70px;
        right: 35px;
        width: 220px;
        height: 170px;
        background: rgba(147, 197, 253, 0.25);
        border-radius: 32px;
        transform: rotate(-22deg);
        pointer-events: none;
    }

    .cert-shape-bottom-left {
        position: absolute;
        bottom: -65px;
        left: -55px;
        width: 210px;
        height: 185px;
        background: linear-gradient(135deg, #2563eb, #143D60);
        border-radius: 44px;
        transform: rotate(24deg);
        pointer-events: none;
    }

    .cert-top-bar {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .cert-brand-mark {
        width: 22px;
        height: 22px;
        background: #0f172a;
        clip-path: polygon(0 20%, 50% 0, 100% 20%, 100% 80%, 50% 100%, 0 80%);
        flex-shrink: 0;
    }

    .cert-brand-name {
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: #0f172a;
    }

    .cert-main-grid {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1fr auto;
        align-items: center;
        gap: 24px;
        my: auto;
    }

    .cert-title {
        font-size: clamp(32px, 5vw, 52px);
        font-weight: 800;
        color: #1d4ed8;
        line-height: 1.05;
        letter-spacing: -0.5px;
        margin: 0;
    }

    .cert-subtitle {
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 1.8px;
        text-transform: uppercase;
        color: #0f172a;
        margin: 10px 0 6px;
    }

    .cert-presented {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        color: #64748b;
        margin: 0 0 22px;
    }

    .cert-student-name {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(26px, 4vw, 40px);
        font-weight: 700;
        color: #1d4ed8;
        line-height: 1.15;
        margin: 0 0 14px;
    }

    .cert-short-desc {
        max-width: 480px;
        font-size: 13px;
        line-height: 1.5;
        color: #475569;
        margin: 0;
    }

    .cert-badge-medal {
        width: 112px;
        height: 112px;
        border-radius: 50%;
        background: radial-gradient(circle at 30% 30%, #ffffff, #dbeafe);
        border: 5px solid #93c5fd;
        box-shadow: 0 8px 20px rgba(29, 78, 216, 0.16);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 10px;
        position: relative;
    }

    .cert-badge-medal::after {
        content: "";
        position: absolute;
        bottom: -22px;
        width: 46px;
        height: 26px;
        background: #3b82f6;
        clip-path: polygon(0 0, 100% 0, 82% 100%, 50% 68%, 18% 100%);
        z-index: -1;
    }

    .cert-badge-stars {
        font-size: 9px;
        letter-spacing: 2px;
        color: #1d4ed8;
        line-height: 1;
        margin-bottom: 3px;
    }

    .cert-badge-text {
        font-size: 15px;
        font-weight: 900;
        line-height: 1.05;
        color: #1e3a8a;
        text-transform: uppercase;
    }

    .cert-footer-meta {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        padding-left: 88px;
        font-size: 12px;
        color: #334155;
    }

    .cert-meta-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: #64748b;
        margin-top: 4px;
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

        .cert-card-canvas {
            box-shadow: none !important;
            max-width: 100% !important;
            width: 100% !important;
        }
    }

    @media (max-width: 768px) {
        .cert-card-canvas {
            padding: 24px 20px;
            aspect-ratio: auto;
            min-height: 440px;
        }

        .cert-main-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .cert-badge-medal {
            width: 88px;
            height: 88px;
        }

        .cert-footer-meta {
            padding-left: 0;
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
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
                    <div class="cert-card-canvas" id="certSheetPrint">
                        <div class="cert-shape-top-right-inner"></div>
                        <div class="cert-shape-top-right"></div>
                        <div class="cert-shape-bottom-left"></div>

                        <div class="cert-top-bar">
                            <span class="cert-brand-mark"></span>
                            <span class="cert-brand-name">UNILEARNING</span>
                        </div>

                        <div class="cert-main-grid">
                            <div>
                                <h2 class="cert-title">CERTIFICADO</h2>
                                <div class="cert-subtitle">EMITIDO</div>
                                <div class="cert-presented">ESTE CERTIFICADO SE EXTIENDE A:</div>

                                <h3 class="cert-student-name" id="modalCertEstudiante"></h3>

                                <p class="cert-short-desc">
                                    Por aprobar el curso <strong id="modalCertCurso"></strong>.
                                </p>
                            </div>

                            <div class="cert-badge-medal">
                                <div class="cert-badge-stars">★ ★ ★</div>
                                <div class="cert-badge-text">UNAH<br>XD</div>
                                <div class="cert-badge-stars mt-1">★ ★ ★</div>
                            </div>
                        </div>

                        <div class="cert-footer-meta">
                            <div>
                                <div class="fw-bold" id="modalCertFecha"></div>
                                <div class="cert-meta-label">EN LA FECHA</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold" id="modalCertCodigo"></div>
                                <div class="cert-meta-label">CODIGO DE VERIFIACACION</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-0 bg-white px-4 py-3 d-flex justify-content-between align-items-center">
                <button type="button" class="btn btn-light border rounded-3 px-4 fw-semibold" data-bs-dismiss="modal">
                    Cerrar
                </button>

                <button type="button" class="btn btn-certificate-primary rounded-3 px-4 fw-semibold" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> Imprimir / PDF
                </button>
            </div>

        </div>
    </div>
</div>