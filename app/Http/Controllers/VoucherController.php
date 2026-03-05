<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Voucher;
use App\services\DoubleEntryService;
use Illuminate\Http\Request;

class VoucherController extends Controller
{

    public function index()
    {
        return view('expenses.vouchers.index',  ['vouchers' => Voucher::orderBy('id', 'desc')->paginate(50)]);
    }


    public function create()
    {
        return view('expenses.vouchers.create', ['ledgers' => Account::all()]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'payment_method' => 'required',
            'amount' => 'required',
            'expense_account' => 'required',
            'beneficiary' => 'required',
            'memo' => 'required',
            'date' => 'required',
        ]);

        //Create Voucher
        Voucher::create([
            'value_date' => $request->date,
            'beneficiary' => $request->beneficiary,
            'payment_method' => $request->payment_method,
            'expenses_account' => $request->expense_account,
            'amount' =>  str_replace(',', '', $request->amount),
            'description' => $request->memo,
        ]);


        return back()->with('success', 'Voucher Created');

    }


    public function process(Request $request, Voucher $voucher)
    {
        if($request->action == 'approve'){
            if($voucher->status == 'CREATED'){
            //Post transaction
            DoubleEntryService::post_transaction(
                date('Y-m-d'),
                $voucher->expenses_account,
                $voucher->payment_method,
                $voucher->amount,
                $voucher->description .' Voucher#'. $voucher->id
            );

                $voucher->status = 'APPROVED';
                $voucher->save();
            }
        }else{
            if($voucher->status == 'CREATED'){
                $voucher->status = 'REJECTED';
                $voucher->save();
            }
        }

        return back()->with('success', 'Voucher marked as '. $voucher->status);
    }

}
