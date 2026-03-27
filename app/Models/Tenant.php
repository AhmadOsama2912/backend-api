<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tenant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'status',
    ];

    public function domains(): HasMany
    {
        return $this->hasMany(TenantDomain::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function settings(): HasOne
    {
        return $this->hasOne(TenantSetting::class);
    }

    public function pages(): HasMany
    {
        return $this->hasMany(Page::class);
    }

    public function branches(): HasMany
    {
        return $this->hasMany(Branch::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function currentSubscription(?CarbonInterface $now = null): ?Subscription
    {
        return $this->subscriptions()
            ->with('plan')
            ->currentlyActive($now)
            ->latest('starts_at')
            ->first();
    }

    public function hasActiveSubscription(?CarbonInterface $now = null): bool
    {
        return $this->currentSubscription($now) !== null;
    }

    public function isAccessible(?CarbonInterface $now = null): bool
    {
        return $this->status === 'active' && $this->hasActiveSubscription($now);
    }
}
