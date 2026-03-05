<?php

namespace App\Http\Livewire;

use App\Models\Loan;
use Livewire\Component;

class LoanBasicComponent extends Component
{
    public $current_address, $qualification, $family_members,
    $family_income, $family_expenditure, $loan_amount, $loan_term,
    $loan_rate, $loan_id;

    protected $rules = [
        'current_address' => 'required',
        'qualification' => 'required',
        'family_members' => 'required',
        'loan_amount' => 'required',
        'loan_term' => 'required',
        'loan_rate' => 'required',
    ];

    public function mount($loan_id)
    {
        $this->loan_id = $loan_id;

        $loan = Loan::find($loan_id);
        $this->current_address = $loan->current_address;
        $this->qualification = $loan->qualification;
        $this->family_members = $loan->family_members;
        $this->family_income = $loan->family_income;
        $this->family_expenditure = $loan->family_expenditure;
        $this->loan_amount = $loan->loan_amount;
        $this->loan_term = $loan->loan_term;
        $this->loan_rate = $loan->loan_rate;

    }

    public function render()
    {
        return view('livewire.loan-basic-component');
    }

    public function store(){
        $this->validate();
        //Initiate loan

       Loan::where('id', $this->loan_id)->update([
            'current_address' => $this->current_address,
            'qualification' => $this->qualification,
            'family_members' => $this->family_members,
            'family_income' => str_replace(',','',$this->family_income),
            'family_expenditure' => str_replace(',','',$this->family_expenditure),
            'loan_amount' => str_replace(',','',$this->loan_amount),
            'loan_term' => $this->loan_term,
            'loan_rate' => $this->loan_rate
        ]);

    }
}
