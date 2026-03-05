<?php

namespace App\Http\Livewire;

use App\Models\LoanPurpose;
use Livewire\Component;

class LoanPurposeComponent extends Component
{

    public $type, $title, $address, $rented, $tax_payer, $tin, $experience,
        $license_no, $license_expire, $bank_name, $bank_account,$bank_branch, $loan_id;

    protected $rules =  [
        'title' => 'required',
        'address' => 'required',
    ];

    public function mount($loan_id)
    {
        $this->loan_id = $loan_id;

        $purpose = LoanPurpose::where('loan_id', $this->loan_id)->first();

        if($purpose){
            $this->type = $purpose->type;
            $this->title = $purpose->title;
            $this->address = $purpose->address;
            $this->rented = $purpose->rented;
            $this->tax_payer = $purpose->tax_payer;
            $this->tin = $purpose->tin;
            $this->experience = $purpose->experience;
            $this->license_no = $purpose->license_no;
            $this->license_expire = $purpose->license_expire;
            $this->bank_name = $purpose->bank_name;
            $this->bank_account = $purpose->bank_account;
            $this->bank_branch = $purpose->bank_branch;
        }


    }

    public function render()
    {
        return view('livewire.loan-purpose-component');
    }

    public function store()
    {
        $this->validate();

        //create purpose
        $purpose =  LoanPurpose::where('loan_id', $this->loan_id)->first();
        if($purpose){
            LoanPurpose::where('loan_id', $this->loan_id)->update([
                'loan_id' => $this->loan_id,
                'type' => 1,
                'title' => $this->title,
                'address' => $this->address,
                'rented' => $this->rented,
                'tax_payer' => $this->tax_payer,
                'tin' => $this->tin,
                'experience' => $this->experience,
                'license_no' => $this->license_no,
                'license_expire' => $this->license_expire,
                'bank_name' => $this->bank_name,
                'bank_account' => $this->bank_account,
                'bank_branch' => $this->bank_branch
            ]);
        }else{
            LoanPurpose::create([
                'loan_id' => $this->loan_id,
                'type' => 1,
                'title' => $this->title,
                'address' => $this->address,
                'rented' => $this->rented,
                'tax_payer' => $this->tax_payer,
                'tin' => $this->tin,
                'experience' => $this->experience,
                'license_no' => $this->license_no,
                'license_expire' => $this->license_expire,
                'bank_name' => $this->bank_name,
                'bank_account' => $this->bank_account,
                'bank_branch' => $this->bank_branch
            ]);
        }



    }
}
