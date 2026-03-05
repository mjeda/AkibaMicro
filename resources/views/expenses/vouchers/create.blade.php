@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Create Voucher</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <!-- Form row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{route('voucher.store',)}}" method="post" class="px-3" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="date" class="form-label">Date</label>
                                    <input type="date" name="date" class="form-control @error('date') parsley-error @enderror">
                                    @error('date')
                                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                        <li class="parsley-required">{{ $message }}</li>
                                    </ul>
                                    @enderror
                                </div>

                                <div class="col mb-3">
                                    <label for="method" class="form-label">Paid With</label>
                                    <select name="payment_method" class="form-control @error('payment_method') parsley-error @enderror">
                                        @forelse($ledgers->where('category', 'Current Asset') as $ledger)
                                            <option value="{{$ledger->id}}">{{$ledger->name}}</option>
                                        @empty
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
                                    <input type="text" step="0.01" name="amount" class="form-control @error('amount') parsley-error @enderror money_input">
                                    @error('amount')
                                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                        <li class="parsley-required">{{ $message }}</li>
                                    </ul>
                                    @enderror
                                </div>

                                <div class="col mb-3">
                                    <label for="expense_account" class="form-label">Paid for</label>
                                    <select name="expense_account" class="form-control @error('expense_account') parsley-error @enderror">
                                        @forelse($ledgers->where('category', 'Expenses Account') as $ledger)
                                            <option value="{{$ledger->id}}">{{$ledger->name}}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                    @error('expense_account')
                                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                        <li class="parsley-required">{{ $message }}</li>
                                    </ul>
                                    @enderror
                                </div>

                                <div class="col mb-3">
                                    <label for="beneficiary" class="form-label">Beneficiary</label>
                                    <input type="text"  name="beneficiary" class="form-control @error('beneficiary') parsley-error @enderror">
                                    @error('beneficiary')
                                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                        <li class="parsley-required">{{ $message }}</li>
                                    </ul>
                                    @enderror
                                </div>


                            </div>

                            <div class="row">
                                <div class="col mb-3">
                                    <label for="product" class="form-label">Memo</label>
                                    <textarea name="memo" class="form-control @error('memo') parsley-error @enderror"></textarea>
                                    @error('memo')
                                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                        <li class="parsley-required">{{ $message }}</li>
                                    </ul>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-2">
                                <button class="btn  btn-primary" type="submit">Create Voucher</button>
                            </div>

                        </form>
                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div>
        <!-- end row -->

    </div>
@endsection
