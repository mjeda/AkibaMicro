<?php

namespace App\Http\Controllers;

use App\Jobs\SmsJob;
use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\MemoFile;
use App\services\DoubleEntryService;
use Illuminate\Http\Request;

class IncomeController extends Controller
{

    public function index()
    {
        $entries =  JournalEntry::with('pair','ledger','user','branch')->whereHas('ledger', function ($item){
            $item->where('category', 'Income Account');
        })->orderBy('id','desc')->paginate(50);

       return view('income.index', compact('entries'));
    }

    public function show($id)
    {
        $entry = JournalEntry::with('pair','ledger','user','branch')->find($id);
        return view('income.show', compact('entry'));
    }


    public function create()
    {
        return view('income.create', ['ledgers' => Account::all()]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'payment_method' => 'required',
            'amount' => 'required',
            'income_account' => 'required',
            'memo' => 'required',
            'date' => 'required',
        ]);

        //post transaction
       $document =  DoubleEntryService::post_transaction(
            $request->date,
            $request->payment_method,
            $request->income_account,
            str_replace(',', '', $request->amount),
            $request->memo
        );

        //add file if exist
        if($request->attachment){
            $request->validate([
                'file' => 'max:10000|mimes:doc,docx,jpg,png,pdf', // 10MB Max
            ]);
            $request->attachment->store('public/memo');
            $path =  $request->attachment->hashName();

            MemoFile::create([
                'document_number' => $document,
                'path'            => $path
            ]);
        }

        if($request->filled('phone')){
            //dispatch message
            $this->dispatch(new SmsJob('Umefanikiwa kulipia '. Account::find( $request->income_account)->name .' kiasi ni Tsh'.$request->amount
                , $request->phone));
        }


        return back()->with('success', 'Income Posted');
    }


    public function destroy($id)
    {
        //
    }
}
