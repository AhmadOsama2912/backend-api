<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Plan;
use App\Models\Product;
use App\Models\Subscription;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantSaasTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_returns_only_the_current_tenant_data(): void
    {
        $alpha = $this->createActiveTenant('alpha');
        $beta = $this->createActiveTenant('beta');

        $alphaCategory = Category::query()->create([
            'tenant_id' => $alpha->id,
            'name' => 'Burgers',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Product::query()->create([
            'tenant_id' => $alpha->id,
            'category_id' => $alphaCategory->id,
            'name' => 'Classic Burger',
            'description' => 'Beef burger',
            'price' => 8.5,
            'is_active' => true,
        ]);

        $betaCategory = Category::query()->create([
            'tenant_id' => $beta->id,
            'name' => 'Pizza',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Product::query()->create([
            'tenant_id' => $beta->id,
            'category_id' => $betaCategory->id,
            'name' => 'Margherita',
            'description' => 'Cheese pizza',
            'price' => 9.5,
            'is_active' => true,
        ]);

        $response = $this
            ->withHeader('X-Tenant-Slug', 'alpha')
            ->getJson('/api/storefront');

        $response
            ->assertOk()
            ->assertJsonPath('tenant.slug', 'alpha')
            ->assertJsonCount(1, 'categories')
            ->assertJsonPath('categories.0.name', 'Burgers')
            ->assertJsonCount(1, 'categories.0.products')
            ->assertJsonMissing(['name' => 'Pizza'])
            ->assertJsonMissing(['name' => 'Margherita']);
    }

    public function test_expired_subscription_blocks_tenant_api_access(): void
    {
        $tenant = Tenant::query()->create([
            'name' => 'Expired Restaurant',
            'slug' => 'expired',
            'status' => 'active',
        ]);

        $plan = Plan::query()->create([
            'name' => 'Basic',
            'price' => 49,
            'features' => ['website' => true],
        ]);

        Subscription::query()->create([
            'tenant_id' => $tenant->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => now()->subMonth(),
            'ends_at' => now()->subDay(),
        ]);

        $response = $this
            ->withHeader('X-Tenant-Slug', 'expired')
            ->getJson('/api/tenant');

        $response
            ->assertStatus(402)
            ->assertJsonPath('message', 'Tenant subscription is expired or inactive.');
    }

    public function test_dashboard_product_creation_is_forced_into_current_tenant_scope(): void
    {
        $alpha = $this->createActiveTenant('alpha');
        $beta = $this->createActiveTenant('beta');

        $alphaCategory = Category::query()->create([
            'tenant_id' => $alpha->id,
            'name' => 'Desserts',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Category::query()->create([
            'tenant_id' => $beta->id,
            'name' => 'Drinks',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $response = $this
            ->withHeader('X-Tenant-Slug', 'alpha')
            ->postJson('/api/dashboard/products', [
                'category_id' => $alphaCategory->id,
                'name' => 'Chocolate Cake',
                'description' => 'Slice of cake',
                'price' => 5.25,
                'is_active' => true,
            ]);

        $response
            ->assertCreated()
            ->assertJsonPath('tenant_id', $alpha->id)
            ->assertJsonPath('category.id', $alphaCategory->id);

        $this->assertDatabaseHas('products', [
            'tenant_id' => $alpha->id,
            'name' => 'Chocolate Cake',
        ]);

        $this->assertDatabaseMissing('products', [
            'tenant_id' => $beta->id,
            'name' => 'Chocolate Cake',
        ]);
    }

    private function createActiveTenant(string $slug): Tenant
    {
        $tenant = Tenant::query()->create([
            'name' => ucfirst($slug).' Restaurant',
            'slug' => $slug,
            'status' => 'active',
        ]);

        $plan = Plan::query()->firstOrCreate(
            ['name' => 'Professional'],
            ['price' => 99, 'features' => ['website' => true, 'mobile_app' => true]]
        );

        Subscription::query()->create([
            'tenant_id' => $tenant->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addMonth(),
        ]);

        return $tenant;
    }
}
