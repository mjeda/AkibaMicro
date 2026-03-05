<?php

namespace App\Models;

use App\Traits\MultiTenantModelTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanComment extends Model
{
    use HasFactory;
    use MultiTenantModelTrait;

    protected $fillable = ['comment', 'loan_id','client_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }


    protected static function booted()
    {
        static::creating(function ($comment) {
            $comment->branch_id = isset(Auth()->branch_id) ? Auth()->branch_id: 1;
            $comment->user_id = Auth()->id() ?: 1;
        });
    }
}
