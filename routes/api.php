<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\PurchaseitemControlr;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\SupplierController;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//Public API
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

//Protected API
Route::middleware('auth:sanctum')->group(function(){
    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Categories
    Route::apiResource('categories', CategoryController::class);

    //products
    Route::apiResource('/products', ProductsController::class);

    // customers
    Route::apiResource('/customers', CustomerController::class);

    // suppliers
    Route::apiResource('/suppliers', SupplierController::class);

    // purchases
    Route::apiResource('/purchases', PurchaseController::class);

    // sales
    Route::apiResource('/sales', SaleController::class);

    //Stock Management
    Route::get('/stock', [StockController::class, 'index']);
    Route::get('/lowstock', [StockController::class, 'lowStock']);
    Route::put('/adjustment/{id}', [StockController::class,'adjustment']);
    
    //total Products, Total Sales, Total Purchases,  Total Revenue
    Route::get('/dashboard', [DashboardController::class, 'index']);
});






