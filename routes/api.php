<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\SupplierController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
//Public API
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request){
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);

    //admin and staff
    Route::middleware('role:admin,staff')->group(function () {
        //view products
        Route::get('/products', [ProductsController::class, 'index']);
        Route::get('/products/{product}', [ProductsController::class, 'show']);

        //view category
        Route::get('/categories', [CategoryController::class, 'index']);
        Route::get('/categories/{category}', [CategoryController::class, 'show']);

        // create sale
        Route::post('sales', [SaleController::class, 'store']);
    });
    // admin only
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('products', ProductsController::class)->except(['index', 'show']);
        Route::apiResource('categories', CategoryController::class)->except(['index', 'show']);
        Route::apiResource('customers', CustomerController::class);
        Route::apiResource('suppliers', SupplierController::class);
        Route::apiResource('purchases', PurchaseController::class);

        // Other Sales operations
        Route::get('/sales', [SaleController::class, 'index']);
        Route::get('/sales/{sale}', [SaleController::class, 'show']);
        Route::put('/sales/{sale}', [SaleController::class, 'update']);
        Route::delete('/sales/{sale}', [SaleController::class, 'destroy']);

        // Stock Management
        Route::get('/stock', [StockController::class, 'index']);
        Route::get('/lowstock', [StockController::class, 'lowStock']);
        Route::put('/adjustment/{id}', [StockController::class, 'adjustment']);

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index']);

    });
});







