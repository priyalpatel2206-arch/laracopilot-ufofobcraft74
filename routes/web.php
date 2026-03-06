<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CanteenController;
use App\Http\Controllers\OffersController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminMenuController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminCanteenController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/order-food', [MenuController::class, 'orderFood'])->name('order.food');
Route::get('/canteens', [CanteenController::class, 'index'])->name('canteens.index');
Route::get('/canteens/{slug}', [CanteenController::class, 'show'])->name('canteens.show');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/cuisine/{cuisine}', [MenuController::class, 'byCuisine'])->name('menu.cuisine');
Route::get('/menu/search', [MenuController::class, 'search'])->name('menu.search');
Route::get('/offers', [OffersController::class, 'index'])->name('offers.index');
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/apply-coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon');

// Checkout Routes
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');

// Admin Auth
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin Dashboard
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

// Admin Menu Items
Route::get('/admin/menu', [AdminMenuController::class, 'index'])->name('admin.menu.index');
Route::get('/admin/menu/create', [AdminMenuController::class, 'create'])->name('admin.menu.create');
Route::post('/admin/menu', [AdminMenuController::class, 'store'])->name('admin.menu.store');
Route::get('/admin/menu/{id}/edit', [AdminMenuController::class, 'edit'])->name('admin.menu.edit');
Route::put('/admin/menu/{id}', [AdminMenuController::class, 'update'])->name('admin.menu.update');
Route::delete('/admin/menu/{id}', [AdminMenuController::class, 'destroy'])->name('admin.menu.destroy');

// Admin Orders
Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
Route::get('/admin/orders/{id}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
Route::put('/admin/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.status');

// Admin Canteens
Route::get('/admin/canteens', [AdminCanteenController::class, 'index'])->name('admin.canteens.index');
Route::get('/admin/canteens/create', [AdminCanteenController::class, 'create'])->name('admin.canteens.create');
Route::post('/admin/canteens', [AdminCanteenController::class, 'store'])->name('admin.canteens.store');
Route::get('/admin/canteens/{id}/edit', [AdminCanteenController::class, 'edit'])->name('admin.canteens.edit');
Route::put('/admin/canteens/{id}', [AdminCanteenController::class, 'update'])->name('admin.canteens.update');
Route::delete('/admin/canteens/{id}', [AdminCanteenController::class, 'destroy'])->name('admin.canteens.destroy');