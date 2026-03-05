@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Loan application #{{$loan->id}} for {{$borrower->name}}
                        <span class="badge {{$loan->status == 'REJECTED'? 'badge-soft-danger': 'badge-soft-info'}}">{{$loan->status}}</span></h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <!--Read only Mode-->
{{--          @if(request('view') != 'edit')--}}
{{--             @section('scripts')--}}
{{--                 <script>--}}
{{--                     $('.form-control').attr('readonly','readonly')--}}
{{--                 </script>--}}
{{--             @endsection--}}
{{--          @endif--}}
        <!--end read only-->

        <!-- Form row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <!--Admin panel-->
                        @if(request('view') != 'edit')
                            <div class="float-end">
                                @can('comment loan')
                                <a href="#" data-bs-toggle="modal" data-bs-target="#commentLoan" class="btn btn-secondary rounded-pill waves-effect waves-light btn-xs">
                                    <i class="fa fa-comment"></i> Comments</a>
                                @endcan

                            @can('process loan')
                                @if($loan->status != 'GRANTED')

                                    @if($loan->status != 'APPROVED')
                                    <a href="{{route('loan.process', ['approve', $loan->id])}}" class="btn btn-primary rounded-pill waves-effect waves-light btn-xs">
                                        <i class="fa fa-check"></i> Approve</a>
                                    @endif


                                    @if($loan->status != 'REJECTED')
                                    <a href="{{route('loan.process', ['reject', $loan->id])}}" class="btn btn-danger rounded-pill waves-effect waves-light btn-xs">
                                        <i class="fa fa-stop"></i> Reject</a>
                                     @endif
                                @endif
                                @endcan


                                @can('grant loan')
                                    @if($loan->status == 'APPROVED' && $loan->status != 'GRANTED')
                                        <a href="#"  data-bs-toggle="modal" data-bs-target="#grantLoan" class="btn btn-success rounded-pill waves-effect waves-light btn-xs">
                                            <i class="fa fa-coins"></i> Grant</a>

                                   @endif
                                @endcan
                        </div>
                        @endif
                        <!--end admin-->

                       @livewire('loan-basic-component', ['loan_id' => $loan->id])
                       @livewire('loan-guarantor-component', ['loan_id' => $loan->id])
                       @livewire('loan-purpose-component', ['loan_id' => $loan->id])
                       @livewire('loan-asset-component', ['loan_id' => $loan->id])
                       @livewire('loan-document-component', ['loan_id' => $loan->id])
                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div>
        <!-- end row -->


    </div>

    <!-- Grant loan Modal -->
    <div id="grantLoan" class="modal" tabindex="-1"  aria-modal="true" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel">Grant Loan</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{route('loan.grant', [$loan->borrower_id, $loan->id])}}" class="px-3" method="post">
                        @csrf

                        <div class="row">
                            <div class="col mb-3">
                                <label for="product" class="form-label">Select a loan</label>
                                <select name="product_id" class="form-control">
                                    @forelse($products as $product)
                                        <option value="{{$product->id}}">{{$product->name}}</option>
                                    @empty
                                        <option>No Product</option>
                                    @endforelse
                                </select>

                            </div>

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
                                <input type="text" name="amount" value="{{$loan->loan_amount}}" id="amount" class="grant_fields money-input form-control @error('amount') parsley-error @enderror">
                                @error('amount')
                                <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                    <li class="parsley-required">{{ $message }}</li>
                                </ul>
                                @enderror
                            </div>

                        </div>

                       <div class="row">
                           <div class="col mb-3">
                               <div class="row">
                                   <div class="col">
                                       <label for="terms" class="form-label">Terms</label>
                                       <input type="number" name="term" id="term" value="{{$loan->loan_term}}" class="grant_fields form-control @error('terms') parsley-error @enderror">
                                       @error('terms')
                                       <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                           <li class="parsley-required">{{ $message }}</li>
                                       </ul>
                                       @enderror
                                   </div>

                                   <div class="col">
                                       <label for="repayment" class="form-label">Repayment</label>
                                       <select name="repayment" id="repayment" class="form-control grant_fields_select">
                                           <option value="12">Monthly</option>
                                           <option value="4">Weekly</option>
                                       </select>
                                       @error('repayment')
                                           <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                               <li class="parsley-required">{{ $message }}</li>
                                           </ul>
                                       @enderror
                                   </div>
                               </div>

                           </div>

                           <div class="col mb-3">
                               <label for="payment" class="form-label">Payment</label>
                               <select name="payment" id="payment" class="form-control grant_fields_select">
                                   <option>Flat Rate</option>
                                   <option>Reducing Balance</option>
                               </select>
                               @error('payment')
                               <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                   <li class="parsley-required">{{ $message }}</li>
                               </ul>
                               @enderror
                           </div>

                           <div class="col mb-3">
                               <label for="rate" class="form-label">Rate %</label>
                               <input type="number" name="rate" id="rate" value="{{$loan->loan_rate}}" class="grant_fields form-control @error('rate') parsley-error @enderror">
                               @error('rate')
                               <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                   <li class="parsley-required">{{ $message }}</li>
                               </ul>
                               @enderror
                           </div>
                       </div>

                        <div class="row">
                            <div class="col">
                                <div id="schedule" style="overflow: scroll;height: 300px"></div>
                            </div>
                        </div>


                        <div class="mb-2 mt-2 text-center">
                            <button class="btn  btn-primary" type="submit">Grant Loan</button>
                        </div>

                    </form>

                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div>

    <!-- Comment loan Modal -->
    <div id="commentLoan" class="modal" tabindex="-1"  aria-modal="true" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel">Loan Application Comments</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @livewire('loan-comment-component', ['loan_id' => $loan->id])
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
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
                url: '{{route('loan.schedule')}}',
                data: {amount:amount, term:term, rate:rate, loan_method:loan_method, repayment:repayment},
                success: function (data){
                    console.log(data)
                    $('#schedule').html(data)
                }
            })
        }

    </script>
@endsection
