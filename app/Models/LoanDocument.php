<?php

namespace App\Models;

use App\Traits\MultiTenantModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanDocument extends Model
{
    use HasFactory;
    use MultiTenantModelTrait;

    protected $fillable = [
        'file','title','extension','size','loan_id','client_id'
    ];

    protected static function booted()
    {
        static::creating(function ($document) {
            $document->branch_id = isset(Auth()->branch_id) ? Auth()->branch_id: 1;
            $document->user_id = Auth()->id() ?: 1;
        });
    }

    public function loan(){
        return $this->belongsTo(Loan::class);
    }
}
