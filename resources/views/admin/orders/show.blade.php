@extends('layouts.app')

@section('title', 'Order Detail - ' . $order->order_code)
@section('header', 'Order Detail')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <!-- Order Header -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">{{ $order->order_code }}</h2>
                        <p class="text-gray-600 mt-1">
                            <i class="fas fa-chair mr-1"></i> Meja {{ $order->table->table_number ?? 'N/A' }}
                        </p>
                        <p class="text-gray-600">
                            <i class="fas fa-clock mr-1"></i> {{ $order->created_at->format('d M Y H:i:s') }}
                        </p>
                    </div>
                    <div>
                        <span class="px-4 py-2 rounded-full text-sm font-semibold
                            @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($order->status == 'unpaid') bg-orange-100 text-orange-800
                            @elseif($order->status == 'paid') bg-green-100 text-green-800
                            @elseif($order->status == 'completed') bg-blue-100 text-blue-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ strtoupper($order->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Order Items -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <h3 class="text-lg font-semibold mb-4">Order Items</h3>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Item</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Note</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($order->items as $item)
                            <tr>
                                <td class="px-4 py-3">{{ $item->menu_name }}</td>
                                <td class="px-4 py-3">{{ $item->qty }}</td>
                                <td class="px-4 py-3">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-sm text-gray-500">{{ $item->note ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-right font-bold">Total:</td>
                                <td class="px-4 py-3 font-bold text-lg text-blue-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                @if($order->note)
                <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                    <p class="text-sm text-gray-600"><strong>Order Note:</strong> {{ $order->note }}</p>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Payment Information -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <h3 class="text-lg font-semibold mb-4">Payment Information</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Payment Method:</p>
                        <p class="font-semibold">
                            @if($order->payment_method == 'cash')
                                <i class="fas fa-money-bill text-green-600 mr-1"></i> Cash
                            @elseif($order->payment_method == 'online')
                                <i class="fas fa-credit-card text-blue-600 mr-1"></i> Online Payment
                            @else
                                -
                            @endif
                        </p>
                    </div>
                    
                    @if($order->payment)
                    <div>
                        <p class="text-sm text-gray-600">Payment Status:</p>
                        <p class="font-semibold">
                            @if($order->payment->status == 'settlement')
                                <span class="text-green-600"><i class="fas fa-check-circle"></i> Paid</span>
                            @elseif($order->payment->status == 'pending')
                                <span class="text-yellow-600"><i class="fas fa-clock"></i> Pending</span>
                            @elseif($order->payment->status == 'expire')
                                <span class="text-red-600"><i class="fas fa-times-circle"></i> Expired</span>
                            @else
                                {{ ucfirst($order->payment->status) }}
                            @endif
                        </p>
                    </div>
                    
                    @if($order->payment->paid_at)
                    <div>
                        <p class="text-sm text-gray-600">Paid At:</p>
                        <p class="font-semibold">{{ $order->payment->paid_at->format('d M Y H:i:s') }}</p>
                    </div>
                    @endif
                    
                    @if($order->payment->transaction_id)
                    <div>
                        <p class="text-sm text-gray-600">Transaction ID:</p>
                        <p class="font-mono text-sm">{{ $order->payment->transaction_id }}</p>
                    </div>
                    @endif
                    
                    @if($order->payment->snap_token)
                    <div>
                        <p class="text-sm text-gray-600">Snap Token:</p>
                        <p class="font-mono text-xs break-all">{{ $order->payment->snap_token }}</p>
                    </div>
                    @endif
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Status History -->
        @if($order->statusLogs->count() > 0)
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h3 class="text-lg font-semibold mb-4">Status History</h3>
                
                <div class="space-y-3">
                    @foreach($order->statusLogs as $log)
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            @if($log->to_status == 'paid')
                                <i class="fas fa-check-circle text-green-500"></i>
                            @elseif($log->to_status == 'completed')
                                <i class="fas fa-check-double text-blue-500"></i>
                            @elseif($log->to_status == 'cancelled')
                                <i class="fas fa-ban text-red-500"></i>
                            @else
                                <i class="fas fa-clock text-yellow-500"></i>
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="text-sm">
                                <span class="font-medium">{{ ucfirst($log->to_status) }}</span>
                                @if($log->from_status)
                                    (from {{ $log->from_status }})
                                @endif
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $log->created_at->format('d M Y H:i:s') }}
                                @if($log->changedBy)
                                    by {{ $log->changedBy->name }}
                                @endif
                            </p>
                            @if($log->note)
                            <p class="text-xs text-gray-600 mt-1">{{ $log->note }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
        
        <!-- Actions -->
        <div class="mt-6 flex justify-end gap-4">
            <a href="{{ route('admin.orders.index') }}" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition">
                <i class="fas fa-arrow-left mr-2"></i>Back to Orders
            </a>
        </div>
    </div>
</div>
@endsection