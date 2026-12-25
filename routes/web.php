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

Route::resource('products', ProductController::class)->only('index', 'show');
Route::resource('categories', CategoryController::class)->only('index');
Route::resource('offers', OfferController::class)->only('index', 'show');
Route::resource('transactions', TransactionController::class)->only('index', 'show');
Route::resource('reviews', ReviewController::class)->only('index');
