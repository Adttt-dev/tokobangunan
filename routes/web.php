<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminGalleryController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminStoreProfileController;
use App\Http\Controllers\CustomerProfileController;
use App\Http\Controllers\ShopAuthController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'catalog'])->name('shop.catalog');
Route::get('login', [ShopAuthController::class, 'showLogin'])->name('login');
Route::post('login', [ShopAuthController::class, 'login'])->name('shop.login.process');
Route::get('register', [ShopAuthController::class, 'showRegister'])->name('shop.register');
Route::post('register', [ShopAuthController::class, 'register'])->name('shop.register.store');
Route::get('cart', [ShopController::class, 'cart'])->name('shop.cart');
Route::post('cart/{product}', [ShopController::class, 'addToCart'])->name('shop.cart.add');
Route::patch('cart/{product}', [ShopController::class, 'updateCart'])->name('shop.cart.update');

Route::middleware('auth')->group(function () {
    Route::post('logout', [ShopAuthController::class, 'logout'])->name('shop.logout');
    Route::get('profile', [CustomerProfileController::class, 'edit'])->name('shop.profile.edit');
    Route::put('profile', [CustomerProfileController::class, 'update'])->name('shop.profile.update');
    Route::get('checkout', [ShopController::class, 'checkout'])->name('shop.checkout');
    Route::post('checkout', [ShopController::class, 'placeOrder'])->name('shop.checkout.store');
    Route::get('orders', [ShopController::class, 'orders'])->name('shop.orders.index');
    Route::get('orders/{order}', [ShopController::class, 'showOrder'])->name('shop.orders.show');
});

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::redirect('login', '/login')->name('login');
    });

Route::prefix('admin')
    ->name('admin.')
    ->middleware('admin.auth')
    ->group(function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::post('logout', [AdminAuthController::class, 'logout'])
            ->name('logout');

        Route::resource('products', AdminProductController::class)
            ->except('show');

        Route::get('orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])
            ->name('orders.show');
        Route::put('orders/{order}', [AdminOrderController::class, 'update'])
            ->name('orders.update');
        Route::get('orders/{order}/receipt', [AdminOrderController::class, 'receipt'])
            ->name('orders.receipt');

        Route::resource('categories', AdminCategoryController::class)
            ->except('show');

        Route::get('profile', [AdminStoreProfileController::class, 'edit'])
            ->name('profile.edit');
        Route::put('profile', [AdminStoreProfileController::class, 'update'])
            ->name('profile.update');

        Route::get('gallery', [AdminGalleryController::class, 'index'])
            ->name('gallery.index');
        Route::post('gallery', [AdminGalleryController::class, 'store'])
            ->name('gallery.store');
        Route::delete('gallery/{gallery}', [AdminGalleryController::class, 'destroy'])
            ->name('gallery.destroy');

        Route::get('contact', [AdminContactController::class, 'edit'])
            ->name('contact.edit');
        Route::put('contact', [AdminContactController::class, 'update'])
            ->name('contact.update');
    });
