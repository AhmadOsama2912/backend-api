<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenantSetting extends Model
{
    use BelongsToTenant, HasFactory;

    protected $primaryKey = 'tenant_id';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'tenant_id',
        'app_name',
        'logo',
        'primary_color',
        'secondary_color',
    ];
}
