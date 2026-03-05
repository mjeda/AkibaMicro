@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Change Password</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <!-- Form row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{route('reset.password')}}" method="POST">
                            @method('PATCH')
                            @csrf
                            <div class="form-group row mb-1">
                                <label for="current_password" class="col-md-2 col-lg-2 text-right">Current Password:</label>
                                <div class="col-md-6 col-lg-6">
                                    <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" placeholder="enter old password">
                                    @error('current_password')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label for="new_password" class="col-md-2 col-lg-2 text-right">New Password:</label>
                                <div class="col-md-6 col-lg-6">
                                    <input type="password" class="form-control" name="new_password" placeholder="enter new password">
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label for="confirm_password" class="col-md-2 col-lg-2 text-right">Confirm Password:</label>
                                <div class="col-md-6 col-lg-6">
                                    <input type="password" name="confirm_password" class="form-control @error('confirm_password') is-invalid @enderror"" placeholder="repeat the password">
                                    @error('confirm_password')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fa fa-save"></i> Change Password
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div>
        <!-- end row -->
    </div>
@endsection
