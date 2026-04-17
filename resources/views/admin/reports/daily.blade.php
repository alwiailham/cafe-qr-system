@extends('layouts.app')

@section('title', 'Daily Report')
@section('header', 'Daily Report')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
<!-- Filter Section -->
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
    <div class="p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            <i class="fas fa-filter mr-2 text-indigo-600"></i>Filter Laporan
        </h3>
        <form method="GET" action="{{ route('admin.reports.daily') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" 
                       class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" 
                       class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div class="flex items-end gap-3">
                <!-- Tombol Filter - Biru -->
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg transition duration-200 flex items-center gap-2 shadow-md">
                    <i class="fas fa-search"></i>
                    <span>Filter</span>
                </button>
                
                <!-- Tombol Export CSV - Hijau -->
                <a href="{{ route('admin.reports.export', ['start_date' => $startDate, 'end_date' => $endDate, 'format' => 'csv']) }}" 
                   class="bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-2.5 rounded-lg transition duration-200 flex items-center gap-2 shadow-md">
                    <i class="fas fa-file-excel"></i>
                    <span>Export CSV</span>
                </a>
                
                <!-- Tombol Export PDF - Merah -->
                <a href="{{ route('admin.reports.export', ['start_date' => $startDate, 'end_date' => $endDate, 'format' => 'pdf']) }}" 
                   class="bg-red-600 hover:bg-red-700 text-white font-semibold px-5 py-2.5 rounded-lg transition duration-200 flex items-center gap-2 shadow-md">
                    <i class="fas fa-file-pdf"></i>
                    <span>Export PDF</span>
                </a>
            </div>
        </form>
    </div>
</div>
        
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-5 border border-blue-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-blue-600 font-medium">Total Orders</p>
                        <p class="text-3xl font-bold text-blue-800">{{ number_format($summary['total_orders']) }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-blue-200 flex items-center justify-center">
                        <i class="fas fa-receipt text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-5 border border-green-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-green-600 font-medium">Total Revenue</p>
                        <p class="text-3xl font-bold text-green-800">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-green-200 flex items-center justify-center">
                        <i class="fas fa-money-bill-wave text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-xl p-5 border border-yellow-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-yellow-600 font-medium">Cash Payments</p>
                        <p class="text-3xl font-bold text-yellow-800">Rp {{ number_format($summary['cash_payments'], 0, ',', '.') }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-yellow-200 flex items-center justify-center">
                        <i class="fas fa-money-bill text-yellow-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-5 border border-purple-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-purple-600 font-medium">Online Payments</p>
                        <p class="text-3xl font-bold text-purple-800">Rp {{ number_format($summary['online_payments'], 0, ',', '.') }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-purple-200 flex items-center justify-center">
                        <i class="fas fa-credit-card text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Additional Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6">
            <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-xl p-5 border border-indigo-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-indigo-600 font-medium">Average Order Value</p>
                        <p class="text-3xl font-bold text-indigo-800">Rp {{ number_format($summary['avg_order_value'], 0, ',', '.') }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-indigo-200 flex items-center justify-center">
                        <i class="fas fa-chart-line text-indigo-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-gradient-to-br from-pink-50 to-pink-100 rounded-xl p-5 border border-pink-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-pink-600 font-medium">Completed Orders</p>
                        <p class="text-3xl font-bold text-pink-800">{{ number_format($reports->whereIn('status', ['paid', 'completed'])->count()) }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-pink-200 flex items-center justify-center">
                        <i class="fas fa-check-double text-pink-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Hourly Sales Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h3 class="text-base font-semibold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-chart-line text-indigo-500"></i>
                    Hourly Sales Trend
                </h3>
            </div>
            <div class="p-6">
                <canvas id="hourlyChart" height="100"></canvas>
            </div>
        </div>
        
        <!-- Top Selling Items -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h3 class="text-base font-semibold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-trophy text-yellow-500"></i>
                    Top Selling Items
                </h3>
            </div>
            <div class="p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Menu Item</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity Sold</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Revenue</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($topItems as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $item->menu_name }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                        {{ $item->total_qty }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-semibold text-green-600">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-gray-500">
                                    <i class="fas fa-chart-simple text-4xl mb-2 block"></i>
                                    No sales data for this period
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Orders List -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                <h3 class="text-base font-semibold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-table text-indigo-500"></i>
                    Order Details
                </h3>
                <span class="text-sm text-gray-500">
                    Period: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} 
                    @if($startDate != $endDate)
                        - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                    @endif
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order Code</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Table</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date & Time</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Items</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($reports as $order)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <span class="font-mono text-sm font-medium text-gray-900">{{ $order->order_code }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-600">Meja {{ $order->table->table_number ?? 'N/A' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-600">{{ $order->created_at->format('d M Y') }}</div>
                                <div class="text-xs text-gray-400">{{ $order->created_at->format('H:i') }}</div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="text-sm font-semibold text-blue-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                    @if($order->status == 'pending') bg-yellow-100 text-yellow-700
                                    @elseif($order->status == 'unpaid') bg-orange-100 text-orange-700
                                    @elseif($order->status == 'paid') bg-green-100 text-green-700
                                    @elseif($order->status == 'completed') bg-blue-100 text-blue-700
                                    @else bg-red-100 text-red-700
                                    @endif">
                                    <span class="w-1.5 h-1.5 rounded-full mr-1
                                        @if($order->status == 'pending') bg-yellow-500
                                        @elseif($order->status == 'unpaid') bg-orange-500
                                        @elseif($order->status == 'paid') bg-green-500
                                        @elseif($order->status == 'completed') bg-blue-500
                                        @else bg-red-500
                                        @endif"></span>
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-600">
                                    @if($order->payment_method == 'cash')
                                        <i class="fas fa-money-bill text-green-500 mr-1"></i> Cash
                                    @elseif($order->payment_method == 'online')
                                        <i class="fas fa-credit-card text-blue-500 mr-1"></i> Online
                                    @else
                                        -
                                    @endif
                                </span>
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
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Hourly Sales Chart
    const hourlyData = @json($hourlySales);
    const hours = Array.from({length: 24}, (_, i) => i + ':00');
    const salesData = Array(24).fill(0);
    
    hourlyData.forEach(item => {
        if (item.hour !== undefined && item.hour !== null) {
            salesData[item.hour] = item.revenue;
        }
    });
    
    const ctx = document.getElementById('hourlyChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: hours,
            datasets: [{
                label: 'Revenue (Rp)',
                data: salesData,
                borderColor: 'rgb(79, 70, 229)',
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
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