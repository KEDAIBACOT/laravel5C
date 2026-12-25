<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('products', ProductController::class);
Route::resource('categories', CategoryController::class)->except('show');
Route::resource('offers', OfferController::class)->only('index', 'show');
Route::post('/products/{product}/offers', [OfferController::class, 'store'])->name('offers.store');
Route::post('/offers/{offer}/counter', [OfferController::class, 'counter'])->name('offers.counter');
Route::patch('/offers/{offer}/accept', [OfferController::class, 'accept'])->name('offers.accept');
Route::patch('/offers/{offer}/reject', [OfferController::class, 'reject'])->name('offers.reject');
Route::patch('/offers/{offer}/cancel', [OfferController::class, 'cancel'])->name('offers.cancel');

Route::resource('transactions', TransactionController::class)->only('index', 'show');
Route::patch('/transactions/{transaction}/pay', [TransactionController::class, 'pay'])->name('transactions.pay');
Route::patch('/transactions/{transaction}/fail', [TransactionController::class, 'fail'])->name('transactions.fail');
Route::patch('/transactions/{transaction}/refund', [TransactionController::class, 'refund'])->name('transactions.refund');

Route::resource('reviews', ReviewController::class)->only('index');
