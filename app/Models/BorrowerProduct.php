<?php

namespace App\Models;

use App\Traits\MultiTenantModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BorrowerProduct extends Model
{
    use HasFactory;
    use MultiTenantModelTrait;

    protected $fillable = ['borrowers_id', 'products_id', 'loan_id', 'account_no'];

    public function products()
    {
        return $this->belongsTo(Product::class);
    }

    public function application(){
        return $this->belongsTo(Loan::class, 'loan_id');
    }

    public function borrowers(){
        return $this->belongsTo(Borrower::class);
    }

    public function transactions(){
        return $this->hasMany(JournalEntry::class,'relation_id')->where('account_id', $this->products->account_id);
    }

    public function child_transactions(){
        return $this->hasMany(JournalEntry::class,'relation_id')->where('account_id', $this->products->interest_account);
    }

    public function loan_paid()
    {
        return  $this->transactions->sum('credit') + $this->child_transactions->sum('credit');
    }

    public function loan_balance()
    {
        return $this->transactions->sum('debit')-$this->transactions->sum('credit');
    }

    public function interest_balance($method)
    {
       $loan =  $this->application;

        if($method == 'Flat Rate'){
            $interest = loan_summary($this->grated_loan(),$loan->loan_rate, $loan->loan_term)['profit'];

        }else{
            $terms = $loan->loan_term / 12;
            $interest = r_loan_summary($this->grated_loan(),$loan->loan_rate, $terms)['profit'];
        }


        return $interest - $this->child_transactions->sum('credit');
    }

    public function grated_loan()
    {
        return $this->transactions->sum('debit');
    }

    public function balance($start = null, $end=null)
    {
        $balance = 0;

        if($start && $end){
            $transctions = $this->transactions->whereBetween('value_date', [$start, $end]);
        }else{
            $transctions =  $this->transactions;
        }


        foreach ($transctions as $transaction){

            if($transaction->ledger->category == 'Current Asset' or  $transaction->ledger->category == 'Expenses Account'){
                $balance = $balance + ($transaction->debit - $transaction->credit);

            }else{
                $balance = $balance + ($transaction->credit -  $transaction->debit);
            }
        }

        if($this->application){
            return $balance + $this->interest_balance($this->application->method);
        }

        return $balance;
    }
}
