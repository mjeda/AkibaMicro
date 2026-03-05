@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Manage people</h4>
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
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Permanent_address</th>
                                <th>House_number</th>
                                <th>Branch</th>
                                <th>Relation</th>
                                <th>Creator</th>
                                <th>Remark</th>
                                {{-- <th>Created_at</th>
                                <th>Updated_at</th> --}}
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                                @forelse ($people as $person)
                                    <tr>
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td>{{ $person->name }}</td>
                                        <td>{{ $person->phone }}</td>
                                        <td>{{ $person->addredd }}</td>
                                        <td>{{ $person->permanent_address }}</td>
                                        <td>{{ $person->house_number }}</td>
                                        <td>{{ $person->branch_id }}</td>
                                        <td>{{ $person->relation_id }}</td>
                                        <td>{{ $person->user_id }}</td>
                                        <td>{{ $person->remark }}</td>
                                        {{-- <td>{{ $person->created_at }}</td>
                                        <td>{{ $person->updated_at }}</td> --}}
                                        <td>
                                            <div class="dropdown open text-center">
                                                <button type="button" class="btn btn-block dropdown-toggle arrow-none" id="topnav-components" role="button"
                                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-ellipsis-v"></i>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="topnav-components">
                                                    @can('edit person')
                                                    <a href="{{ route('person.edit', $person) }}" class="dropdown-item text-success">
                                                        <i class="fa fa-edit"></i> Edit
                                                    </a>
                                                    @endcan
                                                    @can('delete person')
                                                    <a href="{{ route('person.delete', $person) }}" class="dropdown-item text-danger"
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
                                        <td colspan="12" class="text-danger text-center">No content added</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        {{ $people->links() }}
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->


    </div>
@endsection
