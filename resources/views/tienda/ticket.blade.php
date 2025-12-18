<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket de Venta</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0;
            color: #555;
        }
        .divider {
            border-top: 1px dashed #333;
            margin: 10px 0;
        }
        .info-cliente {
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            text-align: left;
            border-bottom: 1px solid #000;
            padding: 5px;
            text-transform: uppercase;
            font-size: 10px;
        }
        td {
            padding: 8px 5px;
            border-bottom: 1px solid #eee;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .total-section {
            text-align: right;
            margin-top: 20px;
            font-size: 16px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Juguetería Windmill</h1>
        <p>Ticket de Venta</p>
        <p>{{ date('d/m/Y') }}</p>
    </div>

    <div class="divider"></div>

    <div class="info-cliente">
        <strong>Cliente:</strong> {{ auth()->user()->name }}<br>
        <strong>Email:</strong> {{ auth()->user()->email }}
    </div>

    <div class="divider"></div>

    @php $total = 0; @endphp

    <table>
        <thead>
            <tr>
                <th width="10%">Cant.</th>
                <th width="50%">Producto</th>
                <th width="20%" class="text-right">Precio</th>
                <th width="20%" class="text-right">Importe</th>
            </tr>
        </thead>
        <tbody>
            @foreach($carrito as $item)
            @php 
                $importe = $item['precio'] * $item['cantidad'];
                $total += $importe; // Sumamos al gran total
            @endphp
            <tr>
                <td class="text-center">{{ $item['cantidad'] }}</td>
                <td>{{ $item['nombre'] }}</td>
                <td class="text-right">${{ number_format($item['precio'], 2) }}</td>
                <td class="text-right">${{ number_format($importe, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-section">
        TOTAL A PAGAR: ${{ number_format($total, 2) }}
    </div>

    <div class="divider"></div>
    
    <div class="header">
    </div>

</body>
</html>