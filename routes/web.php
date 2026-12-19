<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{CatalogController, AuthController, ContactController};
use App\Http\Controllers\Admin\{
    DashboardController,
    ItemController,
    CategoryController,
    TagController,
    ContactController as AdminContactController
};

// Halaman publik
Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::get('/items', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/produk/{item:slug}', [CatalogController::class, 'show'])->name('catalog.show');

// Form kontak
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');

    Route::post('/login', [AuthController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Panel admin
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('items', ItemController::class)->except('show');

    Route::resource('categories', CategoryController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::resource('tags', TagController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::get('contacts', [AdminContactController::class, 'index'])
        ->name('contacts.index');

    Route::get('contacts/{contact}', [AdminContactController::class, 'show'])
        ->name('contacts.show');

    Route::delete('contacts/{contact}', [AdminContactController::class, 'destroy'])
        ->name('contacts.destroy');
});
