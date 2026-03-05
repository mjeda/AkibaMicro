@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Manage assets</h4>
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
                                <th>Location</th>
                                <th>Department</th>
                                <th>Category</th>
                                <th>Branch</th>
                                <th>Created_at</th>
                                <th>Updated_at</th>
                                <th class="text-center">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                                @forelse ($assets as $asset)
                                    <tr>
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td>{{ $asset->name }}</td>
                                        <td>{{ $asset->location->value }}</td>
                                        <td>{{ $asset->department->value}}</td>
                                        <td>{{ $asset->category->value}}</td>
                                        <td>{{ $asset->branch->name}}</td>
                                        <td>{{ $asset->created_at }}</td>
                                        <td>{{ $asset->updated_at }}</td>
                                        <td class="text-center">
                                            <div class="dropdown open">
                                                <button type="button" class="btn btn-block dropdown-toggle arrow-none" id="topnav-components" role="button"
                                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-ellipsis-v"></i>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="topnav-components">
                                                    @can('edit asset')
                                                    <a href="{{ route('asset.edit', $asset) }}" class="dropdown-item text-success">
                                                        <i class="fa fa-edit"></i> Edit
                                                    </a>
                                                    @endcan

                                                    @can('delete asset')
                                                    <a href="{{ route('asset.delete', $asset) }}" class="dropdown-item text-danger"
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
                        {{ $assets->links() }}
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->


    </div>
@endsection
