
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BorrowingController;

// Registration
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Homepage
Route::get('/', function () {
    return redirect()->route('books.index');
});

// Authenticated users
Route::middleware('auth')->group(function () {

    Route::resource('books', BookController::class)
        ->except(['destroy']);
            Route::post('books/{book}/borrow', [BookController::class, 'borrow'])
        ->name('books.borrow');

    Route::post('books/{book}/return', [BookController::class, 'returnBook'])
        ->name('books.return');

});

// Admin only
Route::middleware(['auth', 'admin'])->group(function () {
    Route::delete('/books/{book}', [BookController::class, 'destroy'])
        ->name('books.destroy');

    Route::get('/borrowings', [BorrowingController::class, 'index'])
        ->name('borrowings.index');
});
