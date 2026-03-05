@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Manage accounts</h4>
                    <p class="text-muted font-14 mb-3">
                        Manage ledger accounts for your organization
                    </p>
                </div>
                @can('create account')
                    <div class="float-end mb-2">
                        <a href="{{route('account.create')}}" class="btn btn-primary btn-sm ">Create Account</a>
                    </div>
                @endcan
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
                                <th>Name</th>
                                <th>Code</th>
                                <th>Account</th>
                                <th>Category</th>
                                <th>Group</th>
                                <th>User</th>
                                <th>branch</th>
                                <th>Created_at</th>
                                <th>Updated_at</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($accounts as $account)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $account->name }}</td>
                                    <td>{{ $account->code }}</td>
                                    <td>{{ $account->account_id  != null ? $account->where("id", $account->account_id)->get()->first()->name : "N/A" }}</td>
                                    <td>{{ $account->category }}</td>
                                    <td>{{ $account->group?? 'N/A' }}</td>
                                    <td>{{ $account->user->username }}</td>
                                    <td>{{ $account->branch->name }}</td>
                                    <td>{{ $account->created_at }}</td>
                                    <td>{{ $account->updated_at }}</td>
                                    <td>
                                        <div class="dropdown open">
                                            <button type="button" class="btn btn-block dropdown-toggle arrow-none"
                                                    id="topnav-components" role="button"
                                                    data-bs-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false">
                                                <i class="fa fa-ellipsis-v"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right"
                                                 aria-labelledby="topnav-components">
                                                @can('edit account')
                                                <a href="{{ route('account.edit', $account) }}"
                                                   class="dropdown-item text-success">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                                @endcan

                                                @can('delete account')
                                                <a href="{{ route('account.delete', $account) }}"
                                                   class="dropdown-item text-danger"
                                                   onclick="return confirm('are you sure you want to delete!')">
                                                    <i class="fa fa-trash-alt"></i> Delete
                                                </a>
                                                @endcan
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr colspan="5">
                                    <td colspan="10" class="text-danger text-center">No content added</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                        {{ $accounts->links() }}
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->


    </div>
@endsection
