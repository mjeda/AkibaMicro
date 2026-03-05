@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Manage {{$type}} product</h4>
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
                                <th>Main Account</th>
                                <th>Profit Account</th>
                                <th>Created_at</th>
                                <th>Updated_at</th>
                                <th class="text-center">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                    <tr>
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td style="width: 20%">{{ $product->name }}</td>
                                        <td>{{ $product->account->name }}</td>
                                        <td>{{ $product->profit_account?$product->profit_account->name:'N/A' }}</td>
                                        <td>{{ $product->created_at }}</td>
                                        <td>{{ $product->updated_at }}</td>
                                        <td class="text-center">
                                            <div class="dropdown open">
                                                <button type="button" class="btn btn-block dropdown-toggle arrow-none" id="topnav-components" role="button"
                                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-ellipsis-v"></i>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="topnav-components">
                                                    @can('edit product')
                                                    <a href="{{ route('product.edit', $product) }}" class="dropdown-item text-success">
                                                        <i class="fa fa-edit"></i> Edit
                                                    </a>
                                                    @endcan

                                                    @can('delete product')
                                                    <a href="{{ route('product.delete', $product) }}" class="dropdown-item text-danger"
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
                        {{-- {{ $products->links() }} --}}
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->
    </div>
@endsection
