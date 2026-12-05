{{--
    Documento fiscal imprimible. No usa el layout del panel para que salga limpio al imprimir.
    Reutilizable desde el área del estudiante (Student\FacturaEstController@descargar).
    Elementos de la factura según el Acuerdo 481-2017, art. 10: identificación del emisor,
    denominación del documento, CAI, fecha límite de emisión, rango autorizado,
    destino de los ejemplares y número correlativo.
--}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura {{ $factura->correlativo }} | UniLearning</title>

    <style>
        @page { size: letter; margin: 14mm; }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #eef1f4;
            color: #1c2733;
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.45;
        }

        .toolbar {
            max-width: 816px;
            margin: 18px auto 0;
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 0 4px;
        }

        .toolbar a, .toolbar button {
            font: inherit;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 8px;
            border: 1px solid #143D60;
            background: #143D60;
            color: #fff;
            text-decoration: none;
            cursor: pointer;
        }

        .toolbar a { background: #fff; color: #143D60; }

        .hoja {
            position: relative;
            max-width: 816px;
            margin: 14px auto 30px;
            background: #fff;
            padding: 36px 40px;
            border: 1px solid #dfe5ea;
            overflow: hidden;
        }

        .encabezado {
            display: flex;
            justify-content: space-between;
            gap: 24px;
            padding-bottom: 16px;
            border-bottom: 2px solid #143D60;
        }

        .emisor h1 { margin: 0 0 2px; font-size: 18px; color: #143D60; }
        .emisor p { margin: 0; color: #4a5866; }

        .documento { text-align: right; min-width: 240px; }
        .documento .nombre { font-size: 22px; font-weight: 800; color: #143D60; letter-spacing: .5px; }
        .documento .numero { font-family: ui-monospace, Consolas, monospace; font-size: 14px; font-weight: 700; margin-top: 2px; }

        .autorizacion {
            margin-top: 14px;
            padding: 10px 14px;
            background: #f4f7f9;
            border-radius: 6px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px 20px;
        }

        .autorizacion .completo { grid-column: 1 / -1; }
        .autorizacion b { color: #143D60; }
        .mono { font-family: ui-monospace, Consolas, monospace; }

        .cliente { margin: 16px 0; display: grid; grid-template-columns: 1fr 1fr; gap: 4px 20px; }
        .cliente .completo { grid-column: 1 / -1; }
        .cliente b { color: #143D60; }

        table.detalle { width: 100%; border-collapse: collapse; margin-top: 4px; }
        table.detalle th {
            text-align: left;
            font-size: 11px;
            padding: 8px 8px;
            background: #143D60;
            color: #fff;
        }
        table.detalle td { padding: 8px; border-bottom: 1px solid #e6ebef; vertical-align: top; }
        .num { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }

        .pie { display: flex; justify-content: space-between; gap: 24px; margin-top: 16px; align-items: flex-start; }
        .letras { flex: 1; font-weight: 700; color: #143D60; padding-top: 6px; }

        .totales { width: 290px; }
        .totales div { display: flex; justify-content: space-between; padding: 4px 0; }
        .totales .final { border-top: 2px solid #143D60; margin-top: 4px; padding-top: 8px; font-size: 15px; font-weight: 800; color: #143D60; }

        .ejemplares {
            margin-top: 28px;
            padding-top: 10px;
            border-top: 1px dashed #b9c4cd;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            color: #4a5866;
            font-size: 11px;
        }

        .sello-anulada {
            position: absolute;
            top: 42%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-24deg);
            font-size: 110px;
            font-weight: 900;
            letter-spacing: 8px;
            color: rgba(192, 57, 43, .16);
            border: 10px solid rgba(192, 57, 43, .16);
            padding: 0 30px;
            border-radius: 14px;
            pointer-events: none;
            user-select: none;
        }

        @media (max-width: 640px) {
            .hoja { padding: 22px 16px; }
            .encabezado, .pie { flex-direction: column; }
            .documento { text-align: left; }
            .totales { width: 100%; }
            .autorizacion, .cliente { grid-template-columns: 1fr; }
            .sello-anulada { font-size: 60px; }
        }

        @media print {
            body { background: #fff; }
            .toolbar { display: none; }
            .hoja { margin: 0; border: 0; padding: 0; max-width: none; }
            table.detalle th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .autorizacion { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    <div class="toolbar">
        <a href="{{ url()->previous() }}">Volver</a>
        <button type="button" onclick="window.print()">Imprimir o guardar como PDF</button>
    </div>

    @php $cai = $factura->caiRango; @endphp

    <article class="hoja">

        @if ($factura->estaAnulada())
            <div class="sello-anulada" aria-hidden="true">ANULADA</div>
        @endif

        <header class="encabezado">
            <div class="emisor">
                <h1>{{ $emisor['razon_social'] }}</h1>
                @if (!empty($emisor['nombre_comercial']) && $emisor['nombre_comercial'] !== $emisor['razon_social'])
                    <p>{{ $emisor['nombre_comercial'] }}</p>
                @endif
                <p>RTN: <span class="mono">{{ $emisor['rtn'] }}</span></p>
                <p>{{ $emisor['direccion'] }}</p>
                @if (!empty($emisor['telefono']) || !empty($emisor['correo']))
                    <p>{{ collect([$emisor['telefono'] ?? null, $emisor['correo'] ?? null])->filter()->implode(' · ') }}</p>
                @endif
            </div>

            <div class="documento">
                <div class="nombre">FACTURA</div>
                <div class="numero">N.º {{ $factura->correlativo }}</div>
                <div>Fecha de emisión: {{ $factura->fecha_emision->format('d/m/Y H:i') }}</div>
            </div>
        </header>

        <section class="autorizacion">
            <div class="completo"><b>CAI:</b> <span class="mono">{{ $cai?->cai }}</span></div>
            <div><b>Rango autorizado:</b></div>
            <div><b>Fecha límite de emisión:</b> {{ $cai?->fecha_limite_emision?->format('d/m/Y') }}</div>
            <div class="completo mono">{{ $cai?->rango_autorizado_texto }}</div>
        </section>

        <section class="cliente">
            <div><b>Cliente:</b> {{ $factura->nombre_cliente }}</div>
            <div><b>RTN:</b> <span class="mono">{{ $factura->rtn_cliente }}</span></div>
            <div class="completo"><b>Dirección:</b> {{ $factura->direccion_cliente }}</div>
        </section>

        <table class="detalle">
            <thead>
                <tr>
                    <th style="width:48px;">Cant.</th>
                    <th>Descripción</th>
                    <th class="num">Precio unit.</th>
                    <th class="num">Descuento</th>
                    <th class="num">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($factura->detalles as $detalle)
                    <tr>
                        <td>{{ $detalle->cantidad }}</td>
                        <td>{{ $detalle->descripcion }}</td>
                        <td class="num">L {{ number_format($detalle->precio_unitario, 2) }}</td>
                        <td class="num">L {{ number_format($detalle->descuento, 2) }}</td>
                        <td class="num">L {{ number_format($detalle->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pie">
            <div class="letras">Son: {{ $factura->total_letras }}</div>

            <div class="totales">
                <div><span>Importe exento</span><span class="num">L {{ number_format($factura->importe_exento, 2) }}</span></div>
                <div><span>Importe gravado 15%</span><span class="num">L {{ number_format($factura->importe_gravado_15, 2) }}</span></div>
                <div><span>ISV 15%</span><span class="num">L {{ number_format($factura->isv_15, 2) }}</span></div>
                <div><span>Descuento</span><span class="num">L {{ number_format($factura->descuento, 2) }}</span></div>
                <div class="final"><span>Total a pagar</span><span class="num">L {{ number_format($factura->total, 2) }}</span></div>
            </div>
        </div>

        <footer class="ejemplares">
            <span>Original: Cliente</span>
            <span>Copia: Obligado Tributario Emisor</span>
        </footer>
    </article>

</body>
</html>
