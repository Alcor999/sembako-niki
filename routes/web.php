<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductReviewController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\RestockController;
use App\Http\Controllers\StokBarangController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Public Routes
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Cart Routes (requires authentication)
Route::middleware('auth')->group(function () {
    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/update/{product}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/cash-receipt/{transaction}', [CheckoutController::class, 'cashReceipt'])->name('checkout.cash-receipt');

    // Transactions
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::post('/transactions/{transaction}/mark-as-paid', [TransactionController::class, 'markAsPaid'])->name('transactions.mark-as-paid');
});

// Admin Routes
Route::middleware(['auth', 'check.admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/prediksi-stok', [AdminController::class, 'prediksiStok'])->name('prediksi-stok');

    // Smart Restock Recommendations
    Route::get('/smart-restock', [RestockController::class, 'index'])->name('smart-restock');
    Route::post('/smart-restock/generate-po', [RestockController::class, 'generatePO'])->name('smart-restock.generate-po');
    Route::post('/smart-restock/quick/{product}', [RestockController::class, 'quickRestock'])->name('smart-restock.quick');

    Route::get('/expired-stock', [AdminController::class, 'expiredStock'])->name('expired-stock');

    // Products Management
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::get('/products/{product}/edit', [AdminController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{product}', [AdminController::class, 'destroyProduct'])->name('products.destroy');

    // Transactions Management
    Route::get('/transactions', [AdminController::class, 'transactions'])->name('transactions');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');

    // Users Management
    Route::get('/users', [AdminController::class, 'users'])->name('users');

    // Reports
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');

    // Suppliers Management
    Route::resource('suppliers', SupplierController::class);
    Route::post('/suppliers/{supplier}/add-product', [SupplierController::class, 'addProduct'])->name('suppliers.add-product');
    Route::delete('/suppliers/{supplier}/remove-product/{product}', [SupplierController::class, 'removeProduct'])->name('suppliers.remove-product');
    Route::put('/suppliers/{supplier}/products/{product}/update-hpp', [SupplierController::class, 'updateProductHpp'])->name('suppliers.update-hpp');

    // Purchase Orders Management
    Route::resource('purchases', PurchaseController::class);
    Route::post('/purchases/{purchase}/add-item', [PurchaseController::class, 'addItem'])->name('purchases.add-item');
    Route::delete('/purchases/{purchase}/items/{item}', [PurchaseController::class, 'removeItem'])->name('purchases.remove-item');
    Route::put('/purchases/items/{item}/update-hpp', [PurchaseController::class, 'updateHpp'])->name('purchases.update-hpp');
    Route::put('/purchases/{purchase}/update-status', [PurchaseController::class, 'updateStatus'])->name('purchases.update-status');

    // Profit Report
    Route::get('/profit-report', [AdminController::class, 'profitReport'])->name('profit-report');

    // Update Transaction Status
    Route::put('/transactions/{transaction}/status', [TransactionController::class, 'updateStatus'])->name('transactions.updateStatus');
});

// Kasir Routes
Route::middleware(['auth', 'check.kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/dashboard', [KasirController::class, 'dashboard'])->name('dashboard');
    Route::get('/offline-transaction', [KasirController::class, 'offlineTransaction'])->name('offline-transaction');
    Route::post('/offline-transaction', [KasirController::class, 'storeOfflineTransaction'])->name('offline-transaction.store');
    Route::get('/transactions', [KasirController::class, 'transactions'])->name('transactions');
    Route::get('/cash-orders', [KasirController::class, 'cashOrders'])->name('cash-orders');
    Route::post('/confirm-cash/{transaction}', [KasirController::class, 'confirmCashPayment'])->name('confirm-cash');
});

// Stok Management (Admin & Kasir)
Route::middleware(['auth'])->group(function () {
    Route::get('/stok-barang', [StokBarangController::class, 'index'])->name('stok-barang.index');
    Route::get('/stok-barang/create', [StokBarangController::class, 'create'])->name('stok-barang.create');
    Route::post('/stok-barang', [StokBarangController::class, 'store'])->name('stok-barang.store');
});

// Reviews
Route::middleware(['auth'])->group(function () {
    Route::post('/reviews', [ProductReviewController::class, 'store'])->name('reviews.store');
    Route::post('/reviews/{review}/reply', [ProductReviewController::class, 'reply'])->name('reviews.reply');
});

// Midtrans Callback (Public - No CSRF)
Route::post('/api/payment/midtrans/callback', [CheckoutController::class, 'callback'])->name('midtrans.callback');
Route::post('/checkout/callback', [CheckoutController::class, 'callback'])->name('checkout.callback'); // Alternative endpoint
