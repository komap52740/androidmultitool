<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/catalog', [ProductController::class, 'index'])->name('products.index');
Route::get('/catalog/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/catalog/{product:slug}/buy', [OrderController::class, 'create'])->name('orders.create');
Route::post('/catalog/{product:slug}/buy', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{order:public_id}', [OrderController::class, 'show'])->name('orders.show');
Route::post('/orders/{order:public_id}/receipt', [OrderController::class, 'uploadReceipt'])->name('orders.upload-receipt');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
