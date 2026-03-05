@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Overdue Repayment Schedules</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <!-- Form row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <a href="{{ request()->fullUrlWithQuery(['export' => 'true']) }}" class="btn btn-success btn-sm"><i class="fa fa-file-excel"></i> Export</a>
                        <a href="#" class="btn btn-secondary btn-sm" onclick="printElement('#printer')"><i class="fa fa-print"></i> Print</a>

                        <div id="printer" class="mt-2">
                            @include('reports.exportable.overdue_table')
                        </div>

                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div>
        <!-- end row -->


    </div>
@endsection
