<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\CustomerController;

use App\Http\Controllers\Api\AuthController;


Route::get('/public/categories', [CategoryController::class, 'index']);
Route::get('/public/brands', [BrandController::class, 'index']);
Route::get('/public/products', [ProductController::class, 'publicCatalog']);
Route::get('/public/products/{product}', [ProductController::class, 'show']);


Route::post('/login', [AuthController::class, 'login']);

Route::middleware([
    'auth:sanctum',
    'admin'
])->group(function () {

    Route::apiResource(
        'users',
        UserController::class
    );

    Route::apiResource(
        'roles',
        RoleController::class
    );

});

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/products/statistics', [ProductController::class,'statistics']);
    Route::get('/sales/products', [SaleController::class, 'products']);
    Route::get('/sales/customers', [SaleController::class, 'customers']);
    Route::get('/products/sales-chart', [ProductController::class, 'salesChart']);
    Route::get('/sales/monthly-chart', [SaleController::class, 'salesByMonth']);
    Route::get('/sales/{sale}/receipt', [SaleController::class, 'receipt']);
    Route::get('/reports/daily', [SaleController::class, 'dailyReport']);
    Route::get('/reports/weekly', [SaleController::class, 'weeklyReport']);
    Route::get('/reports/monthly', [SaleController::class, 'monthlyReport']);

    Route::apiResource('brands', BrandController::class);
    Route::apiResource('products', ProductController::class);
    Route::apiResource('categories', CategoryController::class);
    Route::apiResource('customers', CustomerController::class);
    Route::apiResource('sales', SaleController::class);

    Route::get(
        '/reports/daily/csv',
        [SaleController::class, 'dailyCsv']
    );

    Route::get(
        '/reports/weekly/csv',
        [SaleController::class, 'weeklyCsv']
    );

    Route::get(
        '/reports/monthly/csv',
        [SaleController::class, 'monthlyCsv']
    );
});