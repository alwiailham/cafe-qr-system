@extends('layouts.app')

@section('title', 'Order Detail - ' . $order->order_code)
@section('header', 'Order Detail')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <!-- Order Status Banner -->
        <div class="mb-6 p-4 rounded-lg {{ 
            $order->status == 'pending' ? 'bg-yellow-50 border border-yellow-200' : 
            ($order->status == 'unpaid' ? 'bg-orange-50 border border-orange-200' : 
            ($order->status == 'paid' ? 'bg-green-50 border border-green-200' : 
            ($order->status == 'completed' ? 'bg-blue-50 border border-blue-200' : 'bg-red-50 border border-red-200'))) 
        }}">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <i class="fas {{ 
                        $order->status == 'pending' ? 'fa-clock' : 
                        ($order->status == 'unpaid' ? 'fa-hourglass-half' : 
                        ($order->status == 'paid' ? 'fa-check-circle' : 
                        ($order->status == 'completed' ? 'fa-check-double' : 'fa-ban'))) 
                    }} text-2xl {{ 
                        $order->status == 'pending' ? 'text-yellow-600' : 
                        ($order->status == 'unpaid' ? 'text-orange-600' : 
                        ($order->status == 'paid' ? 'text-green-600' : 
                        ($order->status == 'completed' ? 'text-blue-600' : 'text-red-600'))) 
                    }}"></i>
                    <div>
                        <p class="font-semibold">Order Status: <span class="uppercase">{{ $order->status }}</span></p>
                        <p class="text-sm text-gray-600">
                            @if($order->status == 'pending')
                                Menunggu pembayaran dari customer
                            @elseif($order->status == 'unpaid')
                                Menunggu konfirmasi kasir
                            @elseif($order->status == 'paid')
                                Siap disajikan ke customer
                            @elseif($order->status == 'completed')
                                Order telah selesai
                            @elseif($order->status == 'cancelled')
                                Order telah dibatalkan
                            @endif
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y H:i:s') }}</p>
                    <p class="text-xs text-gray-400">{{ $order->created_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>
        
        <!-- Order Info Card -->
        <div class="bg-white rounded-lg shadow-md mb-6">
            <div class="p-4 border-b bg-gray-50 rounded-t-lg">
                <h3 class="font-semibold text-gray-800">
                    <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                    Order Information
                </h3>
            </div>
            <div class="p-4 grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Order Code</p>
                    <p class="font-mono font-bold">{{ $order->order_code }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Table Number</p>
                    <p class="font-semibold">Meja {{ $order->table->table_number ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Payment Method</p>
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
                <div>
                    <p class="text-sm text-gray-500">Order Note</p>
                    <p class="text-sm">{{ $order->note ?? '-' }}</p>
                </div>
            </div>
        </div>
        
        <!-- Order Items Card -->
        <div class="bg-white rounded-lg shadow-md mb-6">
            <div class="p-4 border-b bg-gray-50 rounded-t-lg">
                <h3 class="font-semibold text-gray-800">
                    <i class="fas fa-receipt text-blue-500 mr-2"></i>
                    Order Items
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        32
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Item</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Qty</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Price</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Note</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($order->items as $item)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $item->menu_name }}</td>
                            <td class="px-4 py-3 text-center">{{ $item->qty }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $item->note ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-right font-bold">Total:</td>
                            <td class="px-4 py-3 text-right font-bold text-lg text-blue-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        
        <!-- Payment Info Card -->
        @if($order->payment)
        <div class="bg-white rounded-lg shadow-md mb-6">
            <div class="p-4 border-b bg-gray-50 rounded-t-lg">
                <h3 class="font-semibold text-gray-800">
                    <i class="fas fa-credit-card text-blue-500 mr-2"></i>
                    Payment Information
                </h3>
            </div>
            <div class="p-4 grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Payment Status</p>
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
                    <p class="text-sm text-gray-500">Paid At</p>
                    <p class="font-semibold">{{ $order->payment->paid_at->format('d M Y H:i:s') }}</p>
                </div>
                @endif
                @if($order->payment->transaction_id)
                <div class="col-span-2">
                    <p class="text-sm text-gray-500">Transaction ID</p>
                    <p class="font-mono text-sm">{{ $order->payment->transaction_id }}</p>
                </div>
                @endif
            </div>
        </div>
        @endif
        
        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-3 justify-end">
            @if(in_array($order->status, ['pending', 'unpaid', 'paid']))
                <button onclick="showCancelModal({{ $order->id }})" 
                        class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition flex items-center gap-2">
                    <i class="fas fa-ban"></i>
                    Cancel Order
                </button>
            @endif
            
            @if($order->status == 'unpaid')
                <button onclick="confirmPayment({{ $order->id }})" 
                        class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition flex items-center gap-2">
                    <i class="fas fa-check-circle"></i>
                    Confirm Payment
                </button>
            @endif
            
            @if($order->status == 'paid')
                <button onclick="completeOrder({{ $order->id }})" 
                        class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
                    <i class="fas fa-check-double"></i>
                    Complete Order
                </button>
                <button onclick="printReceipt({{ $order->id }})" 
                        class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition flex items-center gap-2">
                    <i class="fas fa-print"></i>
                    Print Receipt
                </button>
            @endif
            
            <a href="{{ route('kasir.orders.index') }}" 
               class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition flex items-center gap-2">
                <i class="fas fa-arrow-left"></i>
                Back to Orders
            </a>
        </div>
    </div>
</div>

<!-- Cancel Modal -->
<div id="cancelModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
        <div class="p-4 border-b bg-red-50 rounded-t-lg">
            <h3 class="text-lg font-semibold text-red-700">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Cancel Order
            </h3>
        </div>
        <div class="p-4">
            <p class="text-gray-700 mb-4">Are you sure you want to cancel this order?</p>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Cancellation Reason</label>
                <select id="cancelReason" class="w-full border rounded-lg px-3 py-2">
                    <option value="Customer cancelled">Customer cancelled</option>
                    <option value="Menu unavailable">Menu unavailable</option>
                    <option value="Wrong order">Wrong order</option>
                    <option value="System error">System error</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="mb-4" id="otherReasonDiv" style="display: none;">
                <label class="block text-sm font-medium text-gray-700 mb-2">Please specify</label>
                <input type="text" id="otherReason" class="w-full border rounded-lg px-3 py-2" placeholder="Enter cancellation reason...">
            </div>
            <div class="bg-yellow-50 p-3 rounded-lg mb-4">
                <p class="text-sm text-yellow-800">
                    <i class="fas fa-info-circle mr-1"></i>
                    @if($order->status == 'paid')
                        <strong>Note:</strong> This order has been paid. Cancellation will require refund processing.
                    @else
                        <strong>Note:</strong> This order will be cancelled and removed from active orders.
                    @endif
                </p>
            </div>
        </div>
        <div class="p-4 border-t flex justify-end gap-3">
            <button onclick="closeCancelModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                Close
            </button>
            <button onclick="submitCancel({{ $order->id }})" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                Yes, Cancel Order
            </button>
        </div>
    </div>
</div>

<script>
let currentOrderId = null;

function showCancelModal(orderId) {
    currentOrderId = orderId;
    document.getElementById('cancelModal').classList.remove('hidden');
    document.getElementById('cancelModal').classList.add('flex');
}

function closeCancelModal() {
    document.getElementById('cancelModal').classList.add('hidden');
    document.getElementById('cancelModal').classList.remove('flex');
}

function submitCancel(orderId) {
    let reason = document.getElementById('cancelReason').value;
    if (reason === 'Other') {
        reason = document.getElementById('otherReason').value;
        if (!reason) {
            alert('Please specify cancellation reason');
            return;
        }
    }
    
    fetch(`/kasir/orders/${orderId}/cancel`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ reason: reason })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✅ Order cancelled successfully!');
            window.location.href = '{{ route("kasir.orders.index") }}';
        } else {
            alert('❌ Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to cancel order. Please try again.');
    });
}

// Show/hide other reason input
document.getElementById('cancelReason').addEventListener('change', function() {
    const otherDiv = document.getElementById('otherReasonDiv');
    if (this.value === 'Other') {
        otherDiv.style.display = 'block';
    } else {
        otherDiv.style.display = 'none';
    }
});

function confirmPayment(orderId) {
    if (confirm('Confirm payment for this order?')) {
        fetch(`/kasir/orders/${orderId}/confirm-payment`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✅ Payment confirmed successfully!');
                location.reload();
            } else {
                alert('❌ Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to confirm payment.');
        });
    }
}

function completeOrder(orderId) {
    if (confirm('Complete this order?')) {
        fetch(`/kasir/orders/${orderId}/complete`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✅ Order completed!');
                location.reload();
            } else {
                alert('❌ Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to complete order.');
        });
    }
}

function printReceipt(orderId) {
    fetch(`/kasir/orders/${orderId}/print`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('🖨️ Print job sent!');
        } else {
            alert('❌ Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to print.');
    });
}
</script>
@endsection