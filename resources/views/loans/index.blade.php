@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Loan Applications</h4>
                    <p class="text-muted font-14 mb-3">
                       Open and process loan from list bellow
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
                                <th>Borrower</th>
                                <th>Amount</th>
                                <th>Terms</th>
                                <th>Created at</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($loans as $loan)
                                <tr>
                                    <td>{{ $loan->id }}</td>
                                    <td>{{ $loan->borrower->name }}</td>
                                    <td>{{ $loan->loan_amount }}</td>
                                    <td>{{ $loan->loan_term }}</td>
                                    <td>{{ $loan->created_at }}</td>
                                    <td><span class="{{ $loan->status == 'REJECTED' ? 'badge badge-soft-danger': 'badge badge-soft-primary' }}">{{$loan->status}}</span></td>
                                    <td class="text-center">
                                        <a href="{{route('loan.create', [$loan->borrower->id, $loan->id])}}" class="btn btn-success rounded-pill waves-effect waves-light btn-xs">
                                            <i class="fa fa-coins"></i> View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr colspan="5">
                                    <td colspan="6" class="text-danger text-center">No content added</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                         {{ $loans->links() }}
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->
    </div>
@endsection
