<?php

namespace App\Models;

use App\Traits\MultiTenantModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemoFile extends Model
{
    use HasFactory;
    use MultiTenantModelTrait;

    protected $guarded = false;
}
