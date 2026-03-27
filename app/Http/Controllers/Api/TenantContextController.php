<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Support\Tenancy\CurrentTenant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TenantContextController extends Controller
{
    public function show(Request $request, CurrentTenant $currentTenant): JsonResponse
    {
        $tenant = $currentTenant->tenant();
        $subscription = $request->attributes->get('tenantSubscription');

        return response()->json([
            'tenant' => [
                'id' => $tenant?->id,
                'name' => $tenant?->name,
                'slug' => $tenant?->slug,
                'status' => $tenant?->status,
            ],
            'subscription' => $subscription instanceof Subscription ? [
                'id' => $subscription->id,
                'status' => $subscription->status,
                'starts_at' => $subscription->starts_at,
                'ends_at' => $subscription->ends_at,
                'plan' => $subscription->plan ? [
                    'id' => $subscription->plan->id,
                    'name' => $subscription->plan->name,
                    'price' => $subscription->plan->price,
                    'features' => $subscription->plan->features,
                ] : null,
            ] : null,
        ]);
    }
}
