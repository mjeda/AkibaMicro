<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\MemoFile;
use App\services\DoubleEntryService;
use Illuminate\Http\Request;

class TransferController extends Controller
{
    public function index()
    {
        $entries = JournalEntry::with('branch','user','ledger')->whereHas('ledger',function($query){
        return $query->whereIn('group', ['Bank', 'Cash']);
    })->orderBy('id','desc')->paginate(30);
        $ledgers =  Account::whereIn('group', ['Bank', 'Cash'])->get();
        return view('transfers.index', compact('entries','ledgers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'debit' => 'required',
            'credit' => 'required',
            'amount' => 'required',
            'memo' => 'required',
            'date' => 'required',
        ]);


        //post transaction
        $document = DoubleEntryService::post_transaction(
            $request->date,
            $request->debit,
            $request->credit,
            str_replace(',', '', $request->amount),
            $request->memo,
            null,
            null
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


        return back()->with('success', 'Transfer completed');

    }
}
