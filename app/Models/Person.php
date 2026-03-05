<?php

namespace App\Models;

use App\Traits\MultiTenantModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    use HasFactory;
    use MultiTenantModelTrait;

    protected $fillable = [
        "relation_id",
        "name",
        "phone",
        "address",
        "permanent_address",
        "house_number",
        "remark",
        "branch_id",
        "user_id",
        "client_id"
    ];
}
