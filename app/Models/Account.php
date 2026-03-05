<?php

namespace App\Models;

use App\Traits\MultiTenantModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;
    use MultiTenantModelTrait;

    protected $fillable = ["code", "name", "group", "category", "branch_id", "user_id","client_id"];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function transctions(){
        return $this->hasMany(JournalEntry::class, 'account_id');
    }

    public function balance($start = null, $end=null)
    {
        $balance = 0;

        if($start && $end){
            $transctions = $this->transctions->whereBetween('value_date', [$start, $end]);
        }elseif($start == null and $end != null) {
            dd('here');
            $transctions = $this->transctions->where('value_date','<=',$end);
        }else{
            $transctions =  $this->transctions;
        }

        foreach ($transctions as $transaction){

            if($this->category == 'Current Asset' or  $this->category == 'Expenses Account'){
                $balance = $balance + ($transaction->debit - $transaction->credit);
            }else{
                $balance = $balance + ($transaction->credit -  $transaction->debit);
            }
        }

        return $balance;
    }

}
