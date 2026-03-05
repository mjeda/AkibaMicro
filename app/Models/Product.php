<?php

namespace App\Models;

use App\Traits\MultiTenantModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    use MultiTenantModelTrait;

    protected $fillable = ["name", "type", "account_id","interest_account","client_id"];

    public function account(){
        return $this->belongsTo(Account::class, 'account_id');
    }

    public function profit_account(){
        return $this->belongsTo(Account::class, 'interest_account');
    }
}
