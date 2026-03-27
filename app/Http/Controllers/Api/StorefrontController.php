<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Page;
use App\Models\TenantSetting;
use App\Support\Tenancy\CurrentTenant;
use Illuminate\Http\JsonResponse;

class StorefrontController extends Controller
{
    public function show(CurrentTenant $currentTenant): JsonResponse
    {
        return response()->json([
            'tenant' => $currentTenant->tenant()?->only(['id', 'name', 'slug', 'status']),
            'settings' => TenantSetting::query()->first(),
            'branches' => Branch::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
            'pages' => Page::query()
                ->orderBy('title')
                ->get(['id', 'title', 'slug', 'content']),
            'categories' => Category::query()
                ->where('is_active', true)
                ->with(['products' => function ($query): void {
                    $query
                        ->where('is_active', true)
                        ->orderBy('name');
                }])
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }
}
