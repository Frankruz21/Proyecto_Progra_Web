@extends(
    auth()->check() && auth()->user()->tieneRol('Instructor')
        ? 'layouts.tutor'
        : 'layouts.student'
)

@section('title', 'Mis facturas')

@section('active-facturas', 'active')

@section('content')

<style>
    .invoices-page {
        padding-bottom: 30px;
    }

    .invoices-hero {
        background: linear-gradient(135deg, #143D60, #27667B);
        border-radius: 22px;
        padding: 32px;
        color: white;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
    }

    .invoices-hero::after {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
        right: -70px;
        top: -80px;
    }

    .invoices-hero h1 {
        font-weight: 800;
        margin-bottom: 10px;
    }

    .invoices-hero p {
        margin-bottom: 0;
        opacity: .85;
        max-width: 600px;
    }

    .invoice-hero-icon {
        font-size: 70px;
        opacity: .9;
    }

    .invoice-stat-card {
        border: none;
        border-radius: 18px;
        background: white;
        box-shadow: 0 5px 20px rgba(20,61,96,.06);
        padding: 22px;
        height: 100%;
    }

    .invoice-stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 15px;
    }

    .invoice-stat-card h3 {
        font-size: 28px;
        font-weight: 800;
        color: #143D60;
        margin-bottom: 5px;
    }

    .invoice-stat-card p {
        color: #718096;
        margin: 0;
        font-size: 14px;
    }

    .invoice-toolbar {
        background: white;
        border-radius: 18px;
        padding: 20px;
        margin: 28px 0;
        box-shadow: 0 5px 20px rgba(20,61,96,.05);
    }

    .invoice-search {
        position: relative;
    }

    .invoice-search i {
        position: absolute;
        top: 50%;
        left: 15px;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    .invoice-search input {
        padding-left: 42px;
        border-radius: 12px;
        min-height: 45px;
    }

    .invoice-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #e8eef3;
        box-shadow: 0 6px 22px rgba(20,61,96,.05);
        transition: transform .25s, box-shadow .25s;
        height: 100%;
    }

    .invoice-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(20,61,96,.12);
    }

    .invoice-card-header {
        padding: 22px;
        background: #f5f9fc;
        border-bottom: 1px solid #e8eef3;
    }

    .invoice-icon {
        width: 52px;
        height: 52px;
        background: #eaf2f8;
        color: #27667B;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .invoice-number {
        font-weight: 800;
        color: #143D60;
        font-size: 15px;
    }

    .invoice-card-body {
        padding: 22px;
    }

    .invoice-concept {
        font-weight: 700;
        font-size: 17px;
        color: #143D60;
        margin-bottom: 18px;
    }

    .invoice-info {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 13px;
        color: #64748b;
        font-size: 14px;
    }

    .invoice-info i {
        color: #27667B;
        width: 18px;
    }

    .invoice-amount {
        background: #f1f7fa;
        border-radius: 12px;
        padding: 14px;
        margin: 18px 0;
    }

    .invoice-amount small {
        display: block;
        color: #718096;
        margin-bottom: 5px;
    }

    .invoice-amount h3 {
        color: #143D60;
        font-weight: 800;
        margin: 0;
    }

    .invoice-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 20px;
        padding: 7px 12px;
        font-size: 12px;
        font-weight: 700;
    }

    .invoice-status-paid {
        background: #e9f7ed;
        color: #2d7a45;
    }

    .invoice-status-pending {
        background: #fff4df;
        color: #b7791f;
    }

    .invoice-status-cancelled {
        background: #feecec;
        color: #c0392b;
    }

    .invoice-actions {
        display: flex;
        gap: 10px;
        margin-top: 18px;
    }

    .invoice-actions .btn {
        flex: 1;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-invoice-primary {
        background: #143D60;
        color: white;
        border: none;
    }

    .btn-invoice-primary:hover {
        background: #27667B;
        color: white;
    }

    .btn-invoice-outline {
        border: 1px solid #27667B;
        color: #27667B;
    }

    .btn-invoice-outline:hover {
        background: #27667B;
        color: white;
    }

    .invoice-empty-state {
        display: none;
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 20px;
    }

    .invoice-empty-state i {
        font-size: 55px;
        color: #a0c878;
    }

    .invoice-empty-state h4 {
        color: #143D60;
        margin-top: 15px;
    }

    @media (max-width: 768px) {
        .invoices-hero {
            padding: 25px;
        }

        .invoice-hero-icon {
            font-size: 45px;
        }

        .invoice-actions {
            flex-direction: column;
        }
    }
</style>

<div class="invoices-page">

    {{-- ENCABEZADO --}}
    <div class="invoices-hero">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1><i class="bi bi-receipt me-2"></i>Mis facturas</h1>
                <p>
                    Consulta tus facturas y el estado de tus pagos.
                    Aquí puedes revisar los detalles de tus compras y pagos realizados.
                </p>
            </div>

            <div class="col-md-4 text-center d-none d-md-block">
                <i class="bi bi-wallet2 invoice-hero-icon"></i>
            </div>
        </div>
    </div>

    {{-- ESTADÍSTICAS --}}
    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="invoice-stat-card">
                <div class="invoice-stat-icon" style="background:#eaf2f8;color:#27667B;">
                    <i class="bi bi-receipt"></i>
                </div>
                <h3>{{ $stats['total'] }}</h3>
                <p>Total de facturas</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="invoice-stat-card">
                <div class="invoice-stat-icon" style="background:#e9f7ed;color:#65a35a;">
                    <i class="bi bi-check-circle"></i>
                </div>
                <h3>{{ $stats['pagadas'] }}</h3>
                <p>Facturas pagadas</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="invoice-stat-card">
                <div class="invoice-stat-icon" style="background:#feecec;color:#c0392b;">
                    <i class="bi bi-x-circle"></i>
                </div>
                <h3>{{ $stats['canceladas'] }}</h3>
                <p>Facturas canceladas</p>
            </div>
        </div>

    </div>

    {{-- BUSCADOR Y FILTRO --}}
    <div class="invoice-toolbar">
        <div class="row g-3 align-items-center">

            <div class="col-lg-7">
                <div class="invoice-search">
                    <i class="bi bi-search"></i>
                    <input
                        type="text"
                        id="invoiceSearch"
                        class="form-control"
                        placeholder="Buscar factura o curso..."
                    >
                </div>
            </div>

            <div class="col-lg-5">
                <select class="form-select" id="invoiceFilter">
                    <option value="todos">Todos los estados</option>
                    <option value="pagada">Pagadas</option>
                    <option value="cancelada">Canceladas</option>
                </select>
            </div>

        </div>
    </div>

    {{-- FACTURAS --}}
    <div class="row g-4" id="invoicesContainer">
        @foreach ($facturas as $f)
        <div class="col-lg-4 col-md-6 invoice-item"
             data-concept="{{ mb_strtolower($f['numero'] . ' ' . $f['concepto']) }}"
             data-status="{{ $f['estado'] }}">

            <div class="invoice-card">

                <div class="invoice-card-header">
                    <div class="d-flex align-items-center gap-3">
                        <div class="invoice-icon">
                            <i class="bi bi-receipt"></i>
                        </div>

                        <div>
                            <div class="invoice-number">{{ $f['numero'] }}</div>
                            <small class="text-muted">Factura de compra</small>
                        </div>
                    </div>
                </div>

                <div class="invoice-card-body">

                    <div class="invoice-concept">
                        {{ $f['concepto'] }}
                    </div>

                    <div class="invoice-info">
                        <i class="bi bi-calendar"></i>
                        <span>{{ $f['fecha'] }}</span>
                    </div>

                    <div class="invoice-info">
                        <i class="bi bi-credit-card"></i>
                        <span>{{ $f['metodo'] }}</span>
                    </div>

                    <div class="invoice-amount">
                        <small>Total de la factura</small>
                        <h3>L {{ $f['total'] }}</h3>
                    </div>

                    @if ($f['estado'] === 'pagada')
                        <span class="invoice-status invoice-status-paid">
                            <i class="bi bi-check-circle-fill"></i>
                            Pagada
                        </span>
                    @else
                        <span class="invoice-status invoice-status-cancelled">
                            <i class="bi bi-x-circle-fill"></i>
                            Cancelada
                        </span>
                    @endif

                    <div class="invoice-actions">
                        <button type="button" class="btn btn-invoice-primary"
                                data-factura="{{ json_encode($f['detalle'], JSON_UNESCAPED_UNICODE) }}"
                                onclick="mostrarFactura(this)">
                            <i class="bi bi-eye me-1"></i> Ver detalle
                        </button>

                        @if ($f['tiene_pdf'])
                            <a href="{{ route('student.facturas.descargar', $f['id']) }}"
                               class="btn btn-invoice-outline">
                                <i class="bi bi-download me-1"></i> Descargar
                            </a>
                        @else
                            <button type="button" class="btn btn-invoice-outline" disabled
                                    title="El PDF de esta factura aún no está disponible">
                                <i class="bi bi-download me-1"></i> Descargar
                            </button>
                        @endif
                    </div>

                </div>
            </div>
        </div>
        @endforeach
    

    </div>

    {{-- ESTADO VACÍO --}}
    <div class="invoice-empty-state" id="invoiceEmpty"@if ($facturas->isEmpty()) style="display:block"@endif>
        <i class="bi bi-search"></i>
        <h4>No encontramos facturas</h4>
        <p class="text-muted">
            Intenta buscar con otro nombre o cambia el filtro.
        </p>
    </div>

</div>
    {{-- DETALLE DE FACTURA --}}
    <div class="modal fade" id="invoiceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Factura <span id="invNumero"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <small class="text-muted d-block">Cliente</small>
                            <strong id="invCliente"></strong>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block">RTN</small>
                            <strong id="invRtn"></strong>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block">Fecha de emisión</small>
                            <strong id="invFecha"></strong>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead>
                                <tr>
                                    <th>Descripción</th>
                                    <th class="text-end">Cant.</th>
                                    <th class="text-end">Precio</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="invLineas"></tbody>
                        </table>
                    </div>

                    <div class="ms-auto" style="max-width: 320px;">
                        <div class="d-flex justify-content-between"><span>Importe exento</span><span id="invExento"></span></div>
                        <div class="d-flex justify-content-between"><span>Importe gravado 15%</span><span id="invGravado"></span></div>
                        <div class="d-flex justify-content-between"><span>ISV 15%</span><span id="invIsv"></span></div>
                        <div class="d-flex justify-content-between"><span>Descuento</span><span id="invDescuento"></span></div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between fw-bold"><span>Total</span><span id="invTotal"></span></div>
                    </div>

                    <p class="small text-muted mt-3 mb-0" id="invLetras"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const invoiceSearch = document.getElementById('invoiceSearch');
    const invoiceFilter = document.getElementById('invoiceFilter');
    const invoiceItems = document.querySelectorAll('.invoice-item');
    const invoiceEmpty = document.getElementById('invoiceEmpty');

    function filterInvoices() {
        const searchText = invoiceSearch.value.toLowerCase().trim();
        const filterValue = invoiceFilter.value;

        let visibleCount = 0;

        invoiceItems.forEach(item => {
            const concept = item.dataset.concept.toLowerCase();
            const status = item.dataset.status;

            const matchesSearch = concept.includes(searchText);
            const matchesStatus = filterValue === 'todos' || status === filterValue;

            if (matchesSearch && matchesStatus) {
                item.style.display = '';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        invoiceEmpty.style.display = visibleCount === 0 ? 'block' : 'none';
    }

    invoiceSearch.addEventListener('input', filterInvoices);
    invoiceFilter.addEventListener('change', filterInvoices);

    function mostrarFactura(boton) {
        const d = JSON.parse(boton.dataset.factura);
        const poner = function (id, texto) {
            document.getElementById(id).textContent = texto;
        };

        poner('invNumero', d.numero);
        poner('invFecha', d.fecha);
        poner('invCliente', d.cliente);
        poner('invRtn', d.rtn);
        poner('invExento', 'L ' + d.exento);
        poner('invGravado', 'L ' + d.gravado);
        poner('invIsv', 'L ' + d.isv);
        poner('invDescuento', 'L ' + d.descuento);
        poner('invTotal', 'L ' + d.total);
        poner('invLetras', d.total_letras || '');

        const cuerpo = document.getElementById('invLineas');
        cuerpo.replaceChildren();

        d.lineas.forEach(function (linea) {
            const fila = document.createElement('tr');
            [linea.descripcion, linea.cantidad, 'L ' + linea.precio, 'L ' + linea.subtotal].forEach(function (valor, i) {
                const celda = document.createElement('td');
                if (i > 0) {
                    celda.className = 'text-end';
                }
                celda.textContent = valor;
                fila.appendChild(celda);
            });
            cuerpo.appendChild(fila);
        });

        bootstrap.Modal.getOrCreateInstance(document.getElementById('invoiceModal')).show();
    }
</script>
@endpush