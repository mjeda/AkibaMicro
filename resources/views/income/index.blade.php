@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Manage Incomes</h4>
                    <p class="text-muted font-14 mb-3">
                        Showing all records posted incomes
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
                                <th>Document No.</th>
                                <th>Value Date</th>
                                <th>Post Date</th>
                                <th>Amount</th>
                                <th>Paid In</th>
                                <th>Paid For</th>
                                <th>Description</th>
                                <th>User</th>
                                <th>Branch</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($entries as $entry)
                                <tr>
                                   <td>{{$entry->document_no}}</td>
                                   <td>{{$entry->value_date}}</td>
                                   <td>{{$entry->created_at}}</td>
                                   <td>{{$entry->credit}}</td>
                                   <td>{{$entry->pair->ledger->name}}</td>
                                   <td>{{$entry->ledger->name}}</td>
                                   <td>{{$entry->description}}
                                       {!! $entry->memoFile? '<a href="'.public_path('storage/memo/'.$entry->memoFile->path).'">File</a>': ''!!}</td>
                                   <td>{{$entry->user->name}}</td>
                                   <td>{{$entry->branch->name}}</td>
                                   <td><a href="{{route('income.print', $entry->id)}}" target="_blank" class="btn btn-sm btn-primary">Print</a></td>
                                </tr>
                            @empty
                                <tr >
                                    <td colspan="9" class="text-danger text-center">No content added</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                         {{ $entries->links() }}
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->
    </div>
@endsection
