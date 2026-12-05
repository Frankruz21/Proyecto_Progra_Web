{{-- Estilos compartidos del módulo Pagos y facturación. Se incluye con @push('styles'). --}}
<style>
    .fx-card {
        background: #fff;
        border: 1px solid #e9edf1;
        border-radius: 12px;
        margin-bottom: 22px;
    }

    .fx-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 15px 20px;
        border-bottom: 1px solid #e9edf1;
    }

    .fx-card-header h2 {
        margin: 0;
        font-size: 14px;
        font-weight: 700;
        color: var(--ul-blue);
    }

    .fx-card-body { padding: 20px; }

    .fx-strip {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        background: #fff;
        border: 1px solid #e9edf1;
        border-radius: 12px;
        margin-bottom: 22px;
    }

    .fx-strip > div { padding: 16px 20px; border-right: 1px solid #e9edf1; }
    .fx-strip > div:last-child { border-right: 0; }
    .fx-strip small { display: block; color: var(--ul-muted); font-size: 12px; margin-bottom: 4px; }
    .fx-strip strong { font-size: 20px; color: var(--ul-blue); font-variant-numeric: tabular-nums; }

    @media (max-width: 576px) {
        .fx-strip > div { border-right: 0; border-bottom: 1px solid #e9edf1; }
        .fx-strip > div:last-child { border-bottom: 0; }
    }

    .fx-table { margin: 0; font-size: 13px; }
    .fx-table th {
        color: var(--ul-muted);
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        background: #fafbfc;
        border-bottom: 1px solid #e9edf1;
        padding: 11px 16px;
    }
    .fx-table td { padding: 12px 16px; border-color: #f0f3f6; vertical-align: middle; }
    .fx-num { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .fx-mono { font-family: ui-monospace, 'Cascadia Mono', Consolas, monospace; font-size: 12px; }
    .fx-muted { color: var(--ul-muted); font-size: 12px; }
    .fx-empty { padding: 42px 20px; text-align: center; color: var(--ul-muted); font-size: 13px; }

    .fx-dl { display: grid; grid-template-columns: 150px 1fr; gap: 10px 16px; margin: 0; font-size: 13px; }
    .fx-dl dt { color: var(--ul-muted); font-weight: 500; }
    .fx-dl dd { margin: 0; color: var(--ul-text); }
    @media (max-width: 576px) { .fx-dl { grid-template-columns: 1fr; gap: 2px; } .fx-dl dd { margin-bottom: 10px; } }

    .fx-filters label { font-size: 12px; color: var(--ul-muted); margin-bottom: 4px; }
    .fx-filters .form-control, .fx-filters .form-select { font-size: 13px; }

    .btn-ul { background: var(--ul-blue); border-color: var(--ul-blue); color: #fff; font-size: 13px; font-weight: 600; }
    .btn-ul:hover, .btn-ul:focus { background: var(--ul-petroleum); border-color: var(--ul-petroleum); color: #fff; }
    .btn-ul-outline { border: 1px solid #cfd8e0; color: var(--ul-blue); background: #fff; font-size: 13px; font-weight: 600; }
    .btn-ul-outline:hover { background: #f1f5f8; color: var(--ul-blue); }

    .fx-totals { margin-left: auto; width: 100%; max-width: 330px; font-size: 13px; }
    .fx-totals div { display: flex; justify-content: space-between; padding: 6px 0; }
    .fx-totals .fx-total-final { border-top: 1px solid #dfe5ea; margin-top: 6px; padding-top: 12px; font-size: 16px; font-weight: 700; color: var(--ul-blue); }

    .fx-progress { height: 6px; background: #edf1f4; border-radius: 99px; overflow: hidden; min-width: 110px; }
    .fx-progress > span { display: block; height: 100%; background: var(--ul-petroleum); }
    .fx-progress.is-high > span { background: #d9822b; }
    .fx-progress.is-full > span { background: #c0392b; }
</style>
