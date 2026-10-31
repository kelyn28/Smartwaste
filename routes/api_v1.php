<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\AuthorsController;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. PUBLIC ROUTES (Walang token na kailangan)
// ==========================================
Route::prefix('v1')->group(function () {
    
    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
        
        Route::get('login', function () {
            return response()->json([
                'message' => 'Unauthenticated.'
            ], 401);
        })->name('login');
    });

    // Public Product and Author views (GET lang, kaya gagana kahit walang token)
    Route::apiResource('products', ProductController::class)->only(['index', 'show']);
    Route::apiResource('authors', AuthorsController::class)->only(['index', 'show']);
});

// ==========================================
// 2. PROTECTED ROUTES (Kailangan ng valid token)
// ==========================================
Route::prefix('v1')->middleware('auth:api')->group(function () {
    
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });

    // Protected Product actions (Tulad ng pag-store ng produkto)
    Route::apiResource('products', ProductController::class)->only(['store']);
});