<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\CategoryController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register Web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "Web" middleware group. Now create something great!
|
*/
Auth::routes();

Route::get('/', function () {
    return view('content');
})->name('main');

Route::get('register', [AuthController::class, 'registerForm'])->name('register.form');
Route::post('register', [AuthController::class, 'register'])->name('register');

Route::middleware(['auth'])->namespace('\\')->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class)->except(['update']);
    Route::post('products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::get('products/{id}/new', [ProductController::class, 'showPageStore']);
    Route::get('/logout', [AuthController::class, 'logout']);
    Route::get('/logoutAll', [AuthController::class, 'logoutAll']);
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
});

Route::get('/errorAuth', [AuthController::class, 'errorAuth'])->name('errorAuth');

