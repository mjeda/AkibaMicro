<?php

namespace App\Http\Controllers;

use App\Jobs\SmsJob;
use App\Models\Account;
use App\Models\Borrower;
use App\Models\BorrowerProduct;
use App\Models\JournalEntry;
use App\Models\MemoFile;
use App\Models\Product;
use App\services\DoubleEntryService;
use Illuminate\Http\Request;

class JournalController extends Controller
{

    public function index()
    {
        $entries = JournalEntry::with('branch','user','ledger')->orderBy('id','desc')->paginate(30);
        $ledgers =  Account::all();
        return view('journals.index', compact('entries','ledgers'));
    }

    public function store_general(Request $request)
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


        return back()->with('success', 'Transaction Posted');

    }


    public function store($borrower_id, Request $request)
    {
        $request->validate([
            'payment_method' => 'required',
            'amount' => 'required',
            'transaction' => 'required',
            'memo' => 'required',
            'date' => 'required',
            'relation_id' => 'required',
            'account_id' => 'required'
        ]);

        $debit = $request->payment_method;
        $credit = $request->account_id;
        $message = 'Kuweka';

        if($request->transaction == 'Withdrawal'){
            $credit = $request->payment_method;
            $debit = $request->account_id;

            $message = 'Kutoa';
        }

        //post transaction
        $document_no = DoubleEntryService::post_transaction(
            $request->date,
            $debit,
            $credit,
            str_replace(',', '', $request->amount),
            $request->memo,
            $borrower_id,
            $request->relation_id
        );

        $borrower = Borrower::find($borrower_id);
        $product = BorrowerProduct::find($request->relation_id);


        //dispatch message
        $this->dispatch(new SmsJob('Habari! Umefanikiwa '.
            $message. ' katika akaunti yako ya  '.$product->products->name .' kiasi ni Tsh.'. $request->amount. ' Kumb:'.$document_no , $borrower->phone1));


        return back()->with('success', 'Transaction Posted');

    }


    public function destroy(JournalEntry $entry)
    {
        $entries = JournalEntry::where('document_no', $entry->document_no)->get();
        $amount = $debit = $credit = null;
        foreach ($entries as $e){
            if($e->debit > 0){
                $debit = $e->account_id;
                $amount = $e->debit;
            }else{
                $credit = $e->account_id;
            }
        }

        //post transaction
       DoubleEntryService::post_transaction(
            date('Y-m-d'),
            $credit,
            $debit,
            $amount,
            $entry->description . ' Reversed by '. auth()->user()->username,
            $entry->borrower_id,
            $entry->relation_id
        );

        return back()->with('success', 'Transaction Reversed');
    }
}
