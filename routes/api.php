// biasanya ga ada bawaan api.php Laravel, ini ditambahin buat API routes. caranya php artisan install: api
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Models\Book;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']); // Route untuk registrasi user (menggunakan JSON dengan name, email, pw kemudian akan mendapatkan JWT token)
Route::post('/login', [AuthController::class, 'login']); // Route untuk login user (menggunakan JSON dengan email dan pw kemudian akan mendapatkan JWT token)

Route::group(['middleware' => 'auth:api'], function () {
    Route::get('/me', [AuthController::class, 'me']); // Mendapatkan informasi user yang sedang login
    Route::post('/logout', [AuthController::class, 'logout']); 

    // Urutan routes untuk resource Book
    Route::post('/books', [BookController::class, 'store']); // Create new book
    Route::get('/books', [BookController::class, 'index']); // List all books
    Route::get('/books/{id}', [BookController::class, 'show']); // Get specific book
    Route::put('/books/{id}', [BookController::class, 'update']); // Update specific book (memerlukan JSON dengan data yang diupdate)
    Route::delete('/books/{id}', [BookController::class, 'destroy']);
});
