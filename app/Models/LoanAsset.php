<?php

namespace App\Models;

use App\Traits\MultiTenantModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanAsset extends Model
{
    use HasFactory;
    use MultiTenantModelTrait;

    protected $fillable = [
        'loan_id',
        'ownership',
        'particular',
        'quantity',
        'value',
        'location',
        'client_id'
    ];

    protected static function booted()
    {
        static::creating(function ($asset) {
            $asset->branch_id = isset(Auth()->branch_id) ? Auth()->branch_id: 1;
            $asset->user_id = Auth()->id() ?: 1;
        });
    }

    public function loan(){
        return $this->belongsTo(Loan::class);
    }
}
