@extends('customer.layouts.app')

@section('title', 'Order Status')

@section('content')
<div class="min-h-screen bg-gray-100 py-12" x-data="orderStatus()" x-init="init()">
    <div class="max-w-2xl mx-auto px-4">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="bg-blue-600 text-white p-6 text-center">
                <h1 class="text-2xl font-bold">Order Status</h1>
                <p class="text-sm mt-1" x-text="orderCode"></p>
            </div>
            
            <div class="p-6">
                <!-- Status Timeline -->
                <div class="mb-8">
                    <div class="flex justify-between items-center">
                        <div class="text-center flex-1">
                            <div class="w-12 h-12 rounded-full mx-auto flex items-center justify-center"
                                 :class="getStatusClass('pending')">
                                <i class="fas fa-clock"></i>
                            </div>
                            <p class="text-sm mt-2">Pending</p>
                        </div>
                        <div class="flex-1 h-1 mx-2" :class="getLineClass('pending')"></div>
                        <div class="text-center flex-1">
                            <div class="w-12 h-12 rounded-full mx-auto flex items-center justify-center"
                                 :class="getStatusClass('paid')">
                                <i class="fas fa-money-bill"></i>
                            </div>
                            <p class="text-sm mt-2">Paid</p>
                        </div>
                        <div class="flex-1 h-1 mx-2" :class="getLineClass('paid')"></div>
                        <div class="text-center flex-1">
                            <div class="w-12 h-12 rounded-full mx-auto flex items-center justify-center"
                                 :class="getStatusClass('completed')">
                                <i class="fas fa-check"></i>
                            </div>
                            <p class="text-sm mt-2">Completed</p>
                        </div>
                    </div>
                </div>
                
                <!-- Order Details -->
                <div class="border-t pt-6">
                    <h3 class="font-bold text-lg mb-4">Order Details</h3>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Order Code:</span>
                            <span class="font-semibold" x-text="orderCode"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Status:</span>
                            <span class="font-semibold" :class="statusColor" x-text="statusText"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total:</span>
                            <span class="font-bold text-lg text-blue-600" x-text="formatRupiah(total)"></span>
                        </div>
                    </div>
                </div>
                
                <!-- Items List -->
                <div class="border-t pt-6 mt-6">
                    <h3 class="font-bold text-lg mb-4">Order Items</h3>
                    <div class="space-y-3">
                        <template x-for="item in items" :key="item.id">
                            <div class="flex justify-between items-center border-b pb-2">
                                <div>
                                    <p class="font-semibold" x-text="item.menu_name"></p>
                                    <p class="text-sm text-gray-600">x <span x-text="item.qty"></span></p>
                                </div>
                                <p class="font-semibold">Rp <span x-text="formatRupiah(item.subtotal)"></span></p>
                            </div>
                        </template>
                    </div>
                </div>
                
                <!-- Message -->
                <div class="mt-6 p-4 rounded-lg" :class="messageClass">
                    <i class="fas" :class="messageIcon"></i>
                    <span x-text="message"></span>
                </div>
                
                <!-- Actions -->
                <div class="mt-6 flex gap-4">
                    <a href="/" class="flex-1 bg-gray-600 text-white text-center py-2 rounded-lg hover:bg-gray-700 transition">
                        Back to Home
                    </a>
                    <button @click="refreshStatus" class="flex-1 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-sync-alt mr-2"></i>Refresh
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function orderStatus() {
    return {
        orderCode: '{{ $orderCode }}',
        status: 'pending',
        items: [],
        total: 0,
        statusText: '',
        statusColor: '',
        formattedTotal: '',
        message: '',
        messageClass: '',
        messageIcon: '',
        pollingInterval: null,
        
        // Format Rupiah function with validation
        formatRupiah(amount) {
            if (amount === null || amount === undefined || isNaN(amount)) {
                return '0';
            }
            const numAmount = Number(amount);
            if (isNaN(numAmount)) {
                return '0';
            }
            return new Intl.NumberFormat('id-ID', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(Math.round(numAmount));
        },
        
        init() {
            this.refreshStatus();
            this.pollingInterval = setInterval(() => this.refreshStatus(), 5000);
        },
        
        async refreshStatus() {
            try {
                const response = await fetch(`/api/v1/orders/${this.orderCode}/status`);
                const result = await response.json();
                
                if (result.success) {
                    this.status = result.data.status;
                    this.total = Number(result.data.total_price) || 0;
                    this.updateStatusDisplay();
                    
                    if (result.data.order_code) {
                        await this.loadOrderDetails();
                    }
                    
                    if (this.status === 'completed' || this.status === 'cancelled') {
                        if (this.pollingInterval) {
                            clearInterval(this.pollingInterval);
                        }
                    }
                }
            } catch (error) {
                console.error('Failed to get status:', error);
            }
        },
        
        async loadOrderDetails() {
            try {
                const response = await fetch(`/api/v1/orders/${this.orderCode}/details`);
                const result = await response.json();
                if (result.success && result.data) {
                    this.items = result.data.items.map(item => ({
                        ...item,
                        subtotal: Number(item.subtotal)
                    }));
                }
            } catch (error) {
                console.error('Failed to load details:', error);
            }
        },
        
        updateStatusDisplay() {
            const statusMap = {
                'pending': { text: 'Pending - Waiting for payment', color: 'text-yellow-600', message: 'Please complete your payment', messageClass: 'bg-yellow-50 text-yellow-800', icon: 'fa-clock' },
                'unpaid': { text: 'Unpaid - Awaiting cashier confirmation', color: 'text-orange-600', message: 'Please wait for cashier to confirm payment', messageClass: 'bg-orange-50 text-orange-800', icon: 'fa-hourglass-half' },
                'paid': { text: 'Paid - Preparing your order', color: 'text-green-600', message: 'Your order is being prepared', messageClass: 'bg-green-50 text-green-800', icon: 'fa-check-circle' },
                'completed': { text: 'Completed - Enjoy your meal!', color: 'text-blue-600', message: 'Your order is ready. Thank you!', messageClass: 'bg-blue-50 text-blue-800', icon: 'fa-smile' },
                'cancelled': { text: 'Cancelled', color: 'text-red-600', message: 'Your order has been cancelled', messageClass: 'bg-red-50 text-red-800', icon: 'fa-times-circle' }
            };
            
            const data = statusMap[this.status] || statusMap.pending;
            this.statusText = data.text;
            this.statusColor = data.color;
            this.message = data.message;
            this.messageClass = data.messageClass;
            this.messageIcon = `fa-${data.icon}`;
        },
        
        getStatusClass(status) {
            const statusOrder = ['pending', 'paid', 'completed'];
            const currentIndex = statusOrder.indexOf(this.status);
            const targetIndex = statusOrder.indexOf(status);
            
            if (targetIndex <= currentIndex) {
                return 'bg-green-500 text-white';
            }
            return 'bg-gray-200 text-gray-400';
        },
        
        getLineClass(status) {
            const statusOrder = ['pending', 'paid', 'completed'];
            const currentIndex = statusOrder.indexOf(this.status);
            const targetIndex = statusOrder.indexOf(status);
            
            if (targetIndex < currentIndex) {
                return 'bg-green-500';
            }
            return 'bg-gray-200';
        }
    }
}
</script>
@endsection