<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoanCalculatorController extends Controller
{
    public function index(Request $request)
    {

        return  view('loans.calculators.index');
    }

    public function show(Request $request)
    {
        if($request->loan_method == 'Flat Rate'){
            $html = " <table class='table table-sm table-bordered'>
              <tr>
                  <th>Schedule Repayment</th>
                  <th>Profit Value</th>
                  <th>Total Value</th>
              </tr>

              <tr>
                  <td>".number_format(loan_calculate_total($request->amount, $request->rate, $request->term,$request->repayment),2)."</td>
                  <td>".number_format(loan_summary($request->amount, $request->rate, $request->term,  $request->repayment)['profit'],2)."</td>
                  <td>".number_format(loan_summary($request->amount, $request->rate, $request->term,  $request->repayment)['total_value'],2)."</td>
              </tr>

          </table>";

            $html .= loan_schedule_html($request->amount, $request->rate, $request->term, $request->repayment);

            return $html;
        }else{
            $request->term = $request->term /  $request->repayment;
            $html = " <table class='table table-sm table-bordered'>
              <tr>
                  <th>Schedule Repayment</th>
                  <th>Profit Value</th>
                  <th>Total Value</th>
              </tr>

              <tr>
                  <td>".number_format(r_loan_calculate_total($request->amount, $request->rate, $request->term,  $request->repayment),2)."</td>
                  <td>".number_format(r_loan_summary($request->amount, $request->rate, $request->term,  $request->repayment)['profit'],2)."</td>
                  <td>".number_format(r_loan_summary($request->amount, $request->rate, $request->term,  $request->repayment)['total_value'],2)."</td>
              </tr>

          </table>";

            $html .= r_loan_schedule_html($request->amount, $request->rate, $request->term,  $request->repayment);

            return $html;
        }


    }
}
