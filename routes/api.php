<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Api Routes
|--------------------------------------------------------------------------
|
| Here is where you can register Api routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your Api!
|
*/

Route::post('register', [AuthController::class, 'register'])->name('api.register');
Route::post('login', [AuthController::class, 'login'])->name('api.login');

Route::middleware(['auth:sanctum'])->namespace('\\')->name('api.')->group(function () {
    Route::apiResource('categories', CategoryController::class);
    Route::apiResource('products', ProductController::class)->except(['update']);
    Route::post('products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('logout/all', [AuthController::class, 'logoutAll']);
    Route::prefix('users/{userId}')->group(function () {
        Route::get('/balance', [TransactionController::class, 'index'])->name('balance');
        Route::post('/outflow', [TransactionController::class, 'outflow'])->name('outflow');
        Route::post('/transfer', [TransactionController::class, 'transfer'])->name('transfer');
    });
});

