<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoanDocument;
use Illuminate\Support\Facades\Storage;

class LoanDocumentController extends Controller
{
    public function download(LoanDocument $document)
    {
        $filePath = Storage::path("public/loan_documents/".$document->file);
        $headers = ['Content-Type: application/'. $document->extension];
        $fileName = time(). $document->extension;

        return response()->download($filePath, $fileName, $headers);

    }
}
