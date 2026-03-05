@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Loan Calculator</h4>
                    <p class="text-muted font-14 mb-3">
                       Loan Calculator
                    </p>
                </div>

                <div class="float-end mb-2">
                    <a href="#" class="btn btn-primary btn-sm" onclick="printElement('#schedule')">
                        <i class="fa fa-print"></i> Print</a>
                </div>

            </div>
        </div>
        <!-- end page title -->

        <!-- Form row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                            <div class="row">
                                <div class="col mb-3">
                                    <label for="amount" class="form-label">Amount</label>
                                    <input type="text" name="amount"  id="amount" class="grant_fields money-input form-control @error('amount') parsley-error @enderror">

                                </div>

                            </div>

                            <div class="row">
                                <div class="col mb-3">
                                    <label for="terms" class="form-label">Terms</label>
                                    <input type="number" name="term" id="term" class="grant_fields form-control @error('terms') parsley-error @enderror">

                                </div>

                                <div class="col mb-3">
                                    <label for="repayment" class="form-label">Repayment</label>
                                    <select name="repayment" id="repayment" class="form-control grant_fields_select">
                                        <option value="12">Monthly</option>
                                        <option value="4">Weekly</option>
                                    </select>

                                </div>

                                <div class="col mb-3">
                                    <label for="payment" class="form-label">Method</label>
                                    <select name="payment" id="payment" class="form-control grant_fields_select">
                                        <option>Flat Rate</option>
                                        <option>Reducing Balance</option>
                                    </select>

                                </div>

                                <div class="col mb-3">
                                    <label for="rate" class="form-label">Rate %</label>
                                    <input type="number" name="rate" id="rate"  class="grant_fields form-control @error('rate') parsley-error @enderror">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div id="schedule" style="overflow: scroll;height: 300px"></div>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->
    </div>


@endsection

@section('scripts')
    <script>

        show_schedule();

        $('.grant_fields').on('keyup', ()=>{
            show_schedule();
        })

        $('.grant_fields_select').on('change', ()=>{
            show_schedule();
        })

        function show_schedule(){
            let amount = $('#amount').val();
            let term =   $('#term').val();
            let repayment =   $('#repayment').val();
            let rate =  $('#rate').val();
            let loan_method =  $('#payment').val();

            $.ajax({
                method: 'get',
                url: '{{route('loan.calculator.show')}}',
                data: {amount:amount, term:term, rate:rate, loan_method:loan_method, repayment:repayment},
                success: function (data){
                    $('#schedule').html(data)
                }
            })
        }

    </script>
@endsection
