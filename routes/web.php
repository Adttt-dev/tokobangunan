<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminGalleryController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminStoreProfileController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('login', [AdminAuthController::class, 'showLogin'])
            ->name('login');

        Route::post('login', [AdminAuthController::class, 'login'])
            ->name('login.process');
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
