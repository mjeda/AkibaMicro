@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Manage Vouchers</h4>
                    <p class="text-muted font-14 mb-3">
                        View and approve expenses vouchers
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
                                <th>ID No.</th>
                                <th>Value Date</th>
                                <th>Post Date</th>
                                <th>Amount</th>
                                <th>Paying With</th>
                                <th>Paying For</th>
                                <th>User</th>
                                <th>Branch</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($vouchers as $voucher)
                                <tr>
                                    <td>{{$voucher->id}}</td>
                                    <td>{{$voucher->value_date}}</td>
                                    <td>{{$voucher->created_at}}</td>
                                    <td>{{number_format($voucher->amount, 2)}}</td>
                                    <td>{{$voucher->paying_ledger->name}}</td>
                                    <td>{{$voucher->receiving_ledger->name}}</td>
                                    <td>{{$voucher->user->name}}</td>
                                    <td>{{$voucher->branch->name}}</td>
                                    <td>{{$voucher->status}}</td>
                                    <td>
                                        @if($voucher->status == 'CREATED')
                                            @can('process expense')
                                            <a href="{{route('voucher.process', [$voucher->id, 'action'=> 'approve'])}}"  onclick="return confirm('Are you sure you want to APPROVE?')" class="btn btn-success rounded-pill waves-effect waves-light btn-xs ">
                                                <i class="fa fa-check"></i> Approve</a>
                                            <a href="{{route('voucher.process', [$voucher->id, 'action'=> 'reject'])}}" onclick="return confirm('Are you sure you want to REJECT?')" class="btn btn-danger rounded-pill waves-effect waves-light btn-xs ">
                                                <i class="fa fa-stop"></i> Reject</a>
                                            @endcan
                                        @else
                                            <p>PROCESSED</p>
                                       @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-danger text-center">No content added</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                        {{ $vouchers->links() }}
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->
    </div>
@endsection
