<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kitchen Ticket - {{ $order_code }}</title>
    <style>
        body {
            font-family: monospace;
            width: 80mm;
            margin: 0 auto;
            padding: 10px;
        }
        .header {
            text-align: center;
            margin-bottom: 10px;
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
        .item {
            margin: 5px 0;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
        }
        .note {
            font-style: italic;
            font-size: 12px;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h3>** STRUK DAPUR **</h3>
        <div class="divider"></div>
        <p>No. Order: {{ $order_code }}</p>
        <p>Meja: {{ $table_number }}</p>
        <p>Waktu: {{ $ordered_at }}</p>
        <div class="divider"></div>
    </div>
    
    <div class="items">
        <div class="item" style="font-weight: bold;">PESANAN:</div>
        
        @foreach($items as $index => $item)
        <div class="item">
            <strong>[{{ $index + 1 }}]</strong> {{ $item['name'] }} <strong>x{{ $item['qty'] }}</strong>
            @if($item['note'])
            <div class="note">Catatan: {{ $item['note'] }}</div>
            @endif
        </div>
        @endforeach
    </div>
    
    <div class="footer">
        <div class="divider"></div>
        <p>Cetak: {{ now()->format('H:i:s') }}</p>
    </div>
    
    <script>
        window.print();
        window.onafterprint = function() {
            window.close();
        };
    </script>
</body>
</html>