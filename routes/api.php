<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ScategorieController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\ArticleImageController;

Route::prefix('v1')->group(function () {

    // =====================
    // AUTH ROUTES
    // =====================
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);

    // =====================
    // PUBLIC ROUTES (browsing, search)
    // =====================
    Route::get('categories', [CategorieController::class, 'index']);
    Route::get('categories/{category}', [CategorieController::class, 'show']);
    Route::get('categories/{category}/scategories', [ScategorieController::class, 'showByCategory']);

    Route::get('scategories', [ScategorieController::class, 'index']);
    Route::get('scategories/{scategory}', [ScategorieController::class, 'show']);

    // Articles
    Route::get('articles', [ArticleController::class, 'index']);

    // Search (static routes must come before dynamic {article})
    Route::get('articles/search', [ArticleController::class, 'search']);              // advanced search (paginated, filters)
    Route::get('articles/simple-search', [ArticleController::class, 'simpleSearch']); // lightweight autocomplete

    // Subcategory articles (kept both forms)
    Route::get('articles/scategories/{id}', [ArticleController::class, 'getByScategorie']);
    Route::get('scategories/{id}/articles', [ArticleController::class, 'getByScategorie']);

    // Dynamic article route (placed last to avoid swallowing "search" routes)
    Route::get('articles/{article}', [ArticleController::class, 'show']);

    // =====================
    // AUTHENTICATED USER ROUTES
    // =====================
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);

        // Orders
        Route::apiResource('orders', OrderController::class)->only(['index','store','show']);

        // Order items
        Route::prefix('orders/{order}')->group(function () {
            Route::get('items', [OrderItemController::class, 'index']);
            Route::post('items', [OrderItemController::class, 'store']);
            Route::put('items/{item}', [OrderItemController::class, 'update']);
            Route::delete('items/{item}', [OrderItemController::class, 'destroy']);
        });
    });

    // =====================
    // ADMIN‑ONLY ROUTES
    // =====================
    Route::prefix('admin')->middleware(['auth:sanctum','role:admin'])->group(function () {
        // Categories
        Route::apiResource('categories', CategorieController::class)->only(['store','update','destroy']);

        // Subcategories
        Route::apiResource('scategories', ScategorieController::class)->only(['store','update','destroy']);

        // Articles
        Route::apiResource('articles', ArticleController::class)->only(['store','update','destroy']);

        // Article images
        Route::prefix('articles/{article}')->group(function () {
            Route::post('images', [ArticleImageController::class, 'store']);
            Route::patch('images/{image}', [ArticleImageController::class, 'update']);
            Route::delete('images/{image}', [ArticleImageController::class, 'destroy']);
        });

        // User management
        Route::apiResource('users', UserController::class);
    });
});
