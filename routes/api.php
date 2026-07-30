<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::resource('authors', \App\Http\Controllers\AuthorController::class);
Route::resource('books', \App\Http\Controllers\BookController::class);
Route::resource('members', \App\Http\Controllers\MemberController::class);

route::get('/books/priceLess/{price}', [\App\Http\Controllers\BookController::class, 'priceLess']);