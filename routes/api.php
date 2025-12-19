<?php

use App\Http\Controllers\Admin\AuthorController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Author\AuthController as AuthorAuthController;
use App\Http\Controllers\Author\BookController;
use App\Http\Controllers\Author\CategoryController as AuthorCategoryController;
use App\Http\Controllers\Author\OrderController as AuthorOrderController;
use App\Http\Controllers\Customer\AuthController as CustomerAuthController;
use App\Http\Controllers\Customer\BookController as CustomerBookController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CategoryController as CustomerCategoryController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\AuthorMiddleware;
use App\Http\Middleware\CustomerMiddleware;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::post('/login',[AuthController::class,'login']);

// Admin Routes
Route::prefix('admin')->middleware(['auth:sanctum',AdminMiddleware::class])->group(function(){
    Route::apiResource('category',CategoryController::class);
    Route::apiResource('author',AuthorController::class);
    Route::put('author/{author}/approve',[AuthorController::class,'approve']);

    // Order management
    Route::get('orders', [AdminOrderController::class, 'index']);
    Route::get('orders/{id}', [AdminOrderController::class, 'show']);
    Route::put('orders/{id}/status', [AdminOrderController::class, 'updateStatus']);

    // User management
    Route::get('users', [UserController::class, 'index']);
    Route::put('users/{id}/block', [UserController::class, 'block']);
    Route::put('users/{id}/unblock', [UserController::class, 'unblock']);
});

// Customer Routes
Route::post('customer/sign-up',[CustomerAuthController::class,'signup']);
Route::prefix('customer')->middleware(['auth:sanctum',CustomerMiddleware::class])->group(function(){
    Route::apiResource('book',CustomerBookController::class)->only(['index','show']);
    Route::apiResource('category',CustomerCategoryController::class)->only('index');
    Route::apiResource('cart',CartController::class)->except('store');
    Route::post('cart/{book}',[CartController::class,'store']);

    // Profile management
    Route::put('profile', [ProfileController::class, 'update']);
    Route::put('profile/address', [ProfileController::class, 'updateAddress']);
    Route::put('profile/payment', [ProfileController::class, 'changePayment']);
    Route::post('logout', [ProfileController::class, 'logout']);
});

// Author Routes
Route::post('author/sign-up',[AuthorAuthController::class,'signup']);
Route::prefix('author')->middleware(['auth:sanctum',AuthorMiddleware::class])->group(function(){
    Route::apiResource('book',BookController::class);
    Route::put('book/{id}/stock', [BookController::class, 'updateStock']);
    Route::apiResource('category',AuthorCategoryController::class)->only('index');

    // View orders for own books
    Route::get('orders', [AuthorOrderController::class, 'index']);
});
