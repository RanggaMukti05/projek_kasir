<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [CustomerController::class, 'dashboard']);
// Menu Routes
Route::get('/menu/create', [MenuController::class, 'create'])->name('menu.create');
Route::post('/menu', [MenuController::class, 'store'])->name('menu.store');

// Customer Routes
Route::get('/customer/dashboard', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
Route::get('/customer/cart', [CustomerController::class, 'cart'])->name('customer.cart');

// Order Routes
Route::post('/order/checkout', [OrderController::class, 'checkout'])->name('order.checkout');
Route::get('/order/payment/{snap_token}/{no_transaksi}', [OrderController::class, 'payment'])->name('order.payment');
Route::post('/order/callback', [OrderController::class, 'callback'])->name('order.callback');
Route::get('/order/status/{no_transaksi}', [OrderController::class, 'status'])->name('order.status');

// TEST ROUTE - Hapus di production!
Route::get('/test-midtrans', function() {
    try {
        \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
        \Midtrans\Config::$isProduction = false;
        
        $params = [
            'transaction_details' => [
                'order_id' => 'TEST-' . time(),
                'gross_amount' => 10000,
            ],
            'customer_details' => [
                'first_name' => 'Test User',
                'email' => 'test@example.com',
            ],
        ];
        
        $snapToken = \Midtrans\Snap::getSnapToken($params);
        
        return response()->json([
            'success' => true,
            'message' => 'Midtrans configuration is working!',
            'snap_token' => $snapToken,
            'server_key' => config('services.midtrans.server_key'),
            'client_key' => config('services.midtrans.client_key')
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
});

Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::post('/admin/pesanan/selesaikan/{id}', [AdminController::class, 'selesaikan'])->name('admin.selesaikan');