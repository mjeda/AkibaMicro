@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box page-title-box-alt">
                <h4 class="page-title">Give user permission</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <!-- Form row -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title text-capitalize">User permission</h4>
                    <p class="text-muted font-13">give in user permission bellow</p>
                    <form action="{{ route("store.permission", $user) }}" method="POST">
                        @csrf
                        <div class="accordion" id="accordionExample">
                            @foreach($groups as $group)
                                <div class="card">
                                    <div class="border border-success bg-primary" id="heading{{ $loop->index }}">
                                        <h4 class="m-2 text-light">
                                            <i class="fa fa-arrow-alt-circle-down"></i> {{ $group->group }}
                                        </h4>
                                    </div>
                                    <div class="row">
                                        <div class="card-body row">
                                            @foreach($permissions as $permission)
                                                @if( $group->group == $permission->group)
                                                    <div class="col-12 col-sm-6 col-md-3 col-lg-3 py-0 ml-3 d-block">
                                                        <input type="checkbox"
                                                                @foreach($user->permissions as $userPermission)
                                                                @if ($userPermission->name == $permission->name)
                                                                checked
                                                                @endif
                                                                @endforeach
                                                                id="{{$permission->id}}"
                                                                value="{{$permission->name}}" name="permissions[]">
                                                        <label for="{{$permission->id}}"> {{ucfirst($permission->name)}}</label>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary pull-right">
                                    <i class="fa fa-refresh"></i> Sync Permission
                                </button>
                            </div>
                        </div>
                    </form>
                </div> <!-- end card-body -->
            </div> <!-- end card-->
        </div> <!-- end col -->
    </div><!-- end row -->
</div>

@endsection
