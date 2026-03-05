@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box page-title-box-alt">
                <h4 class="page-title">Manage user account</h4>
                <span style="float: right">
                    <a href="{{ route('user.create')}}" class="btn btn-success btn-md">
                        <i class="fa fa-user-plus"></i> Add user
                    </a>
                </span>
                <p class="text-muted font-14 mb-3">
                    Relatives and other associated personals records
                </p>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <!-- Form row -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <table class="table mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Username</th>
                                <th>Full name</th>
                                <th>Branch</th>
                                <th>Role</th>
                                <th>Email</th>
                                <th>Created at</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr class="">
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $user->username }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->branch->name ?? "Not yet" }}</td>
                                    <td>{{ $user->getRoleNames()[0] }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ date('Y-m-d', strtotime($user->created_at)) }}</td>
                                    <td style="text-align: right">
                                        <a href="{{ route('show.permission', $user) }}" class="btn btn-info">
                                            Permissions <i class="fa fa-key text-light"></i>
                                        </a>
                                        <a href="{{ route('user.edit', $user) }}" class="btn btn-success">
                                            Edit <i class="fa fa-edit text-light"></i>
                                        </a>
                                        <a href="{{ route('user.delete', $user) }}" onclick="return confirm('Are you sure you want to delete!')" class="btn btn-danger">
                                            Remove <i class="fa fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-center text-danger" colspan="7">No User in this table</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
    <!-- end row -->
</div>

@endsection

