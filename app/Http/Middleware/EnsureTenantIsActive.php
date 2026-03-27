<?php

namespace App\Http\Middleware;

use App\Models\Subscription;
use App\Models\Tenant;
use App\Support\Tenancy\CurrentTenant;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantIsActive
{
    public function __construct(
        private readonly CurrentTenant $currentTenant,
    ) {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $tenant = $request->attributes->get('tenant');

        if (! $tenant instanceof Tenant) {
            $tenant = $this->currentTenant->tenant();
        }

        if (! $tenant instanceof Tenant) {
            abort(500, 'Tenant middleware order is invalid.');
        }

        if ($tenant->status !== 'active') {
            return $this->disabledResponse($request, 'Tenant is suspended or inactive.', 423);
        }

        $subscription = $tenant->currentSubscription();

        if (! $subscription instanceof Subscription) {
            return $this->disabledResponse($request, 'Tenant subscription is expired or inactive.', 402);
        }

        $request->attributes->set('tenantSubscription', $subscription);

        return $next($request);
    }

    private function disabledResponse(Request $request, string $message, int $status): Response
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return new JsonResponse([
                'message' => $message,
            ], $status);
        }

        return response($message, 503);
    }
}
