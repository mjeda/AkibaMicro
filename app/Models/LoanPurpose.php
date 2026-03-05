<?php

namespace App\Models;

use App\Traits\MultiTenantModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanPurpose extends Model
{
    use HasFactory;
    use MultiTenantModelTrait;

    protected $fillable = [
        'loan_id',
        'type',
        'title',
        'address',
        'rented',
        'tax_payer',
        'tin',
        'experience',
        'license_no',
        'license_expire',
        'bank_name',
        'bank_account',
        'bank_branch',
        'client_id'
    ];

    protected static function booted()
    {
        static::creating(function ($purpose) {
            $purpose->branch_id = isset(Auth()->branch_id) ? Auth()->branch_id: 1;
            $purpose->user_id = Auth()->id() ?: 1;
        });
    }

    public function loan(){
        return $this->belongsTo(Loan::class);
    }

    public function option(){
        return $this->belongsTo(Option::class, "type");
    }
}
