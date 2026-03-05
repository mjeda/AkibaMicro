<?php

namespace App\Http\Controllers;

use App\Jobs\SmsJob;
use App\Models\Account;
use App\Models\Borrower;
use App\Models\BorrowerProduct;
use App\Models\JournalEntry;
use App\Models\Loan;
use App\Models\LoanSchedule;
use App\Models\Product;
use App\services\DoubleEntryService;
use Dotenv\Parser\Entry;
use Illuminate\Http\Request;

class LoanController extends Controller
{

    public $repayment_counts, $total_repayment = 0;

    public function index()
    {
        $loans = Loan::with('borrower')->orderBy('id', 'desc')->paginate();

        return view('loans.index', compact('loans'));
    }

    public function show($relation_id){

        $accounts =  Account::where('category','Current Asset')->get();

        $relation = BorrowerProduct::where('id', $relation_id)->first();

        $loan = Loan::find($relation->loan_id);

        $schedules  =  LoanSchedule::with('payments')->where('borrower_product_id', $relation->id)->get();

        $receipts =  LoanSchedule::with(['payments' => function ($payment){
            return $payment->where('credit', '>', 0);
        }])->whereHas('payments', function ($payment){
                $payment->value_date = date('Y-m-d');
            })->where('borrower_product_id', $relation->id)->get();

        $receipt_transactions = [];
        if($receipts){
            foreach ($receipts as $schedule){
                if($schedule->payments){
                    foreach ($schedule->payments as $payment){
                        $receipt_transactions[] =  $payment;
                    }
                }
            }
        }

        $receipt_payments = collect($receipt_transactions)->groupBy(function($pay) {
            return $pay->value_date->toDateTimeString();
        });

        return view('loans.show', compact('accounts', 'loan', 'schedules', 'receipt_payments'));
    }


    public function create(Request $request, $borrower_id, $loan_id = null)
    {
        $borrower = Borrower::find($borrower_id);
        $products = Product::where('type','Loan')->get();
        $accounts =  Account::where('category','Current Asset')->get();

        if(!$loan_id){
            //initiate new loan
            $loan = Loan::create(['borrower_id' => $borrower->id]);
            $loan_id = $loan->id;
            if($request->view == 'edit'){
                return redirect()->route('loan.create', [$borrower_id, $loan_id, 'view' => 'edit']);
            }else{
                return redirect()->route('loan.create', [$borrower_id, $loan_id]);
            }

        }

        $loan = Loan::find($loan_id);

        return view('loans.create',compact('borrower','accounts', 'loan', 'products'));

    }

    public function process($process, $loan_id): \Illuminate\Http\RedirectResponse
    {
        $loan = Loan::find($loan_id);
        if($loan){
            if($process == 'approve'){
                $loan->status = 'APPROVED';
                //dispatch message
                $phone = $loan->borrower->phone1;
                $this->dispatch(new SmsJob('Hongera! Ndugu mteja, maombi yako ya mkopo yamekubaliwa. Tutawasiliana nawe tena kwa utaratibu unaofata.
                Ahsante na siku njema', $phone));
            }else{
                $loan->status = 'REJECTED';
                //dispatch message
                $phone = $loan->borrower->phone1;
                $this->dispatch(new SmsJob('Pole! Maombi yako ya mkopo yamekataliwa, kupata maelezo zaidi fika Ofisi za TAQWA', $phone));
            }
           $loan->save();
        }
        return back()->with('success', 'Loan marked as '. $loan->status);
    }

    public function schedule(Request $request): string
    {
        if($request->loan_method == 'Flat Rate'){
            return loan_schedule_html($request->amount, $request->rate, $request->term, $request->repayment);
        }else{
            $request->term = $request->term /$request->repayment ;
            return r_loan_schedule_html($request->amount, $request->rate, $request->term, $request->repayment);
        }

    }


    public function repayment(Request $request, $borrower_id)
    {
        $request->amount = str_replace(',','', $request->amount);
        $this->repayment_counts ++ ;

        $borrower = Borrower::find($borrower_id);
        $schedule = LoanSchedule::with('principal_payments','profit_payments', 'loan_relation')->find($request->schedule_id);

        if($this->repayment_counts == 1){
            //loan balance
             $loan_balance = $schedule->loan_relation->balance() ;
            $this->total_repayment =  $request->amount;
            //dispatch message
            $this->dispatch(new SmsJob('Habari! Marejesho yako yamepokelewa kiasi ni Tsh.'. number_format($this->total_repayment)
                .' Salio la mkopo ni Tsh'. number_format($loan_balance - $this->total_repayment) .' Mkopo nambari #'. $schedule->id
                , $borrower->phone1));
        }


         $principal_balance = $schedule->principal - ($schedule->principal_payments ? $schedule->principal_payments->sum('credit') : 0);

         if($principal_balance > $request->amount){

            DoubleEntryService::post_transaction(
                 today(),
                 $request->payment_method,
                 $schedule->loan_relation->products->account_id,
                 $request->amount,
                 'Loan repayment',
                 $borrower_id,
                 $schedule->borrower_product_id,
                 $schedule->id
             );
         }else{
             $profit= $request->amount;

             if($principal_balance > 0){
                 $profit= $request->amount - $principal_balance;

               DoubleEntryService::post_transaction(
                     today(),
                     $request->payment_method,
                     $schedule->loan_relation->products->account_id,
                     $principal_balance,
                     'Loan repayment of B-'.$borrower_id. ' L-'.$schedule->borrower_product_id,
                     $borrower_id,
                     $schedule->borrower_product_id,
                     $schedule->id
                 );
             }



             $profit_to_pay = $schedule->profit - ($schedule->profit_payments ? $schedule->profit_payments->sum('credit')  : 0);
             $amount_remain = 0;


             if($profit > $profit_to_pay){
                 $amount = $profit_to_pay;
                 $amount_remain =  $profit -  $profit_to_pay;
             }else{
                 $amount = $profit;
             }

             DoubleEntryService::post_transaction(
                 today(),
                 $request->payment_method,
                 $schedule->loan_relation->products->interest_account,
                 $amount,
                 'Loan profit of B-'.$borrower_id. ' L-'.$schedule->borrower_product_id,
                 $borrower_id,
                 $schedule->borrower_product_id,
                 $schedule->id
             );

             //loop if money still remain
             if($amount_remain > 0){
                 $request->amount =  $amount_remain;
                 //find next schedule
                 $next_schedule = LoanSchedule::where('borrower_product_id', $schedule->borrower_product_id)->where('id', $schedule->id +1)->latest()->first();
                 if($next_schedule){
                     $request->schedule_id =  $next_schedule->id;
                     $this->repayment($request, $borrower_id);
                 }

             }
         }



        return redirect()->back()->with('success', 'Repayment Posted');
    }

    public function repaymentHistory($schedule_id)
    {
       $entries =  LoanSchedule::with(['payments' => function ($payment){
           return $payment->where('credit', '>', 0);
       }])->find($schedule_id)->payments;

       return view('loans.partials.repayment_history', compact('entries'));
    }

    public function receipt($entry_id)
    {
        $entry =  JournalEntry::find($entry_id);
       return view('printing.receipt', compact('entry'));
    }

    public function grant(Request $request, Borrower $borrower, $loan_id){

        $product = Product::with('account')->find($request->product_id);

        $loan = Loan::find($loan_id);
        $loan->status = 'GRANTED';
        $loan->method = $request->payment;
        $loan->save();

           $relation = BorrowerProduct::create([
                'borrowers_id' => $borrower->id,
                'products_id'  => $product->id,
                'loan_id' => $loan_id,
                'account_no' => rand(100,6250)
            ]);

        //post grant
        DoubleEntryService::post_transaction(
            date('Y-m-d'),
            $product->account->id,
            $request->payment_method,
            $request->amount,
            'Loan grant from application #'. $loan->id,
            $borrower->id,
            $relation->id,
        );

        if($request->payment == 'Flat Rate'){
            $schedules= loan_schedule($request->amount, $request->rate, $request->term, $request->repayment);
        }else{
            $schedules= r_loan_schedule($request->amount, $request->rate, $request->term/$request->repayment, $request->repayment);
        }

        //post payment schedule
        foreach ($schedules as $schedule => $value) {
            if($request->repayment == 4){
                $date = date('Y-m-d', strtotime("+".$value['month']." week", strtotime(today())));
            }else{
                $date = date('Y-m-d', strtotime("+".$value['month']." months", strtotime(today())));
            }

            LoanSchedule::create([
                'borrower_product_id' => $relation->id,
                'date' => $date,
                'payment' => $value['interest'] + $value['principal'],
                'profit' => $value['interest'],
                'principal' => $value['principal'],
            ]);
        }

        //dispatch message
        $this->dispatch(new SmsJob('Hongera! Umepatiwa mkopo wa '. number_format($request->amount). '. Tafadhali fanya marejesho yako kwa wakati.', $borrower->phone1));

        return redirect()->back()->with('success','Loan Granted');
    }
}
