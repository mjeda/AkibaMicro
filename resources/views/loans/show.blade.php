@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Loan  #{{$loan->id}} for {{$loan->borrower->name}}</h4>
                </div>
            </div>
        </div>

        <!-- Form row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <ul class="nav nav-tabs" id="myTab">
                            <li class="nav-item">
                                <a href="#home" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
                                    Loan Information
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#repayment" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                                    Repayments
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#receipts" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                                    Receipts
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#asset" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                                    Loan Assets
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#document" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                                    Loan Documents
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#guarantor" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                                    Loan Guarantor
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#purpose" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                                    Loan Purpose
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane show active" id="home">
                              <table class="table table-sm table-bordered">
                                  <tr>
                                      <th>Original Amount</th>
                                      <th>Profit Rate</th>
                                      <th>Term</th>
                                      <th>Monthly Repayment</th>
                                      <th>Profit Value</th>
                                      <th>Total Value</th>
                                  </tr>

                                  @if($loan->method == 'Flat Rate')
                                  <tr>
                                      <td>{{number_format($loan->loan_amount, 2)}}</td>
                                      <td>{{$loan->loan_rate}}</td>
                                      <td>{{$loan->loan_term}}</td>
                                      <td>{{number_format(loan_calculate_total($loan->loan_amount, $loan->loan_rate, $loan->loan_term),2)}}</td>
                                      <td>{{number_format(loan_summary($loan->loan_amount, $loan->loan_rate, $loan->loan_term)['profit'],2)}}</td>
                                      <td>{{number_format(loan_summary($loan->loan_amount, $loan->loan_rate, $loan->loan_term)['total_value'],2)}}</td>
                                  </tr>

                              </table>
                                {!! loan_schedule_html($loan->loan_amount, $loan->loan_rate, $loan->loan_term) !!}
                                @else
                                    <tr>
                                        <td>{{number_format($loan->loan_amount, 2)}}</td>
                                        <td>{{$loan->loan_rate}}</td>
                                        <td>{{$loan->loan_term}}</td>
                                        <td>{{number_format(r_loan_calculate_total($loan->loan_amount, $loan->loan_rate, $loan->loan_term/12),2)}}</td>
                                        <td>{{number_format(r_loan_summary($loan->loan_amount, $loan->loan_rate, $loan->loan_term/12)['profit'],2)}}</td>
                                        <td>{{number_format(r_loan_summary($loan->loan_amount, $loan->loan_rate, $loan->loan_term/12)['total_value'],2)}}</td>
                                    </tr>

                                    </table>
                                    {!! r_loan_schedule_html($loan->loan_amount, $loan->loan_rate, $loan->loan_term/12) !!}
                                @endif
                            </div>
                            <div class="tab-pane" id="repayment">
                                <table class="table">
                                    <tr>
                                        <th>Date</th>
                                        <th>Payment</th>
                                        <th>Paid</th>
                                        <th>Balance</th>
                                        <th>Status</th>
                                        <th>Remark</th>
                                        <th>Action</th>
                                    </tr>

                                    @forelse($schedules as $schedule)
                                        @php $incomplete  = false; @endphp
                                        <tr>
                                            <td>{{$schedule->date}}</td>
                                            <td>{{number_format($schedule->payment, 2)}}</td>
                                            <td>{{number_format($schedule->payments->sum('credit'), 2)}}</td>
                                            <td>{{number_format($schedule->payment - $schedule->payments->sum('credit'), 2)}}</td>
                                            <td>
                                                @if($schedule->payment - $schedule->payments->sum('credit') <= 0)
                                                    @php $incomplete = true; @endphp
                                                    <span class="badge badge-soft-success">PAID</span>
                                                @elseif($schedule->payments->sum('credit') > 0)
                                                    <span class="badge badge-soft-primary">PARTIAL PAID</span>
                                                @else
                                                    <span class="badge badge-soft-danger">NOT PAID</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($schedule->date < today() && ($schedule->payment - $schedule->payments->sum('credit')) >= 0)
                                                    <span class="badge badge-soft-danger">OVER DUE ({{$schedule->date->diffForHumans()}})</span>
                                                @elseif($schedule->date < today() && ($schedule->payment - $schedule->payments->sum('credit')) <= 0)
                                                    <span class="badge badge-soft-success">CLEARED</span>
                                                @else
                                                    <span class="badge badge-soft-primary">{{$schedule->date->diffForHumans()}}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if(!$incomplete)
                                                    <a href="" class="btn btn-success rounded-pill waves-effect waves-light btn-xs repayment"
                                                       data-bs-toggle="modal" data-bs-target="#repaymentLoan" data-repayment = "{{$schedule->id}}">
                                                        <i class="fa fa-money-bill"></i> Pay</a>
                                                @endif
                                                <a href="" class="btn btn-primary rounded-pill waves-effect waves-light btn-xs history"
                                                   data-bs-toggle="modal" data-bs-target="#repaymentHistory" data-history = "{{$schedule->id}}">
                                                    <i class="fa fa-clock"></i> History</a>
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse

                                </table>
                            </div>
                            <div class="tab-pane" id="receipts">
                                <table class="table table-bordered table-sm">
                                    <tr>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Action</th>
                                    </tr>

                                    @forelse($receipt_payments as $key => $receipt)
                                        <tr>
                                            <td>{{$key}}</td>
                                            <td>{{number_format($receipt->sum('credit'))}}</td>
                                            <td>-</td>
                                            <td><a href="#!" onclick="printElement('#receipt{{$loop->index}}')">Print</a> </td>
                                        </tr>
                                        <tr>
                                            <td id="receipt{{$loop->index}}" class="d-none">
                                                @include('loans.receipt_combined')
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse

                                </table>
                            </div>
                            <div class="tab-pane" id="asset">
                                <table class="table">
                                    <tr>
                                        <th>Ownership</th>
                                        <th>Particular</th>
                                        <th>Quantity</th>
                                        <th>Value</th>
                                        <th>Location</th>
                                    </tr>

                                    @forelse($loan->loanAssets as $loanAsset)
                                        <tr>
                                            <td>{{$loanAsset->ownership}}</td>
                                            <td>{{$loanAsset->particular}}</td>
                                            <td>{{$loanAsset->quantity}}</td>
                                            <td>{{$loanAsset->value}}</td>
                                            <td>{{ $loanAsset->location }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">
                                                No content in this table
                                            </td>
                                        </tr>
                                    @endforelse

                                </table>
                            </div>
                            <div class="tab-pane" id="document">
                                <table class="table">
                                    <tr>
                                        <th>Title</th>
                                        <th>format</th>
                                        <th>Size</th>
                                        <th>Action</th>
                                    </tr>
                                    @forelse($loan->loanDocuments as $document)
                                        <tr>
                                            <td>{{$document->title}}</td>
                                            <td class="text-uppercase">{{ $document->extension }}</td>
                                            <td>{{ $document->size }}</td>
                                            <td>
                                                <a href="{{ route('loan.document', $document) }}" class="btn btn-link">
                                                    <i class="fa fa-download"></i> Download
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">No contents in this table</td>
                                        </tr>
                                    @endforelse

                                </table>
                            </div>
                            <div class="tab-pane" id="guarantor">
                                <table class="table">
                                    <tr>
                                        <th>Name</th>
                                        <th>Address</th>
                                        <th>Relation</th>
                                        <th>Contact</th>
                                        <th>Age</th>
                                        <th>Action</th>
                                    </tr>
                                    @forelse($loan->loanGuarantor as $guarantor)
                                        <tr>
                                            <td>{{$guarantor->name}}</td>
                                            <td>{{$guarantor->address}}</td>
                                            <td>{{$guarantor->relation}}</td>
                                            <td>{{$guarantor->contact}}</td>
                                            <td>{{$guarantor->age}}</td>
                                            <td>
                                                <a href="#" class="btn btn-success rounded-pill waves-effect waves-light btn-xs guarantor"
                                                   data-bs-toggle="modal" data-bs-target="#loanGuarantor" data-guarantor = "{{$guarantor->id}}">
                                                    <i class="fa fa-eye"></i> Details
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">
                                                No contents in this table
                                            </td>
                                        </tr>
                                    @endforelse

                                </table>
                            </div>
                            <div class="tab-pane" id="purpose">
                                <table class="table">
                                    <tr>
                                        <th>Type</th>
                                        <th>Title</th>
                                        <th>Address</th>
                                        <th>TIN</th>
                                        <th>license number</th>
                                        <th>Bank Account</th>
                                        <th>Action</th>
                                    </tr>
                                    @forelse($loan->loanPurpose as $purpose)
                                        <tr>
                                            <td>{{$purpose->option->type}}</td>
                                            <td>{{$purpose->title}}</td>
                                            <td>{{$purpose->address}}</td>
                                            <td>{{$purpose->tin}}</td>
                                            <td>{{$purpose->license_no}}</td>
                                            <td>{{$purpose->bank_account}}</td>
                                            <td>
                                                <a href="#" class="btn btn-success rounded-pill waves-effect waves-light btn-xs purpose"
                                                   data-bs-toggle="modal" data-bs-target="#loanPurpose" data-purpose = "{{$purpose->id}}">
                                                    <i class="fa fa-eye"></i> Details
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center">
                                                No content in this table
                                            </td>
                                        </tr>
                                    @endforelse

                                </table>
                            </div>
                        </div>
                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div>
        <!-- end row -->
    </div>

    <!-- Repayment loan Modal -->
    <div id="repaymentLoan" class="modal" tabindex="-1"  aria-modal="true" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel">Repayment</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{route('loan.repayment', [$loan->borrower->id])}}" class="px-3" method="post">
                        @csrf
                        <input type="hidden"  id="schedule_id" name="schedule_id">

                        <div class="row">

                            <div class="col mb-3">
                                <label for="payment_method" class="form-label">Method</label>
                                <select name="payment_method" class="form-control">
                                    @forelse($accounts as $account)
                                        <option value="{{$account->id}}">{{$account->name}}</option>
                                    @empty
                                        <option>No Account</option>
                                    @endforelse
                                </select>
                                @error('payment_method')
                                <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                    <li class="parsley-required">{{ $message }}</li>
                                </ul>
                                @enderror
                            </div>

                            <div class="col mb-3">
                                <label for="amount" class="form-label">Amount</label>
                                <input type="text" name="amount"  id="amount" class="money_input form-control @error('amount') parsley-error @enderror">
                                @error('amount')
                                <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                    <li class="parsley-required">{{ $message }}</li>
                                </ul>
                                @enderror
                            </div>

                        </div>

                        <div class="row">
                            <div class="col mb-3">
                                <label for="description" class="form-label">Memo</label>
                                <textarea name="description"  id="description" class="form-control @error('description') parsley-error @enderror"></textarea>
                                @error('description')
                                <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                    <li class="parsley-required">{{ $message }}</li>
                                </ul>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-2 mt-2 text-center">
                            <button class="btn  btn-primary" type="submit">Post Payment</button>
                        </div>

                    </form>

                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div>

    <!-- Repayment History Modal -->
    <div id="repaymentHistory" class="modal" tabindex="-1"  aria-modal="true" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel">Repayment History</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="history"></div>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div>

    <!-- Loan Guarantor Modal -->
    <div id="loanGuarantor" class="modal" tabindex="-1"  aria-modal="true" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel">Details of Loan Guarantor</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table">
                        <tr>
                            <th>Name</th><td>:</td><td id="name"></td>
                        </tr>
                        <tr>
                            <th>Age</th><td>:</td><td id="age"></td>
                        </tr>
                        <tr>
                            <th>Guarantor type</th><td>:</td><td id="guarantor_type"></td>
                        </tr>
                        <tr>
                            <th>Address</th><td>:</td><td id="address"></td>
                        </tr>
                        <tr>
                            <th>Permanent address</th><td>:</td><td id="permanent_address"></td>
                        </tr>
                        <tr>
                            <th>Relative name</th><td>:</td><td id="relative_name"></td>
                        </tr>
                        <tr>
                            <th>Qualification</th><td>:</td><td id="qualification"></td>
                        </tr>
                        <tr>
                            <th>Relation</th><td>:</td><td id="relation"></td>
                        </tr>
                        <tr>
                            <th>Contact</th><td>:</td><td id="contact"></td>
                        </tr>
                        <tr>
                            <th>Monthly income</th><td>:</td><td id="month_income"></td>
                        </tr>
                        <tr>
                            <th>Monthly Expenditure</th><td>:</td><td id="month_expenditure"></td>
                        </tr>
                    </table>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div>

    <!-- Loan Purpose Modal -->
    <div id="loanPurpose" class="modal" tabindex="-1"  aria-modal="true" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel">Details of Loan Purpose</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table">
                        <tr>
                            <th>Type</th><td>:</td><td id="type"></td>
                        </tr>
                        <tr>
                            <th>Title</th><td>:</td><td id="title"></td>
                        </tr>
                        <tr>
                            <th>Address</th><td>:</td><td id="purpose_address"></td>
                        </tr>
                        <tr>
                            <th>Rented</th><td>:</td><td id="rented"></td>
                        </tr>
                        <tr>
                            <th>Tax payer</th><td>:</td><td id="tax_payer"></td>
                        </tr>
                        <tr>
                            <th>TIN</th><td>:</td><td id="tin"></td>
                        </tr>
                        <tr>
                            <th>Experience</th><td>:</td><td id="experience"></td>
                        </tr>
                        <tr>
                            <th>License number</th><td>:</td><td id="license_no"></td>
                        </tr>
                        <tr>
                            <th>License expire</th><td>:</td><td id="license_expire"></td>
                        </tr>
                        <tr>
                            <th>Bank account</th><td>:</td><td id="bank_account"></td>
                        </tr>
                        <tr>
                            <th>Bank name</th><td>:</td><td id="bank_name"></td>
                        </tr>
                        <tr>
                            <th>Bank branch</th><td>:</td><td id="bank_branch"></td>
                        </tr>
                    </table>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div>
@endsection

@section('scripts')
    <script>
     $('.repayment').on('click', function(){
         $('#schedule_id').val($(this).attr('data-repayment'))
     })

     $('.history').on('click', function(){
           let schedule_id =  $(this).attr('data-history')
         $.ajax({
             method: 'get',
             url: '/loan/repayment_history/' + schedule_id,
             success: function (data) {
                 $('#history').html(data)
             }
         })

     })

     $('.guarantor').on('click', function(){
         let guarantor_id =  $(this).attr('data-guarantor')
         $.ajax({
             method: 'get',
             url: '/loan/guarantor/' + guarantor_id,
             success: function (data) {
                 $('#name').html(data.name)
                 $('#age').html(data.age)
                 $('#guarantor_type').html(data.guarantor_type)
                 $('#relative_name').html(data.relative_name)
                 $('#relation').html(data.relation)
                 $('#address').html(data.address)
                 $('#qualification').html(data.qualification)
                 $('#permanent_address').html(data.permanent_address)
                 $('#contact').html(data.contact)
                 $('#month_income').html(data.monthly_income)
                 $('#month_expenditure').html(data.monthly_expenditure)
             }
         })

     })

     $('.purpose').on('click', function(){
         let purpose_id =  $(this).attr('data-purpose')
         $.ajax({
             method: 'get',
             url: '/loan/purpose/' + purpose_id,
             success: function (data) {
                 $('#type').html(data.option.type)
                 $('#title').html(data.title)
                 $('#purpose_address').html(data.address)
                 $('#rented').html(data.rented)
                 $('#tin').html(data.tin)
                 $('#tax_payer').html(data.tax_payer)
                 $('#experience').html(data.experience)
                 $('#license_no').html(data.license_no)
                 $('#license_expire').html(data.license_expire)
                 $('#bank_name').html(data.bank_name)
                 $('#bank_account').html(data.bank_account)
                 $('#bank_branch').html(data.bank_branch)
             }
         })

     });


    </script>
@endsection
