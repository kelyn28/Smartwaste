<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\UserProductsController;
use Illuminate\Support\Facades\Route;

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

    // Public read-only routes (Walang auth middleware kung pwedeng basahin ng kahit sino)
    Route::get('products', [ProductController::class, 'index']);
    Route::get('products/{product}', [ProductController::class, 'show']);

    Route::apiResource('authors', AuthorsController::class)->only(['index', 'show']);
    Route::apiResource('users.products', UserProductsController::class)->only(['index']);
});

// Protected routes use the JWT API guard configured in config/auth.php.
Route::prefix('v1')->middleware('auth:api')->group(function () {
    
    // Auth actions na may auth
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });

    // Nested product changes use the user in the URL and enforce scoped binding.
    Route::apiResource('users.products', UserProductsController::class)
        ->only(['store', 'destroy'])
        ->scoped();
    Route::put('users/{user}/products/{product}', [UserProductsController::class, 'replace'])
        ->scopeBindings();
    Route::patch('users/{user}/products/{product}', [UserProductsController::class, 'update'])
        ->scopeBindings();

    // Product modifications na nangangailangan ng tamang User token at Policy check
    Route::post('products', [ProductController::class, 'store']);
    Route::put('products/{product}', [ProductController::class, 'replace']);
    Route::patch('products/{product}', [ProductController::class, 'update']);
    Route::delete('products/{product}', [ProductController::class, 'destroy']);
});
