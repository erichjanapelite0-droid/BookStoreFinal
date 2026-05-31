<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

// Main page - show all books
Route::get('/', [BookController::class, 'index'])->name('books.index');

// Store new book
Route::post('/books', [BookController::class, 'store'])->name('books.store');

// Edit form
Route::get('/books/{id}/edit', [BookController::class, 'edit'])->name('books.edit');

// Update book
Route::put('/books/{id}', [BookController::class, 'update'])->name('books.update');

// Delete book
Route::delete('/books/{id}', [BookController::class, 'destroy'])->name('books.destroy');

// API for FlutterFlow
Route::get('/api/books', [BookController::class, 'api'])->name('books.api');