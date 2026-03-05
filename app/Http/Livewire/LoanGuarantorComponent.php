<?php

namespace App\Http\Livewire;

use App\Models\LoanGuarantor;
use Livewire\Component;

class LoanGuarantorComponent extends Component
{
    public $guarantors= null;
    public  $loan_id,
    $guarantor_type, $name, $contact, $age,
    $relative_name, $address, $permanent_address,
    $qualification, $relation, $monthly_income, $monthly_expenditure;

    protected  $rules = [
        'name' =>  'required',
        'contact' => 'required',
        'age' => 'required',
        'relative_name' => 'required',
        'address' => 'required',
        'permanent_address' => 'required',
        'qualification' => 'required',
        'relation' => 'required',
        'monthly_income' => 'required',
        'monthly_expenditure' => 'required'
    ];

    public function mount($loan_id){
        $this->loan_id = $loan_id;
    }

    public function store()
    {
        $this->validate();

        //store guarantor
        LoanGuarantor::create([
            'loan_id' =>  $this->loan_id,
            'guarantor_type' => 'Normal',
            'name' => $this->name,
            'contact' => $this->contact,
            'age' => $this->age,
            'relative_name' => $this->relative_name,
            'address' => $this->address,
            'permanent_address' => $this->permanent_address,
            'qualification' => $this->qualification,
            'relation' => $this->relation,
            'monthly_income' => str_replace(',','',$this->monthly_income),
            'monthly_expenditure' => str_replace(',','',$this->monthly_expenditure)
        ]);

        $this->reset([
            'guarantor_type',
            'name',
            'age',
            'relative_name',
            'address',
            'permanent_address',
            'qualification',
            'relation',
            'contact',
            'monthly_income',
            'monthly_expenditure',
        ]);

    }


    public function render()
    {
        $this->guarantors = LoanGuarantor::where('loan_id', $this->loan_id)->orderBy('id','desc')->get();
        return view('livewire.loan-guarantor-component');
    }
}
