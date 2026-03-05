@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Balance Sheet</h4>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <!-- Form row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <form class="row float-end mb-2">
                            <div class="col-2">
                                <label for="ending_date" >Ending Date</label>
                            </div>
                            <div class="col-6">
                                <input type="date" value="{{request('ending_date')}}" name="ending_date" class="form-control" id="ending_date" >
                            </div>
                            <div class="col-2">
                                <button type="submit" class="btn btn-primary waves-effect waves-light">Run</button>
                            </div>
                        </form>

                        <a href="{{ request()->fullUrlWithQuery(['export' => 'true']) }}" class="btn btn-success btn-sm"><i class="fa fa-file-excel"></i> Export</a>
                        <a href="#" class="btn btn-secondary btn-sm" onclick="printElement('#printer')"><i class="fa fa-print"></i> Print</a>

                        <div id="printer">
                            @include('reports.exportable.sheet_table')
                        </div>

                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div>
        <!-- end row -->


    </div>
@endsection
