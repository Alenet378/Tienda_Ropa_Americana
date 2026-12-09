<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Factura {{ $factura->numero }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            color: #222;
            background: #f2f2f2;
            margin: 0;
            padding: 20px;
        }

        .hoja {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 32px;
            border: 1px solid #ddd;
        }

        .encabezado {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #222;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .encabezado h1 {
            margin: 0 0 4px;
            font-size: 22px;
        }

        .caja {
            margin-bottom: 16px;
        }

        .caja strong {
            display: inline-block;
            min-width: 90px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        th,
        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #f5f5f5;
        }

        .der {
            text-align: right;
        }

        .totales {
            width: 300px;
            margin-left: auto;
        }

        .totales td {
            border: 0;
            padding: 4px 8px;
        }

        .totales .total td {
            border-top: 2px solid #222;
            font-size: 16px;
            font-weight: bold;
        }

        .anulada {
            color: #b00020;
            font-weight: bold;
            font-size: 18px;
            text-align: center;
            margin-bottom: 12px;
        }

        .pie {
            margin-top: 24px;
            font-size: 11px;
            color: #555;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        .acciones {
            max-width: 800px;
            margin: 0 auto 12px;
            text-align: right;
        }

        .acciones button,
        .acciones a {
            padding: 8px 16px;
            border: 0;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
        }

        .btn-imprimir {
            background: #321fdb;
            color: #fff;
        }

        .btn-volver {
            background: #ddd;
            color: #222;
            margin-right: 6px;
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .hoja {
                border: 0;
                padding: 0;
                max-width: 100%;
            }

            .acciones {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="acciones">
        <a href="{{ $volver }}" class="btn-volver">Volver</a>
        <button class="btn-imprimir" onclick="window.print()">Imprimir / Guardar como PDF</button>
    </div>

    <div class="hoja">
        <div class="encabezado">
            <div>
                <h1>Thrift Store</h1>
                <div>Ropa americana seleccionada</div>
                <div>RTN: 00000000000000</div>
                <div>Tegucigalpa, Honduras</div>
            </div>
            <div class="der">
                <strong>FACTURA</strong><br>
                N.º {{ $factura->numero }}<br>
                Fecha: {{ $factura->fecha_emision->format('d/m/Y') }}
            </div>
        </div>

        @if ($factura->estado === 'anulada')
            <div class="anulada">FACTURA ANULADA</div>
        @endif

        <div class="caja">
            <div><strong>Cliente:</strong> {{ $factura->nombre_cliente }}</div>
            <div><strong>RTN:</strong> {{ $factura->rtn_cliente ?? 'Consumidor final' }}</div>
            <div><strong>Orden:</strong> #{{ $factura->orden_id }}</div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Descripción</th>
                    <th class="der">Precio</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($factura->detalles as $detalle)
                    <tr>
                        <td>{{ $detalle->descripcion }}</td>
                        <td class="der">L {{ number_format($detalle->precio, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="totales">
            <tr>
                <td>Importe gravado 15%</td>
                <td class="der">L {{ number_format($factura->importe_gravado, 2) }}</td>
            </tr>
            <tr>
                <td>Importe exento</td>
                <td class="der">L {{ number_format($factura->importe_exento, 2) }}</td>
            </tr>
            <tr>
                <td>ISV 15%</td>
                <td class="der">L {{ number_format($factura->isv_15, 2) }}</td>
            </tr>
            <tr class="total">
                <td>TOTAL</td>
                <td class="der">L {{ number_format($factura->total, 2) }}</td>
            </tr>
        </table>

        <div class="pie">
            <div><strong>CAI:</strong> {{ $factura->cai->codigo_cai }}</div>
            <div>
                <strong>Rango autorizado:</strong>
                {{ $factura->cai->establecimiento }}-{{ $factura->cai->punto_emision }}-{{ $factura->cai->tipo_documento }}-{{ sprintf('%08d', $factura->cai->rango_inicial) }}
                al
                {{ $factura->cai->establecimiento }}-{{ $factura->cai->punto_emision }}-{{ $factura->cai->tipo_documento }}-{{ sprintf('%08d', $factura->cai->rango_final) }}
            </div>
            <div><strong>Fecha límite de emisión:</strong> {{ $factura->cai->fecha_limite->format('d/m/Y') }}</div>
            <div>Documento con CAI simulado para fines académicos.</div>
        </div>
    </div>
</body>

</html>