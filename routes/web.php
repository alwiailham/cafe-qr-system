<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;

// Customer Pages (No auth required)
Route::get('/', function () {
    return view('customer.home');
})->name('home');

Route::get('/menu', function () {
    $tableToken = request()->query('table');
    if (!$tableToken) {
        return redirect()->route('home');
    }
    return view('customer.menu', compact('tableToken'));
})->name('customer.menu');

Route::get('/order-status/{orderCode}', function ($orderCode) {
    return view('customer.order-status', compact('orderCode'));
})->name('customer.order-status');

// Dashboard Route - Redirect based on role
Route::get('/dashboard', function () {
    $user = Auth::user();
    
    if (!$user) {
        return redirect()->route('login');
    }
    
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'kasir') {
        return redirect()->route('kasir.dashboard');
    }
    
    return redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

// Admin Routes (Only admin can access)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Resource routes
    Route::resource('menus', App\Http\Controllers\Admin\MenuController::class);
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('tables', App\Http\Controllers\Admin\TableController::class);
    Route::patch('menus/{menu}/toggle-status', [App\Http\Controllers\Admin\MenuController::class, 'toggleStatus'])->name('menus.toggle-status');
    Route::get('menus/stats', [App\Http\Controllers\Admin\MenuController::class, 'getStats'])->name('menus.stats');


    // Custom routes for tables (QR Code)
    Route::get('tables/{table}/qr', [App\Http\Controllers\Admin\TableController::class, 'showQR'])->name('tables.qr');
    Route::get('tables/{table}/qr/download', [App\Http\Controllers\Admin\TableController::class, 'downloadQR'])->name('tables.qr.download');
    
    // Order routes
    Route::get('orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
    
    // Report routes
    Route::get('reports/daily', [App\Http\Controllers\Admin\ReportController::class, 'daily'])->name('reports.daily');
    Route::get('reports/export', [App\Http\Controllers\Admin\ReportController::class, 'export'])->name('reports.export');
});

// Kasir Routes (Only kasir can access)
// Kasir Routes
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    // Dashboard
    Route::get('/', [App\Http\Controllers\Kasir\DashboardController::class, 'index'])->name('dashboard');
    
    // Orders
    Route::get('orders', [App\Http\Controllers\Kasir\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [App\Http\Controllers\Kasir\OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/confirm-payment', [App\Http\Controllers\Kasir\OrderController::class, 'confirmPayment'])->name('orders.confirm-payment');
    Route::patch('orders/{order}/complete', [App\Http\Controllers\Kasir\OrderController::class, 'complete'])->name('orders.complete');
    Route::post('orders/{order}/print', [App\Http\Controllers\Kasir\OrderController::class, 'print'])->name('orders.print');
    Route::post('orders/{order}/reprint', [App\Http\Controllers\Kasir\OrderController::class, 'reprint'])->name('orders.reprint');
    Route::post('orders/{order}/cancel', [App\Http\Controllers\Kasir\OrderController::class, 'cancel'])->name('orders.cancel');
    
    // Reports
    Route::get('reports', [App\Http\Controllers\Kasir\ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export', [App\Http\Controllers\Kasir\ReportController::class, 'export'])->name('reports.export');
});


// Profile Routes (from Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Test routes
Route::get('/test-midtrans-api', function() {
    $serverKey = config('midtrans.server_key');
    $apiUrl = config('midtrans.snap_url');
    
    try {
        $response = Illuminate\Support\Facades\Http::withBasicAuth($serverKey, '')
            ->withHeaders(['Accept' => 'application/json'])
            ->get('https://api.sandbox.midtrans.com/v2/status');
        
        return response()->json([
            'api_url' => $apiUrl,
            'api_response_status' => $response->status(),
            'api_response_body' => $response->json(),
            'message' => $response->status() === 401 ? 'Authentication works but needs valid order_id' : 'Check response'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'api_url' => $apiUrl
        ], 500);
    }
});

require __DIR__ . '/auth.php';