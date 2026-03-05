<?php

namespace App\Models;

use App\Traits\MultiTenantModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    use HasFactory;
    use MultiTenantModelTrait;

    protected $fillable = [
        'borrower_id',
        'relation_id',
        'account_id',
        'document_no',
        'reference_no',
        'debit',
        'credit',
        'description',
        'branch_id',
        'user_id',
        'value_date',
        'client_id'
    ];

    protected $dates = ['value_date'];

    public function account(){
        return $this->belongsTo(BorrowerProduct::class, 'relation_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function memoFile(){
        return $this->hasOne(MemoFile::class, 'document_number', 'document_no');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function ledger(){
        return $this->belongsTo(Account::class, 'account_id');
    }

    public function pair(){
        return $this->belongsTo(JournalEntry::class, 'document_no', 'document_no')
            ->where('account_id','!=', $this->account_id);
    }
    public function pair_all(){  //Not attached to specific ledger category
        return $this->hasOne(JournalEntry::class, 'document_no', 'document_no');
    }

    protected static function booted()
    {
        static::creating(function ($entry) {
            $entry->branch_id = isset(Auth()->branch_id) ? Auth()->branch_id: 1;
            $entry->user_id = Auth()->id() ?: 1;
        });
    }

}
