<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderTrackingController;

Route::get('/', [ShopController::class, 'index'])->name('home');
Route::get('/glasses/{product}', [ShopController::class, 'show'])->name('product.show');

Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/order/{code}/confirmation', [CheckoutController::class, 'confirmation'])->name('order.confirmation');

Route::get('/track', [OrderTrackingController::class, 'index'])->name('tracking.index');
Route::post('/track', [OrderTrackingController::class, 'track'])->name('tracking.track');
