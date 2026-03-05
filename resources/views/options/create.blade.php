@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Create a Option</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <!-- Form row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title">Option Information</h4>
                        <p class="text-muted font-13">Add in option information bellow</p>

                        <form action="{{ route('option.store')}}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col">
                                    <label for="type" class="form-label">Type</label>
                                    <select name="type" id="type" class="form-control @error('type') is-invalid @enderror">
                                        <option value="">Choose</option>
                                        <option value="borrower">Borrower</option>
                                        <option value="people">People</option>
                                        <option value="asset department">Asset Department</option>
                                        <option value="asset category">Asset Category</option>
                                        <option value="asset location">Asset Location</option>
                                    </select>
                                    @error('type')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col">
                                    <label for="value" class="form-label">Value</label>
                                    <input type="text" class="form-control @error('value') is-invalid @enderror" name="value" placeholder="Value">
                                    @error('value')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>


                            <button type="submit" class="btn btn-primary waves-effect waves-light mt-2">Create Option</button>

                        </form>

                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div>
        <!-- end row -->


    </div>
@endsection
