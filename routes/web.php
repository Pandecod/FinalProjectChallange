<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ArtikelController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',[CategoryController:: class, 'index' ] )->name('index');
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/artikel/{slug}', [ArtikelController::class, 'show'])->name('artikel.show');