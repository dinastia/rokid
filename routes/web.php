<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\PreOrderController;

// Health check — usado pelo ALB e readiness probe do Kubernetes
Route::get('/healthz', fn () => response('ok', 200)->header('Content-Type', 'text/plain'));

Route::get('/', [ShopController::class, 'index'])->name('home');

Route::get('/pre-venda', [PreOrderController::class, 'show'])->name('preorder.show');
Route::post('/pre-venda', [PreOrderController::class, 'store'])->name('preorder.store');
Route::get('/pre-venda/confirmacao/{token}', [PreOrderController::class, 'success'])->name('preorder.success');
Route::get('/glasses/{product}', [ShopController::class, 'show'])->name('product.show');

Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/order/{code}/confirmation', [CheckoutController::class, 'confirmation'])->name('order.confirmation');

Route::get('/track', [OrderTrackingController::class, 'index'])->name('tracking.index');
Route::post('/track', [OrderTrackingController::class, 'track'])->name('tracking.track');
