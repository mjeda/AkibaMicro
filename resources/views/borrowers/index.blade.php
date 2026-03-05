@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Manage borrower accounts</h4>
                    <p class="text-muted font-14 mb-3">
                        List of all borrowers registered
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
                                <th>Name</th>
                                <th>Gender</th>
                                <th>Phone No.</th>
                                <th>Email</th>
                                <th>Address</th>
                                <th>Occupation</th>
                                <th>Branch</th>
                                <th>Type</th>
                                <th class="text-center">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($borrowers as $borrower)
                                <tr>
                                    <td>{{ $borrower->account_no }}</td>
                                    <td>{{ $borrower->name }}</td>
                                    <td>{{ $borrower->gender }}</td>
                                    <td>{{ $borrower->phone1 }}</td>
                                    <td>{{ $borrower->email }}</td>
                                    <td>{{ $borrower->address }}</td>
                                    <td>{{ $borrower->occupation }}</td>
                                    <td>{{ $borrower->branch->name }}</td>
                                    <td>{{ $borrower->type->value }}</td>
                                    <td>
                                        <div class="dropdown open">
                                            <button type="button" class="btn btn-link dropdown-toggle arrow-none"
                                                    id="topnav-components" role="button"
                                                    data-bs-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false">
                                                <i class="fa fa-ellipsis-v"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right"
                                                 aria-labelledby="topnav-components">
                                                @can('show borrower')
                                                    <a href="{{ route('borrower.show', $borrower) }}"
                                                       class="dropdown-item text-success">
                                                        <i class="fa fa-user"></i> Show Account
                                                    </a>
                                                @endcan

                                                @can('edit borrower')
                                                    <a href="{{ route('borrower.edit', $borrower) }}"
                                                       class="dropdown-item text-success">
                                                        <i class="fa fa-edit"></i> Edit
                                                    </a>
                                                @endcan

                                                @can('delete borrower')
                                                    <a href="{{ route('borrower.delete', $borrower) }}"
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
                                <tr>
                                    <td colspan="9" class="text-danger text-center">No content added</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                        {{ $borrowers->links() }}
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->


    </div>
@endsection
