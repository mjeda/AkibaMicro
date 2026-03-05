@extends('layouts.app')

@section('content')
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box page-title-box-alt">
                <h4 class="page-title">Dashboard</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->
    @can('full dashboard')
    <div class="row">

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">

                    <h4 class="header-title mt-0 mb-4">Total Borrowers</h4>

                    <div class="widget-chart-1">
                        <div class="widget-detail-1 text-start">
                            <h2 class="fw-normal pt-2 mb-1 text-success">{{$borrowers->count()}}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- end col -->
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">

                    <h4 class="header-title mt-0 mb-4">Loan Issued</h4>

                    <div class="widget-chart-1">
                        <div class="widget-detail-1 text-start">
                            <h2 class="fw-normal pt-2 mb-1 text-success"> {{$loans_issued->count()}} </h2>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- end col -->
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">

                    <h4 class="header-title mt-0 mb-4">Outstanding</h4>

                    <div class="widget-chart-1">
                        <div class="widget-detail-1 text-start">
                            <h2 class="fw-normal pt-2 mb-1 text-success">  {{
                                           number_format($loans_issued->sum(function($loan){
                                               return ($loan->transactions->sum('debit') - $loan->transactions->sum('credit') )  + $loan->interest_balance($loan->application->method);
                                           }), 2)
                                        }} </h2>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- end col -->
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">

                    <h4 class="header-title mt-0 mb-4">Average per Borrower</h4>

                    <div class="widget-chart-1">
                        <div class="widget-detail-1 text-start">
                            <h2 class="fw-normal pt-2 mb-1 text-success">
                                @php
                                  $balance = 0;
                                  $paid = 0;
                                 foreach ($loans_issued as $loan){
                                        $balance = $balance + $loan->loan_balance() + $loan->interest_balance($loan->application->method);
                                        $paid = $paid + $loan->loan_paid();

                                   }
                                @endphp
                                {{
                                     number_format($balance/ $borrowers->count(), 2)
                               }}
                            </h2>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- end col -->

    </div>
    <!-- end row -->


        <div class="row">
            <div class="col-6">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title mt-0">Profit Collection</h4>
                        <div id="collection_chart" dir="ltr" style="height: 280px;" class="morris-chart"></div>
                    </div>
                </div>
            </div><!-- end col -->

            <div class="col-6">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title mt-0">Revenue & Expenses</h4>
                        <div id="revenue_chart" dir="ltr" style="height: 280px;" class="morris-chart"></div>
                    </div>
                </div>
            </div><!-- end col -->
        </div>
        <!-- end row -->
    @endcan
    <div class="row">
        <div class="col-xl-4">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title mb-3">New Borrowers</h4>

                    <div class="inbox-widget">

                        @forelse($borrowers->take(5) as $borrower)

                            <div class="inbox-item">
                                @can('show borrower')<a href="{{route('borrower.show', $borrower->id)}}">@endcan
                                    <div class="inbox-item-img"><img src="{{$borrower->image != null ?asset('/storage/borrowers/'.$borrower->image): asset('/assets/images/users/dp.jpg')}}" class="rounded-circle" alt=""></div>
                                    <h5 class="inbox-item-author mt-0 mb-1">{{$borrower->name}}</h5>
                                    <p class="inbox-item-text">{{$borrower->address}}</p>
                                    <p class="inbox-item-date">{{$borrower->created_at->diffForHumans()}}</p>
                                    @can('show borrower') </a>@endcan
                            </div>

                        @empty
                        @endforelse

                    </div>
                </div>
            </div>

        </div><!-- end col -->

        <div class="col-xl-8">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title mt-0 mb-3">Latest Loan Applications</h4>

                    <div class="table-responsive">
                        <table class="table table-hover table-sm mb-0">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Borrower</th>
                                <th>Amount</th>
                                <th>Terms</th>
                                <th>Created at</th>
                                <th>Status</th>
                                @can('manage loan applications')<th class="text-center">Action</th>@endcan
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
                                    <td>{{ $loan->status }}</td>
                                    @can('manage loan applications')
                                    <td class="text-center">
                                        <a href="{{route('loan.create', [$loan->borrower->id, $loan->id])}}" class="btn btn-success rounded-pill waves-effect waves-light btn-xs">
                                            <i class="fa fa-coins"></i> View</a>
                                    </td>
                                    @endcan
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-danger text-center">No content added</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div><!-- end col -->

    </div>
    <!-- end row -->
@endsection

@push('custom_scripts')
    <!--Morris Chart-->
    <script src="{{asset('/assets/libs/morris.js06/morris.min.js')}}"></script>
    <script src="{{asset('/assets/libs/raphael/raphael.min.js')}}"></script>

    <!-- Dashboar init js-->
    <script src="{{asset('/assets/js/pages/dashboard.init.js')}}"></script>
@endpush

@section('scripts')
    <script>
        $.ajax({
            method: 'get',
            url: '{{route('dashboard.collection.data')}}',
            dataType: 'json',
            success: function(data){
                new Morris.Bar({
                    element: 'collection_chart',
                    data: data,
                    xkey: 'month',
                    ykeys: ['total'],
                    labels: ['month']
                });
            }
        })

        $.ajax({
            method: 'get',
            url: '{{route('dashboard.revenue.data')}}',
            dataType: 'json',
            success: function(data){

                console.log(data)
                new Morris.Line({
                    element: 'revenue_chart',
                    data: data,
                    xkey: 'month',
                    ykeys: ['revenue', 'expense'],
                    labels: ['Income', 'Expenses']
                }
                );

            }
        })


    </script>
@endsection
