<?php

use App\Http\Controllers\Account\DashboardController as AccountDashboard;
use App\Http\Controllers\Account\OrderController as AccountOrders;
use App\Http\Controllers\Account\ProfileController as AccountProfile;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DesignerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

Route::get('/templates', [TemplateController::class, 'index'])->name('templates.index');
Route::get('/templates/{template:slug}', [TemplateController::class, 'show'])->name('templates.show');

Route::get('/design/blank', [DesignerController::class, 'blank'])->name('designer.blank');
Route::get('/design/{template:slug}', [DesignerController::class, 'customize'])->name('designer.customize');
Route::post('/design/save', [DesignerController::class, 'saveToCart'])->name('designer.save');
Route::get('/design/edit/{cart}', [DesignerController::class, 'editCartItem'])->name('designer.edit');
Route::post('/design/edit/{cart}', [DesignerController::class, 'updateCartItem'])->name('designer.update');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::patch('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{cart}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/{order}/success', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/checkout/{order}/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');

Route::post('/webhooks/stripe', [WebhookController::class, 'stripe'])->name('webhooks.stripe');

Route::middleware(['auth'])->prefix('account')->name('account.')->group(function () {
    Route::get('/', [AccountDashboard::class, 'index'])->name('dashboard');
    Route::get('/orders', [AccountOrders::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AccountOrders::class, 'show'])->name('orders.show');
    Route::get('/orders/items/{item}/download', [AccountOrders::class, 'downloadItem'])->name('orders.download');
    Route::get('/profile', [AccountProfile::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [AccountProfile::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [AccountProfile::class, 'password'])->name('profile.password');
});

require __DIR__ . '/auth.php';
