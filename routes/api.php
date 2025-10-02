<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Common\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\Category\CategoryController;
use App\Http\Controllers\Admin\Product\ProductController;
//use App\Http\Controllers\Admin\OrderController;
//use App\Http\Controllers\Admin\StockController;
//use App\Http\Controllers\Admin\MessageController;
//use App\Http\Controllers\Client\MenuController;
//use App\Http\Controllers\Client\ClientOrderController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Các route API của ứng dụng
| Mặc định prefix "api" đã được thêm sẵn.
| Ví dụ: /api/auth/login
|--------------------------------------------------------------------------
*/

// ================== COMMON ==================
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::get('me', [AuthController::class, 'me']);
});

// ================== ADMIN ==================
Route::prefix('admin')
    ->middleware(['admin'])
    ->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index']);
        Route::apiResource('categories', CategoryController::class);
        // Product
        Route::apiResource('products', ProductController::class);
//        // Order
//        Route::apiResource('orders', OrderController::class);
//        // Cart
//        Route::apiResource('carts', CartController::class);
});

