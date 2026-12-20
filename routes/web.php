<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoanController;

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', HomeController::class)->name('home');

// Everything below needs a logged-in user.
// (The old unprotected Route::resource('books') that sat above this was
// registered first, so it made create/edit/update/destroy public. Removed.)
Route::middleware('auth')->group(function () {
    Route::resource('books', BookController::class)->except(['destroy']);

    Route::post('/books/{book}/borrow', [LoanController::class, 'store'])->name('loans.store');
    Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::post('/loans/{loan}/return', [LoanController::class, 'return'])->name('loans.return');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
    Route::get('/admin/dashboard', DashboardController::class)->name('dashboard');
});
