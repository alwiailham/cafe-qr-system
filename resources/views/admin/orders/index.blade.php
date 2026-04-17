@extends('layouts.app')

@section('title', 'Order Management')
@section('header', 'Order Management')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <!-- Filter Info -->
                @if(request('date_from') || request('date_to') || (request('status') && request('status') != 'all'))
                <div class="mb-4 p-3 bg-blue-50 rounded-lg flex justify-between items-center">
                    <div>
                        <i class="fas fa-filter text-blue-600 mr-2"></i>
                        <span class="text-sm text-blue-700">Filter aktif:</span>
                        @if(request('date_from'))
                            <span class="text-sm text-gray-600 ml-2">Dari: {{ \Carbon\Carbon::parse(request('date_from'))->format('d/m/Y') }}</span>
                        @endif
                        @if(request('date_to'))
                            <span class="text-sm text-gray-600 ml-2">Sampai: {{ \Carbon\Carbon::parse(request('date_to'))->format('d/m/Y') }}</span>
                        @endif
                        @if(request('status') && request('status') != 'all')
                            <span class="text-sm text-gray-600 ml-2">Status: {{ ucfirst(request('status')) }}</span>
                        @endif
                    </div>
                    <a href="{{ route('admin.orders.index') }}" class="text-sm text-blue-600 hover:text-blue-800">
                        <i class="fas fa-times mr-1"></i>Hapus Filter
                    </a>
                </div>
                @endif
                
                <!-- Summary Cards (Now shows filtered data) -->
                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4 mb-6">
                    <div class="bg-blue-100 p-4 rounded-lg">
                        <p class="text-sm text-blue-600">Total Orders</p>
                        <p class="text-2xl font-bold">{{ $summary['total_orders'] }}</p>
                    </div>
                    <div class="bg-green-100 p-4 rounded-lg">
                        <p class="text-sm text-green-600">Total Revenue</p>
                        <p class="text-2xl font-bold">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</p>
                    </div>
                    <div class="bg-yellow-100 p-4 rounded-lg">
                        <p class="text-sm text-yellow-600">Pending</p>
                        <p class="text-2xl font-bold">{{ $summary['pending_orders'] }}</p>
                    </div>
                    <div class="bg-orange-100 p-4 rounded-lg">
                        <p class="text-sm text-orange-600">Unpaid</p>
                        <p class="text-2xl font-bold">{{ $summary['unpaid_orders'] }}</p>
                    </div>
                    <div class="bg-green-100 p-4 rounded-lg">
                        <p class="text-sm text-green-600">Paid</p>
                        <p class="text-2xl font-bold">{{ $summary['paid_orders'] }}</p>
                    </div>
                    <div class="bg-purple-100 p-4 rounded-lg">
                        <p class="text-sm text-purple-600">Completed</p>
                        <p class="text-2xl font-bold">{{ $summary['completed_orders'] }}</p>
                    </div>
                    <div class="bg-red-100 p-4 rounded-lg">
                        <p class="text-sm text-red-600">Cancelled</p>
                        <p class="text-2xl font-bold">{{ $summary['cancelled_orders'] }}</p>
                    </div>
                </div>
                
                <!-- Filter Form -->
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Dari Tanggal</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" 
                               class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Sampai Tanggal</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" 
                               class="w-full border rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Status</label>
                        <select name="status" class="w-full border rounded-lg px-3 py-2">
                            <option value="all">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            <i class="fas fa-search mr-2"></i>Filter
                        </button>
                    </div>
                </form>
                
                <!-- Orders Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order Code</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Table</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($orders as $order)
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
                                <td class="px-6 py-4">{{ ucfirst($order->payment_method ?? '-') }}</td>
                                <td class="px-6 py-4">{{ $order->created_at->format('d M Y H:i') }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:text-blue-900">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                    <i class="fas fa-inbox text-4xl mb-2 opacity-50"></i>
                                    <p>Tidak ada order dengan filter yang dipilih</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4">
                    {{ $orders->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection