<?php

namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Models\Account;
use App\Models\Borrower;
use App\Models\BorrowerProduct;
use App\Models\JournalEntry;
use App\Models\LoanSchedule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function balance_sheet(Request $request)
    {
        //calculated return based on financial year
        $start  = date('Y-01-01');
        $end =  date('Y-12-31');

        $filter = date('Y-m-d');
        if($request->ending_date){
            $filter =  $request->ending_date;
            $end = $filter;
        }

        $accounts =  Account::whereHas('transctions', function($item) use($filter){
            $item->where('value_date', '<=', $filter);
        })->get();

        $calculated = $accounts->whereIn('category',['Income Account'])->sum(function ($item) use($start, $end){
                return $item->balance($start, $end); }) -
            $accounts->whereIn('category',['Expenses Account'])->sum(function ($item) use($start, $end){
                return $item->balance($start, $end); });

        if($request->has('export')){
            return Excel::download(new ReportExport('reports.exportable.sheet_table',
                ['accounts'=> $accounts, 'calculated' => $calculated]), 'balance_sheet.xlsx');
        }


        return view('reports.balance_sheet', compact('accounts', 'calculated'));
    }

    public function trial_balance(Request $request)
    {
        $start = date('Y-m-d');
        $end = date('Y-m-d');
        $filter = date('Y-m-d');


        if($request->starting_date && $request->ending_date){
            $start =  $request->starting_date;
            $end = $request->ending_date;

            $filter =  $end;
        }

        $accounts =  Account::whereHas('transctions', function($item) use($filter){
            $item->where('value_date', '<=', $filter);
        })->get();

        $accounts_pl =  Account::whereHas('transctions', function($item) use($start, $end){
            $item->whereBetween('value_date',[$start, $end]);
        })->get();

        if($request->has('export')){
            return Excel::download(new ReportExport('reports.exportable.trial_balance_table',
                ['accounts'=> $accounts, 'account_pl' => $accounts_pl]), 'trial_balance.xlsx');
        }


        return view('reports.trial_balance', compact('accounts', 'accounts_pl'));
    }

    public function pl_statement(Request $request)
    {
        $start = date('Y-m-d');
        $end = date('Y-m-d');

        if($request->starting_date && $request->ending_date){
            $start =  $request->starting_date;
            $end = $request->ending_date;
        }

        $accounts =  Account::whereHas('transctions', function($item) use($start, $end){
            $item->whereBetween('value_date', [$start, $end]);
        })->get();

        if($request->has('export')){
            return Excel::download(new ReportExport('reports.exportable.pl_table',
                ['accounts'=> $accounts]), 'pl_statement.xlsx');
        }

        return view('reports.pl_statement', compact('accounts'));
    }

    public function account_statement(Request $request,$account_id , $relation_id){
        $start = date('Y-m-d');
        $end = date('Y-m-d');

        if($request->starting_date && $request->ending_date){
            $start =  $request->starting_date;
            $end = $request->ending_date;
        }

        $account =  Account::find($account_id);

        if($account->category == 'Current Asset' or $account->category == 'Expenses Account'){
            $entries = JournalEntry::select('document_no', 'debit','credit', 'value_date',
                DB::raw('@balance := @balance + IF(debit > 0, debit, -credit) AS balance'))
                ->from(DB::raw('journal_entries, (SELECT @balance := sum(debit - credit)) AS balanceStart'))
                ->where('account_id', $account_id)
                ->where('relation_id', $relation_id)
                ->whereBetween('value_date', [$start, $end])
                ->orderBy('value_date', 'asc')
                ->get();
        }else{
            $entries = JournalEntry::select('document_no', 'debit','credit', 'value_date',
                DB::raw('@balance := @balance + IF(credit > 0, credit, -debit) AS balance'))
                ->from(DB::raw('journal_entries, (SELECT @balance := 0) AS balanceStart'))
                ->where('account_id', $account_id)
                ->where('relation_id', $relation_id)
                ->whereBetween('value_date', [$start, $end])
                ->orderBy('value_date', 'asc')
                ->get();
        }

        if($request->has('export')){
            return Excel::download(new ReportExport('reports.exportable.account_statement_table',
                ['account'=> $account, 'entries' => $entries]), 'account_statement.xlsx');
        }


        return view('reports.account_statement', compact('entries', 'account'));
    }

    public function account_summary(Request $request, $type = null)
    {
        $start = date('Y-m-d');
        $end = date('Y-m-d');

       $user_id =  $request->user_id ?? \Auth::id();

        if($request->starting_date && $request->ending_date){
            $start =  $request->starting_date;
            $end = $request->ending_date;
        }

        $accounts =  Account::with(['transctions' => function($item) use($start, $end, $user_id){
           return $item->whereBetween('value_date',[$start, $end])->where('user_id', $user_id);

        }])->get();

        $users = User::all();
        $selected_user = User::find($user_id);

        if($type == 'collection'){
            return view('reports.collection_details', compact('accounts', 'users','selected_user'));
        }

//        if($request->has('export')){
//            return Excel::download(new ReportExport('reports.exportable.account_summary_table',
//                ['accounts'=> $accounts, 'users' => $users]), 'accounts_summary.xlsx');
//        }

        return view('reports.account_summary', compact('accounts', 'users'));
    }

    public function collection_details(Request $request)
    {
       return $this->account_summary($request, 'collection');
    }

    public function collection(Request $request)
    {
        $end = date('Y-m-d');


        $user_id =  $request->user_id ?? \Auth::id();

        if($request->ending_date){
            $end = $request->ending_date;
        }

        $selected_user = User::find($user_id);
        $users = User::all();

        $entries = JournalEntry::with('account')
            ->whereHas('ledger', function($ledger){
                return $ledger->where('group', 'Cash');
            })
            ->where('debit', '>', 0)
            ->where('value_date', $end)
            ->where('user_id', $user_id)->get();


        return view('reports.collection', compact('entries', 'selected_user', 'users'));
    }

    public function borrowers_ledger(Request $request)
    {
       $borrowers = Borrower::with('accounts','accounts.products')->get();

        if($request->has('export')){
            return Excel::download(new ReportExport('reports.exportable.ledgers_table',
                ['borrowers'=> $borrowers]), 'borrowers_ledger.xlsx');
        }

        return view('reports.borrower_ledger', compact('borrowers'));
    }

    public function loan_outstanding(Request $request)
    {
        $accounts = BorrowerProduct::with( 'application', 'borrowers')->whereHas('products', function ($item){
            $item->where('type','Loan');
        })->get();

        if($request->has('export')){
            return Excel::download(new ReportExport('reports.exportable.outstanding_table',
                ['accounts'=> $accounts]), 'outstanding_loans.xlsx');
        }

      return view('reports.outstanding_loan', compact('accounts'));
    }

    public function overdue_repayment(Request $request)
    {
        $schedules = LoanSchedule::with('loan_relation', 'loan_relation.borrowers')
            ->where('date' ,'<', date('Y-m-d'))->get();

        if($request->has('export')){
            return Excel::download(new ReportExport('reports.exportable.overdue_table',
                ['schedules'=> $schedules]), 'overdue_repayments.xlsx');
        }

        return view('reports.overdue_repayment', compact('schedules'));
    }
}
