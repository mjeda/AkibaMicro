@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Edit a person</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <!-- Form row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title">Person Information</h4>
                        <p class="text-muted font-13">Edit in person information bellow</p>

                        <form action="{{ route('person.update', $person)}}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" value="{{ $person->name }}" class="form-control @error('name') is-invalid @enderror" name="name" placeholder="Name">
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col">
                                    <label for="phone" class="form-label">Phone number</label>
                                    <input type="text" value="{{ $person->phone }}" class="form-control @error('phone') is-invalid @enderror" name="phone" placeholder="Phone number">
                                    @error('phone')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col">
                                    <label for="branch_id" class="form-label">Branch</label>
                                    <select name="branch_id" class="form-select @error('branch_id') is-invalid @enderror" id="branch_id">
                                        <option value="{{$person->branch_id}}">{{ $person->branch_id ?? "--- select branch ---"}}</option>
                                        @foreach ($branches as $branch)
                                            @if ($branch->id == $person->branch_id)
                                                <option value="{{ $branch->id }}">{{$branch->name}}</option>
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
                            <div class="row">
                                <div class="col">
                                    <label for="relation_id" class="form-label">Relation ID</label>
                                    <select id="relation_id" name="relation_id" class="form-select @error('relation_id') is-invalid @enderror">
                                        <option value="{{ $person->relation_id }}">{{ $person->relation_id }}</option>
                                        @foreach ($relations as $relation)
                                            @if ($relation->id == $person->relation_id)
                                                <option value="{{ $relation->id }}">{{ $relation->value }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                    @error('relation_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col">
                                    <label for="house_number" class="form-label">House number</label>
                                    <input type="text" value="{{ $person->house_number }}" class="form-control @error('house_number') is-invalid @enderror" name="house_number" placeholder="House number">
                                    @error('house_number')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <label for="address" class="form-label">Address</label>
                                    <input type="text" value="{{ $person->address }}" class="form-control @error('address') is-invalid @enderror" name="address" placeholder="Address">
                                    @error('address')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col">
                                    <label for="permanent_address" class="form-label">Permanent address</label>
                                    <input type="text" value="{{ $person->permanent_address }}" class="form-control @error('permanent_address') is-invalid @enderror" name="permanent_address" placeholder="permanent_address number">
                                    @error('permanent_address')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <label for="permanent_address" class="form-label">Remark</label>
                                    <textarea name="remark" id="remark" cols="30" rows="1" class="form-control @error('permanent_address') is-invalid @enderror" placeholder="Remark">{{$person->remark}}</textarea>
                                    @error('permanent_address')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>


                            <button type="submit" class="btn btn-primary waves-effect waves-light mt-2">Edit Person</button>

                        </form>

                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div>
        <!-- end row -->


    </div>
@endsection
