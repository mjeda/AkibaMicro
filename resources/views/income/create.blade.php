@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Create New Income</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <!-- Form row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{route('income.store',)}}" method="post" class="px-3" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col mb-3">
                                    <label for="date" class="form-label">Date <span class="text-danger">*</span> </label>
                                    <input type="date" name="date" class="form-control @error('date') parsley-error @enderror">
                                    @error('date')
                                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                        <li class="parsley-required">{{ $message }}</li>
                                    </ul>
                                    @enderror
                                </div>

                                <div class="col mb-3">
                                    <label for="method" class="form-label">Paid In <span class="text-danger">*</span> </label>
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
                                    <label for="amount" class="form-label">Amount <span class="text-danger">*</span> </label>
                                    <input type="text" step="0.01" name="amount" class="form-control @error('amount') parsley-error @enderror money_input">
                                    @error('amount')
                                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                        <li class="parsley-required">{{ $message }}</li>
                                    </ul>
                                    @enderror
                                </div>



                            </div>

                            <div class="row">
                                <div class="col mb-3">
                                    <label for="income_account" class="form-label">Paid for <span class="text-danger">*</span> </label>
                                    <select name="income_account" class="form-control @error('account') parsley-error @enderror">
                                        @forelse($ledgers->where('category', 'Income Account') as $ledger)
                                            <option value="{{$ledger->id}}">{{$ledger->name}}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                    @error('income_account')
                                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                        <li class="parsley-required">{{ $message }}</li>
                                    </ul>
                                    @enderror
                                </div>

                                <div class="col mb-3">
                                    <label for="phone" class="form-label">Phone</label>
                                    <input name="phone" class="form-control @error('phone') parsley-error @enderror" type="text" max="10" min="10">
                                    @error('phone')
                                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                        <li class="parsley-required">{{ $message }}</li>
                                    </ul>
                                    @enderror
                                </div>

                                <div class="col mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input name="email" class="form-control @error('email') parsley-error @enderror" type="email">
                                    @error('email')
                                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                        <li class="parsley-required">{{ $message }}</li>
                                    </ul>
                                    @enderror
                                </div>

                            </div>

                            <div class="row">
                                <div class="col mb-3">
                                    <label for="product" class="form-label">Memo <span class="text-danger">*</span>   <a href="#" id="upload"><i class="fa fa-file-upload"></i></a> <i id="selected"></i> </label>
                                    <input type="file" id="uploadInput" name="attachment" style="display: none">
                                    <textarea name="memo" class="form-control @error('memo') parsley-error @enderror"></textarea>
                                    @error('memo')
                                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                        <li class="parsley-required">{{ $message }}</li>
                                    </ul>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-2">
                                <button class="btn  btn-primary" type="submit">Create Income</button>
                            </div>

                        </form>
                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div>
        <!-- end row -->

    </div>
@endsection

@section('scripts')
    <script>
        $('#upload').on('click', function (){
            $("#uploadInput").focus().trigger("click");

            $('#uploadInput').change(function(e){
                let fileName = e.target.files[0].name;
                $('#selected').text( fileName)
            });
        })
    </script>
@endsection
