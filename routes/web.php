<?php

use App\Http\Controllers\CanteenOwnerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// Beranda & Keranjang
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/order-type', [HomeController::class, 'setOrderType'])->name('order-type.set');
Route::post('/cart/add', [HomeController::class, 'addToCart'])->name('cart.add');
Route::patch('/cart/{menuId}', [HomeController::class, 'updateCartQty'])->name('cart.update');
Route::delete('/cart/clear', [HomeController::class, 'clearCart'])->name('cart.clear');

// Login Mahasiswa, Checkout & Order History
Route::get('/student/login', [OrderController::class, 'studentLoginForm'])->name('student.login');
Route::post('/student/login', [OrderController::class, 'studentLogin'])->name('student.login.submit');
Route::post('/student/logout', [OrderController::class, 'studentLogout'])->name('student.logout');

Route::get('/checkout', [OrderController::class, 'checkoutForm'])->name('checkout.index');
Route::post('/checkout', [OrderController::class, 'placeOrder'])->name('checkout.place');
Route::get('/orders', [OrderController::class, 'orderHistory'])->name('orders.history');

// Login & Dashboard Khusus Pemilik Kantin
Route::get('/owner/login', [CanteenOwnerController::class, 'loginForm'])->name('owner.login');
Route::post('/owner/login', [CanteenOwnerController::class, 'login'])->name('owner.login.submit');
Route::post('/owner/logout', [CanteenOwnerController::class, 'logout'])->name('owner.logout');
Route::get('/owner/dashboard', [CanteenOwnerController::class, 'dashboard'])->name('owner.dashboard');
Route::patch('/owner/menus/{menuId}/price', [CanteenOwnerController::class, 'updatePrice'])->name('owner.menus.price');
Route::patch('/owner/orders/{orderId}/status', [CanteenOwnerController::class, 'updateOrderStatus'])->name('owner.orders.status');