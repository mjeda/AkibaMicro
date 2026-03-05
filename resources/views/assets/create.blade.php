@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Create a Asset</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <!-- Form row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title">Asset Information</h4>
                        <p class="text-muted font-13">Add in Asset information bellow</p>

                        <form action="{{ route('asset.store')}}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" value="{{ old('name')}}" class="form-control @error('name') is-invalid @enderror" name="name" placeholder="Name">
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
                                    <select id="category" name="category" class="form-select @error('category') is-invalid @enderror">
                                        <option value="">Choose</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->value }}</option>
                                        @endforeach
                                    </select>
                                    @error('category')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col">
                                    <label for="location" class="form-label">Location</label>
                                    <select id="location" name="location" class="form-select @error('location') is-invalid @enderror">
                                        <option value="">Choose</option>
                                        @foreach ($locations as $location)
                                            <option value="{{ $location->id }}">{{ $location->value }}</option>
                                        @endforeach
                                    </select>
                                    @error('location')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <label for="department" class="form-label">Department</label>
                                    <select id="department" name="department" class="form-select @error('department') is-invalid @enderror">
                                        <option value="">Choose</option>
                                        @foreach ($departments as $department)
                                            <option value="{{ $department->id }}">{{ $department->value }}</option>
                                        @endforeach
                                    </select>
                                    @error('department')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col">
                                    <label for="branch" class="form-label">Branch</label>
                                    <select id="branch" name="branch" class="form-select @error('branch') is-invalid @enderror">
                                        <option value="">Choose</option>
                                        @foreach ($branches as $branch)
                                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('branch')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>


                            <button type="submit" class="btn btn-primary waves-effect waves-light mt-2">Create Asset</button>

                        </form>

                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div>
        <!-- end row -->


    </div>
@endsection
