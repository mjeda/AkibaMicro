@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">My account</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <!-- Form row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-sm-auto mb-3">
                                <div class="mx-auto"
                                     style="width: 140px;">
                                    <div
                                        class="d-flex justify-content-center align-items-center rounded">
                                        <img
                                            src="{{ asset('assets/images/users/dp.jpg') }}"
                                            alt=""
                                            style="height: 140px;">
                                        {{--                                                                                        <span style="color: rgb(166, 168, 170); font: bold 8pt Arial;">140x140</span>--}}
                                    </div>
                                </div>
                            </div>
                            <div
                                class="col d-flex flex-column flex-sm-row justify-content-between mb-3">
                                <div
                                    class="text-center text-sm-left mb-2 mb-sm-0">
                                    <h4 class="pt-sm-2 pb-1 mb-0 text-nowrap">{{ auth()->user()->name }}</h4>
                                    <p class="mb-0">{{ auth()->user()->email }}</p>
                                    <div class="text-muted"><small>First
                                            Login {{ \Carbon\Carbon::parse(auth()->user()->last_login)->diffForHumans() }}</small>
                                    </div>
                                </div>
                                <div class="text-center text-sm-right">
                                    <span
                                        class="badge badge-secondary">{{ auth()->user()->username }}</span>
                                    <div class="text-muted"><small>Joined {{ date('d-m-Y', strtotime(auth()->user()->created_at)) }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-non" id="profile">
                            <nav>
                                <div class="nav nav-tabs" id="nav-tab"
                                     role="tablist">
                                    <a class="nav-link active"
                                       id="nav-home-tab"
                                       style="text-decoration: none"
                                       data-toggle="tab"
                                       href="#nav-home" role="tab"
                                       aria-controls="nav-home"
                                       aria-selected="true">Edit Profile
                                        Information</a>
                                </div>
                            </nav>
                            <div class="tab-content"
                                 id="nav-tabContent">
                                <div class="tab-pane fade show active"
                                     id="nav-home" role="tabpanel"
                                     aria-labelledby="nav-home-tab">
                                    <div class="box-placeholder">
                                        <form class="form"
                                              action="{{route('change.profile')}}"
                                              method="POST">
                                            @method('PATCH')
                                            @csrf
                                            <div class="row">
                                                <div class="col">
                                                    <div class="row p-1">
                                                        <div
                                                            class="col">
                                                            <div
                                                                class="form-group">
                                                                <label>Full
                                                                    Name</label>
                                                                <input
                                                                    class="form-control @error('name') is-invalid @enderror"
                                                                    type="text"
                                                                    name="name"
                                                                    placeholder="enter full name"
                                                                    value="{{ auth()->user()->name }}">
                                                                @error('name')
                                                                <span
                                                                    class="invalid-feedback"
                                                                    role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="row p-1">
                                                        <div
                                                            class="col">
                                                            <div
                                                                class="form-group">
                                                                <label>Email</label>
                                                                <input
                                                                    name="email"
                                                                    class="form-control @error('email') is-invalid @enderror"
                                                                    type="email"
                                                                    placeholder="enter email"
                                                                    value="{{ auth()->user()->email }}">
                                                                @error('email')
                                                                <span
                                                                    class="invalid-feedback"
                                                                    role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row pt-1">
                                                <div
                                                    class="col d-flex justify-content-end">
                                                    <button
                                                        class="btn btn-primary"
                                                        type="submit"
                                                        onclick="return confirm('Are you sure you want to update?')">
                                                        <i class="fa fa-save"></i>
                                                        Save Changes
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="tab-pane fade"
                                     id="nav-profile" role="tabpanel"
                                     aria-labelledby="nav-profile-tab">
                                    <div class="box-placeholder">
                                        <form class="form"
                                              action="{{route('change.password')}}"
                                              method="POST">
                                            @method('PATCH')
                                            @csrf
                                            <div class="row">
                                                <div
                                                    class="col-12 col-sm-12 mb-3">
                                                    <div class="row">
                                                        <div
                                                            class="col">
                                                            <div
                                                                class="form-group">
                                                                <label>Current
                                                                    Password</label>
                                                                <input
                                                                    type="password"
                                                                    name="current_password"
                                                                    required
                                                                    class="form-control @error('current_password') is-invalid @enderror"
                                                                    placeholder="enter old password">
                                                                @error('current_password')
                                                                <span
                                                                    class="invalid-feedback"
                                                                    role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div
                                                            class="col">
                                                            <div
                                                                class="form-group">
                                                                <label>New
                                                                    Password</label>
                                                                <input
                                                                    type="password"
                                                                    class="form-control"
                                                                    name="new_password"
                                                                    placeholder="enter new password"
                                                                    required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div
                                                            class="col">
                                                            <div
                                                                class="form-group">
                                                                <label>Confirm
                                                                    <span
                                                                        class="d-none d-xl-inline">Password</span></label>
                                                                <input
                                                                    type="password"
                                                                    name="confirm_password"
                                                                    required
                                                                    class="form-control @error('confirm_password') is-invalid @enderror"
                                                                    placeholder="repeat the password">
                                                                @error('confirm_password')
                                                                <span
                                                                    class="invalid-feedback"
                                                                    role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div
                                                    class="col d-flex justify-content-end">
                                                    <button
                                                        class="btn btn-primary"
                                                        type="submit"
                                                        onclick="return confirm('Are you sure you want to update?')">
                                                        <i class="fa fa-save"></i>
                                                        Save Changes
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> <!-- end card-->
                </div> <!-- end col -->
            </div>
            <!-- end row -->
        </div>

@endsection
