@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Edit a Account</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <!-- Form row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title">Account Information</h4>
                        <p class="text-muted font-13">Edit in Account information bellow</p>

                        <form action="{{ route('account.update', $account)}}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" value="{{ $account->name }}" class="form-control @error('name') is-invalid @enderror" name="name" placeholder="Name">
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <label for="category" class="form-label">Category</label>
                                    <select name="category"  class="form-control  @error('category') is-invalid @enderror">
                                        <option>Current Asset</option>
                                        <option>Current Liability</option>
                                        <option>Income Account</option>
                                        <option>Expenses Account</option>
                                        <option>Equity Account</option>
                                    </select>
                                    @error('category')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col">
                                    <label for="code" class="form-label">Code</label>
                                    <input type="text" value="{{ $account->code }}" class="form-control @error('code') is-invalid @enderror" name="code" placeholder="Code">
                                    @error('code')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                            </div>

                            <div class="row">
                                <div class="col">
                                    <label for="group" class="form-label">Group</label>
                                    <select name="group" id="group" class="form-select @error('group') is-invalid @enderror">
                                        <option value="Bank">Bank</option>
                                        <option value="Cash">Cash</option>
                                        <option value="Loan">Loan</option>
                                        <option value="Others">Others</option>
                                    </select>
                                    @error('group')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col">
                                    <label for="branch_id" class="form-label">Branch</label>
                                    <select name="branch_id" id="branch_id" class="form-select @error('branch_id') is-invalid @enderror">
                                        <option value="{{ $account->branch_id }}">{{ $account->branch->name }}</option>
                                        @foreach ($branches as $branch)
                                            @if ($branch->id != $account->branch_id)
                                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                    @error('branch_id')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>


                            <button type="submit" class="btn btn-primary waves-effect waves-light mt-2">Edit Account</button>

                        </form>

                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div>
        <!-- end row -->


    </div>
@endsection
