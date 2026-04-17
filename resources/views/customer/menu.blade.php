@extends('customer.layouts.app')

@section('title', 'Menu - Cafe QR System')

@section('content')
<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fade-in-up {
        animation: fadeInUp 0.5s ease-out forwards;
    }
    
    .menu-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }
    
    .menu-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
    }
    
    /* Sold Out Overlay */
    .sold-out-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10;
        border-radius: 1rem;
    }
    
    .sold-out-stamp {
        transform: rotate(-15deg);
        background: rgba(220, 38, 38, 0.9);
        color: white;
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: bold;
        font-size: 1.2rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        border: 2px solid white;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        backdrop-filter: blur(4px);
    }
    
    /* Badge Sold Out di pojok */
    .sold-out-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        background: #dc2626;
        color: white;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: bold;
        text-transform: uppercase;
        z-index: 15;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }
    
    /* Menu tidak tersedia - efek redup */
    .menu-card.disabled-menu {
        opacity: 0.7;
        filter: grayscale(0.1);
    }
    
    .menu-card.disabled-menu:hover {
        transform: translateY(0);
    }
    
    /* Disabled button */
    .btn-disabled {
        background: #9ca3af !important;
        cursor: not-allowed !important;
        opacity: 0.6;
    }
    
    .btn-disabled:hover {
        transform: none !important;
        box-shadow: none !important;
    }
    
    .cart-sidebar {
        transition: all 0.3s ease;
    }
    
    .category-btn {
        transition: all 0.2s ease;
    }
    
    .category-btn.active {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }
    
    .quantity-btn {
        transition: all 0.2s ease;
    }
    
    .quantity-btn:hover {
        transform: scale(1.05);
    }
    
    .price-tag {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
    }
    
    /* Loading skeleton */
    .skeleton {
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: loading 1.5s infinite;
    }
    
    @keyframes loading {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }
</style>

<div x-data="menuApp()" x-init="init()" class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
    
    <!-- Sticky Header -->
    <div class="sticky top-0 z-20 bg-white/80 backdrop-blur-md shadow-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center shadow-lg">
                        <i class="fas fa-utensils text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">
                            Our Menu
                        </h1>
                        <div class="flex items-center mt-0.5">
                            <i class="fas fa-chair text-gray-400 text-xs mr-1"></i>
                            <p class="text-xs text-gray-500" x-text="'Table ' + tableNumber"></p>
                        </div>
                    </div>
                </div>
                
                <!-- Cart Button with Badge -->
                <div class="relative">
                    <button @click="showCart = !showCart" 
                            class="group relative bg-gradient-to-r from-blue-500 to-blue-600 text-white px-4 py-2.5 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 flex items-center gap-2">
                        <i class="fas fa-shopping-cart text-lg group-hover:scale-110 transition-transform"></i>
                        <span class="font-bold" x-text="cartTotalItems"></span>
                        <span class="hidden sm:inline">Items</span>
                        
                        <!-- Pulse animation when cart not empty -->
                        <div x-show="cartTotalItems > 0" 
                             class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full animate-ping"></div>
                        <div x-show="cartTotalItems > 0" 
                             class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full"></div>
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Cart Sidebar (Slide-in) -->
    <div x-show="showCart" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-x-full"
         x-transition:enter-end="opacity-100 translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-x-0"
         x-transition:leave-end="opacity-0 translate-x-full"
         class="fixed inset-y-0 right-0 w-full sm:w-96 bg-white shadow-2xl z-30 flex flex-col"
         @click.away="showCart = false">
        
        <!-- Cart Header -->
        <div class="p-5 bg-gradient-to-r from-blue-500 to-blue-600 text-white">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-xl font-bold">Your Order</h3>
                    <p class="text-blue-100 text-sm mt-1" x-text="'Table ' + tableNumber"></p>
                </div>
                <button @click="showCart = false" class="text-white hover:text-blue-100 transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        
        <!-- Cart Items -->
        <div class="flex-1 overflow-y-auto p-5 space-y-4">
            <template x-for="(item, index) in cart" :key="index">
                <div class="bg-gray-50 rounded-xl p-4 hover:shadow-md transition">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800" x-text="item.name"></p>
                            <p class="text-sm text-blue-600 font-medium mt-1">
                                Rp <span x-text="formatRupiah(Number(item.price))"></span>
                            </p>
                            <div class="flex items-center gap-3 mt-3">
                                <button @click="updateQuantity(index, item.qty - 1)" 
                                        class="quantity-btn w-8 h-8 rounded-full bg-gray-200 hover:bg-gray-300 text-gray-700 flex items-center justify-center transition">
                                    <i class="fas fa-minus text-xs"></i>
                                </button>
                                <span class="font-semibold text-gray-700 w-6 text-center" x-text="item.qty"></span>
                                <button @click="updateQuantity(index, item.qty + 1)" 
                                        class="quantity-btn w-8 h-8 rounded-full bg-gray-200 hover:bg-gray-300 text-gray-700 flex items-center justify-center transition">
                                    <i class="fas fa-plus text-xs"></i>
                                </button>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-blue-600 text-lg">
                                Rp <span x-text="formatRupiah(Number(item.subtotal))"></span>
                            </p>
                            <button @click="removeFromCart(index)" 
                                    class="text-red-500 text-sm mt-2 hover:text-red-700 transition flex items-center gap-1">
                                <i class="fas fa-trash-alt text-xs"></i>
                                <span>Remove</span>
                            </button>
                        </div>
                    </div>
                </div>
            </template>
            
            <div x-show="cart.length === 0" class="text-center py-12">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shopping-cart text-gray-400 text-3xl"></i>
                </div>
                <p class="text-gray-500 font-medium">Your cart is empty</p>
                <p class="text-sm text-gray-400 mt-1">Add items from the menu below</p>
            </div>
        </div>
        
        <!-- Cart Footer -->
        <div class="p-5 border-t bg-gray-50">
            <div class="flex justify-between items-center mb-4">
                <span class="text-gray-600 font-semibold">Total Amount</span>
                <span class="text-2xl font-bold text-blue-600">
                    Rp <span x-text="formatRupiah(Number(cartTotal))"></span>
                </span>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <button @click="checkout('cash')" :disabled="cart.length === 0" 
                        class="py-3 rounded-xl font-semibold transition-all duration-300 bg-green-500 hover:bg-green-600 text-white disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                    <i class="fas fa-money-bill-wave"></i>
                    Cash
                </button>
                <button @click="checkout('online')" :disabled="cart.length === 0" 
                        class="py-3 rounded-xl font-semibold transition-all duration-300 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                    <i class="fas fa-credit-card"></i>
                    Online
                </button>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Categories Filter -->
        <div class="mb-10">
            <div class="flex overflow-x-auto gap-3 pb-3 scrollbar-hide">
                <template x-for="category in categories" :key="category">
                    <button @click="activeCategory = category" 
                            :class="activeCategory === category ? 'active category-btn' : 'bg-white text-gray-700 hover:bg-gray-100'"
                            class="category-btn px-5 py-2.5 rounded-full shadow-sm whitespace-nowrap transition-all duration-200 font-medium">
                        <span x-text="category"></span>
                    </button>
                </template>
            </div>
        </div>
        
        <!-- Menu Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <template x-for="(menu, idx) in menus" :key="menu.id">
                <div x-show="activeCategory === menu.category.name" 
                     class="menu-card bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 animate-fade-in-up"
                     :class="{'disabled-menu': !menu.is_available}"
                     :style="`animation-delay: ${idx * 0.05}s`">
                    
                    <!-- Sold Out Overlay -->
                    <div x-show="!menu.is_available" class="sold-out-overlay">
                        <div class="sold-out-stamp">
                            <i class="fas fa-ban mr-2"></i>
                            SOLD OUT
                        </div>
                    </div>
                    
                    <!-- Sold Out Badge -->
                    <div x-show="!menu.is_available" class="sold-out-badge">
                        <i class="fas fa-ban mr-1"></i> Habis
                    </div>
                    
                    <!-- Image Container -->
                    <div class="relative h-52 bg-gradient-to-br from-gray-100 to-gray-200 overflow-hidden">
                        <img :src="getImageUrl(menu.image)" :alt="menu.name" 
                             class="w-full h-full object-cover transition-transform duration-500">
                        
                        <!-- Price Badge -->
                        <div class="absolute top-3 right-3 price-tag px-3 py-1.5 rounded-full shadow-lg">
                            <span class="text-white font-bold text-sm">
                                Rp <span x-text="formatRupiah(Number(menu.price))"></span>
                            </span>
                        </div>
                        
                        <!-- Overlay Gradient -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-4">
                        <h3 class="font-bold text-lg text-gray-800 mb-1 line-clamp-1" x-text="menu.name"></h3>
                        <p class="text-gray-500 text-sm mb-3 line-clamp-2" 
                           x-text="menu.description || 'Delicious menu item ready to serve'"></p>
                        
                        <!-- Status Indicator -->
                        <div x-show="!menu.is_available" class="mb-3">
                            <span class="inline-flex items-center gap-1 text-xs text-red-500 bg-red-50 px-2 py-1 rounded-full">
                                <i class="fas fa-ban text-xs"></i>
                                <span>Tidak Tersedia</span>
                            </span>
                        </div>
                        
                        <!-- Action Button - Disabled if sold out -->
                        <button x-show="menu.is_available"
                                @click="addToCart(menu)" 
                                class="w-full mt-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white py-2.5 rounded-xl font-medium hover:shadow-lg transition-all duration-300 flex items-center justify-center gap-2">
                            <i class="fas fa-plus-circle"></i>
                            <span>Add to Cart</span>
                        </button>
                        
                        <button x-show="!menu.is_available"
                                disabled
                                class="w-full mt-2 bg-gray-400 text-white py-2.5 rounded-xl font-medium cursor-not-allowed flex items-center justify-center gap-2">
                            <i class="fas fa-ban"></i>
                            <span>Sold Out</span>
                        </button>
                    </div>
                </div>
            </template>
        </div>
        
        <!-- Loading Skeleton -->
        <div x-show="menus.length === 0 && !loadingError" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <template x-for="i in 8" :key="i">
                <div class="bg-white rounded-2xl overflow-hidden shadow-md">
                    <div class="h-52 skeleton"></div>
                    <div class="p-4">
                        <div class="h-5 skeleton rounded w-3/4 mb-2"></div>
                        <div class="h-4 skeleton rounded w-full mb-1"></div>
                        <div class="h-4 skeleton rounded w-2/3 mb-3"></div>
                        <div class="h-10 skeleton rounded w-full"></div>
                    </div>
                </div>
            </template>
        </div>
        
        <!-- Empty State -->
        <div x-show="menus.length === 0 && !loading" class="text-center py-16">
            <div class="w-32 h-32 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-utensils text-gray-400 text-5xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No Menu Available</h3>
            <p class="text-gray-500">Please check back later or contact the staff</p>
        </div>
        
        <!-- Error State -->
        <div x-show="loadingError" class="text-center py-16">
            <div class="w-32 h-32 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-exclamation-triangle text-red-500 text-5xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">Failed to Load Menu</h3>
            <p class="text-gray-500 mb-4">There was a problem loading the menu. Please try again.</p>
            <button @click="loadMenus()" class="px-6 py-2 bg-blue-500 text-white rounded-xl hover:bg-blue-600 transition">
                <i class="fas fa-sync-alt mr-2"></i>Retry
            </button>
        </div>
    </div>
</div>

<script>
function menuApp() {
    return {
        tableToken: '{{ $tableToken ?? '' }}',
        tableNumber: 'Loading...',
        categories: [],
        menus: [],
        activeCategory: '',
        cart: [],
        showCart: false,
        loading: true,
        loadingError: false,
        
        formatRupiah(amount) {
            if (amount === null || amount === undefined || isNaN(amount)) return '0';
            const numAmount = Number(amount);
            if (isNaN(numAmount)) return '0';
            return new Intl.NumberFormat('id-ID', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(Math.round(numAmount));
        },
        
        getImageUrl(imagePath) {
            if (!imagePath) return '/images/default-menu.jpg';
            if (imagePath.startsWith('http')) return imagePath;
            if (imagePath.startsWith('/storage/')) return imagePath;
            if (imagePath.startsWith('storage/')) return '/' + imagePath;
            if (imagePath.startsWith('menus/')) return '/storage/' + imagePath;
            return '/storage/' + imagePath;
        },
        
        async init() {
            await this.loadTableInfo();
            await this.loadMenus();
            
            const savedCart = localStorage.getItem('cart');
            if (savedCart) {
                try {
                    const parsedCart = JSON.parse(savedCart);
                    this.cart = parsedCart.map(item => ({
                        ...item,
                        price: Number(item.price),
                        subtotal: Number(item.subtotal),
                        qty: Number(item.qty)
                    }));
                } catch(e) {
                    this.cart = [];
                }
            }
        },
        
        async loadTableInfo() {
            try {
                const response = await fetch(`/api/v1/table-info?token=${this.tableToken}`);
                const result = await response.json();
                if (result.success && result.data) {
                    this.tableNumber = result.data.table_number;
                }
            } catch (error) {
                console.error('Failed to load table info:', error);
                this.tableNumber = 'Unknown';
            }
        },
        
        async loadMenus() {
            this.loading = true;
            this.loadingError = false;
            
            try {
                const response = await fetch(`/api/v1/menus?table=${this.tableToken}`);
                const result = await response.json();
                
                if (result.success) {
                    this.categories = Object.keys(result.data);
                    this.activeCategory = this.categories[0] || '';
                    
                    const allMenus = [];
                    Object.values(result.data).forEach(menus => {
                        menus.forEach(menu => {
                            menu.price = Number(menu.price);
                            menu.is_available = menu.is_available !== undefined ? menu.is_available : true;
                            allMenus.push(menu);
                        });
                    });
                    this.menus = allMenus;
                } else {
                    this.loadingError = true;
                }
            } catch (error) {
                console.error('Failed to load menus:', error);
                this.loadingError = true;
            } finally {
                this.loading = false;
            }
        },
        
        addToCart(menu) {
            // Check if menu is available
            if (!menu.is_available) {
                alert('Sorry, this item is currently sold out!');
                return;
            }
            
            const existingItem = this.cart.find(item => item.id === menu.id);
            const menuPrice = Number(menu.price);
            
            if (existingItem) {
                existingItem.qty = Number(existingItem.qty) + 1;
                existingItem.subtotal = menuPrice * existingItem.qty;
            } else {
                this.cart.push({
                    id: menu.id,
                    name: menu.name,
                    price: menuPrice,
                    qty: 1,
                    subtotal: menuPrice
                });
            }
            
            this.saveCart();
            this.showCart = true;
            
            // Show floating notification
            this.showNotification(menu.name);
        },
        
        showNotification(menuName) {
            const notification = document.createElement('div');
            notification.className = 'fixed bottom-6 right-6 bg-green-500 text-white px-5 py-3 rounded-xl shadow-2xl z-50 flex items-center gap-3 animate-fade-in-up';
            notification.innerHTML = `<i class="fas fa-check-circle text-xl"></i><span>${menuName} added to cart!</span>`;
            document.body.appendChild(notification);
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateY(20px)';
                setTimeout(() => notification.remove(), 300);
            }, 2500);
        },
        
        updateQuantity(index, newQty) {
            if (newQty < 1) {
                this.removeFromCart(index);
                return;
            }
            const item = this.cart[index];
            item.qty = Number(newQty);
            item.subtotal = Number(item.price) * item.qty;
            this.saveCart();
        },
        
        removeFromCart(index) {
            this.cart.splice(index, 1);
            this.saveCart();
        },
        
        saveCart() {
            localStorage.setItem('cart', JSON.stringify(this.cart));
        },
        
        async checkout(paymentMethod) {
            if (this.cart.length === 0) {
                alert('Your cart is empty');
                return;
            }
            
            const orderData = {
                items: this.cart.map(item => ({
                    menu_id: item.id,
                    qty: Number(item.qty)
                })),
                payment_method: paymentMethod,
                table_token: this.tableToken
            };
            
            try {
                const response = await fetch('/api/v1/orders', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(orderData)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    this.cart = [];
                    this.saveCart();
                    this.showCart = false;
                    
                    if (result.data.snap_token) {
                        if (typeof window.payWithSnap === 'function') {
                            window.payWithSnap(result.data.snap_token, result.data.order_code);
                        } else {
                            window.location.href = `/order-status/${result.data.order_code}`;
                        }
                    } else {
                        window.location.href = `/order-status/${result.data.order_code}`;
                    }
                } else {
                    alert('Failed to create order: ' + result.message);
                }
            } catch (error) {
                console.error('Checkout error:', error);
                alert('Failed to create order. Please try again.');
            }
        },
        
        get cartTotalItems() {
            return this.cart.reduce((total, item) => total + Number(item.qty), 0);
        },
        
        get cartTotal() {
            const total = this.cart.reduce((total, item) => total + Number(item.subtotal), 0);
            return isNaN(total) ? 0 : total;
        }
    }
}
</script>

<!-- Midtrans Snap Script -->
@if(config('midtrans.client_key'))
<script type="text/javascript" 
        src="https://app.sandbox.midtrans.com/snap/snap.js" 
        data-client-key="{{ config('midtrans.client_key') }}">
</script>
@endif

<script>
window.payWithSnap = function(snapToken, orderCode) {
    if (typeof window.snap === 'undefined') {
        alert('Payment system loading. Please wait a moment and try again.');
        setTimeout(function() {
            if (typeof window.snap !== 'undefined') {
                window.snap.pay(snapToken, {
                    onSuccess: function(result) {
                        window.location.href = `/order-status/${orderCode}`;
                    },
                    onPending: function(result) {
                        window.location.href = `/order-status/${orderCode}`;
                    },
                    onError: function(result) {
                        alert('Payment failed: ' + (result.status_message || 'Unknown error'));
                    }
                });
            } else {
                alert('Payment system failed to load. Please refresh the page.');
            }
        }, 2000);
        return;
    }
    
    window.snap.pay(snapToken, {
        onSuccess: function(result) {
            window.location.href = `/order-status/${orderCode}`;
        },
        onPending: function(result) {
            window.location.href = `/order-status/${orderCode}`;
        },
        onError: function(result) {
            alert('Payment failed: ' + (result.status_message || 'Unknown error'));
        }
    });
};
</script>

<style>
/* Hide scrollbar for categories */
.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}

/* Line clamp */
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection