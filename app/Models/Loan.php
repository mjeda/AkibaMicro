<?php

namespace App\Models;

use App\Traits\MultiTenantModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;
    use MultiTenantModelTrait;

    protected $fillable = [
        'current_address', 'qualification', 'family_members','borrower_id',
        'family_income', 'family_expenditure', 'loan_amount', 'loan_term',
        'loan_rate', 'method','client_id'
    ];

    public function borrower(){
        return $this->belongsTo(Borrower::class);
    }

    public function loanAssets(){
        return $this->hasMany(LoanAsset::class);
    }

    public function loanDocuments(){
        return $this->hasMany(LoanDocument::class);
    }

    public function loanPurpose(){
        return $this->hasMany(LoanPurpose::class);
    }

    public function loanGuarantor(){
        return $this->hasMany(LoanGuarantor::class);
    }

    protected static function booted()
    {
        static::creating(function ($loan) {
            $loan->branch_id = isset(Auth()->branch_id) ? Auth()->branch_id: 1;
            $loan->user_id = Auth()->id() ?: 1;
        });
    }
}
