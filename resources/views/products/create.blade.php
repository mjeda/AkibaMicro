@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Create a {{ $type }} product</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <!-- Form row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title text-capitalize">{{ $type }} Product Information</h4>
                        <p class="text-muted font-13">Add in {{ $type }} product information bellow</p>

                        <form action="{{ route('product.store', $type)}}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" placeholder="Name">
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="col">
                                    <label for="account" class="form-label">Main Account</label>
                                    <select name="account" class="form-select  @error('account') is-invalid @enderror">
                                        @forelse($accounts as $account)
                                            <option value="{{$account->id}}">{{$account->name}}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                    @error('account')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                @if($type == 'loan')
                                    <div class="col">
                                        <label for="profit_account" class="form-label">Profit Account</label>
                                        <select name="profit_account" class="form-select  @error('profit_account') is-invalid @enderror">
                                            @forelse($accounts->where('category', 'Income Account') as $account)
                                                <option value="{{$account->id}}">{{$account->name}}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                        @error('profit_account')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                @endif
                            </div>


                            <button type="submit" class="btn btn-primary waves-effect waves-light mt-2">Create {{ $type }} product</button>

                        </form>

                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div>
        <!-- end row -->


    </div>
@endsection
