@extends('layouts.app')

@section('title', 'Sales Reports')
@section('header', 'Sales Reports')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Date Picker / Filter Section -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-filter mr-2 text-indigo-600"></i>Filter Reports
                </h3>
                <form method="GET" action="{{ route('kasir.reports.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" 
                               class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" 
                               class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-search mr-2"></i>View Report
                        </button>
                        <a href="{{ route('kasir.reports.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}" 
                           class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                            <i class="fas fa-file-excel mr-2"></i>Export Excel
                        </a>
                        <button onclick="window.print()" 
                                class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                            <i class="fas fa-print mr-2"></i>Print / PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
            <div class="bg-blue-100 rounded-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-500 rounded-full text-white">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-blue-600">Total Orders</p>
                        <p class="text-2xl font-bold">{{ number_format($summary['total_orders']) }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-green-100 rounded-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-500 rounded-full text-white">
                        <i class="fas fa-money-bill"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-green-600">Total Revenue</p>
                        <p class="text-2xl font-bold">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-yellow-100 rounded-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-500 rounded-full text-white">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-yellow-600">Cash Payments</p>
                        <p class="text-2xl font-bold">Rp {{ number_format($summary['cash_payments'], 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-purple-100 rounded-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-500 rounded-full text-white">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-purple-600">Online Payments</p>
                        <p class="text-2xl font-bold">Rp {{ number_format($summary['online_payments'], 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Additional Stats: Items Sold & Average Order -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-indigo-100 rounded-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-indigo-500 rounded-full text-white">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-indigo-600">Total Items Sold</p>
                        <p class="text-2xl font-bold">{{ number_format($summary['total_items']) }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-pink-100 rounded-lg p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-pink-500 rounded-full text-white">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-pink-600">Average Order Value</p>
                        <p class="text-2xl font-bold">Rp {{ number_format($summary['avg_order_value'], 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Hourly Sales Chart -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <h3 class="text-lg font-semibold mb-4">
                    <i class="fas fa-chart-line mr-2 text-indigo-600"></i>Hourly Sales Trend
                </h3>
                <canvas id="hourlyChart" height="100"></canvas>
            </div>
        </div>
        
        <!-- Top Selling Items -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <h3 class="text-lg font-semibold mb-4">
                    <i class="fas fa-trophy mr-2 text-yellow-500"></i>Top Selling Items
                </h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            32
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Menu Item</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity Sold</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Revenue</th>
                              </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($topItems as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $item->menu_name }}</td>
                                <td class="px-6 py-4">{{ $item->total_qty }}</td>
                                <td class="px-6 py-4 font-semibold text-green-600">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
                              </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-gray-500">
                                    <i class="fas fa-chart-simple text-3xl mb-2 block"></i>
                                    No sales data available for selected period
                                </td>
                              </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Orders List -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h3 class="text-lg font-semibold mb-4">
                    <i class="fas fa-table mr-2 text-indigo-600"></i>Order Details
                    <span class="text-sm text-gray-500 font-normal ml-2">
                        {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}
                    </span>
                </h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            32
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order Code</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Table</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date & Time</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Items</th>
                              </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($reports as $order)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-mono text-sm font-medium text-gray-900">{{ $order->order_code }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-600">Meja {{ $order->table->table_number ?? 'N/A' }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-600">{{ $order->created_at->format('d M Y') }}</div>
                                    <div class="text-xs text-gray-400">{{ $order->created_at->format('H:i') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <span class="text-sm font-semibold text-blue-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                                        @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($order->status == 'unpaid') bg-orange-100 text-orange-800
                                        @elseif($order->status == 'paid') bg-green-100 text-green-800
                                        @elseif($order->status == 'completed') bg-blue-100 text-blue-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-600">{{ strtoupper($order->payment_method ?? '-') }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-600">
                                        @foreach($order->items->take(2) as $item)
                                            <div>{{ $item->menu_name }} (x{{ $item->qty }})</div>
                                        @endforeach
                                        @if($order->items->count() > 2)
                                            <div class="text-xs text-gray-400">+{{ $order->items->count() - 2 }} more</div>
                                        @endif
                                    </div>
                                </td>
                              </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    <i class="fas fa-inbox text-4xl mb-2 block"></i>
                                    <p>No orders found for the selected period</p>
                                    <p class="text-sm mt-1">Try changing the date range</p>
                                </td>
                              </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $reports->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    /* Sembunyikan elemen yang tidak perlu saat print */
    nav, header, footer, .bg-blue-100, .bg-green-100, .bg-yellow-100, .bg-purple-100,
    .bg-indigo-100, .bg-pink-100, button, .pagination, form, .no-print {
        display: none !important;
    }
    
    /* Tampilkan semua konten utama */
    body, .container, .max-w-7xl, .bg-white, .rounded-lg, .shadow-sm {
        background: white !important;
        box-shadow: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    /* Atur ukuran font untuk print */
    .text-2xl { font-size: 18pt !important; }
    .text-lg { font-size: 14pt !important; }
    .text-sm { font-size: 10pt !important; }
    .text-xs { font-size: 9pt !important; }
    
    /* Pastikan tabel terlihat jelas */
    table {
        width: 100% !important;
        border-collapse: collapse !important;
    }
    th, td {
        border: 1px solid #ddd !important;
        padding: 8px !important;
    }
    
    /* Warna untuk print */
    .bg-yellow-100, .bg-green-100, .bg-blue-100, .bg-purple-100 {
        background: #f5f5f5 !important;
    }
}
</style>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Hourly Sales Chart - menggunakan variabel hours dan revenues dari controller
    const hours = @json($hours);
    const revenues = @json($revenues);
    
    const ctx = document.getElementById('hourlyChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: hours,
            datasets: [{
                label: 'Revenue (Rp)',
                data: revenues,
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + context.raw.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection