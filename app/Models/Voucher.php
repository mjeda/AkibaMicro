<?php

namespace App\Models;

use App\Traits\MultiTenantModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;
    use MultiTenantModelTrait;

    protected $fillable = [
        'value_date',
        'beneficiary',
        'payment_method',
        'expenses_account',
        'amount',
        'description',
        'client_id'
        ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function receiving_ledger(){
        return $this->belongsTo(Account::class, 'expenses_account');
    }

    public function paying_ledger(){
        return $this->belongsTo(Account::class, 'payment_method');
    }

    protected static function booted()
    {
        static::creating(function ($voucher) {
            $voucher->branch_id = isset(Auth()->branch_id) ? Auth()->branch_id: 1;
            $voucher->user_id = Auth()->id() ?: 1;
        });
    }
}
