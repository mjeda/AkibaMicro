<?php

namespace App\Http\Livewire;

use App\Models\LoanComment;
use Livewire\Component;

class LoanCommentComponent extends Component
{
    public $comment, $comments, $loan_id;

    protected $rules =[
        'comment' => 'required'
    ];

    public function mount($loan_id)
    {
        $this->loan_id =  $loan_id;

    }

    public function store()
    {
       $this->validate();

       LoanComment::create([
           'comment' => $this->comment,
           'loan_id' => $this->loan_id
       ]);
       $this->reset('comment');
    }

    public function destroy($comment_id)
    {
        $comment =  LoanComment::find($comment_id);
        $comment->delete();
    }
    public function render()
    {
        $this->comments = LoanComment::with('user','loan')->where('loan_id', $this->loan_id)->orderBy('id','desc')->get();
        return view('livewire.loan-comment-component');
    }
}
