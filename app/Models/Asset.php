<?php

namespace App\Models;

use App\Traits\MultiTenantModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asset extends Model
{
    use HasFactory;
    use MultiTenantModelTrait;

    protected $guarded =false;

    public function category()
    {
        return $this->belongsTo(Option::class)->where("type", "asset category");
    }

    public function location()
    {
        return $this->belongsTo(Option::class)->where("type", "asset location");
    }

    public function department()
    {
        return $this->belongsTo(Option::class)->where("type", "asset department");
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
