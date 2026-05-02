<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParfumController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminParfumController;
use App\Http\Controllers\CategoryController;

// User Routes
Route::redirect('/', '/home');
Route::get('/shop', [ParfumController::class, 'shop'])->name('shop');
Route::get('/home', [ParfumController::class, 'home'])->name('home');
Route::get('/kategori/{id}', [CategoryController::class, 'show'])->name('kategori.show');
Route::get('/cart', [ParfumController::class, 'cart'])->name('cart.index');
Route::post('/cart/add/{id}', [ParfumController::class, 'addToCart'])->name('cart.add');
// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->name('login.submit');

    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('parfum', AdminParfumController::class);
});