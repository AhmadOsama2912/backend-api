<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Support\Tenancy\CurrentTenant;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    public function __construct(
        private readonly CurrentTenant $currentTenant,
    ) {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $tenant = $this->resolveTenant($request);

        if ($tenant === null) {
            return $this->tenantNotFoundResponse($request);
        }

        $this->currentTenant->set($tenant);
        $request->attributes->set('tenant', $tenant);

        return $next($request);
    }

    private function resolveTenant(Request $request): ?Tenant
    {
        $slugHeader = config('saas.tenant_slug_header');
        $domainHeader = config('saas.tenant_domain_header');

        $slug = $request->headers->get($slugHeader);

        if ($slug === null && app()->environment(['local', 'testing'])) {
            $slug = $request->query('tenant');
        }

        if (! empty($slug)) {
            return Tenant::query()
                ->where('slug', $slug)
                ->first();
        }

        $domain = $request->headers->get($domainHeader, $request->getHost());

        if ($this->isCentralDomain($domain)) {
            return null;
        }

        return Tenant::query()
            ->whereHas('domains', function ($query) use ($domain): void {
                $query->where('domain', $domain);
            })
            ->first();
    }

    private function isCentralDomain(?string $domain): bool
    {
        if ($domain === null || $domain === '') {
            return true;
        }

        return in_array($domain, config('saas.central_domains', []), true);
    }

    private function tenantNotFoundResponse(Request $request): Response
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return new JsonResponse([
                'message' => 'Tenant could not be resolved for this request.',
            ], 404);
        }

        abort(404, 'Tenant not found.');
    }
}
