<?php

return [
    'tenant_slug_header' => env('SAAS_TENANT_SLUG_HEADER', 'X-Tenant-Slug'),
    'tenant_domain_header' => env('SAAS_TENANT_DOMAIN_HEADER', 'X-Tenant-Domain'),
    'central_domains' => array_values(array_filter(array_map(
        static fn (string $domain): string => trim($domain),
        explode(',', (string) env('SAAS_CENTRAL_DOMAINS', 'localhost,127.0.0.1'))
    ))),
];
