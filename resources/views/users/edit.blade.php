@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box page-title-box-alt">
                <h4 class="page-title">Edit user account</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <!-- Form row -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title text-capitalize">User Information</h4>
                    <p class="text-muted font-13">Edit in user information bellow</p>
                        <!-- form start -->
                        <form method="POST" action="{{ route('user.update', $user) }}">
                            @method("PATCH")
                            @csrf
                            <div class="row h5 pb-2">
                                <div class="col-12">
                                    <i class="fa fa-info px-2"></i> User information
                                </div>
                            </div>

                            {{-- <div class="form-group row py-1">
                                <label for="username" class="col-md-2 col-form-label text-md-right">{{ __('Username') }}</label>

                                <div class="col-md-6">
                                    <input id="username" type="text" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ $user->username }}" required autocomplete="name" autofocus>

                                    @error('username')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                    @enderror
                                </div>
                            </div> --}}

                            <div class="form-group row py-1">
                                <label for="name" class="col-md-2 col-form-label text-md-right">{{ __('Full Name') }}</label>

                                <div class="col-md-6">
                                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ $user->name }}" required autocomplete="name" autofocus>

                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row py-1">
                                <label for="email" class="col-md-2 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>

                                <div class="col-md-6">
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $user->email }}" required autocomplete="email">

                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row py-1">
                                <label for="role" class="col-md-2 col-form-label text-md-right">{{ __('Role') }}</label>

                                <div class="col-md-6">
                                    <select name="role" id="role" class="form-select">
                                        <option value="{{ $user->getRoleNames()[0] }}">{{ $user->getRoleNames()[0] }}</option>
                                        @foreach ($roles as $role)
                                            @if ($role->name != $user->getRoleNames()[0])
                                                <option value="{{$role->name}}">{{$role->name}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                    @error('role')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row py-1">
                                <label for="branch" class="col-md-2 col-form-label text-md-right">{{ __('Branch') }}</label>

                                <div class="col-md-6">
                                    <select name="branch" id="branch" class="form-select">
                                        <option value="{{ $user->branch->id ?? "" }}">{{ $user->branch->name ?? "Choose" }}</option>
                                        @foreach ($branches as $branch)
                                        @if ($branch->id != $user->branch_id)
                                            <option value="{{$branch->id}}">{{$branch->name}}</option>
                                        @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row h5 py-2">
                                <div class="col-12">
                                    <i class="fa fa-info px-2"></i> Change Password
                                </div>
                            </div>

                            <div class="form-group row py-1">
                                <label for="password" class="col-md-2 col-form-label text-md-right">{{ __('Password') }}</label>

                                <div class="col-md-6">
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" autocomplete="new-password">

                                    @error('password')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row py-1">
                                <label for="password-confirm" class="col-md-2 col-form-label text-md-right">{{ __('Confirm Password') }}</label>

                                <div class="col-md-6">
                                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" autocomplete="new-password">
                                </div>
                            </div>

                            <div class="form-group row mb-0 py-1">
                                <div class="col-md-6 offset-md-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-save"></i>
                                        {{ __('Edit User') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div><!-- end row -->
    </div>
</div>
@endsection
