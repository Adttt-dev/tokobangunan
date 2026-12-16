<?php

use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\CustomerProfileController;
use App\Http\Controllers\ShopAuthController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', [ShopController::class, 'catalog'])->name('shop.catalog');

Route::get('media/{path}', function (string $path) {
    abort_if(str_contains($path, '..'), 404);
    abort_unless(Storage::disk('public')->exists($path), 404);

    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    return response()->file(Storage::disk('public')->path($path));
})->where('path', '.*')->name('media.show');
Route::get('products/{product}', [ShopController::class, 'showProduct'])->name('shop.product.show');
Route::get('login', [ShopAuthController::class, 'showLogin'])->name('login');
Route::post('login', [ShopAuthController::class, 'login'])->name('shop.login.process');
Route::middleware('auth')->put('login/profile', [CustomerProfileController::class, 'update'])->name('shop.profile.update');
Route::get('register', [ShopAuthController::class, 'showRegister'])->name('shop.register');
Route::post('register', [ShopAuthController::class, 'register'])->name('shop.register.store');
Route::get('cart', [ShopController::class, 'cart'])->name('shop.cart');
Route::post('cart/{product}', [ShopController::class, 'addToCart'])->name('shop.cart.add');
Route::patch('cart/{product}', [ShopController::class, 'updateCart'])->name('shop.cart.update');

Route::middleware('auth')->group(function () {
    Route::post('logout', [ShopAuthController::class, 'logout'])->name('shop.logout');
    Route::get('checkout', [ShopController::class, 'checkout'])->name('shop.checkout');
    Route::post('checkout', [ShopController::class, 'placeOrder'])->name('shop.checkout.store');
    Route::get('orders', [ShopController::class, 'orders'])->name('shop.orders.index');
    Route::get('orders/{order}', [ShopController::class, 'showOrder'])->name('shop.orders.show');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware('admin.auth')
    ->group(function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::post('logout', [ShopAuthController::class, 'logout'])
            ->name('logout');

        Route::resource('products', AdminProductController::class)
            ->except('show');
        Route::patch('products/{product}/stock', [AdminProductController::class, 'updateStock'])
            ->name('products.stock');

        Route::resource('categories', AdminCategoryController::class)
            ->except('show');

        Route::get('orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])
            ->name('orders.show');
        Route::put('orders/{order}', [AdminOrderController::class, 'update'])
            ->name('orders.update');
        Route::get('orders/{order}/receipt', [AdminOrderController::class, 'receipt'])
            ->name('orders.receipt');

        Route::get('contact', [AdminContactController::class, 'edit'])
            ->name('contact.edit');
        Route::put('contact', [AdminContactController::class, 'update'])
            ->name('contact.update');
    });
