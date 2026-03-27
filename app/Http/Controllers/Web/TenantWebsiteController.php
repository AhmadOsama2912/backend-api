<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Page;
use App\Models\TenantSetting;
use App\Support\Tenancy\CurrentTenant;
use Illuminate\Contracts\View\View;

class TenantWebsiteController extends Controller
{
    public function __invoke(CurrentTenant $currentTenant): View
    {
        return view('tenant-home', [
            'tenant' => $currentTenant->tenant(),
            'settings' => TenantSetting::query()->first(),
            'branches' => Branch::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
            'pages' => Page::query()
                ->orderBy('title')
                ->get(),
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
