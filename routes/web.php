<?php

use App\Http\Controllers\Api;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman (Blade)
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/chat', [PageController::class, 'chat'])->name('chat');

    Route::middleware('role:penjual,admin')->group(function () {
        Route::get('/jual', [PageController::class, 'sell'])->name('sell');
        Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
    });
});

/*
|--------------------------------------------------------------------------
| Endpoint JSON (dipanggil frontend via fetch; memakai session + CSRF)
|--------------------------------------------------------------------------
*/
Route::prefix('api')->name('api.')->group(function () {
    // Publik
    Route::get('listings', [Api\ListingController::class, 'index'])->name('listings.index');
    Route::post('listings/{listing}/view', [Api\ListingController::class, 'view'])->name('listings.view');
    Route::post('contact', [Api\ContactController::class, 'store'])->middleware('throttle:10,1')->name('contact');

    Route::middleware('auth')->group(function () {
        // Chat & negosiasi (pembeli dan penjual)
        Route::get('chat', [Api\ChatController::class, 'index'])->name('chat.index');
        Route::get('chat/unread', [Api\ChatController::class, 'unread'])->name('chat.unread');
        Route::get('chat/{conversation}', [Api\ChatController::class, 'show'])->name('chat.show');
        Route::post('chat', [Api\ChatController::class, 'store'])->name('chat.store');

        // Kelola iklan (penjual / admin)
        Route::middleware('role:penjual,admin')->group(function () {
            Route::get('listings/mine', [Api\ListingController::class, 'mine'])->name('listings.mine');
            Route::get('sales', [Api\SalesController::class, 'index'])->name('sales');
            Route::post('listings', [Api\ListingController::class, 'store'])->name('listings.store');
            Route::patch('listings/{listing}/status', [Api\ListingController::class, 'toggleSold'])->name('listings.toggle');
            Route::delete('listings/{listing}', [Api\ListingController::class, 'destroy'])->name('listings.destroy');
        });
    });
});
