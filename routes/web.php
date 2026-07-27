<?php

use App\Http\Controllers\Admin\ProfileFieldController as AdminProfileFieldController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GalleryImageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductSectionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/language/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['en', 'ar'], true), 404);
    session(['locale' => $locale]);

    return back();
})->name('language.switch');

Route::view('/', 'welcome')->name('home');
Route::middleware('guest')->group(function (): void {
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
});
Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/profile', [DashboardController::class, 'profile'])->name('dashboard.profile');
    Route::get('/dashboard/catalog', [DashboardController::class, 'products'])->name('dashboard.products');
    Route::get('/dashboard/orders', [DashboardController::class, 'orders'])->name('dashboard.orders');
    Route::put('/dashboard/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/dashboard/sections', [ProductSectionController::class, 'store'])->name('sections.store');
    Route::delete('/dashboard/sections/{section}', [ProductSectionController::class, 'destroy'])->name('sections.destroy');
    Route::post('/dashboard/products', [ProductController::class, 'store'])->name('products.store');
    Route::delete('/dashboard/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::patch('/dashboard/products/{product}/status', [ProductController::class, 'status'])->name('products.status');
    Route::post('/dashboard/gallery', [GalleryImageController::class, 'store'])->name('gallery.store');
    Route::delete('/dashboard/gallery/{galleryImage}', [GalleryImageController::class, 'destroy'])->name('gallery.destroy');
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function (): void {
        Route::resource('fields', AdminProfileFieldController::class)->only(['index', 'store', 'destroy']);
    });
});
Route::get('/p/{user:slug}', PublicProfileController::class)->name('public.profile');
Route::post('/p/{user:slug}/orders', [OrderController::class, 'store'])->middleware('throttle:10,1')->name('orders.store');
