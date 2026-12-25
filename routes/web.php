<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\PayoutController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WishlistController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/barang/{product}', [CatalogController::class, 'show'])->name('catalog.show');
Route::get('/penjual/{user}', [CatalogController::class, 'seller'])->name('catalog.seller');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}/open', [NotificationController::class, 'open'])->name('notifications.open');
    Route::patch('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');

    Route::resource('products', ProductController::class);

    // Tamu diarahkan ke login dulu, lalu kembali ke halaman barang.
    Route::get('/barang/{product}/tawar', fn (Product $product) => redirect()->to(route('catalog.show', $product).'#tawar'))->name('catalog.offer');

    Route::resource('offers', OfferController::class)->only('index', 'show');
    Route::post('/products/{product}/offers', [OfferController::class, 'store'])->name('offers.store');
    Route::post('/offers/{offer}/counter', [OfferController::class, 'counter'])->name('offers.counter');
    Route::patch('/offers/{offer}/accept', [OfferController::class, 'accept'])->name('offers.accept');
    Route::patch('/offers/{offer}/reject', [OfferController::class, 'reject'])->name('offers.reject');
    Route::patch('/offers/{offer}/cancel', [OfferController::class, 'cancel'])->name('offers.cancel');

    Route::resource('transactions', TransactionController::class)->only('index', 'show');
    Route::post('/transactions/{transaction}/proof', [TransactionController::class, 'uploadProof'])->name('transactions.proof.store');
    Route::get('/transactions/{transaction}/proof', [TransactionController::class, 'proof'])->name('transactions.proof.show');
    Route::patch('/transactions/{transaction}/approve', [TransactionController::class, 'approve'])->name('transactions.approve');
    Route::patch('/transactions/{transaction}/reject-proof', [TransactionController::class, 'rejectProof'])->name('transactions.proof.reject');
    Route::patch('/transactions/{transaction}/ship', [TransactionController::class, 'ship'])->name('transactions.ship');
    Route::patch('/transactions/{transaction}/receive', [TransactionController::class, 'receive'])->name('transactions.receive');
    Route::patch('/transactions/{transaction}/fail', [TransactionController::class, 'fail'])->name('transactions.fail');
    Route::patch('/transactions/{transaction}/refund', [TransactionController::class, 'refund'])->name('transactions.refund');
    Route::get('/transactions/{transaction}/invoice', [ReportController::class, 'invoice'])->name('reports.invoice');

    Route::resource('reviews', ReviewController::class)->only('index');
    Route::post('/transactions/{transaction}/review', [ReviewController::class, 'store'])->name('reviews.store');

    Route::post('/products/{product}/report', [ProductReportController::class, 'store'])->middleware('throttle:10,1')->name('product-reports.store');

    Route::middleware('role:customer')->group(function () {
        Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
        Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    });

    Route::middleware('role:owner,customer')->group(function () {
        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{product}/{user}', [MessageController::class, 'show'])->name('messages.show');
        Route::post('/messages/{product}/{user}', [MessageController::class, 'store'])->middleware('throttle:30,1')->name('messages.store');
    });

    Route::middleware('role:admin,owner')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/transactions', [ReportController::class, 'transactions'])->name('reports.transactions');
        Route::get('/reports/transactions.csv', [ReportController::class, 'transactionsCsv'])->name('reports.transactions.csv');
        Route::get('/payouts', [PayoutController::class, 'index'])->name('payouts.index');
        Route::get('/payouts/export', [PayoutController::class, 'export'])->name('payouts.export');
        Route::get('/reports/products', [ReportController::class, 'products'])->name('reports.products');
    });

    Route::middleware('role:owner')->group(function () {
        Route::put('/payouts/account', [PayoutController::class, 'account'])->name('payouts.account');
        Route::post('/payouts', [PayoutController::class, 'store'])->name('payouts.store');
    });

    Route::middleware('role:admin')->group(function () {
        Route::patch('/payouts/{payout}/transfer', [PayoutController::class, 'transfer'])->name('payouts.transfer');
        Route::patch('/payouts/{payout}/decline', [PayoutController::class, 'decline'])->name('payouts.decline');
        Route::resource('categories', CategoryController::class)->except('show');
        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
        Route::get('/product-reports', [ProductReportController::class, 'index'])->name('product-reports.index');
        Route::patch('/product-reports/{report}/uphold', [ProductReportController::class, 'uphold'])->name('product-reports.uphold');
        Route::patch('/product-reports/{report}/dismiss', [ProductReportController::class, 'dismiss'])->name('product-reports.dismiss');
        Route::patch('/products/{product}/restore', [ProductReportController::class, 'restore'])->name('products.restore');
        Route::resource('users', UserController::class)->except('show');
    });
});
