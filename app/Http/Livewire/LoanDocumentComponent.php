<?php

namespace App\Http\Livewire;

use App\Models\LoanDocument;
use Livewire\Component;
use Livewire\WithFileUploads;

class LoanDocumentComponent extends Component
{
    use WithFileUploads;

    public $files, $title, $file, $loan_id;

    public function mount($loan_id)
    {
        $this->loan_id = $loan_id;
    }

    public function upload()
    {
        $this->validate([
            'file' => 'image|max:9024', // 9MB Max
        ]);

       $this->file->store('public/loan_documents');
        $path =  $this->file->hashName();

        LoanDocument::create([
            'title' => $this->title,
            'file'  => $path,
            'extension' => $this->file->extension(),
            'size' => $this->file->getSize(),
            'loan_id' => $this->loan_id
        ]);

        $this->reset([
            'file','title','extension','size'
        ]);
    }

    public function render()
    {
        $this->files=  LoanDocument::where('loan_id', $this->loan_id)->get();
        return view('livewire.loan-document-component');
    }
}
