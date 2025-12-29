<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductLocationController;
use App\Http\Controllers\ProductMutationController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout'])
        ->middleware('auth:sanctum');
});

Route::middleware('auth:sanctum')->group(function () {

    Route::prefix('products')->group(function () {
        Route::get('/', [ProductController::class, 'index']);
        Route::get('/select', [ProductController::class, 'select']);
        Route::post('/', [ProductController::class, 'store']);
        Route::get('/{id}', [ProductController::class, 'show']);
        Route::get('/{id}/locations', [ProductLocationController::class, 'indexByProduct']);
        Route::put('/{id}', [ProductController::class, 'update']);
        Route::delete('/{id}', [ProductController::class, 'destroy']);
    });

    Route::prefix('categories')->group(function () {
        Route::get('/select', [CategoryController::class, 'select']);
    });

    Route::prefix('locations')->group(function () {
        Route::get('/', [LocationController::class, 'index']);
        Route::get('/select', [LocationController::class, 'select']);
        Route::post('/', [LocationController::class, 'store']);
        Route::get('/{id}', [LocationController::class, 'show']);
        Route::get('/{id}/products', [ProductLocationController::class, 'indexByLocation']);
        Route::put('/{id}', [LocationController::class, 'update']);
        Route::delete('/{id}', [LocationController::class, 'destroy']);
    });

    Route::prefix('users')->group(function () {
        Route::get('/profile', [UserController::class, 'profile']);
        Route::get('/', [UserController::class, 'index']);
        Route::get('/select', [UserController::class, 'select']);
        Route::post('/', [UserController::class, 'store']);
        Route::get('/{id}', [UserController::class, 'show']);
        Route::delete('/{id}', [UserController::class, 'destroy']);
        Route::put('/{id}', [UserController::class, 'update']);
        Route::put('/{id}/password', [UserController::class, 'updatePassword']);
        Route::put('/{id}/reset-password', [UserController::class, 'resetPassword']);
    });

    Route::prefix('product-locations')->group(function () {
        Route::get('/', [ProductLocationController::class, 'index']);
        Route::get('/select', [ProductLocationController::class, 'select']);
        Route::post('/', [ProductLocationController::class, 'store']);
        Route::delete('/{id}', [ProductLocationController::class, 'destroy']);
    });

    Route::prefix('product-mutations')->group(function () {
        Route::get('/', [ProductMutationController::class, 'index']);
        Route::post('/', [ProductMutationController::class, 'store']);
        Route::delete('/{id}', [ProductMutationController::class, 'destroy']);
    });
});

