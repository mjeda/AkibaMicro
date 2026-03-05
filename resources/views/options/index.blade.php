@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Manage option</h4>
                    <p class="text-muted font-14 mb-3">
                        Manage lookup data for different data points
                    </p>

                    <a href="{{route('option.create')}}" class="btn btn-primary float-end mb-2">Create Option</a>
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
                                <th>Type</th>
                                <th>Value</th>
                                <th>Created_at</th>
                                <th>Updated_at</th>
                                <th class="text-center">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($options as $option)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $option->type }}</td>
                                    <td>{{ $option->value }}</td>
                                    <td>{{ $option->created_at }}</td>
                                    <td>{{ $option->updated_at }}</td>
                                    <td class="text-center">
                                        <div class="dropdown open">
                                            <button type="button" class="btn btn-block dropdown-toggle arrow-none"
                                                    id="topnav-components" role="button"
                                                    data-bs-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false">
                                                <i class="fa fa-ellipsis-v"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right"
                                                 aria-labelledby="topnav-components">
                                                @can('edit option')
                                                    <a href="{{ route('option.edit', $option) }}"
                                                       class="dropdown-item text-success">
                                                        <i class="fa fa-edit"></i> Edit
                                                    </a>
                                                @endcan

                                                @can('delete option')
                                                    <a href="{{ route('option.delete', $option) }}"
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
                                    <td colspan="6" class="text-danger text-center">No content added</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                        {{ $options->links() }}
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->


    </div>
@endsection
