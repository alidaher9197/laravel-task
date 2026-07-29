<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::resource('authors', \App\Http\Controllers\AuthorController::class);
Route::resource('books', \App\Http\Controllers\BookController::class);
Route::resource('members', \App\Http\Controllers\MemberController::class);

Route::get('/authors/search/{id}', [\App\Http\Controllers\AuthorController::class, 'searchById']);
route::get('/books/search/{id}', [\App\Http\Controllers\BookController::class, 'searchById']);
route::get('/members/search/{id}', [\App\Http\Controllers\MemberController::class, 'searchById']);