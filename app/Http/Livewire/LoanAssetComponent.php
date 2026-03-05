<?php

namespace App\Http\Livewire;

use App\Models\LoanAsset;
use Livewire\Component;

class LoanAssetComponent extends Component
{
    public $loan_id, $assets, $ownership, $particular, $quantity, $value, $location;

    protected $rules =  [
        'ownership' => 'required',
        'particular' => 'required',
        'quantity' => 'required',
        'value' => 'required',
        'location' => 'required'
    ];

    public function mount($loan_id)
    {
        $this->loan_id =  $loan_id;
    }

    public function store(){
        $this->validate();

        LoanAsset::create( [
            'loan_id' => $this->loan_id,
            'ownership' => $this->ownership,
            'particular' => $this->particular,
            'quantity' => $this->quantity,
            'value' => $this->value,
            'location' => $this->location
        ]);

        $this->reset([
            'ownership',
            'particular',
            'quantity',
            'value',
            'location'
        ]);

    }
    public function render()
    {
        $this->assets = LoanAsset::where('loan_id', $this->loan_id)->get();
        return view('livewire.loan-asset-component');
    }
}
