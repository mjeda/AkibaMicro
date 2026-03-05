@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Edit a Borrower Account</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <!-- Form row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title">Borrower Account Information</h4>
                        <p class="text-muted font-13">Fill in borrower account information bellow</p>

                        <form action="{{ route('borrower.update', $borrower) }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" value="{{ $borrower->name }}" class="form-control @error('name') is-invalid @enderror" name="name" placeholder="Full Name">
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="gender" class="form-label">Gender</label>
                                    <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror">
                                        @if ($borrower->gender == "male")
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                        @else
                                            <option value="male">Female</option>
                                            <option value="female">Male</option>
                                        @endif
                                    </select>
                                    @error('gender')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="dob" class="form-label">Date of birth</label>
                                    <input type="date"  value="{{ $borrower->dob }}" class="form-control" name="dob">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" value="{{ $borrower->email }}" class="form-control" name="email" placeholder="Email">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="phone1" class="form-label">Phone 1</label>
                                    <input type="text"  value="{{ $borrower->phone1 }}" class="form-control @error('phone1') is-invalid @enderror" name="phone1" placeholder="Phone No.1">
                                    @error('phone1')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="phone2" class="form-label">Phone 2</label>
                                    <input type="text"  value="{{ $borrower->phone2 }}" class="form-control" name="phone2" placeholder="Phone No.2">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="address" class="form-label">Place of residence</label>
                                    <input type="text" value="{{ $borrower->address }}" class="form-control @error('address') is-invalid @enderror" name="address" placeholder="Place of residence">
                                    @error('address')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="street" class="form-label">Shehia</label>
                                    <input type="text"  value="{{ $borrower->street }}" class="form-control @error('street') is-invalid @enderror" name="street" placeholder="Shehia">
                                    @error('street')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="house_number" class="form-label">House Number</label>
                                    <input type="text"  value="{{ $borrower->house_number }}" class="form-control @error('house_number') is-invalid @enderror" name="house_number" placeholder="House Number">
                                    @error('house_number')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="sheha_name" class="form-label">Sheha Name</label>
                                    <input type="text" value="{{ $borrower->sheha_name}}"  class="form-control @error('sheha_name') is-invalid @enderror" name="sheha_name" placeholder="Name of Sheha">
                                    @error('sheha_name')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="sheha_phone" class="form-label">Sheha Phone</label>
                                    <input type="text" value="{{  $borrower->sheha_phone}}" class="form-control @error('sheha_phone') is-invalid @enderror" name="sheha_phone" placeholder="Sheha Phone">
                                    @error('sheha_phone')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="sheha_email" class="form-label">Sheha Email</label>
                                    <input type="text" value="{{  $borrower->sheha_email}}" class="form-control @error('sheha_email') is-invalid @enderror" name="sheha_email" placeholder="Sheha Email">
                                    @error('sheha_email')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label for="business_address" class="form-label">Business Address</label>
                                    <input type="text"  value="{{ $borrower->business_address }}" class="form-control" name="business_address" placeholder="Business Address">
                                </div>
                                <div class="mb-3 col-md-3">
                                    <label for="type_id" class="form-label">Type</label>
                                    <select id="type_id" name="type_id" class="form-select @error('type_id') is-invalid @enderror">
                                        <option value="{{ $borrower->type_id }}">{{ $borrower->type->value }}</option>
                                        @foreach ($types as $type)
                                            @if ($type->id == $borrower->type_id)
                                                <option value="{{ $type->id }}">{{ $type->value }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                    @error('type_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-3">
                                    <label for="branch_id" class="form-label">Branch</label>
                                    <select id="branch_id" name="branch_id" class="form-select @error('branch_id') is-invalid @enderror">
                                        <option value="{{ $borrower->branch_id }}">{{ $borrower->branch->name }}</option>
                                        @foreach ($branches as $branch)
                                            @if ($branch->id == $borrower->branch_id)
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

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="occupation" class="form-label">Occupation</label>
                                    <input type="text"  value="{{ $borrower->occupation }}" class="form-control @error('occupation') is-invalid @enderror" name="occupation" placeholder="Occupation">
                                    @error('occupation')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="source_income" class="form-label">Source Income</label>
                                    <input type="text"  value="{{ $borrower->source_income }}" class="form-control" name="source_income" placeholder="Source income">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="kin1_name" class="form-label">Kin Name 1</label>
                                    <input type="text" value="{{$borrower->kin_name}}" class="form-control @error('kin1_name') is-invalid @enderror" name="kin1_name" placeholder="Kin Name 1">
                                    @error('kin1_name')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="kin1_address" class="form-label">Kin Address 1</label>
                                    <input type="text" value="{{ $borrower->kin_address}}" class="form-control" name="kin1_address" placeholder="Kin Address 1">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="kin1_phone" class="form-label">Kin Phone 1</label>
                                    <input type="text" value="{{ $borrower->kin_phone}}" class="form-control" name="kin1_phone" placeholder="Kin Phone 1">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="kin1_relation" class="form-label">Kin Relation 1</label>
                                    <input type="text" value="{{ $borrower->kin_relation}}" class="form-control" name="kin1_relation" placeholder="Kin Relation 1">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="kin2_name" class="form-label">Kin Name 2</label>
                                    <input type="text" value="{{ $borrower->kin2_name}}" class="form-control @error('kin2_name') is-invalid @enderror" name="kin2_name" placeholder="Kin Name 2">
                                    @error('kin2_name')
                                    <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="kin2_address" class="form-label">Kin Address 2</label>
                                    <input type="text" value="{{ $borrower->kin2_address}}" class="form-control" name="kin2_address" placeholder="Kin Address 2">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="kin2_phone" class="form-label">Kin Phone 2</label>
                                    <input type="text" value="{{ $borrower->kin2_phone}}" class="form-control" name="kin2_phone" placeholder="Kin Phone 2">
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="kin2_relation" class="form-label">Kin Relation 2</label>
                                    <input type="text" value="{{ $borrower->kin2_relation}}" class="form-control" name="kin2_relation" placeholder="Kin Relation 2">
                                </div>
                            </div>


                            <button type="submit" class="btn btn-primary waves-effect waves-light">Edit Account</button>

                        </form>

                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div>
        <!-- end row -->


    </div>
@endsection
