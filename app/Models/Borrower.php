<?php

namespace App\Models;

use App\Traits\MultiTenantModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrower extends Model
{
    use HasFactory;
    use MultiTenantModelTrait;

    protected $guarded = false;

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function type(){
        return $this->belongsTo(Option::class,'type_id');
    }

    public function accounts(){
        return $this->hasMany(BorrowerProduct::class, 'borrowers_id');
    }

}
