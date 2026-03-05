<?php

namespace App\Models;

use App\Traits\MultiTenantModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanGuarantor extends Model
{
    use HasFactory;
    use MultiTenantModelTrait;

    protected $fillable = [
          'loan_id',
          'guarantor_type',
          'name',
          'age',
          'relative_name',
          'address',
          'permanent_address',
          'qualification',
          'relation',
          'contact',
          'monthly_income',
          'monthly_expenditure',
          'client_id'
    ];

    protected static function booted()
    {
        static::creating(function ($guarantor) {
            $guarantor->branch_id = isset(Auth()->branch_id) ? Auth()->branch_id: 1;
            $guarantor->user_id = Auth()->id() ?: 1;
        });
    }

    public function loan(){
        return $this->belongsTo(Loan::class);
    }
}
