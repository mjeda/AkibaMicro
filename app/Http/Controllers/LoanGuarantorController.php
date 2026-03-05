<?php

namespace App\Http\Controllers;

use App\Models\LoanGuarantor;
use Illuminate\Http\Request;

class LoanGuarantorController extends Controller
{
    public function show($guarantor)
    {
        return response()->json(LoanGuarantor::findOrFail($guarantor), 200);
    }
}
