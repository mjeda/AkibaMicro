<?php

namespace App\Models;

use App\Traits\MultiTenantModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanSchedule extends Model
{
    use HasFactory;
    use MultiTenantModelTrait;

    protected $fillable = [
        'borrower_product_id',
        'date',
        'payment',
        'profit',
        'principal',
        'client_id'
    ];

    protected $dates = [
        'date'
    ];

    public function loan_relation()
    {
        return $this->belongsTo(BorrowerProduct::class, 'borrower_product_id');
    }

    public function payments(){
        return $this->hasMany(JournalEntry::class, 'reference_no')->whereHas('ledger', function($account){
            $account->whereIn('category', ['Current Asset','Income Account']);
        });
    }

    public function principal_payments(){
        return $this->hasMany(JournalEntry::class, 'reference_no')->whereHas('ledger', function($account){
            $account->where('category', 'Current Asset');
        });
    }

    public function profit_payments(){
        return $this->hasMany(JournalEntry::class, 'reference_no')->whereHas('ledger', function($account){
            $account->where('category', 'Income Account');
        });
    }
}
