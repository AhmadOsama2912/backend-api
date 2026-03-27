<?php

use App\Http\Controllers\Web\TenantWebsiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Restaurant SaaS backend is online.',
        'hint' => 'Use /api/* for tenant APIs or /site?tenant=your-tenant-slug to preview a tenant website locally.',
    ]);
});

Route::middleware(['resolve.tenant', 'tenant.active'])->get('/site', TenantWebsiteController::class);
