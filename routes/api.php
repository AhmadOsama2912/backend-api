<?php

use App\Http\Controllers\Api\Dashboard\CategoryController as DashboardCategoryController;
use App\Http\Controllers\Api\Dashboard\ProductController as DashboardProductController;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\StorefrontController;
use App\Http\Controllers\Api\TenantContextController;
use Illuminate\Support\Facades\Route;

Route::middleware(['resolve.tenant', 'tenant.active'])->group(function (): void {
    Route::get('/tenant', [TenantContextController::class, 'show']);
    Route::get('/storefront', [StorefrontController::class, 'show']);
    Route::get('/pages/{slug}', [PageController::class, 'show']);

    Route::prefix('/dashboard')->group(function (): void {
        Route::apiResource('categories', DashboardCategoryController::class);
        Route::apiResource('products', DashboardProductController::class);
    });
});
