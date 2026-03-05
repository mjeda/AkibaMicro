<?php

namespace App\Http\Controllers;

use App\Models\LoanPurpose;
use Illuminate\Http\Request;

class LoanPurposeController extends Controller
{
    public function show($purpose)
    {
        return response()->json(LoanPurpose::with("option")->findOrFail($purpose), 200);
    }
}
