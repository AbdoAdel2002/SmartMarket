<?php

use App\Http\Controllers\Api\AuthController as ApiAuthController;
use App\Http\Controllers\Api\CartController as ApiCartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController as ApiOrderController;
use App\Http\Controllers\Api\ProductController as ApiProductController;
use Illuminate\Support\Facades\Route;

Route::middleware(['throttle:auth'])->group(function () {
    Route::post('/auth/login', [ApiAuthController::class, 'login']);
    Route::post('/auth/register', [ApiAuthController::class, 'register']);
    Route::post('/auth/logout', [ApiAuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('/auth/me', [ApiAuthController::class, 'me'])->middleware('auth:sanctum');
    Route::get('/auth/csrf', [ApiAuthController::class, 'csrf']);
});

Route::middleware(['throttle:public'])->group(function () {
    Route::get('/products', [ApiProductController::class, 'index']);
    Route::get('/categories', [CategoryController::class, 'index']);
});

Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
    Route::group(['prefix' => 'cart'], function () {
        Route::get('/', [ApiCartController::class, 'index']);
        Route::post('/items', [ApiCartController::class, 'add']);
        Route::put('/items/{cartItem}', [ApiCartController::class, 'update']);
        Route::delete('/items/{cartItem}', [ApiCartController::class, 'remove']);
    });

    Route::group(['prefix' => 'orders'], function () {
        Route::get('/', [ApiOrderController::class, 'index']);
        Route::get('/{order}', [ApiOrderController::class, 'show']);
        Route::post('/', [ApiOrderController::class, 'store']);
    });
});
