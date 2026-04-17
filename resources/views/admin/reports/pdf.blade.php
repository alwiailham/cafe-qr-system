<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', 'Arial', sans-serif;
            font-size: 11px;
            line-height: 1.4;
            padding: 20px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 10px;
        }
        
        .header h1 {
            font-size: 20px;
            color: #1e40af;
            margin-bottom: 5px;
        }
        
        .header p {
            font-size: 10px;
            color: #666;
        }
        
        .period {
            text-align: center;
            margin-bottom: 20px;
            padding: 8px;
            background: #f3f4f6;
            border-radius: 5px;
            font-size: 11px;
        }
        
        .summary {
            margin-bottom: 20px;
        }
        
        .summary-grid {
            display: table;
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        .summary-card {
            display: table-cell;
            width: 25%;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 10px;
            text-align: center;
        }
        
        .summary-card h3 {
            font-size: 10px;
            color: #64748b;
            margin-bottom: 5px;
        }
        
        .summary-card p {
            font-size: 14px;
            font-weight: bold;
            color: #1e293b;
        }
        
        .summary-card.blue p { color: #2563eb; }
        .summary-card.green p { color: #16a34a; }
        .summary-card.yellow p { color: #d97706; }
        .summary-card.purple p { color: #7c3aed; }
        
        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #1e40af;
            margin: 15px 0 10px 0;
            padding-bottom: 5px;
            border-bottom: 1px solid #cbd5e1;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        th {
            background: #f1f5f9;
            padding: 8px 6px;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
            color: #475569;
            border: 1px solid #cbd5e1;
        }
        
        td {
            padding: 6px;
            border: 1px solid #e2e8f0;
            font-size: 9px;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .status-badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 8px;
            font-weight: bold;
        }
        
        .status-paid { background: #dcfce7; color: #166534; }
        .status-completed { background: #dbeafe; color: #1e40af; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }
        
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            font-size: 8px;
            color: #94a3b8;
        }
        
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PENJUALAN</h1>
        <p>{{ config('app.name', 'Cafe') }}</p>
    </div>
    
    <div class="period">
        Periode: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} 
        @if($startDate != $endDate)
            - {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}
        @endif
        <br>
        Dicetak: {{ $generated_at }}
    </div>
    
    <div class="summary">
        <div class="summary-grid">
            <div class="summary-card blue">
                <h3>Total Orders</h3>
                <p>{{ number_format($total_orders) }}</p>
            </div>
            <div class="summary-card green">
                <h3>Total Revenue</h3>
                <p>Rp {{ number_format($total_revenue, 0, ',', '.') }}</p>
            </div>
            <div class="summary-card yellow">
                <h3>Cash Payments</h3>
                <p>Rp {{ number_format($orders->where('payment_method', 'cash')->whereIn('status', ['paid', 'completed'])->sum('total_price'), 0, ',', '.') }}</p>
            </div>
            <div class="summary-card purple">
                <h3>Online Payments</h3>
                <p>Rp {{ number_format($orders->where('payment_method', 'online')->whereIn('status', ['paid', 'completed'])->sum('total_price'), 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
    
    <div class="section-title">
        Detail Pesanan
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Order Code</th>
                <th>Table</th>
                <th>Date & Time</th>
                <th class="text-right">Total</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Items</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $index => $order)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $order->order_code }}</td>
                <td class="text-center">Meja {{ $order->table->table_number ?? '-' }}</td>
                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                <td class="text-right">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td class="text-center">
                    <span class="status-badge status-{{ $order->status }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </td>
                <td class="text-center">
                    @if($order->payment_method == 'cash')
                        Cash
                    @elseif($order->payment_method == 'online')
                        Online
                    @else
                        -
                    @endif
                </td>
                <td>
                    @foreach($order->items as $item)
                        {{ $item->menu_name }} (x{{ $item->qty }})<br>
                    @endforeach
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    @if($topItems ?? false)
    <div class="section-title">
        Menu Terlaris
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Menu Item</th>
                <th class="text-center">Quantity Sold</th>
                <th class="text-right">Revenue</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topItems as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->menu_name }}</td>
                <td class="text-center">{{ $item->total_qty }}</td>
                <td class="text-right">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
    
    <div class="footer">
        Laporan ini dihasilkan secara otomatis oleh Sistem Cafe QR<br>
        &copy; {{ date('Y') }} {{ config('app.name') }} - All rights reserved
    </div>
</body>
</html>