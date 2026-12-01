<style>
    .ui-curso-modal .modal-content {
        background: #ffffff;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 24px 50px rgba(10, 28, 54, 0.22);
        border: 1px solid rgba(15, 43, 76, 0.08);
    }

    .ui-curso-modal .ui-modal-header {
        position: relative;
        background: linear-gradient(135deg, #0d2b4e 0%, #15436e 65%, #195282 100%);
        padding: 22px 28px;
        color: #ffffff;
        overflow: hidden;
    }

    .ui-curso-modal .ui-modal-header::before {
        content: "";
        position: absolute;
        width: 170px;
        height: 170px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.06);
        top: -55px;
        right: 35px;
        pointer-events: none;
    }

    .ui-curso-modal .ui-modal-header::after {
        content: "";
        position: absolute;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.05);
        bottom: -50px;
        right: -25px;
        pointer-events: none;
    }

    .ui-curso-modal .ui-code-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        padding: 4px 11px;
        border-radius: 999px;
    }

    .ui-curso-modal .ui-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }

    .ui-curso-modal .ui-field {
        background-color: #f8fafc;
        color: #0f172a;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 10px 14px;
        font-size: 0.9rem;
    }

    .ui-curso-modal .ui-field:focus {
        background-color: #ffffff;
        color: #0f172a;
        border-color: #0f2b4c;
        box-shadow: 0 0 0 3px rgba(15, 43, 76, 0.12);
    }

    .ui-curso-modal .ui-modal-footer {
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        padding: 15px 28px;
    }

    .ui-curso-modal .btn-ui-submit {
        background: #0d2b4e;
        color: #ffffff;
        border: none;
        border-radius: 12px;
        padding: 9px 22px;
        font-weight: 600;
    }

    .ui-curso-modal .btn-ui-submit:hover {
        background: #163d6b;
        color: #ffffff;
    }

    .ui-curso-modal .ui-dropzone {
        position: relative;
        background: #f8fafc;
        border: 2px dashed #94a3b8;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }

    .ui-curso-modal .ui-dropzone.is-dragover {
        background: rgba(13, 43, 78, 0.06);
        border-color: #0d2b4e;
    }

    .ui-curso-modal .ui-dropzone-name {
        font-size: 0.8rem;
        color: #0d2b4e;
        font-weight: 600;
        margin-top: 8px;
    }
</style>

<script>
    (function () {
        if (window.__uiDropzoneInit) return;
        window.__uiDropzoneInit = true;

        ['dragenter', 'dragover'].forEach(evt => {
            document.addEventListener(evt, e => {
                const zone = e.target.closest('.ui-dropzone');
                if (!zone) return;
                e.preventDefault();
                zone.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach(evt => {
            document.addEventListener(evt, e => {
                const zone = e.target.closest('.ui-dropzone');
                if (!zone) return;
                e.preventDefault();
                zone.classList.remove('is-dragover');

                if (evt === 'drop' && e.dataTransfer?.files?.length) {
                    const input = zone.querySelector('input[type="file"]');
                    if (!input) return;
                    input.files = e.dataTransfer.files;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });
        });

        document.addEventListener('change', e => {
            const input = e.target.closest('.ui-dropzone input[type="file"]');
            if (!input) return;
            const label = input.closest('.ui-dropzone')?.querySelector('.ui-dropzone-name');
            if (label) {
                label.textContent = input.files?.[0]?.name ? `Archivo: ${input.files[0].name}` : '';
            }
        });
    })();
</script>