<?php
 
use App\Http\Controllers\BookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
 
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Definisi rute untuk Sistem Peminjaman Buku Perpustakaan.
| Rute peminjaman buku diproteksi oleh middleware `auth` sesuai FR-17.
|
*/
 
// Halaman Beranda
Route::get('/', [HomeController::class, 'index'])->name('home');
 
// US-01: Mencari Buku (publik, bisa diakses tanpa login)
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
 
// US-02 & US-03: Peminjaman (hanya untuk user terautentikasi)
Route::middleware(['auth'])->group(function () {
    // Alias 'dashboard' untuk kompatibilitas dengan redirect default Laravel Breeze
    // (Breeze auth controllers redirect ke route('dashboard') setelah register/login)
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
 
    // Profile (dari Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
 
    // Peminjaman Buku
    Route::prefix('loans')->name('loans.')->group(function () {
        Route::get('/create', [LoanController::class, 'create'])->name('create');
        Route::post('/cart', [LoanController::class, 'addToCart'])->name('addToCart');
        Route::get('/cart', [LoanController::class, 'cart'])->name('cart');
        Route::patch('/cart/{bookId}', [LoanController::class, 'updateCart'])->name('updateCart');
        Route::delete('/cart/{bookId}', [LoanController::class, 'removeFromCart'])->name('removeFromCart');
        Route::post('/', [LoanController::class, 'store'])->name('store');
        Route::get('/history', [LoanController::class, 'history'])->name('history');
        Route::patch('/details/{loanDetail}/return', [LoanController::class, 'returnBook'])->name('returnBook');
        Route::get('/{loan}/confirm', [LoanController::class, 'confirm'])->name('confirm');
    });
});
 
require __DIR__ . '/auth.php';