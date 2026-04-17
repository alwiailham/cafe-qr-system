<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Customer Receipt - {{ $order_code }}</title>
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
        .total {
            font-weight: bold;
            margin-top: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ $cafe_name }}</h2>
        <p>{{ $cafe_address }}</p>
        <div class="divider"></div>
        <p>No. Order: {{ $order_code }}</p>
        <p>Meja: {{ $table_number }}</p>
        <p>Tanggal: {{ $ordered_at }}</p>
        <div class="divider"></div>
    </div>
    
    <div class="items">
        <div class="item" style="font-weight: bold;">
            <span>ITEM</span>
            <span style="float: right;">QTY    HARGA</span>
        </div>
        <div class="divider"></div>
        
        @foreach($items as $item)
        <div class="item">
            <span>{{ $item['name'] }}</span>
            <span style="float: right;">{{ $item['qty'] }}    Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
        </div>
        @endforeach
        
        <div class="divider"></div>
        
        <div class="total">
            <span>Subtotal:</span>
            <span style="float: right;">Rp {{ number_format($total, 0, ',', '.') }}</span>
        </div>
        
        <div class="divider"></div>
        
        <div>
            <span>Metode: {{ $payment_method }}</span>
        </div>
        <div>
            <span>STATUS: {{ $status }}</span>
        </div>
    </div>
    
    <div class="footer">
        <div class="divider"></div>
        <p>Terima kasih telah berkunjung!</p>
    </div>
    
    <script>
        window.print();
        window.onafterprint = function() {
            window.close();
        };
    </script>
</body>
</html>