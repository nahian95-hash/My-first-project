<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes - Nahian Library Management System
|--------------------------------------------------------------------------
*/

// Home redirect
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    
    // Dashboard (Tailored for Admin/Librarian vs Student Member)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Books viewable by all logged-in users (members can browse catalog)
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

    // Staff Routes: Admin and Librarian
    Route::middleware('role:admin,librarian')->group(function () {
        // Book Management (CRUD)
        Route::get('/books/create/new', [BookController::class, 'create'])->name('books.create');
        Route::post('/books', [BookController::class, 'store'])->name('books.store');
        Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
        Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
        Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');

        // Category Management
        Route::resource('categories', CategoryController::class);

        // Member Management
        Route::resource('members', MemberController::class);

        // Issue & Return Books
        Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
        Route::get('/borrowings/create', [BorrowingController::class, 'create'])->name('borrowings.create');
        Route::post('/borrowings', [BorrowingController::class, 'store'])->name('borrowings.store');
        Route::get('/borrowings/{id}', [BorrowingController::class, 'show'])->name('borrowings.show');
        Route::get('/borrowings/{id}/return', [BorrowingController::class, 'returnForm'])->name('borrowings.return');
        Route::post('/borrowings/{id}/return', [BorrowingController::class, 'processReturn'])->name('borrowings.processReturn');
        Route::delete('/borrowings/{id}', [BorrowingController::class, 'destroy'])->name('borrowings.destroy');

        // Payments and Fines
        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
        Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
        Route::get('/payments/{id}', [PaymentController::class, 'show'])->name('payments.show');
        Route::delete('/payments/{id}', [PaymentController::class, 'destroy'])->name('payments.destroy');
    });

    // Admin Only: User & Staff Account Management
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });

});
