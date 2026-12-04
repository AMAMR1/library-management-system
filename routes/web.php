
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Library routes (protected by authentication)
Route::middleware('auth')->group(function () {

    // Books
    Route::resource('books', BookController::class);

    // Borrow and return
    Route::post('/books/{id}/borrow', [BookController::class, 'borrow'])
        ->name('books.borrow');

    Route::post('/books/{id}/return', [BookController::class, 'return'])
        ->name('books.return');

    // Members
    Route::resource('members', MemberController::class);

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/borrowings', [BookController::class, 'history'])
    ->name('borrowings.history');
});

require __DIR__.'/auth.php';
