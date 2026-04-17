@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('header', 'Dashboard')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h2 class="text-2xl font-bold mb-6">Welcome, {{ Auth::user()->name }}!</h2>
                
                <!-- Summary Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-blue-100 rounded-lg p-6 border border-blue-200">
                        <div class="flex items-center">
                            <div class="p-3 bg-blue-500 rounded-full text-white">
                                <i class="fas fa-utensils text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-600 text-sm">Total Menus</p>
                                <p class="text-2xl font-bold">{{ $totalMenus }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-green-100 rounded-lg p-6 border border-green-200">
                        <div class="flex items-center">
                            <div class="p-3 bg-green-500 rounded-full text-white">
                                <i class="fas fa-chair text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-600 text-sm">Total Tables</p>
                                <p class="text-2xl font-bold">{{ $totalTables }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-yellow-100 rounded-lg p-6 border border-yellow-200">
                        <div class="flex items-center">
                            <div class="p-3 bg-yellow-500 rounded-full text-white">
                                <i class="fas fa-receipt text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-600 text-sm">Today's Orders</p>
                                <p class="text-2xl font-bold">{{ $todayOrders }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-purple-100 rounded-lg p-6 border border-purple-200">
                        <div class="flex items-center">
                            <div class="p-3 bg-purple-500 rounded-full text-white">
                                <i class="fas fa-money-bill text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-600 text-sm">Today's Revenue</p>
                                <p class="text-2xl font-bold">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
                                @if($todayRevenue == 0 && $todayOrders > 0)
                                <p class="text-xs text-red-500 mt-1">
                                    <i class="fas fa-info-circle"></i> 
                                    Order belum dibayar atau status masih pending
                                </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Chart 7 Hari Terakhir -->
                <div class="bg-white rounded-lg shadow mb-8 p-4">
                    <h3 class="text-lg font-semibold mb-4">Revenue Last 7 Days</h3>
                    <canvas id="revenueChart" height="100"></canvas>
                </div>
                
                <!-- Recent Orders -->
                <div class="bg-white rounded-lg shadow mb-8">
                    <div class="p-4 border-b">
                        <h3 class="text-lg font-semibold">Recent Orders</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                32 <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order Code</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Table</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($recentOrders as $order)
                                <tr>
                                    <td class="px-6 py-4 font-medium">{{ $order->order_code }}</td>
                                    <td class="px-6 py-4">{{ $order->table->table_number ?? 'N/A' }}</td>
                                    <td class="px-6 py-4">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 rounded-full text-xs
                                            @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($order->status == 'unpaid') bg-orange-100 text-orange-800
                                            @elseif($order->status == 'paid') bg-green-100 text-green-800
                                            @elseif($order->status == 'completed') bg-blue-100 text-blue-800
                                            @else bg-red-100 text-red-800
                                            @endif">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">{{ $order->created_at->format('H:i') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No orders yet</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 border-t">
                        <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:text-blue-800">
                            View All Orders <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow">
                    <div class="p-4 border-b">
                        <h3 class="text-lg font-semibold">Quick Actions</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <a href="{{ route('admin.menus.create') }}" class="bg-blue-600 text-white p-4 rounded-lg text-center hover:bg-blue-700 transition">
                                <i class="fas fa-plus-circle text-2xl mb-2 block"></i>
                                <p>Add Menu Item</p>
                            </a>
                            <a href="{{ route('admin.tables.create') }}" class="bg-green-600 text-white p-4 rounded-lg text-center hover:bg-green-700 transition">
                                <i class="fas fa-qrcode text-2xl mb-2 block"></i>
                                <p>Generate QR Codes</p>
                            </a>
                            <a href="{{ route('admin.reports.daily') }}" class="bg-purple-600 text-white p-4 rounded-lg text-center hover:bg-purple-700 transition">
                                <i class="fas fa-chart-line text-2xl mb-2 block"></i>
                                <p>View Reports</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Chart Data
    const chartData = @json($last7Days);
    const labels = chartData.map(item => item.date);
    const revenues = chartData.map(item => item.revenue);
    
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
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