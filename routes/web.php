<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::view('/', 'storefront.home')->name('home');
Route::get('/shop', [StorefrontController::class, 'shop'])->name('shop');
Route::get('/shop/{product}', [StorefrontController::class, 'show'])->name('shop.show');
Route::get('/shop', [StorefrontController::class, 'shop'])->name('shop');
Route::view('/community', 'storefront.community')->name('community');
Route::view('/contact', 'storefront.contact')->name('contact');

Route::get('/contact', [StorefrontController::class, 'contact'])->name('contact');
Route::post('/contact', [StorefrontController::class, 'submitContact'])->name('contact.submit');

Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{variant}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{variant}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/lookbook', [StorefrontController::class, 'lookbook'])->name('lookbook');
Route::post('/lookbook', [StorefrontController::class, 'storeLookbook'])->middleware('auth')->name('lookbook.store');
Route::delete('/lookbook/{lookbook}', [StorefrontController::class, 'destroyLookbook'])->middleware('auth')->name('lookbook.destroy');

Route::get('/community', [StorefrontController::class, 'community'])->name('community');
Route::post('/community', [StorefrontController::class, 'storeCommunityPost'])->middleware('auth')->name('community.store');
Route::post('/community/{post}/like', [StorefrontController::class, 'likeCommunityPost'])->name('community.like');
Route::get('/community/{post}/comments', [StorefrontController::class, 'communityComments'])->name('community.comments');
Route::post('/community/{post}/comments', [StorefrontController::class, 'storeCommunityComment'])->middleware('auth')->name('community.comments.store');

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [OrderController::class, 'placeOrder'])->name('checkout.store');
    Route::get('/orders/{order}/confirmation', [OrderController::class, 'confirmation'])->name('orders.confirmation');
    
    Route::get('/account', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [OrderController::class, 'placeOrder'])->name('checkout.store');
    Route::get('/orders/{order}/confirmation', [OrderController::class, 'confirmation'])->name('orders.confirmation');
});

Route::middleware(['auth', 'verified', 'idle'])->group(function () {
   
    

    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('dashboard');

    Route::get('/change-password', [
        \App\Http\Controllers\Auth\PasswordController::class,
        'edit',
    ])->name('password.edit');

    Route::put('/change-password', [
        \App\Http\Controllers\Auth\PasswordController::class,
        'update',
    ])->name('password.update');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/analytics', [AdminController::class, 'analytics'])->name('admin.analytics');
    Route::get('/admin/products', [AdminController::class, 'products'])->name('admin.products.index');
    Route::post('/admin/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::patch('/admin/products/{product}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/admin/products/{product}', [AdminController::class, 'destroyProduct'])->name('admin.products.destroy');
    Route::get('/admin/inventory', [AdminController::class, 'inventory'])->name('admin.inventory');
    Route::patch('/admin/inventory/{variant}', [AdminController::class, 'updateInventory'])->name('admin.inventory.update');
    Route::get('/admin/orders', [AdminController::class, 'orders'])->name('admin.orders.index');
    Route::patch('/admin/orders/{order}', [AdminController::class, 'updateOrder'])->name('admin.orders.update');
    Route::get('/admin/payments/{payment}/proof', [AdminController::class, 'paymentProof'])->name('admin.payments.proof');
    Route::get('/admin/customer-report', [AdminController::class, 'reports'])->name('admin.reports');
    Route::patch('/admin/customer-report/{message}', [AdminController::class, 'markMessageRead'])->name('admin.reports.read');
    Route::get('/admin/notifications', [AdminController::class, 'notifications'])->name('admin.notifications');
    Route::post('/admin/notifications', [AdminController::class, 'broadcastNotification'])->name('admin.notifications.broadcast');
    Route::patch('/admin/notifications/{notification}/read', [AdminController::class, 'markNotificationRead'])->name('admin.notifications.read');
    Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');
    Route::patch('/admin/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');
    Route::get('/admin/community', [AdminController::class, 'community'])->name('admin.community');
    Route::post('/admin/community', [AdminController::class, 'storeCommunityPost'])->name('admin.community.store');
    Route::get('/admin/lookbook', [AdminController::class, 'lookbook'])->name('admin.lookbook');
    Route::post('/admin/lookbook', [AdminController::class, 'storeLookbook'])->name('admin.lookbook.store');
    Route::delete('/admin/lookbook/{lookbook}', [AdminController::class, 'destroyLookbook'])->name('admin.lookbook.destroy');
});

require __DIR__.'/auth.php';
