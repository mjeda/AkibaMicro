<?php

namespace App\Http\Controllers;

use App\Models\Borrower;
use App\Models\BorrowerProduct;
use App\Models\JournalEntry;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $borrowers = Borrower::all();
        $loans = Loan::with('borrower')->orderBy('id', 'desc')->limit(5)->get();
        $loans_issued = BorrowerProduct::whereHas('products', function ($item){
            $item->where('type', 'Loan');
        })->get();

        return view('home', compact('borrowers','loans', 'loans_issued'));
    }

    public function collection_data()
    {
       $entries = JournalEntry::whereHas('ledger', function($query){
           return $query->where('category', 'Income Account');
       })->whereYear('value_date', date('Y'))->get()->groupBy(function($val) {
           return Carbon::parse($val->value_date)->format('m');
       });

      $result = array();
        foreach ($entries as $key => $value) {
            $result[] = [
                'month' => $key,
                'total' => round($value->sum('credit') - $value->sum('debit'), 2)
            ];
      }
      return $result;
    }

    public function revenue_data()
    {
        $revenues= JournalEntry::whereHas('ledger', function($query){
            return $query->where('category', 'Income Account');
        })->whereYear('value_date', date('Y'))->get()->groupBy(function($val) {
            return Carbon::parse($val->value_date)->format('m');
        });

        $expenses= JournalEntry::whereHas('ledger', function($query){
            return $query->where('category', 'Expenses Account');
        })->whereYear('value_date', date('Y'))->get()->groupBy(function($val) {
            return Carbon::parse($val->value_date)->format('m');
        });

        $result = array();
        foreach ($revenues as $key => $value) {
            $result[] = [
                'month' => $key,
                'revenue' => round(   $value->sum('credit') - $value->sum('debit') , 2)
            ];
        }

        foreach ($expenses as $key => $value) {
            $result[] = [
                'month' => $key,
                'expense' => round(   $value->sum('debit') - $value->sum('credit'), 2)
            ];
        }


        return $result;
    }
}
