<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Faktur - {{ $order->order_number }}</title>
    <style>
        body { 
            font-family: 'Arial', sans-serif; 
            padding: 20px; 
            color: #333; 
            background-color: #f5f5f5;
        }
        .container {
            background-color: white;
            max-width: 800px;
            margin: 0 auto;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header { 
            text-align: center; 
            border-bottom: 3px solid #333; 
            padding-bottom: 15px; 
            margin-bottom: 20px; 
        }
        .header h1 {
            margin: 0;
            color: #1a472a;
            font-size: 28px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .info { 
            display: flex; 
            justify-content: space-between; 
            margin-bottom: 20px; 
            font-size: 14px;
        }
        .info-item {
            flex: 1;
        }
        .info-item strong {
            color: #333;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 20px; 
        }
        th { 
            background-color: #1a472a; 
            color: white;
            padding: 10px; 
            text-align: left;
            font-weight: bold;
        }
        td { 
            border-bottom: 1px solid #ddd; 
            padding: 10px; 
            text-align: left;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .text-right {
            text-align: right !important;
        }
        .totals { 
            text-align: right; 
            margin-top: 30px; 
            font-weight: bold; 
            max-width: 400px;
            margin-left: auto;
        }
        .totals-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #ddd;
        }
        .grand-total {
            font-size: 1.3em;
            color: #1a472a;
            border: 2px solid #1a472a;
            padding: 10px;
            margin-top: 10px;
        }
        .remaining-balance {
            color: red;
            font-size: 1.1em;
            margin-top: 15px;
            padding: 10px;
            background-color: #ffe6e6;
            border-left: 4px solid red;
        }
        .print-button {
            display: none;
        }
        @media print { 
            body {
                background-color: white;
            }
            .container {
                box-shadow: none;
            }
            .print-button { 
                display: none !important; 
            } 
            .no-print { 
                display: none !important; 
            }
        }
        .button-group {
            margin-bottom: 20px;
            text-align: center;
        }
        .print-btn {
            padding: 10px 20px;
            margin: 5px;
            cursor: pointer;
            border: none;
            border-radius: 5px;
            background-color: #1a472a;
            color: white;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        .print-btn:hover {
            background-color: #0f2818;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="button-group no-print">
            <button class="print-btn" onclick="window.print()">🖨️ Cetak Faktur</button>
        </div>

        <div class="header">
            <h1>GANDUM LESTARI</h1>
            <p>Distributor Bahan Pokok Terpercaya</p>
        </div>

        <div class="info">
            <div class="info-item">
                <p><strong>No. Faktur:</strong> {{ $order->order_number }}</p>
                <p><strong>Tanggal:</strong> {{ $order->created_at->format('d-m-Y') }}</p>
                @if($order->reference_number)
                    <p><strong>No. Referensi:</strong> {{ $order->reference_number }}</p>
                @endif
            </div>
            <div class="info-item" style="text-align: right;">
                <p><strong>Kepada Yth:</strong></p>
                <p>{{ $order->customer->name }}</p>
                @if($order->customer->phone)
                    <p><strong>Telepon:</strong> {{ $order->customer->phone }}</p>
                @endif
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Harga</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td class="text-right">{{ $item->qty }} {{ $item->unit ?? 'Pcs' }}</td>
                    <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->qty * $item->price, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <div class="totals-row">
                <span>Sub Total:</span>
                <span>Rp {{ number_format($order->sub_total, 0, ',', '.') }}</span>
            </div>
            <div class="totals-row">
                <span>Diskon:</span>
                <span>- Rp {{ number_format($order->discount_total, 0, ',', '.') }}</span>
            </div>
            @if($order->tax_total > 0)
            <div class="totals-row">
                <span>Pajak:</span>
                <span>+ Rp {{ number_format($order->tax_total, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="grand-total">
                <div class="totals-row">
                    <span>GRAND TOTAL:</span>
                    <span>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                </div>
            </div>

            @if($order->remaining_balance > 0)
            <div class="remaining-balance">
                <strong>SISA PIUTANG:</strong><br>
                Rp {{ number_format($order->remaining_balance, 0, ',', '.') }}
            </div>
            @else
            <div style="color: green; margin-top: 15px; padding: 10px; background-color: #e6ffe6; border-left: 4px solid green;">
                <strong>✓ LUNAS</strong>
            </div>
            @endif
        </div>
    </div>

    <script>
        // Auto print on load (optional - user can disable if prefer)
        // window.onload = function() { window.print(); };
    </script>
</body>
</html>
