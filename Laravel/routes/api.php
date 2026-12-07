<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LoanTypeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AuthenticateJwt;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

$resources = [
    'clients' => ClientController::class,
    'loan-types' => LoanTypeController::class,
    'accounts' => AccountController::class,
    'loans' => LoanController::class,
    'payments' => PaymentController::class,
];

// Public endpoints
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Everything below requires a valid JWT
Route::middleware(AuthenticateJwt::class)->group(function () use ($resources) {
    Route::get('/auth/me', [AuthController::class, 'me']);

    // Client and above: read (GET)
    Route::middleware(EnsureRole::class . ':client')->group(function () use ($resources) {
        foreach ($resources as $uri => $controller) {
            Route::apiResource($uri, $controller)->only(['index', 'show']);
        }
        Route::get('/products', [ProductController::class, 'getProducts']);
        Route::get('/products/{id}', [ProductController::class, 'getProductItem']);
    });

    // Manager and above: create and update (POST, PUT, PATCH)
    Route::middleware(EnsureRole::class . ':manager')->group(function () use ($resources) {
        foreach ($resources as $uri => $controller) {
            Route::apiResource($uri, $controller)->only(['store', 'update']);
        }
        Route::post('/products', [ProductController::class, 'createProduct']);
        Route::patch('/products/{id}', [ProductController::class, 'updateProduct']);
    });

    // Admin only: delete (DELETE) and user management
    Route::middleware(EnsureRole::class . ':admin')->group(function () use ($resources) {
        foreach ($resources as $uri => $controller) {
            Route::apiResource($uri, $controller)->only(['destroy']);
        }
        Route::delete('/products/{id}', [ProductController::class, 'deleteProduct']);
        Route::get('/users', [UserController::class, 'index']);
        Route::patch('/users/{user}/role', [UserController::class, 'changeRole']);
    });
});
