<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

Route::apiResource('books', BookController::class)->only(['index', 'show']);

// Protected routes (User & Admin)
Route::middleware('auth:api')->group(function () {
    Route::post('members/{member}/borrow-book', [MemberController::class, 'borrowBook']);
    Route::patch('members/{member}/return-book/{book}', [MemberController::class, 'returnBook']);

    Route::middleware('role:admin')->group(function () {
        Route::apiResource('books', BookController::class)->except(['index', 'show']);
        Route::apiResource('members', MemberController::class);
    });
});
