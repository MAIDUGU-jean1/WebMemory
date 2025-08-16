<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LinkController;

// Route::get('/', function () {
//     return view('welcome');
// })->name('pages');

// <!-- post route for registration -->
Route::post('/register',[AuthController::class, "store"])->name('register');
Route::post('/login', [AuthController::class, "login"])->name('login');
Route::post('/logout', [AuthController::class, "logout"])->name('logout');
// <!-- post route for registration -->


Route::post('/links', [LinkController::class, "LinkStore"])->name('links.store');
Route::get('/', [LinkController::class, "LinkIndex"])->name('pages');
Route::delete('/links/{id}', [LinkController::class, "LinkDestroy"])->name('links.destroy');
Route::get('/links/search', [LinkController::class, 'search'])->name('links.search');
